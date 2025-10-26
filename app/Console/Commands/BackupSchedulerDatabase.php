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

        // Optimasi memory dan execution time
        ini_set('memory_limit', '1G');
        set_time_limit(600); // 10 menit
        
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

            // Coba mysqldump terlebih dahulu
            $mysqldumpPath = $this->findMysqldump();
            $backupCreated = false;

            if ($mysqldumpPath) {
                $this->info('📦 Menggunakan mysqldump untuk backup...');
                $backupCreated = $this->createBackupWithMysqldump($mysqldumpPath, $sqlBackupPath, $compressedBackupPath);

                // Validasi hasil backup
                if ($backupCreated && ! $this->validateBackup($compressedBackupPath)) {
                    $this->warn('⚠️  Backup mysqldump tidak valid, mencoba method alternatif...');
                    if (file_exists($compressedBackupPath)) {
                        unlink($compressedBackupPath);
                    }
                    $backupCreated = false;
                }
            }

            // Fallback ke method alternatif
            if (! $backupCreated) {
                $this->warn('⚠️  Menggunakan backup alternatif...');
                $backupCreated = $this->createBackupAlternative($sqlBackupPath, $compressedBackupPath);
            }

            if ($backupCreated && $this->validateBackup($compressedBackupPath)) {
                $fileSize = $this->formatBytes(filesize($compressedBackupPath));
                $this->info("✅ Backup berhasil dibuat: {$compressedFilename}");
                $this->info("📊 Ukuran file: {$fileSize}");

                $maxFiles = (int) $this->option('max-files');
                $this->cleanupOldBackups($backupDir, $maxFiles);

                return Command::SUCCESS;
            } else {
                $this->error('❌ Gagal membuat backup database atau backup kosong');
                Log::error('Database backup failed or empty');

                return Command::FAILURE;
            }

        } catch (\Exception $e) {
            $this->error('❌ Error: '.$e->getMessage());
            Log::error('Database backup error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return Command::FAILURE;
        }
    }

    private function validateBackup($filePath)
    {
        if (! file_exists($filePath)) {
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
            if (! $handle) {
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
            $this->error('Error validasi backup: '.$e->getMessage());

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
                $this->info('🧹 Cleaning backup file...');
                $this->cleanBackupFile($sqlBackupPath);
                
                if ($this->compressBackupGzip($sqlBackupPath, $compressedBackupPath)) {
                    unlink($sqlBackupPath);
                    return true;
                }
            } else {
                $this->error('Mysqldump output: '.implode("\n", $output));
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
                $this->info('🧹 Cleaning backup file...');
                $this->cleanBackupFile($sqlBackupPath);
                
                if ($this->compressBackupGzip($sqlBackupPath, $compressedBackupPath)) {
                    unlink($sqlBackupPath);
                    return true;
                }
            } else {
                $this->error('Mysqldump failed with return code: '.$returnVar);
                if (! empty($output)) {
                    $this->error('Output: '.implode("\n", $output));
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
        if ($returnVar === 0 && ! empty($output[0])) {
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

            // Open file for streaming write (memory efficient)
            $sqlFile = fopen($sqlBackupPath, 'w');
            if (!$sqlFile) {
                $this->error('Tidak bisa membuat file SQL');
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

                    fwrite($sqlFile, "\n--\n-- Table structure for table `{$tableName}`\n--\n\n");
                    fwrite($sqlFile, "DROP TABLE IF EXISTS `{$tableName}`;\n");
                    fwrite($sqlFile, $createTable[0]->{'Create Table'}.";\n\n");

                    // Get table data dengan streaming
                    $rowCount = DB::table($tableName)->count();

                    if ($rowCount > 0) {
                        fwrite($sqlFile, "--\n-- Dumping data for table `{$tableName}`\n--\n\n");

                        // Optimasi: chunk size lebih besar, batch insert lebih kecil
                        $chunkSize = 1000;
                        $batchSize = 100;
                        
                        DB::table($tableName)->orderBy(DB::raw('1'))->chunk($chunkSize, function ($rows) use ($sqlFile, $tableName, $batchSize) {
                            $batch = [];
                            $batchCount = 0;
                            
                            foreach ($rows as $row) {
                                $rowData = array_map(function ($value) {
                                    if ($value === null) {
                                        return 'NULL';
                                    }
                                    // Optimasi: gunakan addslashes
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

                        $this->info("   └─ {$rowCount} rows backed up");
                    } else {
                        $this->info('   └─ Table is empty');
                    }

                } catch (\Exception $e) {
                    $this->error("Error backing up table {$tableName}: ".$e->getMessage());
                    Log::error("Error backing up table {$tableName}", ['error' => $e->getMessage()]);
                    continue;
                }
            }

            fwrite($sqlFile, "\nSET FOREIGN_KEY_CHECKS=1;\n");
            fclose($sqlFile);

            // Validate file
            if (!file_exists($sqlBackupPath) || filesize($sqlBackupPath) < 100) {
                $this->error('File SQL tidak valid');
                return false;
            }

            $fileSize = filesize($sqlBackupPath);
            $this->info('✅ File SQL dibuat: '.$this->formatBytes($fileSize));

            // Compress
            $this->info('🗜️  Mengkompress backup...');
            if ($this->compressBackupGzip($sqlBackupPath, $compressedBackupPath)) {
                unlink($sqlBackupPath);
                return true;
            }

            return false;

        } catch (\Exception $e) {
            $this->error('Backup alternative failed: '.$e->getMessage());
            Log::error('Backup alternative failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return false;
        }
    }

    private function compressBackupGzip($sqlPath, $compressedPath)
    {
        try {
            if (! file_exists($sqlPath)) {
                $this->error('File SQL tidak ditemukan untuk kompresi');
                return false;
            }

            $sourceFile = fopen($sqlPath, 'rb');
            if (! $sourceFile) {
                $this->error('Tidak bisa membuka file SQL');
                return false;
            }

            $gzipFile = gzopen($compressedPath, 'wb9');
            if (! $gzipFile) {
                fclose($sourceFile);
                $this->error('Tidak bisa membuat file gzip');
                return false;
            }

            // Optimasi: buffer lebih besar (64KB)
            $bufferSize = 65536;
            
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

            if ($success) {
                $this->info('✅ Kompresi berhasil');
            } else {
                $this->error('Kompresi gagal atau file terlalu kecil');
            }

            return $success;

        } catch (\Exception $e) {
            $this->error('Gzip compression failed: '.$e->getMessage());
            Log::error('Gzip compression failed', ['error' => $e->getMessage()]);
            return false;
        }
    }

    private function cleanupOldBackups($backupDir, $maxFiles = 10)
    {
        $this->info("🧹 Membersihkan backup lama (maksimal {$maxFiles} file)...");

        $compressedFiles = glob($backupDir.'/*.sql.gz');
        $sqlFiles = glob($backupDir.'/*.sql');
        $allFiles = array_merge($compressedFiles, $sqlFiles);

        if (count($allFiles) <= $maxFiles) {
            $this->info('✅ Total file backup: '.count($allFiles).' (dalam batas maksimal)');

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
            }
        }

        $remainingFiles = count($allFiles) - $deletedCount;
        $this->info("✅ Cleanup selesai. {$deletedCount} file dihapus, {$remainingFiles} file tersisa.");
    }

    private function formatBytes($size)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $power = $size > 0 ? floor(log($size, 1024)) : 0;

        return number_format($size / pow(1024, $power), 2, '.', ',').' '.$units[$power];
    }

    /**
     * Clean backup file from any warning messages or non-SQL content
     * Optimized for performance with streaming
     */
    private function cleanBackupFile($filePath)
    {
        if (!file_exists($filePath)) {
            $this->warn('Backup file not found for cleaning: ' . $filePath);
            return false;
        }

        $originalSize = filesize($filePath);
        $this->info('   Original backup size: ' . $this->formatBytes($originalSize));

        $tempFile = $filePath . '.tmp';
        $sourceFile = fopen($filePath, 'r');
        $targetFile = fopen($tempFile, 'w');
        
        if (!$sourceFile || !$targetFile) {
            return false;
        }

        $inCreateTable = false;
        $previousLineEmpty = false;
        $skippedLines = 0;
        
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
                $skippedLines++;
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
                $skippedLines++;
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
            $finalSize = filesize($tempFile);
            unlink($filePath);
            rename($tempFile, $filePath);
            
            $this->info('   Cleaned: removed ' . $this->formatBytes($originalSize - $finalSize) . ', skipped ' . $skippedLines . ' lines');
            $this->info('   Final backup size: ' . $this->formatBytes($finalSize));
            
            return true;
        }
        
        // Cleanup temp file if something went wrong
        if (file_exists($tempFile)) {
            unlink($tempFile);
        }
        
        return false;
    }
}
