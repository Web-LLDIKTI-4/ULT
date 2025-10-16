<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;
use Carbon\Carbon;

class BackupController extends Controller
{
    public function index()
    {
        // Ambil daftar backup yang sudah ada
        $backups = collect();
        $backupDir = storage_path('app/backups');
        
        if (file_exists($backupDir)) {
            // Cari file .sql.gz dan .sql
            $compressedFiles = glob($backupDir . '/*.sql.gz');
            $sqlFiles = glob($backupDir . '/*.sql');
            $allFiles = array_merge($compressedFiles, $sqlFiles);
            
            $backups = collect($allFiles)->map(function ($file) {
                $filename = basename($file);
                $size = filesize($file);
                $lastModified = filemtime($file);
                $isCompressed = str_ends_with($filename, '.gz');
                
                return [
                    'filename' => $filename,
                    'path' => $file,
                    'size' => $this->formatBytes($size),
                    // UBAH BAGIAN INI - Gunakan setTimezone
                    'created_at' => Carbon::createFromTimestamp($lastModified)
                        ->setTimezone('Asia/Jakarta')
                        ->format('Y-m-d H:i:s'),
                    'is_compressed' => $isCompressed,
                    'type' => $isCompressed ? 'Compressed SQL (Gzip)' : 'SQL'
                ];
            })->sortByDesc('created_at');
        }

        return view('backup.index', compact('backups'));
    }

    public function create()
    {
        try {
            $timestamp = Carbon::now()->format('d-m-Y_H-i-s');
            $databaseName = config('database.connections.mysql.database');
            $sqlFilename = "backup_DB_{$databaseName}_{$timestamp}.sql";
            $compressedFilename = "backup_DB_{$databaseName}_{$timestamp}.sql.gz";

            // Pastikan folder backup ada
            $backupDir = storage_path('app/backups');
            if (!file_exists($backupDir)) {
                mkdir($backupDir, 0755, true);
            }

            // Path untuk menyimpan backup SQL dan compressed
            $sqlBackupPath = $backupDir . '/' . $sqlFilename;
            $compressedBackupPath = $backupDir . '/' . $compressedFilename;

            // Coba gunakan mysqldump jika tersedia
            $mysqldumpPath = $this->findMysqldump();
            $backupCreated = false;
            
            if ($mysqldumpPath) {
                // Gunakan mysqldump langsung ke gzip untuk menghindari masalah encoding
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

                // Untuk Windows, gunakan pendekatan berbeda
                if (PHP_OS_FAMILY === 'Windows') {
                    // Buat SQL file dulu, lalu compress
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
                        // Compress menggunakan gzip PHP
                        if ($this->compressBackupGzip($sqlBackupPath, $compressedBackupPath)) {
                            unlink($sqlBackupPath); // Hapus file SQL asli
                            $backupCreated = true;
                        }
                    }
                } else {
                    // Linux/Unix - gunakan pipe langsung
                    exec($command, $output, $returnVar);
                    $backupCreated = ($returnVar === 0 && file_exists($compressedBackupPath) && filesize($compressedBackupPath) > 0);
                }
            }
            
            // Jika mysqldump gagal atau tidak tersedia, gunakan method alternatif
            if (!$backupCreated) {
                $backupCreated = $this->createBackupAlternative($sqlFilename, $compressedFilename);
                if (!$backupCreated) {
                    return redirect()->route('backup.index')->with('error', 'Gagal membuat backup database');
                }
            }

            return redirect()->route('backup.index')->with('success', "Backup database berhasil dibuat dan dikompres: {$compressedFilename}");

        } catch (\Exception $e) {
            return redirect()->route('backup.index')->with('error', 'Gagal membuat backup: ' . $e->getMessage());
        }
    }

    private function findMysqldump()
    {
        // Coba beberapa lokasi umum mysqldump
        $possiblePaths = [
            'mysqldump', // Jika ada di PATH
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

        // Coba jalankan mysqldump tanpa path
        exec('mysqldump --version 2>&1', $output, $returnVar);
        if ($returnVar === 0) {
            return 'mysqldump';
        }

        return false;
    }

    private function createBackupAlternative($sqlFilename, $compressedFilename)
    {
        try {
            $backupDir = storage_path('app/backups');
            $sqlBackupPath = $backupDir . '/' . $sqlFilename;
            $compressedBackupPath = $backupDir . '/' . $compressedFilename;
            
            $tables = DB::select('SHOW TABLES');
            $databaseName = config('database.connections.mysql.database');
            
            $sql = "-- MySQL dump created by Laravel Backup System\n";
            $sql .= "-- Generated: " . Carbon::now()->format('Y-m-d H:i:s') . "\n";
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

            foreach ($tables as $table) {
                $tableName = array_values((array) $table)[0];
                
                // Get table structure
                $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`")[0];
                $sql .= "-- Table structure for table `{$tableName}`\n";
                $sql .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
                $sql .= "/*!40101 SET @saved_cs_client     = @@character_set_client */;\n";
                $sql .= "/*!40101 SET character_set_client = utf8 */;\n";
                $sql .= $createTable->{'Create Table'} . ";\n";
                $sql .= "/*!40101 SET character_set_client = @saved_cs_client */;\n\n";
                
                // Get table data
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
            
            // Tulis file SQL
            file_put_contents($sqlBackupPath, $sql);
            
            // Compress dengan gzip
            if ($this->compressBackupGzip($sqlBackupPath, $compressedBackupPath)) {
                unlink($sqlBackupPath); // Hapus file SQL asli
                return true;
            }
            
            return false;
            
        } catch (\Exception $e) {
            \Log::error('Backup alternative failed: ' . $e->getMessage());
            return false;
        }
    }

    private function compressBackupGzip($sqlPath, $compressedPath)
    {
        try {
            // Buka file SQL untuk dibaca
            $sourceFile = fopen($sqlPath, 'rb');
            if (!$sourceFile) {
                return false;
            }

            // Buat file gzip untuk ditulis
            $gzipFile = gzopen($compressedPath, 'wb9'); // wb9 = write binary dengan kompresi level 9
            if (!$gzipFile) {
                fclose($sourceFile);
                return false;
            }

            // Copy data dari file SQL ke file gzip
            while (!feof($sourceFile)) {
                $chunk = fread($sourceFile, 8192); // Baca dalam chunk 8KB
                gzwrite($gzipFile, $chunk);
            }

            // Tutup file
            fclose($sourceFile);
            gzclose($gzipFile);

            return file_exists($compressedPath) && filesize($compressedPath) > 0;
            
        } catch (\Exception $e) {
            \Log::error('Gzip compression failed: ' . $e->getMessage());
            return false;
        }
    }

    public function extract($filename)
    {
        try {
            $compressedPath = storage_path('app/backups/' . $filename);
            
            if (!file_exists($compressedPath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'File backup tidak ditemukan.'
                ]);
            }

            $preview = '';
            
            // Handle .gz files
            if (str_ends_with($filename, '.gz')) {
                $gzFile = gzopen($compressedPath, 'rb');
                if ($gzFile) {
                    $lineCount = 0;
                    while (!gzeof($gzFile) && $lineCount < 50) {
                        $line = gzgets($gzFile);
                        if ($line === false) break;
                        $preview .= $line;
                        $lineCount++;
                    }
                    gzclose($gzFile);
                    
                    return response()->json([
                        'success' => true,
                        'preview' => $preview,
                        'message' => 'File backup berhasil diekstrak untuk preview (50 baris pertama)'
                    ]);
                }
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengekstrak file backup'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    public function download($filename)
    {
        $filepath = storage_path('app/backups/' . $filename);
        
        if (!file_exists($filepath)) {
            return redirect()->route('backup.index')->with('error', 'File backup tidak ditemukan.');
        }

        return response()->download($filepath);
    }

    public function destroy($filename)
    {
        $filepath = storage_path('app/backups/' . $filename);
        
        if (!file_exists($filepath)) {
            return redirect()->route('backup.index')->with('error', 'File backup tidak ditemukan.');
        }

        unlink($filepath);
        
        return redirect()->route('backup.index')->with('success', 'File backup berhasil dihapus.');
    }

    private function formatBytes($size)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $power = $size > 0 ? floor(log($size, 1024)) : 0;
        return number_format($size / pow(1024, $power), 2, '.', ',') . ' ' . $units[$power];
    }
}
