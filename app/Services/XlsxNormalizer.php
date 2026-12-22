<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Throwable;
use ZipArchive;

/**
 * Rewrites absolute relationship targets (e.g. "/xl/worksheets/sheet1.xml") in an
 * .xlsx package into relative ones. PhpSpreadsheet calls file_exists() on those
 * absolute paths, which fails on servers with open_basedir enabled.
 */
class XlsxNormalizer
{
    // Skip suspiciously large .rels parts (zip bomb guard).
    private const MAX_RELS_BYTES = 5 * 1024 * 1024;

    /**
     * Normalize the file in place. Best effort: never throws, returns true if modified.
     */
    public static function normalize(UploadedFile|string $file): bool
    {
        $path = $file instanceof UploadedFile ? $file->getRealPath() : $file;

        if (! $path || ! is_file($path) || ! is_writable($path) || ! class_exists(ZipArchive::class)) {
            return false;
        }

        $zip = new ZipArchive;
        if ($zip->open($path) !== true) {
            return false; // not a zip package (xls/csv)
        }

        $changed = false;

        try {
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $stat = $zip->statIndex($i);
                $name = $stat['name'] ?? '';

                if (! str_ends_with(strtolower($name), '.rels') || ($stat['size'] ?? 0) > self::MAX_RELS_BYTES) {
                    continue;
                }

                $xml = $zip->getFromIndex($i);
                if ($xml === false || ! str_contains($xml, 'Target="/')) {
                    continue;
                }

                $fixed = self::fixRelationships($xml, self::sourceDir($name));
                if ($fixed !== $xml) {
                    $zip->addFromString($name, $fixed);
                    $changed = true;
                }
            }
        } catch (Throwable $e) {
            Log::warning('XlsxNormalizer failed', ['error' => $e->getMessage()]);
            $changed = false;
        }

        if (! $zip->close()) {
            Log::warning('XlsxNormalizer could not save file', ['status' => $zip->getStatusString()]);

            return false;
        }

        return $changed;
    }

    private static function fixRelationships(string $xml, string $baseDir): string
    {
        return preg_replace_callback('/<Relationship\b[^>]*>/i', function (array $m) use ($baseDir) {
            $tag = $m[0];

            if (stripos($tag, 'TargetMode="External"') !== false) {
                return $tag;
            }

            return preg_replace_callback(
                '/\bTarget="\/([^"]*)"/',
                fn (array $t) => 'Target="'.self::relativePath($baseDir, $t[1]).'"',
                $tag
            );
        }, $xml) ?? $xml;
    }

    // "xl/_rels/workbook.xml.rels" -> "xl", "_rels/.rels" -> ""
    private static function sourceDir(string $relsName): string
    {
        $dir = dirname(dirname($relsName));

        return $dir === '.' ? '' : $dir;
    }

    private static function relativePath(string $fromDir, string $target): string
    {
        $from = $fromDir === '' ? [] : explode('/', $fromDir);
        $to = explode('/', $target);

        while ($from && $to && $from[0] === $to[0]) {
            array_shift($from);
            array_shift($to);
        }

        return str_repeat('../', count($from)).implode('/', $to);
    }
}
