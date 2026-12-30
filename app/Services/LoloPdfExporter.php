<?php

namespace App\Services;

class LoloPdfExporter
{
    public static function build(
        array $rows,
        array $summary,
        array $filterMeta,
        string $printedAt,
        ?string $logoPath = null
    ): string {
        $pdf = new class($printedAt) extends \FPDF {
            private string $printedAt;

            public function __construct(string $printedAt)
            {
                parent::__construct('L', 'mm', 'A4');
                $this->printedAt = $printedAt;
            }

            public function Footer(): void
            {
                $this->SetDrawColor(203, 213, 225);
                $this->SetLineWidth(0.25);
                $this->Line(10, 199, 287, 199);

                $this->SetY(200.2);
                $this->SetFont('Helvetica', '', 6.5);
                $this->SetTextColor(100, 116, 139);
                $this->Cell(180, 4, 'PT. Cipta Sinergi Sejahtera - Laporan Data LOLO Kontainer', 0, 0, 'L');
                $this->Cell(97, 4, "Dicetak: {$this->printedAt}  |  Halaman {$this->PageNo()} / {nb}", 0, 0, 'R');
            }
        };

        $pdf->AliasNbPages();
        $pdf->SetMargins(10, 10, 10);
        $pdf->SetAutoPageBreak(false);

        $enc = static function (?string $text): string {
            $s = str_replace(['→', '•', '—', '–', '“', '”', '‘', '’'], ['->', '-', '-', '-', '"', '"', "'", "'"], (string) ($text ?? ''));
            $out = @iconv('UTF-8', 'windows-1252//TRANSLIT//IGNORE', $s);
            return $out !== false ? $out : $s;
        };

        $wrapLines = static function (\FPDF $pdf, string $text, float $maxWidth) use ($enc): array {
            $clean = $enc(trim($text));
            if ($clean === '') {
                return ['-'];
            }
            $result = [];
            foreach (preg_split('/\r?\n/', $clean) as $para) {
                $para = trim($para);
                if ($para === '') {
                    continue;
                }
                if ($pdf->GetStringWidth($para) <= $maxWidth) {
                    $result[] = $para;
                    continue;
                }
                $words = preg_split('/\s+/', $para);
                $current = '';
                foreach ($words as $word) {
                    if ($word === '') {
                        continue;
                    }
                    $test = $current === '' ? $word : ($current . ' ' . $word);
                    if ($pdf->GetStringWidth($test) <= $maxWidth) {
                        $current = $test;
                        continue;
                    }
                    if ($current !== '') {
                        $result[] = $current;
                        $current = '';
                    }
                    // Break very long single token (e.g. RO/DO codes without spaces)
                    if ($pdf->GetStringWidth($word) > $maxWidth) {
                        $chunk = '';
                        $len = strlen($word);
                        for ($ci = 0; $ci < $len; $ci++) {
                            $ch = $word[$ci];
                            if ($chunk !== '' && $pdf->GetStringWidth($chunk . $ch) > $maxWidth) {
                                $result[] = $chunk;
                                $chunk = $ch;
                            } else {
                                $chunk .= $ch;
                            }
                        }
                        $current = $chunk;
                    } else {
                        $current = $word;
                    }
                }
                if ($current !== '') {
                    $result[] = $current;
                }
            }
            return count($result) > 0 ? $result : ['-'];
        };

        $cols = [
            ['label' => 'No', 'w' => 10.0, 'align' => 'C'],
            ['label' => 'Movement', 'w' => 26.0, 'align' => 'C'],
            ['label' => 'Tanggal & Shift', 'w' => 32.0, 'align' => 'L'],
            ['label' => 'No. RO / DO', 'w' => 36.0, 'align' => 'L'],
            ['label' => 'No. Kontainer & Detail', 'w' => 52.0, 'align' => 'L'],
            ['label' => 'Vessel & Rute', 'w' => 32.0, 'align' => 'L'],
            ['label' => 'Armada & Shipper', 'w' => 34.0, 'align' => 'L'],
            ['label' => 'Tally & Petugas', 'w' => 26.0, 'align' => 'L'],
            ['label' => 'Keterangan', 'w' => 29.0, 'align' => 'L'],
        ];
        $tableX = 10.0;
        $tableW = 277.0;
        $pageBottomY = 196.0;
        $lineH = 3.1;
        $padX = 1.2;
        $padY = 1.3;
        $headerH = 7.0;
        $summaryText = $enc((string) ($filterMeta['summary_text'] ?? '-'));

        $drawTableHeader = static function (float $y) use ($pdf, $cols, $tableX, $headerH, $enc): float {
            $pdf->SetFillColor(30, 58, 138);
            $pdf->SetDrawColor(30, 58, 138);
            $pdf->SetLineWidth(0.2);
            $pdf->SetTextColor(255, 255, 255);
            $pdf->SetFont('Helvetica', 'B', 7.0);

            $cx = $tableX;
            foreach ($cols as $col) {
                $pdf->Rect($cx, $y, $col['w'], $headerH, 'DF');
                $pdf->SetXY($cx, $y + 1.5);
                $pdf->Cell($col['w'], 4.0, $enc($col['label']), 0, 0, 'C');
                $cx += $col['w'];
            }
            return $y + $headerH;
        };

        $drawFirstPageHeader = static function () use ($pdf, $summary, $summaryText, $printedAt, $logoPath, $enc): float {
            $hasLogo = $logoPath !== null && file_exists($logoPath);
            $textX = 10.0;
            if ($hasLogo) {
                $pdf->Image($logoPath, 10.0, 10.0, 11.5, 11.5);
                $textX = 24.0;
            }

            $pdf->SetTextColor(1, 21, 109);
            $pdf->SetFont('Helvetica', 'B', 8.0);
            $pdf->SetXY($textX, 9.8);
            $pdf->Cell(185, 4.0, 'PT. CIPTA SINERGI SEJAHTERA - DEPO CSS', 0, 0, 'L');

            $pdf->SetTextColor(15, 23, 42);
            $pdf->SetFont('Helvetica', 'B', 13.0);
            $pdf->SetXY($textX, 13.6);
            $pdf->Cell(185, 5.5, 'LAPORAN DATA LOLO KONTAINER', 0, 0, 'L');

            $pdf->SetTextColor(71, 85, 105);
            $pdf->SetFont('Helvetica', '', 6.8);
            $pdf->SetXY($textX, 19.3);
            $pdf->Cell(195, 3.8, $summaryText, 0, 0, 'L');

            // Right meta
            $pdf->SetTextColor(71, 85, 105);
            $pdf->SetFont('Helvetica', '', 6.8);
            $pdf->SetXY(215, 10.5);
            $pdf->Cell(72, 3.8, $enc('Tanggal Cetak: ' . $printedAt), 0, 0, 'R');
            $pdf->SetXY(215, 14.3);
            $pdf->Cell(72, 3.8, 'Total Transaksi: ' . number_format((int) ($summary['total_transactions'] ?? 0), 0, ',', '.'), 0, 0, 'R');
            $pdf->SetXY(215, 18.1);
            $pdf->Cell(72, 3.8, 'Total Kontainer: ' . number_format((int) ($summary['total_containers'] ?? 0), 0, ',', '.'), 0, 0, 'R');

            // Navy rule
            $pdf->SetDrawColor(1, 21, 109);
            $pdf->SetLineWidth(0.6);
            $pdf->Line(10, 24.5, 287, 24.5);

            // 5 KPI cards
            $kpis = [
                ['label' => 'TOTAL TRANSAKSI', 'value' => number_format((int) ($summary['total_transactions'] ?? 0), 0, ',', '.'), 'color' => [15, 23, 42]],
                ['label' => 'TOTAL KONTAINER', 'value' => number_format((int) ($summary['total_containers'] ?? 0), 0, ',', '.'), 'color' => [15, 23, 42]],
                ['label' => 'RECEIVING (IN)', 'value' => number_format((int) ($summary['receiving'] ?? 0), 0, ',', '.'), 'color' => [14, 116, 144]],
                ['label' => 'DELIVERY (OUT)', 'value' => number_format((int) ($summary['delivery'] ?? 0), 0, ',', '.'), 'color' => [180, 83, 9]],
                ['label' => 'RELOKASI (OUT)', 'value' => number_format((int) ($summary['relokasi'] ?? 0), 0, ',', '.'), 'color' => [154, 52, 18]],
            ];
            $gap = 3.0;
            $cardW = (277.0 - ($gap * 4)) / 5.0;
            $cardY = 26.5;
            $cardH = 11.0;

            $pdf->SetLineWidth(0.2);
            foreach ($kpis as $ki => $kpi) {
                $kx = 10.0 + ($ki * ($cardW + $gap));
                $pdf->SetFillColor(248, 250, 252);
                $pdf->SetDrawColor(203, 213, 225);
                $pdf->Rect($kx, $cardY, $cardW, $cardH, 'DF');

                $pdf->SetTextColor(100, 116, 139);
                $pdf->SetFont('Helvetica', 'B', 6.2);
                $pdf->SetXY($kx + 2.5, $cardY + 1.6);
                $pdf->Cell($cardW - 5, 3.0, $kpi['label'], 0, 0, 'L');

                $pdf->SetTextColor($kpi['color'][0], $kpi['color'][1], $kpi['color'][2]);
                $pdf->SetFont('Helvetica', 'B', 11.0);
                $pdf->SetXY($kx + 2.5, $cardY + 4.8);
                $pdf->Cell($cardW - 5, 5.0, $kpi['value'], 0, 0, 'L');
            }

            return 40.0;
        };

        $drawContinuationHeader = static function () use ($pdf, $summaryText): float {
            $pdf->SetTextColor(1, 21, 109);
            $pdf->SetFont('Helvetica', 'B', 9.0);
            $pdf->SetXY(10.0, 9.5);
            $pdf->Cell(120, 4.5, 'LAPORAN DATA LOLO KONTAINER (Lanjutan)', 0, 0, 'L');

            $pdf->SetTextColor(100, 116, 139);
            $pdf->SetFont('Helvetica', '', 6.5);
            $pdf->SetXY(130.0, 10.0);
            $pdf->Cell(157, 3.8, $summaryText, 0, 0, 'R');

            return 15.5;
        };

        $pdf->AddPage();
        $y = $drawFirstPageHeader();
        $y = $drawTableHeader($y);

        if (count($rows) === 0) {
            $pdf->SetFillColor(255, 255, 255);
            $pdf->SetDrawColor(203, 213, 225);
            $pdf->Rect($tableX, $y, $tableW, 14.0, 'DF');
            $pdf->SetTextColor(100, 116, 139);
            $pdf->SetFont('Helvetica', 'I', 7.5);
            $pdf->SetXY($tableX, $y + 4.8);
            $pdf->Cell($tableW, 4.5, 'Tidak ada data LOLO sesuai filter yang dipilih.', 0, 0, 'C');
            return $pdf->Output('S');
        }

        foreach ($rows as $idx => $item) {
            // Prepare text lines per column
            $detailLines = [];
            $detailList = is_array($item['detail_list'] ?? null) ? $item['detail_list'] : [];
            foreach ($detailList as $d) {
                $dNum = trim((string) ($d['container_number'] ?? '-')) ?: '-';
                $dSize = trim((string) ($d['size_code'] ?? ($d['size'] ?? '-'))) ?: '-';
                $dStatus = trim((string) ($d['status'] ?? '-')) ?: '-';
                $dTon = trim((string) ($d['tonase'] ?? ''));
                $dSeal = trim((string) ($d['seal'] ?? ''));

                $detailLines[] = "{$dNum} ({$dSize} - {$dStatus})";
                $metaPart = 'Ton: ' . (($dTon !== '' && $dTon !== '-') ? $dTon : '-');
                if ($dSeal !== '' && $dSeal !== '-') {
                    $metaPart .= ' | Seal: ' . $dSeal;
                }
                $detailLines[] = $metaPart;
            }
            if (($item['komoditi'] ?? '-') !== '-') {
                $detailLines[] = 'Komoditi: ' . $item['komoditi'];
            }

            $movKey = (string) ($item['movement_key'] ?? 'receiving');
            $movColor = match ($movKey) {
                'relokasi' => [154, 52, 18],
                'delivery' => [180, 83, 9],
                default => [14, 116, 144],
            };

            $roDoStr = (string) ($item['ro_do'] ?? '-');
            $tglStr = ($item['tanggal'] ?? '-') . "\n" . ($item['shift'] ?? '-') . "\nJam: " . ($item['jam_in_out'] ?? '-');
            $vesselStr = ($item['vessel'] ?? '-') . "\n" . ($item['pol_pod'] ?? '-');
            $armadaStr = ($item['nomor_polisi'] ?? '-') . "\n" . ($item['shipper'] ?? '-');
            $staffStr = 'Petugas: ' . ($item['staff'] ?? '-') . "\nTally: " . ($item['tally'] ?? '-');

            $cellTexts = [
                (string) ($idx + 1),
                ($item['movement_label'] ?? '-') . "\n" . ($item['lolo_code'] ?? ''),
                $tglStr,
                $roDoStr,
                implode("\n", $detailLines),
                $vesselStr,
                $armadaStr,
                $staffStr,
                (string) ($item['keterangan'] ?? '-'),
            ];

            $pdf->SetFont('Helvetica', '', 6.3);
            $wrappedByCol = [];
            $maxLines = 1;
            foreach ($cols as $ci => $col) {
                if ($ci === 1) {
                    $pdf->SetFont('Helvetica', 'B', 6.2);
                } else {
                    $pdf->SetFont('Helvetica', '', 6.3);
                }
                $wLines = $wrapLines($pdf, $cellTexts[$ci], $col['w'] - ($padX * 2));
                $wrappedByCol[$ci] = $wLines;
                if (count($wLines) > $maxLines) {
                    $maxLines = count($wLines);
                }
            }

            $rowH = max(6.5, ($maxLines * $lineH) + ($padY * 2));

            if ($y + $rowH > $pageBottomY) {
                $pdf->AddPage();
                $y = $drawContinuationHeader();
                $y = $drawTableHeader($y);
            }

            $isEven = ($idx % 2 === 1);
            $cx = $tableX;
            $pdf->SetDrawColor(203, 213, 225);
            $pdf->SetLineWidth(0.18);

            foreach ($cols as $ci => $col) {
                if ($isEven) {
                    $pdf->SetFillColor(248, 250, 252);
                } else {
                    $pdf->SetFillColor(255, 255, 255);
                }
                $pdf->Rect($cx, $y, $col['w'], $rowH, 'DF');

                $ly = $y + $padY;
                foreach ($wrappedByCol[$ci] as $li => $lineText) {
                    if ($ci === 0) {
                        $pdf->SetFont('Helvetica', '', 6.3);
                        $pdf->SetTextColor(100, 116, 139);
                    } elseif ($ci === 1) {
                        if ($li === 0) {
                            $pdf->SetFont('Helvetica', 'B', 6.2);
                            $pdf->SetTextColor($movColor[0], $movColor[1], $movColor[2]);
                        } else {
                            $pdf->SetFont('Helvetica', '', 5.5);
                            $pdf->SetTextColor(100, 116, 139);
                        }
                    } elseif ($ci === 2 && $li === 0) {
                        $pdf->SetFont('Helvetica', 'B', 6.3);
                        $pdf->SetTextColor(15, 23, 42);
                    } elseif ($ci === 3 && $lineText !== '-') {
                        $pdf->SetFont('Helvetica', 'B', 6.1);
                        $pdf->SetTextColor(15, 23, 42);
                    } elseif ($ci === 4 && ($li % 2 === 0) && !str_starts_with($lineText, 'Komoditi:') && !str_starts_with($lineText, 'Ton:')) {
                        $pdf->SetFont('Helvetica', 'B', 6.2);
                        $pdf->SetTextColor(15, 23, 42);
                    } elseif (($ci === 5 || $ci === 6) && $li === 0 && $lineText !== '-') {
                        $pdf->SetFont('Helvetica', 'B', 6.2);
                        $pdf->SetTextColor(15, 23, 42);
                    } elseif ($ci === 7 && $li === 0) {
                        $pdf->SetFont('Helvetica', 'B', 6.1);
                        $pdf->SetTextColor(15, 23, 42);
                    } else {
                        $pdf->SetFont('Helvetica', '', 6.0);
                        $pdf->SetTextColor(71, 85, 105);
                    }

                    $pdf->SetXY($cx + $padX, $ly);
                    $pdf->Cell($col['w'] - ($padX * 2), $lineH, $lineText, 0, 0, $col['align']);
                    $ly += $lineH;
                }
                $cx += $col['w'];
            }

            $y += $rowH;
        }

        return $pdf->Output('S');
    }
}
