<?php

namespace App\Services;

use RuntimeException;
use XMLWriter;
use ZipArchive;

/** Menulis XLSX baris per baris ke disk agar pemakaian memori tetap kecil */
class XlsxStreamWriter
{
    private const MAX_CELL_LENGTH = 32767;

    private const FLUSH_EVERY = 200;

    // Indeks style di styles.xml
    private const STYLE_HEADER = 1;

    private const STYLE_DATA = 2;

    private const STYLE_CENTER = 3;

    private const STYLE_WRAP = 4;

    private const NS = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';

    private const NS_REL = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';

    /**
     * @param  array<string, array{width?: int, wrap?: bool, center?: bool}>  $columns  judul kolom => format
     * @param  iterable<array<int, mixed>>  $rows
     * @return string path file sementara, dihapus oleh pemanggil
     */
    public function write(array $columns, iterable $rows): string
    {
        $sheet = $this->tempFile();
        $output = $this->tempFile();

        try {
            $this->writeSheet($sheet, $columns, $rows);
            $this->package($output, $sheet);
        } catch (\Throwable $e) {
            @unlink($output);

            throw $e;
        } finally {
            @unlink($sheet);
        }

        return $output;
    }

    private function writeSheet(string $path, array $columns, iterable $rows): void
    {
        $xml = new XMLWriter;
        $xml->openUri($path);
        $xml->startDocument('1.0', 'UTF-8', 'yes');
        $xml->startElement('worksheet');
        $xml->writeAttribute('xmlns', self::NS);

        // Header tetap terlihat saat digulir
        $xml->writeRaw('<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>');

        $letters = $styles = [];
        $xml->startElement('cols');
        foreach (array_values($columns) as $i => $format) {
            $letters[] = $this->columnLetter($i + 1);
            $styles[] = match (true) {
                $format['center'] ?? false => self::STYLE_CENTER,
                $format['wrap'] ?? false => self::STYLE_WRAP,
                default => self::STYLE_DATA,
            };
            $xml->writeRaw(sprintf('<col min="%1$d" max="%1$d" width="%2$d" customWidth="1"/>', $i + 1, $format['width'] ?? 20));
        }
        $xml->endElement();

        $xml->startElement('sheetData');
        $this->writeRow($xml, 1, array_keys($columns), $letters, array_fill(0, count($columns), self::STYLE_HEADER), 30);

        $number = 1;
        foreach ($rows as $row) {
            $this->writeRow($xml, ++$number, array_values($row), $letters, $styles);

            if ($number % self::FLUSH_EVERY === 0) {
                $xml->flush();
            }
        }

        $xml->endElement();
        $xml->endElement();
        $xml->endDocument();
        $xml->flush();
    }

    private function writeRow(XMLWriter $xml, int $number, array $values, array $letters, array $styles, ?int $height = null): void
    {
        $xml->startElement('row');
        $xml->writeAttribute('r', (string) $number);
        if ($height) {
            $xml->writeAttribute('ht', (string) $height);
            $xml->writeAttribute('customHeight', '1');
        }

        foreach ($letters as $i => $letter) {
            $value = $values[$i] ?? null;

            $xml->startElement('c');
            $xml->writeAttribute('r', $letter.$number);
            $xml->writeAttribute('s', (string) $styles[$i]);

            if (is_int($value) || is_float($value)) {
                $xml->writeElement('v', (string) $value);
            } elseif ($value !== null && $value !== '') {
                // Teks biasa, jadi isian berawalan "=" tidak dijalankan sebagai rumus
                $xml->writeAttribute('t', 'inlineStr');
                $xml->startElement('is');
                $xml->startElement('t');
                $xml->writeAttribute('xml:space', 'preserve');
                $xml->text($this->cleanText((string) $value));
                $xml->endElement();
                $xml->endElement();
            }

            $xml->endElement();
        }

        $xml->endElement();
    }

    /** Buang karakter yang tidak sah di XML dan batasi sesuai batas sel Excel */
    private function cleanText(string $value): string
    {
        $value = mb_scrub($value, 'UTF-8');
        $value = preg_replace('/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u', '', $value);

        return mb_substr(str_replace("\r\n", "\n", $value), 0, self::MAX_CELL_LENGTH);
    }

    private function columnLetter(int $index): string
    {
        $letter = '';
        while ($index > 0) {
            $letter = chr(65 + ($index - 1) % 26).$letter;
            $index = intdiv($index - 1, 26);
        }

        return $letter;
    }

    private function package(string $output, string $sheet): void
    {
        $zip = new ZipArchive;
        if ($zip->open($output, ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('File export tidak dapat dibuat.');
        }

        $head = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $types = 'application/vnd.openxmlformats-officedocument.spreadsheetml';
        $relationships = 'http://schemas.openxmlformats.org/package/2006/relationships';

        $zip->addFromString('[Content_Types].xml', $head.'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            ."<Override PartName=\"/xl/workbook.xml\" ContentType=\"{$types}.sheet.main+xml\"/>"
            ."<Override PartName=\"/xl/worksheets/sheet1.xml\" ContentType=\"{$types}.worksheet+xml\"/>"
            ."<Override PartName=\"/xl/styles.xml\" ContentType=\"{$types}.styles+xml\"/></Types>");
        $zip->addFromString('_rels/.rels', $head."<Relationships xmlns=\"{$relationships}\">"
            .'<Relationship Id="rId1" Type="'.self::NS_REL.'/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', $head.'<workbook xmlns="'.self::NS.'" xmlns:r="'.self::NS_REL.'">'
            .'<sheets><sheet name="Worksheet" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', $head."<Relationships xmlns=\"{$relationships}\">"
            .'<Relationship Id="rId1" Type="'.self::NS_REL.'/worksheet" Target="worksheets/sheet1.xml"/>'
            .'<Relationship Id="rId2" Type="'.self::NS_REL.'/styles" Target="styles.xml"/></Relationships>');
        $zip->addFromString('xl/styles.xml', $head.$this->styles());
        $zip->addFile($sheet, 'xl/worksheets/sheet1.xml');

        if (! $zip->close()) {
            throw new RuntimeException('File export gagal disimpan.');
        }
    }

    private function styles(): string
    {
        $border = fn (string $color) => '<border>'.implode('', array_map(
            fn ($side) => "<{$side} style=\"thin\"><color rgb=\"FF{$color}\"/></{$side}>",
            ['left', 'right', 'top', 'bottom']
        )).'<diagonal/></border>';

        $format = fn (int $font, int $fill, int $border, string $alignment) => "<xf numFmtId=\"0\" fontId=\"{$font}\" fillId=\"{$fill}\" borderId=\"{$border}\" xfId=\"0\" applyFont=\"1\" applyFill=\"1\" applyBorder=\"1\" applyAlignment=\"1\"><alignment vertical=\"center\"{$alignment}/></xf>";

        return '<styleSheet xmlns="'.self::NS.'">'
            .'<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font>'
            .'<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font></fonts>'
            .'<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FF4472C4"/></patternFill></fill></fills>'
            .'<borders count="3"><border><left/><right/><top/><bottom/><diagonal/></border>'.$border('000000').$border('CCCCCC').'</borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="5"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            .$format(1, 2, 1, ' horizontal="center" wrapText="1"')
            .$format(0, 0, 2, '')
            .$format(0, 0, 2, ' horizontal="center"')
            .$format(0, 0, 2, ' wrapText="1"')
            .'</cellXfs>'
            .'<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>';
    }

    private function tempFile(): string
    {
        $path = tempnam(sys_get_temp_dir(), 'xlsx');
        if ($path === false) {
            throw new RuntimeException('File sementara tidak dapat dibuat.');
        }

        return $path;
    }
}
