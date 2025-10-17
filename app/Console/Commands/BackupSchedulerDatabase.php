<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BackupSchedulerDatabase extends Command
{
    protected $signature = 'database:backup {--max-files=10 : Maksimal jumlah file backup yang disimpan}';
    protected $description = 'Backup database otomatis dengan kompresi gzip (maksimal 10 file)';

    public function handle()
    {
        $this->info('🚀 Memulai backup database...');
        
        // Tingkatkan memory limit dan execution time untuk production
        ini_set('memory_limit', '512M');
        set_time_limit(300); // 5 menit

        try {
            $timestamp = Carbon::now('Asia/Jakarta')->format('d-m-Y_H-i-s');
            $databaseName = config('database.connections.mysql.database');
            $sqlFilename = "backup_DB_{$databaseName}_{$timestamp}.sql";
            $compressedFilename = "backup_DB_{$databaseName}_{$timestamp}.sql.gz";

            $backupDir = storage_path('app/backups');
            if (!file_exists($backupDir)) {
                mkdir($backupDir, 0755, true);
            }

            $sqlBackupPath = $backupDir . '/' . $sqlFilename;
            $compressedBackupPath = $backupDir . '/' . $compressedFilename;

            // Coba mysqldump terlebih dahulu
            $mysqldumpPath = $this->findMysqldump();
            $backupCreated = false;

            if ($mysqldumpPath) {
                $this->info('📦 Menggunakan mysqldump untuk backup...');
                $backupCreated = $this->createBackupWithMysqldump($mysqldumpPath, $sqlBackupPath, $compressedBackupPath);
                
                // Validasi hasil backup
                if ($backupCreated && !$this->validateBackup($compressedBackupPath)) {
                    $this->warn('⚠️  Backup mysqldump tidak valid, mencoba method alternatif...');
                    if (file_exists($compressedBackupPath)) {
                        unlink($compressedBackupPath);
                    }
                    $backupCreated = false;
                }
            }

            // Fallback ke method alternatif
            if (!$backupCreated) {
                $this->warn('⚠️  Menggunakan backup alternatif...');
                $backupCreated = $this->createBackupAlternative($sqlBackupPath, $compressedBackupPath);
            }

            if ($backupCreated && $this->validateBackup($compressedBackupPath)) {
                $fileSize = $this->formatBytes(filesize($compressedBackupPath));
                $this->info("✅ Backup berhasil dibuat: {$compressedFilename}");
                $this->info("📊 Ukuran file: {$fileSize}");

                $maxFiles = (int) $this->option('max-files');
                $this->cleanupOldBackups($backupDir, $maxFiles);

                Log::info("Database backup created successfully: {$compressedFilename}", [
                    'size' => $fileSize,
                    'path' => $compressedBackupPath
                ]);

                return Command::SUCCESS;
            } else {
                $this->error('❌ Gagal membuat backup database atau backup kosong');
                Log::error('Database backup failed or empty');
                return Command::FAILURE;
            }

        } catch (\Exception $e) {
            $this->error('❌ Error: ' . $e->getMessage());
            Log::error('Database backup error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return Command::FAILURE;
        }
    }

    private function validateBackup($filePath)
    {
        if (!file_exists($filePath)) {
            $this->error('File backup tidak ditemukan');
            return false;
        }

        $fileSize = filesize($filePath);
        if ($fileSize < 100) { // Minimal 100 bytes
            $this->error("File backup terlalu kecil: {$fileSize} bytes");
            return false;
        }

        // Coba baca isi file untuk validasi
        try {
            $handle = gzopen($filePath, 'rb');
            if (!$handle) {
                $this->error('Tidak bisa membuka file backup');
                return false;
            }

            $firstLine = gzgets($handle);
            gzclose($handle);

            if (empty($firstLine)) {
                $this->error('File backup kosong');
                return false;
            }

            $this->info('✅ Validasi backup berhasil');
            return true;

        } catch (\Exception $e) {
            $this->error('Error validasi backup: ' . $e->getMessage());
            return false;
        }
    }

    private function createBackupWithMysqldump($mysqldumpPath, $sqlBackupPath, $compressedBackupPath)
    {
        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');
        $host = config('database.connections.mysql.host');
        $port = config('database.connections.mysql.port');
        $database = config('database.connections.mysql.database');

        if (PHP_OS_FAMILY === 'Windows') {
            // Windows
            $sqlCommand = sprintf(
                '"%s" --user=%s --password=%s --host=%s --port=%s --single-transaction --routines --triggers --set-gtid-purged=OFF --add-drop-table --lock-tables=false --no-tablespaces --default-character-set=utf8mb4 --skip-comments %s > "%s" 2>&1',
                $mysqldumpPath,
                escapeshellarg($username),
                escapeshellarg($password),
                escapeshellarg($host),
                escapeshellarg($port),
                escapeshellarg($database),
                $sqlBackupPath
            );

            exec($sqlCommand, $output, $returnVar);
            
            if ($returnVar === 0 && file_exists($sqlBackupPath) && filesize($sqlBackupPath) > 100) {
                if ($this->compressBackupGzip($sqlBackupPath, $compressedBackupPath)) {
                    unlink($sqlBackupPath);
                    return true;
                }
            } else {
                $this->error('Mysqldump output: ' . implode("\n", $output));
            }
        } else {
            // Linux/Unix (AAPanel)
            $command = sprintf(
                '%s --user=%s --password=%s --host=%s --port=%s --single-transaction --routines --triggers --set-gtid-purged=OFF --add-drop-table --lock-tables=false --no-tablespaces --default-character-set=utf8mb4 --skip-comments %s 2>&1 | gzip > %s',
                $mysqldumpPath,
                escapeshellarg($username),
                escapeshellarg($password),
                escapeshellarg($host),
                escapeshellarg($port),
                escapeshellarg($database),
                escapeshellarg($compressedBackupPath)
            );

            $this->info("Executing: mysqldump command...");
            exec($command, $output, $returnVar);

            if ($returnVar === 0 && file_exists($compressedBackupPath) && filesize($compressedBackupPath) > 100) {
                return true;
            } else {
                $this->error('Mysqldump failed with return code: ' . $returnVar);
                if (!empty($output)) {
                    $this->error('Output: ' . implode("\n", $output));
                }
            }
        }

        return false;
    }

    private function findMysqldump()
    {
        // AAPanel biasanya install mysql di /www/server/mysql/bin/
        $possiblePaths = [
            '/www/server/mysql/bin/mysqldump',  // AAPanel path
            '/usr/bin/mysqldump',
            '/usr/local/bin/mysqldump',
            '/usr/local/mysql/bin/mysqldump',
            'mysqldump',
            'C:\\xampp\\mysql\\bin\\mysqldump.exe',
            'C:\\laragon\\bin\\mysql\\mysql-8.0.30-winx64\\bin\\mysqldump.exe',
        ];

        foreach ($possiblePaths as $path) {
            if (@is_executable($path)) {
                $this->info("Found mysqldump at: {$path}");
                return $path;
            }
        }

        // Test jika ada di PATH
        exec('which mysqldump 2>&1', $output, $returnVar);
        if ($returnVar === 0 && !empty($output[0])) {
            $this->info("Found mysqldump at: {$output[0]}");
            return trim($output[0]);
        }

        $this->warn('Mysqldump tidak ditemukan');
        return false;
    }

    private function createBackupAlternative($sqlBackupPath, $compressedBackupPath)
    {
        try {
            $this->info('📝 Memulai backup manual dari database...');
            
            $tables = DB::select('SHOW TABLES');
            $databaseName = config('database.connections.mysql.database');

            if (empty($tables)) {
                $this->error('Tidak ada tabel dalam database');
                return false;
            }

            $sql = "-- MySQL dump created by Laravel Backup System\n";
            $sql .= '-- Generated: ' . Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s') . "\n";
            $sql .= "-- Database: {$databaseName}\n";
            $sql .= "-- --------------------------------------------------\n\n";

            $sql .= "SET FOREIGN_KEY_CHECKS=0;\n";
            $sql .= "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
            $sql .= "SET time_zone = \"+00:00\";\n\n";

            $tableCount = count($tables);
            $currentTable = 0;

            foreach ($tables as $table) {
                $currentTable++;
                $tableName = array_values((array) $table)[0];
                $this->info("📝 Backing up table {$currentTable}/{$tableCount}: {$tableName}");

                try {
                    // Get CREATE TABLE statement
                    $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`");
                    if (empty($createTable)) {
                        $this->warn("Skipping table {$tableName}: Cannot get structure");
                        continue;
                    }

                    $sql .= "\n--\n-- Table structure for table `{$tableName}`\n--\n\n";
                    $sql .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
                    $sql .= $createTable[0]->{'Create Table'} . ";\n\n";

                    // Get table data dengan chunking untuk memory efficiency
                    $rowCount = DB::table($tableName)->count();
                    
                    if ($rowCount > 0) {
                        $sql .= "--\n-- Dumping data for table `{$tableName}`\n--\n\n";
                        
                        $chunkSize = 1000; // Process 1000 rows at a time
                        $offset = 0;
                        
                        while ($offset < $rowCount) {
                            $rows = DB::table($tableName)->offset($offset)->limit($chunkSize)->get();
                            
                            if ($rows->count() > 0) {
                                $sql .= "INSERT INTO `{$tableName}` VALUES\n";
                                
                                $values = [];
                                foreach ($rows as $row) {
                                    $rowData = array_map(function ($value) {
                                        if ($value === null) {
                                            return 'NULL';
                                        }
                                        // Escape special characters
                                        $value = str_replace(['\\', "\0", "\n", "\r", "'", '"', "\x1a"], 
                                                           ['\\\\', '\\0', '\\n', '\\r', "\\'", '\\"', '\\Z'], 
                                                           (string) $value);
                                        return "'{$value}'";
                                    }, (array) $row);
                                    $values[] = '(' . implode(',', $rowData) . ')';
                                }
                                
                                $sql .= implode(",\n", $values) . ";\n\n";
                            }
                            
                            $offset += $chunkSize;
                        }
                        
                        $this->info("   └─ {$rowCount} rows backed up");
                    } else {
                        $this->info("   └─ Table is empty");
                    }

                } catch (\Exception $e) {
                    $this->error("Error backing up table {$tableName}: " . $e->getMessage());
                    Log::error("Error backing up table {$tableName}", ['error' => $e->getMessage()]);
                    continue;
                }
            }

            $sql .= "\nSET FOREIGN_KEY_CHECKS=1;\n";

            // Write SQL file
            $bytesWritten = file_put_contents($sqlBackupPath, $sql);
            if ($bytesWritten === false) {
                $this->error('Gagal menulis file SQL');
                return false;
            }

            $this->info("✅ File SQL dibuat: " . $this->formatBytes($bytesWritten));

            // Compress
            $this->info('🗜️  Mengkompress backup...');
            if ($this->compressBackupGzip($sqlBackupPath, $compressedBackupPath)) {
                unlink($sqlBackupPath);
                return true;
            }

            return false;

        } catch (\Exception $e) {
            $this->error('Backup alternative failed: ' . $e->getMessage());
            Log::error('Backup alternative failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return false;
        }
    }

    private function compressBackupGzip($sqlPath, $compressedPath)
    {
        try {
            if (!file_exists($sqlPath)) {
                $this->error('File SQL tidak ditemukan untuk kompresi');
                return false;
            }

            $sourceFile = fopen($sqlPath, 'rb');
            if (!$sourceFile) {
                $this->error('Tidak bisa membuka file SQL');
                return false;
            }

            $gzipFile = gzopen($compressedPath, 'wb9');
            if (!$gzipFile) {
                fclose($sourceFile);
                $this->error('Tidak bisa membuat file gzip');
                return false;
            }

            while (!feof($sourceFile)) {
                $chunk = fread($sourceFile, 8192);
                if ($chunk === false) break;
                gzwrite($gzipFile, $chunk);
            }

            fclose($sourceFile);
            gzclose($gzipFile);

            $success = file_exists($compressedPath) && filesize($compressedPath) > 100;
            
            if ($success) {
                $this->info('✅ Kompresi berhasil');
            } else {
                $this->error('Kompresi gagal atau file terlalu kecil');
            }

            return $success;

        } catch (\Exception $e) {
            $this->error('Gzip compression failed: ' . $e->getMessage());
            Log::error('Gzip compression failed', ['error' => $e->getMessage()]);
            return false;
        }
    }

    private function cleanupOldBackups($backupDir, $maxFiles = 10)
    {
        $this->info("🧹 Membersihkan backup lama (maksimal {$maxFiles} file)...");

        $compressedFiles = glob($backupDir . '/*.sql.gz');
        $sqlFiles = glob($backupDir . '/*.sql');
        $allFiles = array_merge($compressedFiles, $sqlFiles);

        if (count($allFiles) <= $maxFiles) {
            $this->info('✅ Total file backup: ' . count($allFiles) . ' (dalam batas maksimal)');
            return;
        }

        usort($allFiles, function ($a, $b) {
            return filemtime($a) - filemtime($b);
        });

        $filesToDelete = count($allFiles) - $maxFiles;
        $deletedCount = 0;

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