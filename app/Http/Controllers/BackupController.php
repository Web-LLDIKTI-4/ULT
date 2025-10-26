<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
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
        // Optimasi memory dan execution time
        ini_set('memory_limit', '1G'); // Increase untuk database besar
        set_time_limit(600); // 10 menit untuk database sangat besar
        
        // Disable query log untuk performa
        DB::connection()->disableQueryLog();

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
            logger()->error('Backup creation error: ' . $e->getMessage());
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
            // Windows - Use environment variable for password (no warning)
            // Set MYSQL_PWD environment variable
            $sqlCommand = sprintf(
                'SET MYSQL_PWD=%s && "%s" --user=%s --host=%s --port=%s --single-transaction --routines --triggers --set-gtid-purged=OFF --add-drop-table --lock-tables=false --no-tablespaces --default-character-set=utf8mb4 --skip-comments %s > "%s" 2>nul',
                escapeshellarg($password),
                $mysqldumpPath,
                escapeshellarg($username),
                escapeshellarg($host),
                escapeshellarg($port),
                escapeshellarg($database),
                $sqlBackupPath
            );

            exec($sqlCommand, $output, $returnVar);

            if ($returnVar === 0 && file_exists($sqlBackupPath) && filesize($sqlBackupPath) > 100) {
                // Clean up any warning messages that might have leaked into the file
                logger()->info('Cleaning backup file: ' . $sqlBackupPath);
                $this->cleanBackupFile($sqlBackupPath);
                
                if ($this->compressBackupGzip($sqlBackupPath, $compressedBackupPath)) {
                    unlink($sqlBackupPath);
                    return true;
                }
            }
        } else {
            // Linux/Unix (AAPanel) - Use environment variable
            $sqlCommand = sprintf(
                'MYSQL_PWD=%s %s --user=%s --host=%s --port=%s --single-transaction --routines --triggers --set-gtid-purged=OFF --add-drop-table --lock-tables=false --no-tablespaces --default-character-set=utf8mb4 --skip-comments %s > %s 2>/dev/null',
                escapeshellarg($password),
                $mysqldumpPath,
                escapeshellarg($username),
                escapeshellarg($host),
                $port,
                escapeshellarg($database),
                escapeshellarg($sqlBackupPath)
            );

            exec($sqlCommand, $output, $returnVar);

            if ($returnVar === 0 && file_exists($sqlBackupPath) && filesize($sqlBackupPath) > 100) {
                // Clean up any warning messages
                logger()->info('Cleaning backup file: ' . $sqlBackupPath);
                $this->cleanBackupFile($sqlBackupPath);
                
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

    /**
     * Clean backup file from any warning messages or non-SQL content
     * Optimized for performance with streaming
     */
    private function cleanBackupFile($filePath)
    {
        if (!file_exists($filePath)) {
            return false;
        }

        $tempFile = $filePath . '.tmp';
        $sourceFile = fopen($filePath, 'r');
        $targetFile = fopen($tempFile, 'w');
        
        if (!$sourceFile || !$targetFile) {
            return false;
        }

        $inCreateTable = false;
        $previousLineEmpty = false;
        
        // Streaming line by line untuk memory efficiency
        while (($line = fgets($sourceFile)) !== false) {
            $trimmed = trim($line);
            
            // Skip warning lines (fastest checks first)
            if (
                strpos($line, 'mysqldump:') !== false ||
                strpos($line, '[Warning]') !== false ||
                strpos($line, 'Warning:') !== false ||
                strpos($line, 'Using a password') !== false ||
                strpos($line, 'command line interface can be insecure') !== false
            ) {
                continue;
            }
            
            // Track CREATE TABLE state
            if (stripos($trimmed, 'CREATE TABLE') === 0) {
                $inCreateTable = true;
            }
            
            // Skip orphaned character_set_client in CREATE TABLE
            if ($inCreateTable && 
                strpos($line, '/*!40101 SET character_set_client') !== false && 
                strpos($trimmed, 'CREATE TABLE') === false &&
                !preg_match('/\);\s*$/', $trimmed)) {
                continue;
            }
            
            // Detect end of CREATE TABLE
            if ($inCreateTable && preg_match('/\).*;/', $trimmed)) {
                $inCreateTable = false;
            }
            
            // Handle empty lines (prevent multiple consecutive)
            if (empty($trimmed)) {
                if ($previousLineEmpty) {
                    continue; // Skip duplicate empty line
                }
                $previousLineEmpty = true;
            } else {
                $previousLineEmpty = false;
            }
            
            // Write valid line
            fwrite($targetFile, $line);
        }
        
        fclose($sourceFile);
        fclose($targetFile);
        
        // Replace original with cleaned file
        if (file_exists($tempFile) && filesize($tempFile) > 100) {
            unlink($filePath);
            rename($tempFile, $filePath);
            return true;
        }
        
        // Cleanup temp file if something went wrong
        if (file_exists($tempFile)) {
            unlink($tempFile);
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

            // Open file for streaming write (memory efficient)
            $sqlFile = fopen($sqlBackupPath, 'w');
            if (!$sqlFile) {
                return false;
            }

            // Write header
            fwrite($sqlFile, "-- MySQL dump created by Laravel Backup System\n");
            fwrite($sqlFile, '-- Generated: '.Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s')."\n");
            fwrite($sqlFile, "-- Database: {$databaseName}\n");
            fwrite($sqlFile, "-- --------------------------------------------------\n\n");
            fwrite($sqlFile, "SET FOREIGN_KEY_CHECKS=0;\n");
            fwrite($sqlFile, "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n");
            fwrite($sqlFile, "SET time_zone = \"+00:00\";\n\n");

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

                    fwrite($sqlFile, "\n--\n-- Table: `{$tableName}`\n--\n\n");
                    fwrite($sqlFile, "DROP TABLE IF EXISTS `{$tableName}`;\n");
                    fwrite($sqlFile, $createTable[0]->{'Create Table'}.";\n\n");

                    // Get table data dengan chunking - stream langsung ke file
                    $rowCount = DB::table($tableName)->count();

                    if ($rowCount > 0) {
                        fwrite($sqlFile, "--\n-- Data for table `{$tableName}`\n--\n\n");

                        // Optimasi: chunk size lebih besar untuk efisiensi, tapi batch insert lebih kecil
                        $chunkSize = 1000; // Read 1000 rows at a time
                        $batchSize = 100;  // Insert 100 rows per statement
                        
                        DB::table($tableName)->orderBy(DB::raw('1'))->chunk($chunkSize, function ($rows) use ($sqlFile, $tableName, $batchSize) {
                            $batch = [];
                            $batchCount = 0;
                            
                            foreach ($rows as $row) {
                                $rowData = array_map(function ($value) {
                                    if ($value === null) {
                                        return 'NULL';
                                    }
                                    // Optimasi: gunakan addslashes yang lebih cepat untuk kebanyakan kasus
                                    $value = addslashes((string) $value);
                                    return "'{$value}'";
                                }, (array) $row);
                                
                                $batch[] = '('.implode(',', $rowData).')';
                                $batchCount++;
                                
                                // Write batch when reaching batch size
                                if ($batchCount >= $batchSize) {
                                    fwrite($sqlFile, "INSERT INTO `{$tableName}` VALUES\n");
                                    fwrite($sqlFile, implode(",\n", $batch).";\n\n");
                                    $batch = [];
                                    $batchCount = 0;
                                }
                            }
                            
                            // Write remaining batch
                            if (!empty($batch)) {
                                fwrite($sqlFile, "INSERT INTO `{$tableName}` VALUES\n");
                                fwrite($sqlFile, implode(",\n", $batch).";\n\n");
                            }
                        });
                    }

                } catch (\Exception $e) {
                    logger()->warning("Skipping table {$tableName}: " . $e->getMessage());
                    continue;
                }
            }

            fwrite($sqlFile, "\nSET FOREIGN_KEY_CHECKS=1;\n");
            fclose($sqlFile);

            // Validate file was created
            if (!file_exists($sqlBackupPath) || filesize($sqlBackupPath) < 100) {
                return false;
            }

            // Compress with optimized method
            if ($this->compressBackupGzip($sqlBackupPath, $compressedBackupPath)) {
                unlink($sqlBackupPath);
                return true;
            }

            return false;

        } catch (\Exception $e) {
            logger()->error('Backup alternative error: ' . $e->getMessage());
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

            // Optimasi: buffer lebih besar untuk file besar (64KB chunks)
            $bufferSize = 65536; // 64KB - optimal untuk kebanyakan sistem
            
            while (! feof($sourceFile)) {
                $chunk = fread($sourceFile, $bufferSize);
                if ($chunk === false) {
                    break;
                }
                gzwrite($gzipFile, $chunk);
            }

            fclose($sourceFile);
            gzclose($gzipFile);

            $success = file_exists($compressedPath) && filesize($compressedPath) > 100;

            return $success;

        } catch (\Exception $e) {
            logger()->error('Compression error: ' . $e->getMessage());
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
        // Session is closed by StatelessDownload middleware
        // Auth is checked by middleware, so user is guaranteed to be authenticated
        
        // Optimize PHP settings for file downloads
        ini_set('output_buffering', '4096');
        ini_set('implicit_flush', 'Off');
        ini_set('max_execution_time', '300');
        
        try {
            $filename = urldecode($filename);
            $filepath = storage_path('app/backups/'.$filename);
            
            if (!file_exists($filepath)) {
                abort(404, 'File tidak ditemukan');
            }
            
            $filesize = filesize($filepath);
            
            // Use standard download for all files - simple and fast
            return response()->download($filepath, $filename, [
                'Content-Type' => 'application/octet-stream',
                'Content-Length' => $filesize,
                'Cache-Control' => 'no-cache, must-revalidate',
                'Pragma' => 'public',
            ]);
            
        } catch (\Exception $e) {
            logger()->error('Download error: ' . $e->getMessage());
            abort(500, 'Download error: ' . $e->getMessage());
        }
    }

    public function destroy(Request $request, $filename)
    {
        try {
            // Decode filename jika ter-encode
            $filename = urldecode($filename);

            $filepath = storage_path('app/backups/'.$filename);

            // Simple logging
            logger()->info('Delete attempt: '.$filename);

            // Validate file exists
            if (! file_exists($filepath)) {
                logger()->warning('File not found');
                
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'File backup tidak ditemukan.'
                    ], 404);
                }
                
                return back()->with('error', 'File backup tidak ditemukan.');
            }

            // Validate file is writable
            if (! is_writable($filepath)) {
                logger()->error('File not writable');
                
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'File backup tidak dapat dihapus (permission denied).'
                    ], 403);
                }
                
                return back()->with('error', 'File backup tidak dapat dihapus (permission denied).');
            }

            // Attempt to delete the file
            $deleted = unlink($filepath);

            if ($deleted) {
                logger()->info('Delete success: '.$filename);
                
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'File backup berhasil dihapus.'
                    ]);
                }
                
                return back()->with('success', 'File backup berhasil dihapus.');
            }

            logger()->error('Delete failed');
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus file backup.'
                ], 500);
            }
            
            return back()->with('error', 'Gagal menghapus file backup.');

        } catch (\Exception $e) {
            logger()->error('Delete exception: '.$e->getMessage());
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus file backup: '.$e->getMessage()
                ], 500);
            }
            
            return back()->with('error', 'Gagal menghapus file backup: '.$e->getMessage());
        }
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

            // Delete oldest files
            for ($i = 0; $i < $filesToDelete; $i++) {
                if (file_exists($allFiles[$i]) && is_writable($allFiles[$i])) {
                    unlink($allFiles[$i]);
                }
            }

        } catch (\Exception $e) {
            // Silent fail - cleanup is not critical
        }
    }
}
