<?php

namespace App\Support;

use RuntimeException;
use ZipArchive;

/** Minimal .xlsx writer: numbers stay numbers whatever the decimal separator of the reader's Excel. */
class SimpleXlsx
{
    private const MAIN = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';

    private const REL = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';

    private const PKG = 'http://schemas.openxmlformats.org/package/2006';

    private const MIME = 'application/vnd.openxmlformats-officedocument.spreadsheetml';

    /**
     * Row 1 of every sheet is styled as its header.
     *
     * @param  array<string, array{rows: array<int, array<int, mixed>>, widths?: array<int, int>, freeze?: string}>  $sheets
     */
    public static function make(array $sheets): string
    {
        $path = tempnam(sys_get_temp_dir(), 'xlsx');
        $zip = new ZipArchive;
        if ($path === false || $zip->open($path, ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Tidak bisa membuat file Excel.');
        }

        $head = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $types = $list = $rels = '';

        $n = 0;
        foreach ($sheets as $name => $sheet) {
            $n++;
            $types .= '<Override PartName="/xl/worksheets/sheet'.$n.'.xml" ContentType="'.self::MIME.'.worksheet+xml"/>';
            $list .= '<sheet name="'.self::escape($name).'" sheetId="'.$n.'" r:id="rId'.$n.'"/>';
            $rels .= '<Relationship Id="rId'.$n.'" Type="'.self::REL.'/worksheet" Target="worksheets/sheet'.$n.'.xml"/>';
            $zip->addFromString('xl/worksheets/sheet'.$n.'.xml', $head.'<worksheet xmlns="'.self::MAIN.'">'.self::sheet($sheet).'</worksheet>');
        }
        $rels .= '<Relationship Id="rId'.($n + 1).'" Type="'.self::REL.'/styles" Target="styles.xml"/>';

        $zip->addFromString('[Content_Types].xml', $head.'<Types xmlns="'.self::PKG.'/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="'.self::MIME.'.sheet.main+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="'.self::MIME.'.styles+xml"/>'
            .$types.'</Types>');
        $zip->addFromString('_rels/.rels', $head.'<Relationships xmlns="'.self::PKG.'/relationships">'
            .'<Relationship Id="rId1" Type="'.self::REL.'/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', $head.'<workbook xmlns="'.self::MAIN.'" xmlns:r="'.self::REL.'"><sheets>'.$list.'</sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', $head.'<Relationships xmlns="'.self::PKG.'/relationships">'.$rels.'</Relationships>');

        // Cell styles: 0 plain, 1 bold header, 2 number with two decimals.
        $zip->addFromString('xl/styles.xml', $head.'<styleSheet xmlns="'.self::MAIN.'">'
            .'<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font></fonts>'
            .'<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FFE5E7EB"/></patternFill></fill></fills>'
            .'<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="3"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            .'<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            .'<xf numFmtId="2" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/></cellXfs>'
            .'<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>');
        $zip->close();

        $content = (string) file_get_contents($path);
        @unlink($path);

        return $content;
    }

    private static function sheet(array $sheet): string
    {
        $xml = '';
        if (! empty($sheet['freeze'])) {
            preg_match('/^([A-Z])(\d+)$/', $sheet['freeze'], $m);
            $xml .= '<sheetViews><sheetView workbookViewId="0"><pane xSplit="'.(ord($m[1]) - 65).'" ySplit="'.((int) $m[2] - 1)
                .'" topLeftCell="'.$sheet['freeze'].'" activePane="bottomRight" state="frozen"/></sheetView></sheetViews>';
        }
        if (! empty($sheet['widths'])) {
            $xml .= '<cols>';
            foreach ($sheet['widths'] as $i => $width) {
                $xml .= '<col min="'.($i + 1).'" max="'.($i + 1).'" width="'.$width.'" customWidth="1"/>';
            }
            $xml .= '</cols>';
        }

        $xml .= '<sheetData>';
        foreach (array_values($sheet['rows']) as $r => $cells) {
            $xml .= '<row r="'.($r + 1).'">';
            foreach (array_values($cells) as $c => $value) {
                if ($value === null || $value === '') {
                    continue;
                }
                $ref = self::column($c).($r + 1);
                if (is_int($value) || is_float($value)) {
                    $style = is_float($value) && abs($value - round($value)) > 0.000001 ? 2 : 0;
                    $xml .= '<c r="'.$ref.'" s="'.$style.'"><v>'.json_encode($value).'</v></c>';
                } else {
                    $xml .= '<c r="'.$ref.'" s="'.($r === 0 ? 1 : 0).'" t="inlineStr"><is><t xml:space="preserve">'.self::escape((string) $value).'</t></is></c>';
                }
            }
            $xml .= '</row>';
        }

        return $xml.'</sheetData>';
    }

    private static function column(int $index): string
    {
        $name = '';
        for ($i = $index + 1; $i > 0; $i = intdiv($i - 1, 26)) {
            $name = chr(65 + ($i - 1) % 26).$name;
        }

        return $name;
    }

    private static function escape(string $text): string
    {
        $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $text) ?? '';

        return htmlspecialchars($text, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
