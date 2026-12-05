<?php

namespace App\Libraries;

use CodeIgniter\HTTP\ResponseInterface;

class SpreadsheetExport
{
    /**
     * @param list<array{title:string,key:string,type?:string}> $columns
     * @param list<array<string,mixed>> $rows
     */
    public static function download(ResponseInterface $response, string $filename, string $title, array $columns, array $rows): ResponseInterface
    {
        $escape = static fn(string $value): string => htmlspecialchars(
            preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $value) ?? '',
            ENT_XML1 | ENT_QUOTES,
            'UTF-8'
        );
        $columnCount = count($columns);
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'
            . '<?mso-application progid="Excel.Sheet"?>'
            . '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"'
            . ' xmlns:o="urn:schemas-microsoft-com:office:office"'
            . ' xmlns:x="urn:schemas-microsoft-com:office:excel"'
            . ' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">'
            . '<DocumentProperties xmlns="urn:schemas-microsoft-com:office:office"><Author>TIKETIN</Author>'
            . '<Created>' . gmdate('Y-m-d\TH:i:s\Z') . '</Created></DocumentProperties>'
            . '<Styles>'
            . '<Style ss:ID="Default" ss:Name="Normal"><Alignment ss:Vertical="Center"/>'
            . '<Font ss:FontName="Calibri" ss:Size="10" ss:Color="#33232B"/>'
            . '<Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/>'
            . '<Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#F0D8E3"/></Borders></Style>'
            . '<Style ss:ID="Title"><Font ss:FontName="Calibri" ss:Size="16" ss:Bold="1" ss:Color="#FFFFFF"/>'
            . '<Interior ss:Color="#D63384" ss:Pattern="Solid"/><Alignment ss:Vertical="Center"/>'
            . '<Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="2" ss:Color="#B4236D"/></Borders></Style>'
            . '<Style ss:ID="Subtitle"><Font ss:FontName="Calibri" ss:Size="10" ss:Color="#704B5D"/>'
            . '<Interior ss:Color="#FCE7F1" ss:Pattern="Solid"/></Style>'
            . '<Style ss:ID="Header"><Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#FFFFFF"/>'
            . '<Interior ss:Color="#A61E63" ss:Pattern="Solid"/><Alignment ss:Horizontal="Center" ss:Vertical="Center" ss:WrapText="1"/>'
            . '<Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="2" ss:Color="#861650"/></Borders></Style>'
            . '<Style ss:ID="Body" ss:Parent="Default"><Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/></Style>'
            . '<Style ss:ID="Alternate" ss:Parent="Default"><Interior ss:Color="#FFF3F8" ss:Pattern="Solid"/></Style>'
            . '<Style ss:ID="Number" ss:Parent="Default"><NumberFormat ss:Format="#,##0"/></Style>'
            . '<Style ss:ID="AlternateNumber" ss:Parent="Default"><Interior ss:Color="#FFF3F8" ss:Pattern="Solid"/><NumberFormat ss:Format="#,##0"/></Style>'
            . '</Styles><Worksheet ss:Name="Laporan"><Table ss:ExpandedColumnCount="' . $columnCount . '" ss:ExpandedRowCount="' . (count($rows) + 3) . '">';

        foreach ($columns as $column) {
            $xml .= '<Column ss:Width="' . (($column['type'] ?? '') === 'number' ? '115' : '155') . '"/>';
        }

        $xml .= '<Row ss:Height="30"><Cell ss:StyleID="Title"><Data ss:Type="String">'
            . $escape($title) . '</Data></Cell>';
        for ($i = 1; $i < $columnCount; $i++) {
            $xml .= '<Cell ss:StyleID="Title"/>';
        }
        $xml .= '</Row><Row ss:Height="21"><Cell ss:StyleID="Subtitle"><Data ss:Type="String">'
            . $escape('TIKETIN | Dibuat ' . date('d/m/Y H:i') . ' WIB | ' . count($rows) . ' baris data')
            . '</Data></Cell>';
        for ($i = 1; $i < $columnCount; $i++) {
            $xml .= '<Cell ss:StyleID="Subtitle"/>';
        }
        $xml .= '</Row><Row ss:Height="32">';
        foreach ($columns as $column) {
            $xml .= '<Cell ss:StyleID="Header"><Data ss:Type="String">' . $escape($column['title']) . '</Data></Cell>';
        }
        $xml .= '</Row>';

        foreach ($rows as $rowIndex => $row) {
            $xml .= '<Row>';
            foreach ($columns as $column) {
                $value = $row[$column['key']] ?? '';
                $numeric = ($column['type'] ?? '') === 'number' && is_numeric($value);
                $style = $numeric
                    ? ($rowIndex % 2 ? 'AlternateNumber' : 'Number')
                    : ($rowIndex % 2 ? 'Alternate' : 'Body');
                $xml .= '<Cell ss:StyleID="' . $style . '"><Data ss:Type="' . ($numeric ? 'Number' : 'String') . '">'
                    . $escape((string) $value) . '</Data></Cell>';
            }
            $xml .= '</Row>';
        }

        $xml .= '</Table><WorksheetOptions xmlns="urn:schemas-microsoft-com:office:excel">'
            . '<FreezePanes/><FrozenNoSplit/><SplitHorizontal>3</SplitHorizontal><TopRowBottomPane>3</TopRowBottomPane>'
            . '<ProtectObjects>False</ProtectObjects><ProtectScenarios>False</ProtectScenarios></WorksheetOptions>'
            . '</Worksheet></Workbook>';

        return $response
            ->setHeader('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'no-store')
            ->setBody($xml);
    }
}
