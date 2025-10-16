<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class BackupSchedulerDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'database:backup {--max-files=10 : Maksimal jumlah file backup yang disimpan}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Backup database otomatis dengan kompresi gzip (maksimal 10 file)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Memulai backup database...');
        
        try {
            $timestamp = Carbon::now(env('APP_TIMEZONE'))->format('d-m-Y_H-i-s');
            $databaseName = config('database.connections.mysql.database');
            $sqlFilename = "backup_DB_{$databaseName}_{$timestamp}.sql";
            $compressedFilename = "backup_DB_{$databaseName}_{$timestamp}.sql.gz";

            // Pastikan folder backup ada
            $backupDir = storage_path('app/backups');
            if (!file_exists($backupDir)) {
                mkdir($backupDir, 0755, true);
            }

            // Path untuk menyimpan backup
            $sqlBackupPath = $backupDir . '/' . $sqlFilename;
            $compressedBackupPath = $backupDir . '/' . $compressedFilename;

            // Coba gunakan mysqldump jika tersedia
            $mysqldumpPath = $this->findMysqldump();
            $backupCreated = false;
            
            if ($mysqldumpPath) {
                $this->info('📦 Menggunakan mysqldump untuk backup...');
                $backupCreated = $this->createBackupWithMysqldump($mysqldumpPath, $sqlBackupPath, $compressedBackupPath);
            }
            
            // Jika mysqldump gagal atau tidak tersedia, gunakan method alternatif
            if (!$backupCreated) {
                $this->warn('⚠️  Mysqldump tidak tersedia, menggunakan backup alternatif...');
                $backupCreated = $this->createBackupAlternative($sqlBackupPath, $compressedBackupPath);
            }

            if ($backupCreated) {
                $fileSize = $this->formatBytes(filesize($compressedBackupPath));
                $this->info("✅ Backup berhasil dibuat: {$compressedFilename}");
                $this->info("📊 Ukuran file: {$fileSize}");
                
                // Cleanup backup lama
                $maxFiles = (int) $this->option('max-files');
                $this->cleanupOldBackups($backupDir, $maxFiles);
                
                Log::info("Database backup created successfully: {$compressedFilename}");
                return Command::SUCCESS;
            } else {
                $this->error('❌ Gagal membuat backup database');
                Log::error('Database backup failed');
                return Command::FAILURE;
            }

        } catch (\Exception $e) {
            $this->error('❌ Error: ' . $e->getMessage());
            Log::error('Database backup error: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }

    private function createBackupWithMysqldump($mysqldumpPath, $sqlBackupPath, $compressedBackupPath)
    {
        if (PHP_OS_FAMILY === 'Windows') {
            // Windows: Buat SQL file dulu, lalu compress
            $sqlCommand = sprintf(
                '"%s" --user=%s --password=%s --host=%s --port=%s --single-transaction --routines --triggers --set-gtid-purged=OFF --add-drop-table --lock-tables=false --no-tablespaces --default-character-set=utf8mb4 %s > "%s" 2>nul',
                $mysqldumpPath,
                config('database.connections.mysql.username'),
                config('database.connections.mysql.password'),
                config('database.connections.mysql.host'),
                config('database.connections.mysql.port'),
                config('database.connections.mysql.database'),
                $sqlBackupPath
            );
            
            exec($sqlCommand, $output, $returnVar);
            
            if ($returnVar === 0 && file_exists($sqlBackupPath) && filesize($sqlBackupPath) > 0) {
                if ($this->compressBackupGzip($sqlBackupPath, $compressedBackupPath)) {
                    unlink($sqlBackupPath);
                    return true;
                }
            }
        } else {
            // Linux/Unix: Gunakan pipe langsung
            $command = sprintf(
                '"%s" --user=%s --password=%s --host=%s --port=%s --single-transaction --routines --triggers --set-gtid-purged=OFF --add-drop-table --lock-tables=false --no-tablespaces --default-character-set=utf8mb4 %s 2>/dev/null | gzip > "%s"',
                $mysqldumpPath,
                config('database.connections.mysql.username'),
                config('database.connections.mysql.password'),
                config('database.connections.mysql.host'),
                config('database.connections.mysql.port'),
                config('database.connections.mysql.database'),
                $compressedBackupPath
            );
            
            exec($command, $output, $returnVar);
            return ($returnVar === 0 && file_exists($compressedBackupPath) && filesize($compressedBackupPath) > 0);
        }
        
        return false;
    }

    private function findMysqldump()
    {
        $possiblePaths = [
            'mysqldump',
            'C:\\xampp\\mysql\\bin\\mysqldump.exe',
            'C:\\wamp\\bin\\mysql\\mysql8.0.31\\bin\\mysqldump.exe',
            'C:\\laragon\\bin\\mysql\\mysql-8.0.30-winx64\\bin\\mysqldump.exe',
            '/usr/bin/mysqldump',
            '/usr/local/bin/mysqldump',
            '/opt/lampp/bin/mysqldump'
        ];

        foreach ($possiblePaths as $path) {
            if (is_executable($path) || (PHP_OS_FAMILY === 'Windows' && file_exists($path))) {
                return $path;
            }
        }

        exec('mysqldump --version 2>&1', $output, $returnVar);
        if ($returnVar === 0) {
            return 'mysqldump';
        }

        return false;
    }

    private function createBackupAlternative($sqlBackupPath, $compressedBackupPath)
    {
        try {
            $tables = DB::select('SHOW TABLES');
            $databaseName = config('database.connections.mysql.database');
            
            $sql = "-- MySQL dump created by Laravel Backup System\n";
            $sql .= "-- Generated: " . Carbon::now(env('APP_TIMEZONE'))->format('Y-m-d H:i:s') . "\n";
            $sql .= "-- Database: {$databaseName}\n";
            $sql .= "-- --------------------------------------------------\n\n";
            
            $sql .= "/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;\n";
            $sql .= "/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;\n";
            $sql .= "/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;\n";
            $sql .= "/*!40101 SET NAMES utf8mb4 */;\n";
            $sql .= "/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;\n";
            $sql .= "/*!40103 SET TIME_ZONE='+00:00' */;\n";
            $sql .= "/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;\n";
            $sql .= "/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;\n";
            $sql .= "/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;\n";
            $sql .= "/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;\n\n";

            $tableCount = count($tables);
            $currentTable = 0;

            foreach ($tables as $table) {
                $currentTable++;
                $tableName = array_values((array) $table)[0];
                $this->info("📝 Backing up table {$currentTable}/{$tableCount}: {$tableName}");
                
                $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`")[0];
                $sql .= "-- Table structure for table `{$tableName}`\n";
                $sql .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
                $sql .= "/*!40101 SET @saved_cs_client     = @@character_set_client */;\n";
                $sql .= "/*!40101 SET character_set_client = utf8 */;\n";
                $sql .= $createTable->{'Create Table'} . ";\n";
                $sql .= "/*!40101 SET character_set_client = @saved_cs_client */;\n\n";
                
                $rows = DB::table($tableName)->get();
                if ($rows->count() > 0) {
                    $sql .= "-- Dumping data for table `{$tableName}`\n\n";
                    $sql .= "LOCK TABLES `{$tableName}` WRITE;\n";
                    $sql .= "/*!40000 ALTER TABLE `{$tableName}` DISABLE KEYS */;\n";
                    $sql .= "INSERT INTO `{$tableName}` VALUES ";
                    
                    $values = [];
                    foreach ($rows as $row) {
                        $rowData = array_map(function($value) {
                            if ($value === null) {
                                return 'NULL';
                            }
                            return "'" . addslashes((string)$value) . "'";
                        }, (array) $row);
                        $values[] = '(' . implode(',', $rowData) . ')';
                    }
                    $sql .= implode(",\n", $values) . ";\n";
                    $sql .= "/*!40000 ALTER TABLE `{$tableName}` ENABLE KEYS */;\n";
                    $sql .= "UNLOCK TABLES;\n\n";
                }
            }
            
            $sql .= "/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;\n";
            $sql .= "/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;\n";
            $sql .= "/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;\n";
            $sql .= "/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;\n";
            $sql .= "/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;\n";
            $sql .= "/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;\n";
            $sql .= "/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;\n";
            $sql .= "/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;\n\n";
            $sql .= "-- Dump completed\n";
            
            file_put_contents($sqlBackupPath, $sql);
            
            $this->info('🗜️  Mengkompress backup...');
            if ($this->compressBackupGzip($sqlBackupPath, $compressedBackupPath)) {
                unlink($sqlBackupPath);
                return true;
            }
            
            return false;
            
        } catch (\Exception $e) {
            Log::error('Backup alternative failed: ' . $e->getMessage());
            return false;
        }
    }

    private function compressBackupGzip($sqlPath, $compressedPath)
    {
        try {
            $sourceFile = fopen($sqlPath, 'rb');
            if (!$sourceFile) {
                return false;
            }

            $gzipFile = gzopen($compressedPath, 'wb9');
            if (!$gzipFile) {
                fclose($sourceFile);
                return false;
            }

            while (!feof($sourceFile)) {
                $chunk = fread($sourceFile, 8192);
                gzwrite($gzipFile, $chunk);
            }

            fclose($sourceFile);
            gzclose($gzipFile);

            return file_exists($compressedPath) && filesize($compressedPath) > 0;
            
        } catch (\Exception $e) {
            Log::error('Gzip compression failed: ' . $e->getMessage());
            return false;
        }
    }

    private function cleanupOldBackups($backupDir, $maxFiles = 10)
    {
        $this->info("🧹 Membersihkan backup lama (maksimal {$maxFiles} file)...");
        
        // Ambil semua file backup
        $compressedFiles = glob($backupDir . '/*.sql.gz');
        $sqlFiles = glob($backupDir . '/*.sql');
        $allFiles = array_merge($compressedFiles, $sqlFiles);
        
        if (count($allFiles) <= $maxFiles) {
            $this->info("✅ Total file backup: " . count($allFiles) . " (dalam batas maksimal)");
            return;
        }
        
        // Urutkan berdasarkan waktu modifikasi (terlama dulu)
        usort($allFiles, function($a, $b) {
            return filemtime($a) - filemtime($b);
        });
        
        // Hitung berapa file yang harus dihapus
        $filesToDelete = count($allFiles) - $maxFiles;
        $deletedCount = 0;
        
        // Hapus file terlama
        for ($i = 0; $i < $filesToDelete; $i++) {
            $file = $allFiles[$i];
            if (file_exists($file)) {
                $filename = basename($file);
                unlink($file);
                $this->warn("🗑️  Menghapus backup lama: {$filename}");
                $deletedCount++;
                Log::info("Old backup deleted: {$filename}");
            }
        }
        
        $remainingFiles = count($allFiles) - $deletedCount;
        $this->info("✅ Cleanup selesai. {$deletedCount} file dihapus, {$remainingFiles} file tersisa.");
    }

    private function formatBytes($size)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $power = $size > 0 ? floor(log($size, 1024)) : 0;
        return number_format($size / pow(1024, $power), 2, '.', ',') . ' ' . $units[$power];
    }
}