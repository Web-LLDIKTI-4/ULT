<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BackupController extends Controller
{
    public function index()
    {
        $backups = collect();
        $backupDir = storage_path('app/backups');

        if (file_exists($backupDir)) {
            $compressedFiles = glob($backupDir.'/*.sql.gz');
            $sqlFiles = glob($backupDir.'/*.sql');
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
                    'created_at' => Carbon::createFromTimestamp($lastModified)
                        ->setTimezone('Asia/Jakarta')
                        ->format('Y-m-d H:i:s'),
                    'is_compressed' => $isCompressed,
                    'type' => $isCompressed ? 'Compressed SQL (Gzip)' : 'SQL',
                ];
            })->sortByDesc('created_at');
        }

        return view('backup.index', compact('backups'));
    }

    public function create()
    {
        // Tingkatkan memory limit untuk production
        ini_set('memory_limit', '512M');
        set_time_limit(300); // 5 menit

        try {
            $timestamp = Carbon::now('Asia/Jakarta')->format('d-m-Y_H-i-s');
            $databaseName = config('database.connections.mysql.database');
            $sqlFilename = "backup_DB_{$databaseName}_{$timestamp}.sql";
            $compressedFilename = "backup_DB_{$databaseName}_{$timestamp}.sql.gz";

            $backupDir = storage_path('app/backups');
            if (! file_exists($backupDir)) {
                mkdir($backupDir, 0755, true);
            }

            $sqlBackupPath = $backupDir.'/'.$sqlFilename;
            $compressedBackupPath = $backupDir.'/'.$compressedFilename;

            $mysqldumpPath = $this->findMysqldump();
            $backupCreated = false;

            // TEMPORARY: Force alternative method untuk testing
            // Uncomment baris ini untuk bypass mysqldump
            // $mysqldumpPath = false;

            if ($mysqldumpPath) {
                $backupCreated = $this->createBackupWithMysqldump($mysqldumpPath, $sqlBackupPath, $compressedBackupPath);

                // Validasi hasil backup
                if ($backupCreated && ! $this->validateBackup($compressedBackupPath)) {
                    if (file_exists($compressedBackupPath)) {
                        unlink($compressedBackupPath);
                    }
                    $backupCreated = false;
                }
            }

            if (! $backupCreated) {
                $backupCreated = $this->createBackupAlternative($sqlBackupPath, $compressedBackupPath);
            }

            if ($backupCreated && $this->validateBackup($compressedBackupPath)) {
                $fileSize = $this->formatBytes(filesize($compressedBackupPath));

                // Cleanup old backups (keep max 10 files)
                $this->cleanupOldBackups($backupDir, 10);

                return redirect()->route('backup.index')->with('success', "Backup berhasil dibuat: {$compressedFilename} ({$fileSize})");
            }

            return redirect()->route('backup.index')->with('error', 'Gagal membuat backup atau backup kosong');

        } catch (\Exception $e) {
            return redirect()->route('backup.index')->with('error', 'Gagal membuat backup: '.$e->getMessage());
        }
    }

    private function validateBackup($filePath)
    {
        if (! file_exists($filePath)) {
            return false;
        }

        $fileSize = filesize($filePath);
        if ($fileSize < 100) {
            return false;
        }

        // Coba baca isi file
        try {
            $handle = gzopen($filePath, 'rb');
            if (! $handle) {
                return false;
            }

            $content = '';
            $lines = 0;
            while (! gzeof($handle) && $lines < 10) {
                $line = gzgets($handle);
                if ($line === false) {
                    break;
                }
                $content .= $line;
                $lines++;
            }
            gzclose($handle);

            if (empty(trim($content))) {
                return false;
            }

            return true;

        } catch (\Exception $e) {
            return false;
        }
    }

    private function createBackupWithMysqldump($mysqldumpPath, $sqlBackupPath, $compressedBackupPath)
    {
        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');
        $host = config('database.connections.mysql.host');
        $port = config('database.connections.mysql.port') ?: '3306';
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
            }
        } else {
            // Linux/Unix (AAPanel) - Buat SQL dulu, baru compress
            // Jangan gunakan pipe karena error handling lebih susah
            $sqlCommand = sprintf(
                '%s --user=%s --password=%s --host=%s --port=%s --single-transaction --routines --triggers --set-gtid-purged=OFF --add-drop-table --lock-tables=false --no-tablespaces --default-character-set=utf8mb4 --skip-comments %s > %s 2>&1',
                $mysqldumpPath,
                escapeshellarg($username),
                escapeshellarg($password),
                escapeshellarg($host),
                $port,
                escapeshellarg($database),
                escapeshellarg($sqlBackupPath)
            );

            exec($sqlCommand, $output, $returnVar);

            if ($returnVar === 0 && file_exists($sqlBackupPath) && filesize($sqlBackupPath) > 100) {
                if ($this->compressBackupGzip($sqlBackupPath, $compressedBackupPath)) {
                    unlink($sqlBackupPath);

                    return true;
                }
            }
        }

        return false;
    }

    private function findMysqldump()
    {
        $possiblePaths = [
            '/www/server/mysql/bin/mysqldump',  // AAPanel
            '/usr/bin/mysqldump',
            '/usr/local/bin/mysqldump',
            '/usr/local/mysql/bin/mysqldump',
            'mysqldump',
            'C:\\xampp\\mysql\\bin\\mysqldump.exe',
            'C:\\laragon\\bin\\mysql\\mysql-8.0.30-winx64\\bin\\mysqldump.exe',
        ];

        foreach ($possiblePaths as $path) {
            if (@is_executable($path)) {
                return $path;
            }
        }

        // Cek di PATH
        exec('which mysqldump 2>&1', $output, $returnVar);
        if ($returnVar === 0 && ! empty($output[0])) {
            $path = trim($output[0]);

            return $path;
        }

        return false;
    }

    private function createBackupAlternative($sqlBackupPath, $compressedBackupPath)
    {
        try {
            $tables = DB::select('SHOW TABLES');
            if (empty($tables)) {
                return false;
            }

            $databaseName = config('database.connections.mysql.database');

            $sql = "-- MySQL dump created by Laravel Backup System\n";
            $sql .= '-- Generated: '.Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s')."\n";
            $sql .= "-- Database: {$databaseName}\n";
            $sql .= "-- --------------------------------------------------\n\n";

            $sql .= "SET FOREIGN_KEY_CHECKS=0;\n";
            $sql .= "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
            $sql .= "SET time_zone = \"+00:00\";\n\n";

            $tableCount = count($tables);
            $processedTables = 0;

            foreach ($tables as $table) {
                $tableName = array_values((array) $table)[0];
                $processedTables++;

                try {
                    // Get CREATE TABLE
                    $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`");
                    if (empty($createTable)) {
                        continue;
                    }

                    $sql .= "\n--\n-- Table: `{$tableName}`\n--\n\n";
                    $sql .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
                    $sql .= $createTable[0]->{'Create Table'}.";\n\n";

                    // Get table data dengan chunking
                    $rowCount = DB::table($tableName)->count();

                    if ($rowCount > 0) {
                        $sql .= "--\n-- Data for table `{$tableName}`\n--\n\n";

                        $chunkSize = 500; // Process 500 rows at a time
                        $chunks = ceil($rowCount / $chunkSize);

                        for ($i = 0; $i < $chunks; $i++) {
                            $offset = $i * $chunkSize;
                            $rows = DB::table($tableName)->offset($offset)->limit($chunkSize)->get();

                            if ($rows->count() > 0) {
                                $sql .= "INSERT INTO `{$tableName}` VALUES\n";

                                $values = [];
                                foreach ($rows as $row) {
                                    $rowData = array_map(function ($value) {
                                        if ($value === null) {
                                            return 'NULL';
                                        }
                                        // Proper escaping
                                        $value = str_replace(
                                            ['\\', "\0", "\n", "\r", "'", '"', "\x1a"],
                                            ['\\\\', '\\0', '\\n', '\\r', "\\'", '\\"', '\\Z'],
                                            (string) $value
                                        );

                                        return "'{$value}'";
                                    }, (array) $row);
                                    $values[] = '('.implode(',', $rowData).')';
                                }

                                $sql .= implode(",\n", $values).";\n\n";
                            }
                        }
                    }

                } catch (\Exception $e) {
                    continue;
                }
            }

            $sql .= "\nSET FOREIGN_KEY_CHECKS=1;\n";

            // Write SQL file
            $bytesWritten = file_put_contents($sqlBackupPath, $sql);
            if ($bytesWritten === false || $bytesWritten < 100) {
                return false;
            }

            // Compress
            if ($this->compressBackupGzip($sqlBackupPath, $compressedBackupPath)) {
                unlink($sqlBackupPath);

                return true;
            }

            return false;

        } catch (\Exception $e) {
            return false;
        }
    }

    private function compressBackupGzip($sqlPath, $compressedPath)
    {
        try {
            if (! file_exists($sqlPath)) {
                return false;
            }

            $sourceFile = fopen($sqlPath, 'rb');
            if (! $sourceFile) {
                return false;
            }

            $gzipFile = gzopen($compressedPath, 'wb9');
            if (! $gzipFile) {
                fclose($sourceFile);

                return false;
            }

            $totalBytes = 0;
            while (! feof($sourceFile)) {
                $chunk = fread($sourceFile, 8192);
                if ($chunk === false) {
                    break;
                }
                $written = gzwrite($gzipFile, $chunk);
                $totalBytes += $written;
            }

            fclose($sourceFile);
            gzclose($gzipFile);

            $success = file_exists($compressedPath) && filesize($compressedPath) > 100;

            return $success;

        } catch (\Exception $e) {
            return false;
        }
    }

    public function extract($filename)
    {
        try {
            $compressedPath = storage_path('app/backups/'.$filename);

            if (! file_exists($compressedPath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'File backup tidak ditemukan.',
                ]);
            }

            $preview = '';

            if (str_ends_with($filename, '.gz')) {
                $gzFile = gzopen($compressedPath, 'rb');
                if ($gzFile) {
                    $lineCount = 0;
                    while (! gzeof($gzFile) && $lineCount < 50) {
                        $line = gzgets($gzFile);
                        if ($line === false) {
                            break;
                        }
                        $preview .= $line;
                        $lineCount++;
                    }
                    gzclose($gzFile);

                    return response()->json([
                        'success' => true,
                        'preview' => $preview,
                        'message' => 'File backup berhasil diekstrak untuk preview (50 baris pertama)',
                    ]);
                }
            }

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengekstrak file backup',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: '.$e->getMessage(),
            ]);
        }
    }

    public function download($filename)
    {
        try {
            $filepath = storage_path('app/backups/'.$filename);

            // Check if file exists
            if (! file_exists($filepath)) {
                return redirect()->route('backup.index')->with('error', 'File backup tidak ditemukan.');
            }

            // Check if file is readable
            if (! is_readable($filepath)) {
                return redirect()->route('backup.index')->with('error', 'File backup tidak dapat dibaca.');
            }

            return response()->download($filepath);

        } catch (\Exception $e) {
            return redirect()->route('backup.index')->with('error', 'Gagal mengunduh file backup: '.$e->getMessage());
        }
    }

    public function destroy($filename)
    {
        $filepath = storage_path('app/backups/'.$filename);

        // Direct delete, unlink returns false if file doesn't exist or can't be deleted
        if (@unlink($filepath)) {
            return redirect()->route('backup.index')->with('success', 'File backup berhasil dihapus.');
        }

        return redirect()->route('backup.index')->with('error', 'File backup tidak ditemukan atau gagal dihapus.');
    }

    private function formatBytes($size)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $power = $size > 0 ? floor(log($size, 1024)) : 0;

        return number_format($size / pow(1024, $power), 2, '.', ',').' '.$units[$power];
    }

    /**
     * Cleanup old backup files, keep only the latest N files
     *
     * @param  string  $backupDir  Directory containing backup files
     * @param  int  $maxFiles  Maximum number of backup files to keep (default: 10)
     * @return void
     */
    private function cleanupOldBackups($backupDir, $maxFiles = 10)
    {
        try {
            // Get all backup files (both .sql and .sql.gz)
            $compressedFiles = glob($backupDir.'/*.sql.gz');
            $sqlFiles = glob($backupDir.'/*.sql');
            $allFiles = array_merge($compressedFiles, $sqlFiles);

            // If total files is within limit, no cleanup needed
            if (count($allFiles) <= $maxFiles) {
                return;
            }

            // Sort files by modification time (oldest first)
            usort($allFiles, function ($a, $b) {
                return filemtime($a) - filemtime($b);
            });

            // Calculate how many files to delete
            $filesToDelete = count($allFiles) - $maxFiles;

            // Delete oldest files directly (no need to check file_exists, unlink handles it)
            for ($i = 0; $i < $filesToDelete; $i++) {
                @unlink($allFiles[$i]);
            }

        } catch (\Exception $e) {
            // Silent fail
        }
    }
}
