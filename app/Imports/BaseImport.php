<?php

namespace App\Imports;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

/**
 * Base Import Class
 *
 * Provides common functionality for all import classes:
 * - Flexible column name matching (underscore, dash, space variations)
 * - Comprehensive error collection with row numbers
 * - Date parsing from multiple formats including Excel serial
 * - File handling and indexing
 * - Validation helpers
 *
 * Usage: Extend this class and implement processRow() method
 */
abstract class BaseImport implements SkipsEmptyRows, ToCollection, WithHeadingRow
{
    /** @var array Error messages with row numbers */
    protected array $errors = [];

    /** @var int Successfully imported rows count */
    public int $importedCount = 0;

    /** @var int Current processing row number (starts at 2 after header) */
    protected int $currentRow = 1;

    /** @var int Current user ID for ownership */
    protected int $currentUserId;

    /** @var array Additional directories to search for files */
    protected array $extraFileDirs = [];

    /** @var array Normalized filename => full path mapping */
    protected array $fileIndex = [];

    /** @var bool Flag to build file index only once */
    protected bool $fileIndexBuilt = false;

    /**
     * Constructor
     *
     * @param  int  $currentUserId  User ID for data ownership
     * @param  array  $extraFileDirs  Additional directories to search for import files
     */
    public function __construct(int $currentUserId, array $extraFileDirs = [])
    {
        $this->currentUserId = $currentUserId;
        $this->extraFileDirs = array_values(array_filter(array_map(function ($path) {
            $normalized = rtrim((string) $path, '\/ ');

            return is_dir($normalized) ? $normalized : null;
        }, $extraFileDirs)));
    }

    /**
     * Main collection processing
     * Iterates through rows and calls processRow() for each
     */
    public function collection(Collection $rows)
    {
        // Build file index if needed
        if (! empty($this->getFileDirectories())) {
            $this->buildFileIndex();
        }

        foreach ($rows as $row) {
            $this->currentRow++;

            // Skip empty rows (already handled by SkipsEmptyRows, but double-check)
            if ($row->filter(fn ($v) => ! is_null($v) && $v !== '')->isEmpty()) {
                continue;
            }

            try {
                $this->processRow($row);
                $this->importedCount++;
            } catch (\Throwable $e) {
                $this->addError($e->getMessage());
            }
        }

        // Throw exception with all collected errors if any
        if (! empty($this->errors)) {
            throw new \Exception($this->formatErrors());
        }
    }

    /**
     * Process individual row - must be implemented by child classes
     *
     * @param  Collection  $row  Single row data
     *
     * @throws \Exception on validation or processing errors
     */
    abstract protected function processRow(Collection $row): void;

    /**
     * Define which directories to search for file imports
     * Override in child class if file handling is needed
     *
     * @return array List of directory paths
     */
    protected function getFileDirectories(): array
    {
        return [];
    }

    /**
     * Get column value with flexible name matching
     * Tries multiple variations: underscores, dashes, spaces, case-insensitive
     *
     * @param  Collection  $row  Row data
     * @param  array  $keys  Possible column names to try
     * @return mixed Column value or null if not found
     */
    protected function col(Collection $row, array $keys): mixed
    {
        foreach ($keys as $key) {
            if (isset($row[$key])) {
                return $row[$key];
            }
        }

        return null;
    }

    /**
     * Get trimmed string value from column
     *
     * @param  Collection  $row  Row data
     * @param  array  $keys  Possible column names
     * @return string Trimmed string value
     */
    protected function colString(Collection $row, array $keys): string
    {
        return trim((string) $this->col($row, $keys));
    }

    /**
     * Parse date from various formats including Excel serial numbers
     *
     * @param  mixed  $value  Date value (string, numeric, DateTime)
     * @return string|null Formatted date (Y-m-d) or null
     */
    protected function parseDate(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            // Handle Excel serial number
            if (is_numeric($value)) {
                try {
                    $date = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value);
                    if ($date) {
                        return $date->format('Y-m-d');
                    }
                } catch (\Throwable $e) {
                    // Try as Unix timestamp
                    try {
                        return Carbon::createFromTimestamp((int) $value)->format('Y-m-d');
                    } catch (\Throwable $e) {
                        // Continue to string parsing
                    }
                }
            }

            // Handle string dates
            $strValue = trim((string) $value);
            if ($strValue === '') {
                return null;
            }

            // Try common date formats
            $formats = ['Y-m-d', 'd/m/Y', 'd-m-Y', 'Y/m/d', 'm/d/Y', 'd M Y', 'd M y', 'Y-m-d H:i:s', 'd-m-Y H:i:s'];
            foreach ($formats as $format) {
                try {
                    $parsed = Carbon::createFromFormat($format, $strValue);
                    if ($parsed) {
                        return $parsed->format('Y-m-d');
                    }
                } catch (\Throwable $e) {
                    continue;
                }
            }

            // Last resort: let Carbon parse it
            return Carbon::parse($strValue)->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Validate required fields
     *
     * @param  array  $fields  Array of field_name => value pairs
     * @param  array  $labels  Array of field_name => display_label pairs
     *
     * @throws \Exception if validation fails
     */
    protected function validateRequired(array $fields, array $labels = []): void
    {
        $missing = [];
        foreach ($fields as $fieldName => $value) {
            if ($value === null || $value === '') {
                $label = $labels[$fieldName] ?? ucwords(str_replace('_', ' ', $fieldName));
                $missing[] = $label;
            }
        }

        if (! empty($missing)) {
            throw new \Exception('Tidak boleh kosong, kolom: '.implode(', ', $missing));
        }
    }

    /**
     * Parse comma-separated or semicolon-separated file list
     *
     * @param  string|null  $value  File list string
     * @return array Sanitized filenames
     */
    protected function parseFileList(?string $value): array
    {
        if ($value === null || trim($value) === '') {
            return [];
        }

        $files = array_filter(array_map(
            fn ($f) => $this->sanitizeFileName($f),
            preg_split('/[;,]+/', (string) $value)
        ));

        return array_values($files);
    }

    /**
     * Process and copy multiple files from list
     *
     * @param  array  $filenames  List of filenames to process
     * @param  string  $targetFolder  Target storage folder
     * @param  string|null  $preferredFolder  Preferred folder to search files
     * @return array ['found' => [...], 'notFound' => [...]]
     */
    protected function processFileList(array $filenames, string $targetFolder, ?string $preferredFolder = null): array
    {
        $result = ['found' => [], 'notFound' => []];

        foreach ($filenames as $originalFilename) {
            if ($originalFilename === '') {
                continue;
            }

            $filePath = $this->findFile($originalFilename, $preferredFolder);

            if (! $filePath) {
                $result['notFound'][] = $originalFilename;

                continue;
            }

            // Check if already in target
            if (! $this->isInTargetStorage($filePath, $targetFolder)) {
                try {
                    $storedPath = $this->copyToStorage($filePath, $targetFolder);
                    $result['found'][] = [
                        'original' => $originalFilename,
                        'path' => $storedPath,
                        'fullPath' => $filePath,
                        'size' => filesize($filePath),
                        'type' => mime_content_type($filePath) ?: 'application/octet-stream',
                    ];
                } catch (\Throwable $e) {
                    $this->addError("Gagal salin file '{$originalFilename}': ".$e->getMessage());
                    $result['notFound'][] = $originalFilename;
                }
            } else {
                // Already in target location
                $relativePath = str_replace([
                    storage_path('app/public/'),
                    public_path('storage/'),
                ], '', $filePath);

                $result['found'][] = [
                    'original' => $originalFilename,
                    'path' => $relativePath,
                    'fullPath' => $filePath,
                    'size' => filesize($filePath),
                    'type' => mime_content_type($filePath) ?: 'application/octet-stream',
                ];
            }
        }

        return $result;
    }

    /**
     * Parse comma-separated list into array
     *
     * @param  string|null  $value  Comma-separated string
     * @return array Trimmed non-empty values
     */
    protected function parseList(?string $value): array
    {
        if ($value === null || trim($value) === '') {
            return [];
        }

        return array_filter(array_map('trim', explode(',', $value)));
    }

    /**
     * Build file index for efficient file lookup
     * Recursively scans directories and normalizes filenames
     */
    protected function buildFileIndex(): void
    {
        if ($this->fileIndexBuilt) {
            return;
        }

        $directories = array_merge($this->extraFileDirs, $this->getFileDirectories());
        $seen = [];

        foreach ($directories as $dir) {
            if (! $dir || ! is_dir($dir)) {
                continue;
            }

            $realPath = realpath($dir);
            if (! $realPath || isset($seen[$realPath])) {
                continue;
            }

            $seen[$realPath] = true;

            try {
                $iterator = new \RecursiveIteratorIterator(
                    new \RecursiveDirectoryIterator($realPath, \FilesystemIterator::SKIP_DOTS)
                );

                foreach ($iterator as $file) {
                    if ($file->isDir()) {
                        continue;
                    }

                    $filename = basename($file->getFilename());
                    $normalized = $this->normalizeFileName($filename);

                    if ($normalized === '') {
                        continue;
                    }

                    // Store with folder prefix for better matching
                    $folderName = basename(dirname($file->getPathname()));
                    $keyWithFolder = $folderName.'/'.$normalized;

                    if (! isset($this->fileIndex[$keyWithFolder])) {
                        $this->fileIndex[$keyWithFolder] = $file->getPathname();
                    }

                    // Also store without prefix for backward compatibility
                    if (! isset($this->fileIndex[$normalized])) {
                        $this->fileIndex[$normalized] = $file->getPathname();
                    }
                }
            } catch (\Throwable $e) {
                // Log but don't fail on directory read errors
                \Log::warning("Failed to index directory: {$dir}", ['error' => $e->getMessage()]);
            }
        }

        $this->fileIndexBuilt = true;
    }

    /**
     * Normalize filename for case-insensitive, whitespace-tolerant matching
     *
     * @param  string  $filename  Original filename
     * @return string Normalized filename
     */
    protected function normalizeFileName(string $filename): string
    {
        $normalized = trim($filename);
        $normalized = preg_replace('/\s+/', ' ', $normalized); // Collapse multiple spaces

        return mb_strtolower($normalized);
    }

    /**
     * Sanitize filename from Excel cell (remove quotes, control chars)
     *
     * @param  string  $filename  Raw filename from Excel
     * @return string Cleaned filename
     */
    protected function sanitizeFileName(string $filename): string
    {
        $cleaned = trim($filename, " \t\n\r\0\x0B\"' ");
        $cleaned = preg_replace('/\s+/', ' ', $cleaned);

        return $cleaned;
    }

    /**
     * Find file by name with flexible matching
     *
     * @param  string  $filename  Original filename from Excel
     * @param  string|null  $preferredFolder  Preferred folder to search first
     * @return string|null Full path to file or null if not found
     */
    protected function findFile(string $filename, ?string $preferredFolder = null): ?string
    {
        $sanitized = $this->sanitizeFileName($filename);
        $normalized = $this->normalizeFileName($sanitized);

        // Try with preferred folder first
        if ($preferredFolder) {
            $key = $preferredFolder.'/'.$normalized;
            if (isset($this->fileIndex[$key])) {
                return $this->fileIndex[$key];
            }
        }

        // Try without folder prefix
        if (isset($this->fileIndex[$normalized])) {
            return $this->fileIndex[$normalized];
        }

        // Try alternative normalization (remove quotes and extra spaces)
        $alternative = $this->normalizeFileName(
            str_replace(['"', "'"], '', preg_replace('/\s+/', ' ', $sanitized))
        );

        if (isset($this->fileIndex[$alternative])) {
            return $this->fileIndex[$alternative];
        }

        return null;
    }

    /**
     * Copy file to public storage
     *
     * @param  string  $sourcePath  Full path to source file
     * @param  string  $targetFolder  Target folder in public storage (e.g., 'dokumen-penyelesaian-pengaduan')
     * @param  string|null  $filename  Target filename (null = use source filename)
     * @return string Relative path in storage
     *
     * @throws \Exception on copy failure
     */
    protected function copyToStorage(string $sourcePath, string $targetFolder, ?string $filename = null): string
    {
        if (! file_exists($sourcePath)) {
            throw new \Exception("Source file not found: {$sourcePath}");
        }

        $filename = $filename ?? basename($sourcePath);

        // Ensure target directory exists
        if (! Storage::disk('public')->exists($targetFolder)) {
            Storage::disk('public')->makeDirectory($targetFolder);
        }

        $targetPath = $targetFolder.'/'.$filename;

        // Copy file
        Storage::disk('public')->put($targetPath, file_get_contents($sourcePath));

        return $targetPath;
    }

    /**
     * Check if file is already in target storage location
     *
     * @param  string  $filePath  File path to check
     * @param  string  $targetFolder  Target folder name
     * @return bool True if file is already in target location
     */
    protected function isInTargetStorage(string $filePath, string $targetFolder): bool
    {
        $publicStoragePath = storage_path('app/public/'.$targetFolder);
        $publicPath = public_path('storage/'.$targetFolder);

        return str_starts_with($filePath, $publicStoragePath) ||
               str_starts_with($filePath, $publicPath);
    }

    /**
     * Add error message for current row
     *
     * @param  string  $message  Error message
     */
    protected function addError(string $message): void
    {
        $this->errors[] = "Baris {$this->currentRow}: {$message}";
    }

    /**
     * Format all errors for exception message
     *
     * @return string Formatted error message
     */
    protected function formatErrors(): string
    {
        $totalErrors = count($this->errors);
        $maxDisplay = 20;
        
        if ($totalErrors <= $maxDisplay) {
            return "Terjadi kesalahan import:\n".implode("\n", $this->errors);
        }
        
        $displayedErrors = array_slice($this->errors, 0, $maxDisplay);
        $remaining = $totalErrors - $maxDisplay;
        
        return "Terjadi kesalahan import (menampilkan {$maxDisplay} dari {$totalErrors} error):\n"
            . implode("\n", $displayedErrors)
            . "\n... dan {$remaining} error lainnya.";
    }

    /**
     * Get all error messages
     *
     * @return array Error messages
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Get imported count
     *
     * @return int Number of successfully imported rows
     */
    public function getImportedCount(): int
    {
        return $this->importedCount;
    }
}
