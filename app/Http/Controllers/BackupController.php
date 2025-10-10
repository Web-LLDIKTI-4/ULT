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
            $files = glob($backupDir . '/*.sql');
            $backups = collect($files)->map(function ($file) {
                $filename = basename($file);
                $size = filesize($file);
                $lastModified = filemtime($file);
                
                return [
                    'filename' => $filename,
                    'path' => $file,
                    'size' => $this->formatBytes($size),
                    'created_at' => Carbon::createFromTimestamp($lastModified)->format('d M Y H:i:s')
                ];
            })->sortByDesc('created_at');
        }

        return view('backup.index', compact('backups'));
    }

    public function create()
    {
        try {
            $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
            $databaseName = config('database.connections.mysql.database');
            $filename = "backup_{$databaseName}_{$timestamp}.sql";
            
            // Pastikan folder backup ada
            $backupDir = storage_path('app/backups');
            if (!file_exists($backupDir)) {
                mkdir($backupDir, 0755, true);
            }

            // Path untuk menyimpan backup
            $backupPath = $backupDir . '/' . $filename;

            // Coba gunakan mysqldump jika tersedia
            $mysqldumpPath = $this->findMysqldump();
            
            if ($mysqldumpPath) {
                $command = sprintf(
                    '"%s" --user=%s --password=%s --host=%s --port=%s --single-transaction --routines --triggers %s > "%s"',
                    $mysqldumpPath,
                    config('database.connections.mysql.username'),
                    config('database.connections.mysql.password'),
                    config('database.connections.mysql.host'),
                    config('database.connections.mysql.port'),
                    config('database.connections.mysql.database'),
                    $backupPath
                );

                // Eksekusi command
                exec($command . ' 2>&1', $output, $returnVar);

                if ($returnVar === 0 && file_exists($backupPath) && filesize($backupPath) > 0) {
                    return redirect()->route('backup.index')->with('success', "Backup database berhasil dibuat: {$filename}");
                }
            }
            
            // Jika mysqldump gagal atau tidak tersedia, gunakan method alternatif
            return $this->createBackupAlternative($filename);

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

    private function createBackupAlternative($filename)
    {
        try {
            $backupPath = storage_path('app/backups/' . $filename);
            $tables = DB::select('SHOW TABLES');
            $databaseName = config('database.connections.mysql.database');
            
            $sql = "-- Database Backup\n";
            $sql .= "-- Generated: " . Carbon::now()->format('Y-m-d H:i:s') . "\n";
            $sql .= "-- Database: {$databaseName}\n\n";
            
            $sql .= "SET FOREIGN_KEY_CHECKS=0;\n";
            $sql .= "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
            $sql .= "SET AUTOCOMMIT = 0;\n";
            $sql .= "START TRANSACTION;\n";
            $sql .= "SET time_zone = \"+00:00\";\n\n";

            foreach ($tables as $table) {
                $tableName = array_values((array) $table)[0];
                
                // Get table structure
                $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`")[0];
                $sql .= "-- Table structure for table `{$tableName}`\n";
                $sql .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
                $sql .= $createTable->{'Create Table'} . ";\n\n";
                
                // Get table data
                $rows = DB::table($tableName)->get();
                if ($rows->count() > 0) {
                    $sql .= "-- Dumping data for table `{$tableName}`\n";
                    $sql .= "LOCK TABLES `{$tableName}` WRITE;\n";
                    $sql .= "INSERT INTO `{$tableName}` VALUES\n";
                    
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
                    $sql .= "UNLOCK TABLES;\n\n";
                }
            }
            
            $sql .= "COMMIT;\n";
            $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
            
            file_put_contents($backupPath, $sql);
            
            return redirect()->route('backup.index')->with('success', "Backup database berhasil dibuat menggunakan method alternatif: {$filename}");
            
        } catch (\Exception $e) {
            return redirect()->route('backup.index')->with('error', 'Gagal membuat backup dengan method alternatif: ' . $e->getMessage());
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
