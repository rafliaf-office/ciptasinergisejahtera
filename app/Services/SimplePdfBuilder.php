<?php

namespace App\Services;

/**
 * Lightweight zero-dependency PDF 1.4 generator for A4 operational documents
 * (Equipment Interchange Receipt / EIR / Gate Pass / Surat Jalan).
 */
class SimplePdfBuilder
{
    protected float $width;
    protected float $height;
    protected string $stream = '';
    /** @var array<int, string> */
    protected array $pages = [];
    /** @var array<string, array{w:int, h:int, data:string}> */
    protected array $images = [];

    public function __construct(float $width = 595.28, float $height = 841.89)
    {
        $this->width = $width;
        $this->height = $height;
    }

    public function nextPage(): void
    {
        $this->pages[] = $this->stream;
        $this->stream = '';
    }

    protected function esc(string $text): string
    {
        $clean = @iconv('UTF-8', 'ISO-8859-1//TRANSLIT//IGNORE', $text);
        if ($clean === false) {
            $clean = preg_replace('/[^\x20-\x7E]/', ' ', $text);
        }
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], (string) $clean);
    }

    /**
     * Approximate Helvetica string width in points for alignment.
     */
    protected function estimateTextWidth(string $text, float $size, bool $bold = false): float
    {
        $narrow = 'iIlj1!|.,:; ';
        $wide = 'MWQO@#%ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $sum = 0.0;
        $len = strlen($text);
        for ($i = 0; $i < $len; $i++) {
            $ch = $text[$i];
            if (strpos($narrow, $ch) !== false) {
                $sum += 0.28;
            } elseif (strpos($wide, $ch) !== false) {
                $sum += ($bold ? 0.72 : 0.67);
            } else {
                $sum += ($bold ? 0.56 : 0.52);
            }
        }
        return $sum * $size;
    }

    public function rect(float $x, float $yTop, float $w, float $h, ?string $fillRgb = null, ?string $strokeRgb = null, float $lineWidth = 0.75): void
    {
        $y = $this->height - $yTop - $h;
        $op = '';
        $this->stream .= sprintf("%.2f w\n", $lineWidth);
        if ($fillRgb !== null) {
            $this->stream .= "{$fillRgb} rg\n";
            $op = 'f';
        }
        if ($strokeRgb !== null) {
            $this->stream .= "{$strokeRgb} RG\n";
            $op = ($op === 'f') ? 'B' : 'S';
        }
        if ($op !== '') {
            $this->stream .= sprintf("%.2f %.2f %.2f %.2f re %s\n", $x, $y, $w, $h, $op);
        }
    }

    public function line(float $x1, float $yTop1, float $x2, float $yTop2, string $strokeRgb = '0.15 0.17 0.20', float $lineWidth = 0.6): void
    {
        $y1 = $this->height - $yTop1;
        $y2 = $this->height - $yTop2;
        $this->stream .= sprintf("%.2f w\n%s RG\n%.2f %.2f m %.2f %.2f l S\n", $lineWidth, $strokeRgb, $x1, $y1, $x2, $y2);
    }

    public function dashedLine(float $x1, float $yTop1, float $x2, float $yTop2, string $strokeRgb = '0.25 0.27 0.30', float $lineWidth = 0.6, string $dash = '[1.2 1.8] 0'): void
    {
        $y1 = $this->height - $yTop1;
        $y2 = $this->height - $yTop2;
        $this->stream .= sprintf("q\n%s d\n%.2f w\n%s RG\n%.2f %.2f m %.2f %.2f l S\nQ\n", $dash, $lineWidth, $strokeRgb, $x1, $y1, $x2, $y2);
    }

    /**
     * Draw filled and/or stroked polygon. $points = [[x, yTop], ...]
     */
    public function polygon(array $points, ?string $fillRgb = null, ?string $strokeRgb = null, float $lineWidth = 0.65): void
    {
        if (count($points) < 3) {
            return;
        }
        $this->stream .= sprintf("%.2f w\n", $lineWidth);
        if ($fillRgb !== null) {
            $this->stream .= "{$fillRgb} rg\n";
        }
        if ($strokeRgb !== null) {
            $this->stream .= "{$strokeRgb} RG\n";
        }

        foreach ($points as $i => $pt) {
            $y = $this->height - $pt[1];
            $this->stream .= sprintf("%.2f %.2f %s\n", $pt[0], $y, $i === 0 ? 'm' : 'l');
        }
        $this->stream .= "h\n";

        if ($fillRgb !== null && $strokeRgb !== null) {
            $this->stream .= "B\n";
        } elseif ($fillRgb !== null) {
            $this->stream .= "f\n";
        } elseif ($strokeRgb !== null) {
            $this->stream .= "S\n";
        }
    }

    /**
     * Draw a circle approximated cleanly with 4 cubic Bezier segments.
     */
    public function circle(float $cx, float $cyTop, float $r, ?string $fillRgb = null, ?string $strokeRgb = null, float $lineWidth = 0.8): void
    {
        $cy = $this->height - $cyTop;
        $k = 0.5522847498 * $r;

        $this->stream .= sprintf("%.2f w\n", $lineWidth);
        if ($fillRgb !== null) {
            $this->stream .= "{$fillRgb} rg\n";
        }
        if ($strokeRgb !== null) {
            $this->stream .= "{$strokeRgb} RG\n";
        }

        $this->stream .= sprintf("%.2f %.2f m\n", $cx + $r, $cy);
        $this->stream .= sprintf("%.2f %.2f %.2f %.2f %.2f %.2f c\n", $cx + $r, $cy + $k, $cx + $k, $cy + $r, $cx, $cy + $r);
        $this->stream .= sprintf("%.2f %.2f %.2f %.2f %.2f %.2f c\n", $cx - $k, $cy + $r, $cx - $r, $cy + $k, $cx - $r, $cy);
        $this->stream .= sprintf("%.2f %.2f %.2f %.2f %.2f %.2f c\n", $cx - $r, $cy - $k, $cx - $k, $cy - $r, $cx, $cy - $r);
        $this->stream .= sprintf("%.2f %.2f %.2f %.2f %.2f %.2f c\n", $cx + $k, $cy - $r, $cx + $r, $cy - $k, $cx + $r, $cy);

        if ($fillRgb !== null && $strokeRgb !== null) {
            $this->stream .= "B\n";
        } elseif ($fillRgb !== null) {
            $this->stream .= "f\n";
        } elseif ($strokeRgb !== null) {
            $this->stream .= "S\n";
        }
    }

    public function text(float $x, float $yTop, string $text, float $size = 10, bool $bold = false, string $rgb = '0.08 0.10 0.14'): void
    {
        $y = $this->height - $yTop;
        $font = $bold ? '/F2' : '/F1';
        $this->stream .= sprintf(
            "BT\n%s %.2f Tf\n%s rg\n1 0 0 1 %.2f %.2f Tm\n(%s) Tj\nET\n",
            $font,
            $size,
            $rgb,
            $x,
            $y,
            $this->esc($text)
        );
    }

    public function textCentered(float $xCenter, float $yTop, string $text, float $size = 9, bool $bold = false, string $rgb = '0.08 0.10 0.14'): void
    {
        $w = $this->estimateTextWidth($text, $size, $bold);
        $this->text($xCenter - ($w / 2.0), $yTop, $text, $size, $bold, $rgb);
    }

    public function textRight(float $xRight, float $yTop, string $text, float $size = 9, bool $bold = false, string $rgb = '0.08 0.10 0.14'): void
    {
        $w = $this->estimateTextWidth($text, $size, $bold);
        $this->text($xRight - $w, $yTop, $text, $size, $bold, $rgb);
    }

    /**
     * Draw an image (PNG, JPEG, WEBP, GIF) embedded as a Flate-compressed RGB PDF Image XObject.
     */
    protected function drawImage(string $name, float $x, float $yTop, float $w, float $h, string $filePath, array $bgRgb = [255, 255, 255], int $maxPx = 180): bool
    {
        if (!isset($this->images[$name])) {
            if (!is_file($filePath) || !function_exists('imagecreatefromstring') || !function_exists('gzcompress')) {
                return false;
            }
            $rawBytes = @file_get_contents($filePath);
            if ($rawBytes === false || $rawBytes === '') {
                return false;
            }
            $src = @imagecreatefromstring($rawBytes);
            if (!$src) {
                return false;
            }
            $srcW = imagesx($src);
            $srcH = imagesy($src);
            if ($srcW <= 0 || $srcH <= 0) {
                imagedestroy($src);
                return false;
            }

            $scale = min(1.0, max(32, $maxPx) / max($srcW, $srcH));
            $dstW = max(1, (int) round($srcW * $scale));
            $dstH = max(1, (int) round($srcH * $scale));

            $canvas = imagecreatetruecolor($dstW, $dstH);
            $bgColor = imagecolorallocate($canvas, (int) ($bgRgb[0] ?? 255), (int) ($bgRgb[1] ?? 255), (int) ($bgRgb[2] ?? 255));
            imagefilledrectangle($canvas, 0, 0, $dstW - 1, $dstH - 1, $bgColor);
            imagealphablending($canvas, true);
            imagecopyresampled($canvas, $src, 0, 0, 0, 0, $dstW, $dstH, $srcW, $srcH);
            imagedestroy($src);

            $raw = '';
            for ($py = 0; $py < $dstH; $py++) {
                for ($px = 0; $px < $dstW; $px++) {
                    $rgb = imagecolorat($canvas, $px, $py);
                    $raw .= chr(($rgb >> 16) & 0xFF) . chr(($rgb >> 8) & 0xFF) . chr($rgb & 0xFF);
                }
            }
            imagedestroy($canvas);

            $compressed = gzcompress($raw, 6);
            if ($compressed === false) {
                return false;
            }

            $this->images[$name] = [
                'w' => $dstW,
                'h' => $dstH,
                'data' => $compressed,
            ];
        }

        $y = $this->height - $yTop - $h;
        $this->stream .= sprintf("q\n%.2f 0 0 %.2f %.2f %.2f cm\n/%s Do\nQ\n", $w, $h, $x, $y, $name);
        return true;
    }

    /**
     * Draw crisp vector geometric monogram matching PT. Cipta Sinergi Sejahtera logo.
     */
    protected function drawCssLogoMark(float $x, float $yTop, float $size = 18.0): void
    {
        $navy = '0.06 0.16 0.48';
        $u = $size / 10.0;
        $w = $u * 1.45;

        // Outer frame left 'C' + middle 'S' + right 'S' interlocking stroke style
        $this->rect($x, $yTop, $size * 1.08, $size, null, $navy, max(1.1, $u * 0.72));
        // Inner vertical C-gap & S-bars
        $this->line($x + $u * 3.4, $yTop, $x + $u * 3.4, $yTop + $u * 4.2, $navy, $w);
        $this->line($x + $u * 3.4, $yTop + $u * 6.4, $x + $u * 3.4, $yTop + $size, $navy, $w);
        $this->line($x + $u * 3.4, $yTop + $u * 4.2, $x + $u * 6.8, $yTop + $u * 4.2, $navy, $w);
        $this->line($x + $u * 6.8, $yTop + $u * 4.2, $x + $u * 6.8, $yTop + $u * 7.6, $navy, $w);
        $this->line($x + $u * 6.8, $yTop + $u * 2.4, $x + $size * 1.08, $yTop + $u * 2.4, $navy, $w);
        $this->line($x + $u * 5.2, $yTop + $u * 6.2, $x + $size * 1.08, $yTop + $u * 6.2, $navy, $w);
    }

    /**
     * Draw checkbox with optional crisp checkmark.
     */
    protected function checkbox(float $x, float $yTop, float $boxSize = 13.0, bool $checked = false): void
    {
        $this->rect($x, $yTop, $boxSize, $boxSize, '1.00 1.00 1.00', '0.08 0.10 0.14', 0.9);
        if ($checked) {
            $ink = '0.05 0.08 0.12';
            $this->line($x + 2.5, $yTop + $boxSize * 0.54, $x + $boxSize * 0.42, $yTop + $boxSize - 2.6, $ink, 1.5);
            $this->line($x + $boxSize * 0.42, $yTop + $boxSize - 2.6, $x + $boxSize - 2.2, $yTop + 2.8, $ink, 1.5);
        }
    }

    /**
     * Draw a corrugated container panel helper.
     */
    protected function drawCorrugatedPanel(float $x, float $yTop, float $w, float $h, int $ribs = 12, string $fill = '0.78 0.80 0.83', bool $horizontal = false): void
    {
        $stroke = '0.15 0.17 0.20';
        $this->rect($x, $yTop, $w, $h, $fill, $stroke, 0.75);
        if ($ribs <= 1) {
            return;
        }
        if ($horizontal) {
            $step = $h / $ribs;
            for ($i = 1; $i < $ribs; $i++) {
                $yy = $yTop + ($i * $step);
                $this->line($x, $yy, $x + $w, $yy, '0.32 0.35 0.40', 0.42);
            }
        } else {
            $step = $w / $ribs;
            for ($i = 1; $i < $ribs; $i++) {
                $xx = $x + ($i * $step);
                $this->line($xx, $yTop, $xx, $yTop + $h, '0.32 0.35 0.40', 0.42);
            }
        }
    }

    /**
     * Draw all container inspection diagrams and Damage Code legend inside the left EIR pane.
     */
    protected function drawEirContainerDiagrams(float $paneX, float $paneY, float $paneW): void
    {
        $ink = '0.12 0.14 0.18';
        $greyFill = '0.78 0.80 0.83';
        $darkGrey = '0.52 0.55 0.60';
        $lightGrey = '0.90 0.91 0.93';

        $this->textCentered($paneX + ($paneW / 2), $paneY + 18, 'CONTAINER', 9, true, $ink);

        // 1. Top Row: Left Side + "Door" + Right Side (on chassis with wheels)
        $boxW = 114.0;
        $boxH = 27.0;
        $leftX = $paneX + 28;
        $rightX = $paneX + $paneW - 28 - $boxW;
        $topBoxY = $paneY + 34;

        // Left Side
        $this->textCentered($leftX + ($boxW / 2), $topBoxY - 4, 'Left Side', 7.5, false, $ink);
        $this->drawCorrugatedPanel($leftX, $topBoxY, $boxW, $boxH, 13, $greyFill);
        // Trailer chassis bar under Left Side
        $this->rect($leftX - 8, $topBoxY + $boxH + 1.5, $boxW + 10, 4.0, $lightGrey, $ink, 0.7);
        // Kingpin / landing gear on left
        $this->polygon([
            [$leftX + 12, $topBoxY + $boxH + 5.5],
            [$leftX + 26, $topBoxY + $boxH + 5.5],
            [$leftX + 20, $topBoxY + $boxH + 14.5],
            [$leftX + 12, $topBoxY + $boxH + 14.5],
        ], $greyFill, $ink, 0.65);
        // Rear tandem wheels (right side of Left Side trailer)
        $this->rect($leftX + $boxW - 42, $topBoxY + $boxH + 5.5, 36, 4.5, $darkGrey, $ink, 0.65);
        $this->circle($leftX + $boxW - 31, $topBoxY + $boxH + 13.5, 7.2, $lightGrey, $ink, 1.3);
        $this->circle($leftX + $boxW - 31, $topBoxY + $boxH + 13.5, 2.8, '1 1 1', $ink, 0.7);
        $this->circle($leftX + $boxW - 14, $topBoxY + $boxH + 13.5, 7.2, $lightGrey, $ink, 1.3);
        $this->circle($leftX + $boxW - 14, $topBoxY + $boxH + 13.5, 2.8, '1 1 1', $ink, 0.7);

        // Center "Door" label
        $this->textCentered($paneX + ($paneW / 2), $topBoxY + 13, 'Door', 7.5, false, $ink);

        // Right Side (mirrored orientation)
        $this->textCentered($rightX + ($boxW / 2), $topBoxY - 4, 'Right Side', 7.5, false, $ink);
        $this->drawCorrugatedPanel($rightX, $topBoxY, $boxW, $boxH, 13, $greyFill);
        // Chassis bar
        $this->rect($rightX - 2, $topBoxY + $boxH + 1.5, $boxW + 10, 4.0, $lightGrey, $ink, 0.7);
        // Tandem wheels on left of Right Side trailer
        $this->rect($rightX + 6, $topBoxY + $boxH + 5.5, 36, 4.5, $darkGrey, $ink, 0.65);
        $this->circle($rightX + 14, $topBoxY + $boxH + 13.5, 7.2, $lightGrey, $ink, 1.3);
        $this->circle($rightX + 14, $topBoxY + $boxH + 13.5, 2.8, '1 1 1', $ink, 0.7);
        $this->circle($rightX + 31, $topBoxY + $boxH + 13.5, 7.2, $lightGrey, $ink, 1.3);
        $this->circle($rightX + 31, $topBoxY + $boxH + 13.5, 2.8, '1 1 1', $ink, 0.7);
        // Landing gear on right
        $this->rect($rightX + $boxW - 22, $topBoxY + $boxH + 5.5, 5, 9, $greyFill, $ink, 0.65);

        // 2. Middle Row: Understructure & Roof
        $midY = $paneY + 99;
        $this->text($leftX + 12, $midY - 3, 'Understructure', 7.5, false, $ink);
        $this->drawCorrugatedPanel($leftX + 10, $midY, $boxW - 6, 23.0, 14, $greyFill);
        $this->line($leftX + 10, $midY + 6, $leftX + 4 + $boxW, $midY + 6, $ink, 0.5);
        $this->line($leftX + 10, $midY + 17, $leftX + 4 + $boxW, $midY + 17, $ink, 0.5);

        $this->text($rightX + 6, $midY - 3, 'Roof', 7.5, false, $ink);
        $this->drawCorrugatedPanel($rightX - 10, $midY, $boxW - 6, 23.0, 14, $greyFill);

        // 3. Bottom Diagrams Row: Rear | In side | Front
        $botY = $paneY + 150;

        // Rear (double door box)
        $rearX = $paneX + 46;
        $rearW = 42.0;
        $rearH = 38.0;
        $this->textCentered($rearX + ($rearW / 2), $botY - 4, 'Rear', 7.5, false, $ink);
        $this->rect($rearX, $botY, $rearW, $rearH, $greyFill, $ink, 0.85);
        $this->line($rearX + ($rearW / 2), $botY, $rearX + ($rearW / 2), $botY + $rearH, $ink, 0.85);
        // Door hinges/lock bars & chassis bumper
        $this->rect($rearX + 4, $botY + 3, 13, 15, $lightGrey, $ink, 0.55);
        $this->rect($rearX + 25, $botY + 3, 13, 15, $lightGrey, $ink, 0.55);
        $this->rect($rearX - 2, $botY + $rearH + 2, $rearW + 4, 4, $lightGrey, $ink, 0.7);
        $this->circle($rearX + ($rearW / 2), $botY + $rearH + 10, 5.5, $greyFill, $ink, 0.85);

        // In side (open container interior perspective with open left/right doors)
        $inX = $paneX + 132;
        $inW = 88.0;
        $inH = 44.0;
        $doorFlapW = 24.0;
        $this->textCentered($inX + ($inW / 2), $botY - 4, 'In side', 7.5, false, $ink);
        // Left open door wing
        $this->polygon([
            [$inX, $botY],
            [$inX - $doorFlapW, $botY + 6],
            [$inX - $doorFlapW, $botY + $inH + 5],
            [$inX, $botY + $inH],
        ], $greyFill, $ink, 0.75);
        // Right open door wing
        $this->polygon([
            [$inX + $inW, $botY],
            [$inX + $inW + $doorFlapW, $botY + 6],
            [$inX + $inW + $doorFlapW, $botY + $inH + 5],
            [$inX + $inW, $botY + $inH],
        ], $greyFill, $ink, 0.75);
        // Main interior rectangle
        $this->rect($inX, $botY, $inW, $inH, '0.96 0.97 0.98', $ink, 0.85);
        // Inner back wall trapezoid + ceiling/floor perspective ribs
        $ix1 = $inX + 18;
        $ix2 = $inX + $inW - 18;
        $iy1 = $botY + 10;
        $iy2 = $botY + $inH - 12;
        $this->rect($ix1, $iy1, $ix2 - $ix1, $iy2 - $iy1, $greyFill, $ink, 0.7);
        $this->line($inX, $botY, $ix1, $iy1, $ink, 0.65);
        $this->line($inX + $inW, $botY, $ix2, $iy1, $ink, 0.65);
        $this->line($inX, $botY + $inH, $ix1, $iy2, $ink, 0.65);
        $this->line($inX + $inW, $botY + $inH, $ix2, $iy2, $ink, 0.65);
        // Floor perspective lines
        for ($k = 1; $k <= 4; $k++) {
            $t = $k / 5.0;
            $this->line($ix1 + ($ix2 - $ix1) * $t, $iy2, $inX + $inW * $t, $botY + $inH, '0.35 0.38 0.42', 0.45);
        }

        // Front (corrugated front wall)
        $frontX = $paneX + $paneW - 44 - 40;
        $frontW = 40.0;
        $frontH = 38.0;
        $this->textCentered($frontX + ($frontW / 2), $botY - 4, 'Front', 7.5, false, $ink);
        $this->drawCorrugatedPanel($frontX, $botY, $frontW, $frontH, 7, $greyFill);
        $this->rect($frontX - 2, $botY + $frontH + 3, $frontW + 4, 8, $greyFill, $ink, 0.7);
        $this->rect($frontX + 2, $botY + $frontH + 5, $frontW - 4, 4, $lightGrey, $ink, 0.55);

        // 4. Damage Code Legend
        $dmgY = $paneY + 236;
        $this->text($paneX + 14, $dmgY, 'Damage Code', 8.5, true, $ink);

        $col1 = ['BT = Bent', 'BR = Broken', 'CR = Crack', 'CT = Contamination'];
        $col2 = ['CU = Cut', 'DT = Dent', 'HL = Hole', 'MS = Missing'];
        $col3 = ['CO = Corroded', 'OR = Odor'];

        foreach ($col1 as $i => $lbl) {
            $this->text($paneX + 18, $dmgY + 14 + ($i * 13.5), $lbl, 7.5, false, $ink);
        }
        foreach ($col2 as $i => $lbl) {
            $this->text($paneX + 130, $dmgY + 14 + ($i * 13.5), $lbl, 7.5, false, $ink);
        }
        foreach ($col3 as $i => $lbl) {
            $this->text($paneX + 225, $dmgY + 14 + ($i * 13.5), $lbl, 7.5, false, $ink);
        }
    }

    public static function resolvePaperSpec(string $paper = 'a4'): array
    {
        $key = strtolower(trim($paper));
        return match ($key) {
            'a5' => [
                'key' => 'a5',
                'label' => 'A5 Landscape (210 x 148 mm)',
                'width' => 595.28,
                'height' => 419.53,
                'margin' => 22.0,
                'tag' => 'A5',
            ],
            'half_f4', 'set_f4', 'setengah_f4', '1/2_f4', 'f4_half' => [
                'key' => 'half_f4',
                'label' => '1/2 F4 / Setengah F4 (215 x 165 mm)',
                'width' => 609.45,
                'height' => 467.72,
                'margin' => 24.0,
                'tag' => 'SetF4',
            ],
            'f4', 'folio' => [
                'key' => 'f4',
                'label' => 'F4 Landscape (330 x 215 mm)',
                'width' => 935.43,
                'height' => 609.45,
                'margin' => 36.0,
                'tag' => 'F4',
            ],
            default => [
                'key' => 'a4',
                'label' => 'A4 Landscape (297 x 210 mm)',
                'width' => 841.89,
                'height' => 595.28,
                'margin' => 36.0,
                'tag' => 'A4',
            ],
        };
    }

    public function output(?string $paper = null): string
    {
        $pageW = $this->width;
        $pageH = $this->height;
        $contentStream = $this->stream;

        if ($paper !== null) {
            $spec = self::resolvePaperSpec($paper);
            if (abs($spec['width'] - $this->width) > 0.5 || abs($spec['height'] - $this->height) > 0.5) {
                $pageW = $spec['width'];
                $pageH = $spec['height'];
                $targetMargin = $spec['margin'];

                $canonicalW = $this->width - 72.0;   // 769.89 pt
                $canonicalH = $this->height - 72.0;  // 523.28 pt
                $usableW = $pageW - (2.0 * $targetMargin);
                $usableH = $pageH - (2.0 * $targetMargin);

                $scale = min($usableW / $canonicalW, $usableH / $canonicalH);
                $tx = ($pageW / 2.0) - ($scale * ($this->width / 2.0));
                $ty = ($pageH / 2.0) - ($scale * ($this->height / 2.0));

                $contentStream = sprintf("q\n%.5f 0 0 %.5f %.3f %.3f cm\n", $scale, $scale, $tx, $ty)
                    . $this->stream
                    . "Q\n";
            }
        }

        $objects = [];
        $objects[] = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
        $objects[] = "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";
        $objects[] = sprintf(
            "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2f %.2f] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>\nendobj\n",
            $pageW,
            $pageH
        );
        $objects[] = "4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>\nendobj\n";
        $objects[] = "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>\nendobj\n";
        $objects[] = sprintf(
            "6 0 obj\n<< /Length %d >>\nstream\n%sendstream\nendobj\n",
            strlen($contentStream),
            $contentStream
        );

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $obj) {
            $offsets[] = strlen($pdf);
            $pdf .= $obj;
        }

        $xrefOffset = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 {$count}\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i < $count; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size {$count} /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF\n";

        return $pdf;
    }

    /**
     * Build the official Landscape Equipment Interchange Receipt (EIR) PDF (A4, A5, 1/2 F4, F4).
     */
    public static function buildMovementDocument(array $record, string $mode = 'delivery', string $paper = 'a4'): string
    {
        // A4 Landscape dimensions (841.89 x 595.28 pt)
        $pdf = new self(841.89, 595.28);
        $isReceiving = ($mode === 'receiving');
        $isDelivery = !$isReceiving;

        $ink = '0.06 0.08 0.12';
        $navy = '0.06 0.16 0.48';
        $muted = '0.32 0.36 0.42';

        // Resolve requested EIR field mappings
        $roVal = trim((string) ($record['ro_number'] ?? ''));
        $doVal = trim((string) ($record['do_number'] ?? ''));
        $cleanRo = ($roVal !== '' && $roVal !== '-') ? $roVal : '';
        $cleanDo = ($doVal !== '' && $doVal !== '-') ? $doVal : '';

        $rawStatus = strtoupper(trim((string) ($record['status'] ?? '')));
        $isEmptyContainer = str_contains($rawStatus, 'EMPTY') || str_contains($rawStatus, 'MT') || str_contains($rawStatus, 'KOSONG');

        // 1. BKG / BL/JO #: Nomor RO atau DO
        if ($isEmptyContainer) {
            $bkgNumber = $cleanRo !== '' ? $cleanRo : ($cleanDo !== '' ? $cleanDo : '-');
        } else {
            $bkgNumber = $cleanDo !== '' ? $cleanDo : ($cleanRo !== '' ? $cleanRo : '-');
        }
        if ($cleanRo !== '' && $cleanDo !== '' && $cleanRo !== $cleanDo) {
            $bkgNumber = $isEmptyContainer ? "{$cleanRo} / {$cleanDo}" : "{$cleanDo} / {$cleanRo}";
        }

        // 2. Ownership: Customer name
        $ownership = trim((string) ($record['customer_name'] ?? $record['customer'] ?? '-')) ?: '-';

        // 3. Activity Code: EMPTY -> MT OUT, FULL -> FULL OUT (or MT IN / FULL IN for Receiving)
        if ($isReceiving) {
            $activityCode = $isEmptyContainer ? 'MT IN' : 'FULL IN';
        } else {
            $activityCode = $isEmptyContainer ? 'MT OUT' : 'FULL OUT';
        }

        // 4. Depot / Terminal: Depo CSS
        $depotName = 'Depo CSS';

        // 5. Weight: tare weight dari size container (dalam Ton)
        $weightTon = '';
        if (isset($record['tare_weight_ton']) && $record['tare_weight_ton'] !== '' && $record['tare_weight_ton'] !== null) {
            $numTon = (float) $record['tare_weight_ton'];
            if ($numTon > 0) {
                $weightTon = number_format($numTon, 2, '.', '');
            }
        }
        if ($weightTon === '' && !empty($record['tare_weight'])) {
            if (preg_match('/([\d,\.]+)\s*kg/i', (string) $record['tare_weight'], $m)) {
                $kg = (float) str_replace(',', '', $m[1]);
                if ($kg > 0) {
                    $weightTon = number_format($kg / 1000, 2, '.', '');
                }
            }
        }
        if ($weightTon === '' && !empty($record['tonase']) && $record['tonase'] !== '-') {
            $weightTon = trim((string) $record['tonase']);
        }
        if ($weightTon === '') {
            $weightTon = '-';
        }

        // 6. Remarks: nomor polisi dan waktu keluar
        $nopol = trim((string) ($record['nomor_polisi'] ?? $record['truck_nopol'] ?? '-')) ?: '-';
        $tanggal = trim((string) ($record['tanggal'] ?? date('Y-m-d')));
        $jamGate = $isReceiving
            ? trim((string) ($record['jam_in'] ?? $record['jam_in_out'] ?? '-'))
            : trim((string) ($record['jam_out'] ?? $record['jam_in_out'] ?? '-'));
        $waktuKeluarDisplay = trim($tanggal . ($jamGate !== '' && $jamGate !== '-' ? ' ' . $jamGate : ''));
        $rawKet = trim((string) ($record['keterangan'] ?? ''));

        $containerNo = trim((string) ($record['container_number'] ?? '-')) ?: '-';
        $sizeRaw = trim((string) ($record['size'] ?? '-'));
        $typeRaw = trim((string) ($record['type_code'] ?? ''));
        $sizeTypeDisplay = ($typeRaw !== '' && $typeRaw !== $sizeRaw) ? "{$sizeRaw} / {$typeRaw}" : $sizeRaw;
        $vessel = trim((string) ($record['vessel'] ?? $record['vessel_voyage'] ?? '-')) ?: '-';
        $commodity = trim((string) ($record['group_box'] ?? '-')) ?: '-';
        $sealNo = trim((string) ($record['seal'] ?? '-')) ?: '-';
        $eirRef = !empty($record['id']) ? 'CSS/' . ($isDelivery ? 'OUT' : 'IN') . '/' . str_pad((string) $record['id'], 5, '0', STR_PAD_LEFT) : '';

        // Format date dd-mm-YYYY for neat display if Y-m-d
        $dateFormatted = $tanggal;
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            $ts = strtotime($tanggal);
            if ($ts) {
                $dateFormatted = date('d/m/Y', $ts);
            }
        }

        // ============================================================
        // A. TOP HEADER BAR (y: 36 .. 82)
        // ============================================================
        $marginX = 36.0;
        $totalW = 769.89; // ends at 805.89
        $xEnd = $marginX + $totalW;

        $hdrY = 36.0;
        $hdrH = 46.0;
        $pdf->rect($marginX, $hdrY, $totalW, $hdrH, '1 1 1', $ink, 1.15);

        $hCol1End = 224.0;
        $hCol2End = 472.0;
        $hCol3End = 642.0;

        $pdf->line($hCol1End, $hdrY, $hCol1End, $hdrY + $hdrH, $ink, 1.0);
        $pdf->line($hCol2End, $hdrY, $hCol2End, $hdrY + $hdrH, $ink, 1.0);
        $pdf->line($hCol3End, $hdrY, $hCol3End, $hdrY + $hdrH, $ink, 1.0);

        // Col 1: Logo + Company Name
        $pdf->drawCssLogoMark($marginX + 10, $hdrY + 13, 19.0);
        $pdf->text($marginX + 36, $hdrY + 26.5, 'PT. CIPTA SINERGI SEJAHTERA', 8.3, true, $navy);

        // Col 2: Title
        $pdf->textCentered(($hCol1End + $hCol2End) / 2, $hdrY + 26.5, 'EQUIPMENT INTERCHANGE RECEIPT (EIR)', 9.3, true, $ink);

        // Col 3: EIR Number
        $pdf->text($hCol2End + 10, $hdrY + 26.5, 'EIR :', 9.5, true, $ink);
        if ($eirRef !== '') {
            $pdf->text($hCol2End + 38, $hdrY + 26.5, $eirRef, 9.0, true, $navy);
        }

        // Col 4: [ ] IN   [ ] OUT
        $pdf->checkbox($hCol3End + 22, $hdrY + 16, 13.5, $isReceiving);
        $pdf->text($hCol3End + 41, $hdrY + 26.5, 'IN', 9.2, true, $ink);
        $pdf->checkbox($hCol3End + 82, $hdrY + 16, 13.5, $isDelivery);
        $pdf->text($hCol3End + 101, $hdrY + 26.5, 'OUT', 9.2, true, $ink);

        // ============================================================
        // B. TOP DETAILS GRID (5 rows x 23pt = 115pt; y: 86 .. 201)
        // ============================================================
        $gridY = 86.0;
        $rowH = 23.0;
        $gridH = $rowH * 5;
        $midX = 390.0;

        $leftLblEnd = 124.0;
        $rightLblEnd = 482.0;
        $rightMid1 = 600.0; // Adm In | Field
        $rightMid2 = 668.0; // Field/POL/POD/Weight | Value

        $pdf->rect($marginX, $gridY, $totalW, $gridH, '1 1 1', $ink, 1.15);

        // Vertical lines in Top Grid
        $pdf->line($leftLblEnd, $gridY, $leftLblEnd, $gridY + $gridH, $ink, 0.9);
        $pdf->line($midX, $gridY, $midX, $gridY + $gridH, $ink, 1.1);
        $pdf->line($rightLblEnd, $gridY, $rightLblEnd, $gridY + $gridH, $ink, 0.9);
        $pdf->line($rightMid1, $gridY, $rightMid1, $gridY + $gridH, $ink, 0.9);
        $pdf->line($rightMid2, $gridY, $rightMid2, $gridY + $gridH, $ink, 0.9);

        // Horizontal lines in Top Grid (note Release Time merges rows 1 & 2 between $midX and $rightLblEnd)
        for ($r = 1; $r <= 4; $r++) {
            $yy = $gridY + ($r * $rowH);
            if ($r === 1) {
                $pdf->line($marginX, $yy, $midX, $yy, $ink, 0.85);
                $pdf->line($rightLblEnd, $yy, $xEnd, $yy, $ink, 0.85);
            } else {
                $pdf->line($marginX, $yy, $xEnd, $yy, $ink, 0.85);
            }
        }

        // Left Grid Content
        $leftRows = [
            ['BKG / BL/JO #', $bkgNumber, false],
            ['Container No.', $containerNo, true],
            ['Size / Type', $sizeTypeDisplay, false],
            ['Vessel', $vessel, false],
            ['Date', $dateFormatted, false],
        ];
        foreach ($leftRows as $idx => [$lbl, $val, $isBoldVal]) {
            $ty = $gridY + ($idx * $rowH) + 15.0;
            $pdf->textCentered(($marginX + $leftLblEnd) / 2, $ty, $lbl, 8.2, true, $ink);
            $pdf->text($leftLblEnd + 8, $ty, mb_strimwidth($val, 0, 44, '...'), $isBoldVal ? 9.5 : 8.8, $isBoldVal, $ink);
        }

        // Right Grid Content
        // Row 1-2: Release Time | Adm In | Field | Adm Out
        $pdf->textCentered(($midX + $rightLblEnd) / 2, $gridY + $rowH + 3.5, 'Release Time', 8.2, true, $ink);
        $pdf->textCentered(($rightLblEnd + $rightMid1) / 2, $gridY + 15.0, 'Adm In', 8.2, true, $ink);
        $pdf->textCentered(($rightMid1 + $rightMid2) / 2, $gridY + 15.0, 'Field', 8.2, true, $ink);
        $pdf->textCentered(($rightMid2 + $xEnd) / 2, $gridY + 15.0, 'Adm Out', 8.2, true, $ink);

        if ($isReceiving && $jamGate !== '' && $jamGate !== '-') {
            $pdf->textCentered(($rightLblEnd + $rightMid1) / 2, $gridY + $rowH + 15.0, $jamGate, 8.5, false, $ink);
        } elseif ($isDelivery && $jamGate !== '' && $jamGate !== '-') {
            $pdf->textCentered(($rightMid2 + $xEnd) / 2, $gridY + $rowH + 15.0, $jamGate, 8.5, false, $ink);
        }

        // Row 3: Ownership | POL
        $r3Y = $gridY + (2 * $rowH) + 15.0;
        $pdf->textCentered(($midX + $rightLblEnd) / 2, $r3Y, 'Ownership', 8.2, true, $ink);
        $pdf->text($rightLblEnd + 7, $r3Y, mb_strimwidth($ownership, 0, 21, '...'), 8.6, false, $ink);
        $pdf->text($rightMid1 + 6, $r3Y, 'POL', 8.2, true, $ink);

        // Row 4: Commodity | POD
        $r4Y = $gridY + (3 * $rowH) + 15.0;
        $pdf->textCentered(($midX + $rightLblEnd) / 2, $r4Y, 'Commodity', 8.2, true, $ink);
        $pdf->text($rightLblEnd + 7, $r4Y, mb_strimwidth($commodity, 0, 21, '...'), 8.6, false, $ink);
        $pdf->text($rightMid1 + 6, $r4Y, 'POD', 8.2, true, $ink);

        // Row 5: Activity Code | Weight | Ton
        $r5Y = $gridY + (4 * $rowH) + 15.0;
        $pdf->textCentered(($midX + $rightLblEnd) / 2, $r5Y, 'Activity Code', 8.2, true, $ink);
        $pdf->text($rightLblEnd + 7, $r5Y, $activityCode, 8.8, true, $ink);
        $pdf->text($rightMid1 + 6, $r5Y, 'Weight', 8.2, true, $ink);
        $pdf->text($rightMid2 + 8, $r5Y, $weightTon, 8.8, true, $ink);
        $pdf->textRight($xEnd - 8, $r5Y, 'Ton', 8.4, true, $ink);

        // ============================================================
        // C. BOTTOM SPLIT: DIAGRAMS LEFT | DEPOT, REMARK, SEAL, SIG RIGHT
        // ============================================================
        $botStartY = $gridY + $gridH; // 201.0
        $botEndY = 559.28;
        $botH = $botEndY - $botStartY;

        $pdf->rect($marginX, $botStartY, $totalW, $botH, null, $ink, 1.15);
        $pdf->line($midX, $botStartY, $midX, $botEndY, $ink, 1.1);

        // Draw Container Inspection Diagrams + Damage Code on Left
        $pdf->drawEirContainerDiagrams($marginX, $botStartY, $midX - $marginX);

        // Right Bottom Sub-grid
        $depotRowH = 24.0;
        $sealRowY = 420.0;
        $sealRowH = 24.0;
        $sigTopY = $sealRowY + $sealRowH; // 444.0

        // Row 1: Depot / Terminal | Depo CSS | H. Eq #
        $pdf->line($midX, $botStartY + $depotRowH, $xEnd, $botStartY + $depotRowH, $ink, 0.9);
        $pdf->line($rightLblEnd, $botStartY, $rightLblEnd, $botStartY + $depotRowH, $ink, 0.9);
        $heqLblX = 646.0;
        $heqValX = 710.0;
        $pdf->line($heqLblX, $botStartY, $heqLblX, $botStartY + $depotRowH, $ink, 0.9);
        $pdf->line($heqValX, $botStartY, $heqValX, $botStartY + $depotRowH, $ink, 0.9);

        $depotTy = $botStartY + 15.5;
        $pdf->textCentered(($midX + $rightLblEnd) / 2, $depotTy, 'Depot / Terminal', 8.0, true, $ink);
        $pdf->text($rightLblEnd + 8, $depotTy, $depotName, 8.8, true, $ink);
        $pdf->textCentered(($heqLblX + $heqValX) / 2, $depotTy, 'H. Eq #', 8.2, true, $ink);

        // Row 2: Remark + Dotted Lines + Nopol & Waktu Keluar
        $remarkTop = $botStartY + $depotRowH;
        $pdf->text($midX + 10, $remarkTop + 17, 'Remark', 8.2, true, $ink);

        $dotStartX = 472.0;
        $dotEndX = $xEnd - 18.0;
        $firstDotY = $remarkTop + 20.0;
        $dotGap = 18.0;
        for ($i = 0; $i < 9; $i++) {
            $dy = $firstDotY + ($i * $dotGap);
            if ($dy < $sealRowY - 8) {
                $pdf->dashedLine($dotStartX, $dy, $dotEndX, $dy, $muted, 0.65);
            }
        }

        // Write Remark Line 1: No. Polisi & Waktu Keluar
        $remarkLine1 = "No. Polisi: {$nopol}   |   Waktu " . ($isReceiving ? 'Masuk' : 'Keluar') . ": {$waktuKeluarDisplay}";
        $pdf->text($dotStartX + 2, $firstDotY - 3.5, mb_strimwidth($remarkLine1, 0, 62, '...'), 8.4, true, $ink);

        if ($rawKet !== '' && $rawKet !== '-' && $rawKet !== 'Gate-Out Delivery keluar depo.' && $rawKet !== 'Gate-Out Delivery dari Depo CSS') {
            $pdf->text($dotStartX + 2, $firstDotY + $dotGap - 3.5, mb_strimwidth('Catatan: ' . $rawKet, 0, 64, '...'), 8.2, false, $ink);
        }

        // Row 3: Seal No. | value | Padlock [ ] | Screw [ ]
        $pdf->line($midX, $sealRowY, $xEnd, $sealRowY, $ink, 0.9);
        $pdf->line($midX, $sigTopY, $xEnd, $sigTopY, $ink, 0.9);

        $sealValX = 450.0;
        $padlockColX = 626.0;
        $screwColX = 716.0;
        $pdf->line($sealValX, $sealRowY, $sealValX, $sigTopY, $ink, 0.9);
        $pdf->line($padlockColX, $sealRowY, $padlockColX, $sigTopY, $ink, 0.9);
        $pdf->line($screwColX, $sealRowY, $screwColX, $sigTopY, $ink, 0.9);

        $sealTy = $sealRowY + 15.5;
        $pdf->textCentered(($midX + $sealValX) / 2, $sealTy, 'Seal No.', 8.2, true, $ink);
        $pdf->text($sealValX + 8, $sealTy, mb_strimwidth($sealNo, 0, 28, '...'), 8.8, true, $ink);

        $pdf->text($padlockColX + 10, $sealTy, 'Padlock', 8.2, true, $ink);
        $pdf->checkbox($padlockColX + 60, $sealRowY + 5.5, 13.0, false);

        $pdf->text($screwColX + 12, $sealTy, 'Screw', 8.2, true, $ink);
        $pdf->checkbox($screwColX + 56, $sealRowY + 5.5, 13.0, false);

        // Row 4: CUSTOMER | CIPTA SINERGI SEJAHTERA Signatures
        $leftSigCenter = ($midX + 590.0) / 2;
        $rightSigCenter = (590.0 + $xEnd) / 2;
        $pdf->textCentered($leftSigCenter, $sigTopY + 18, 'CUSTOMER', 8.5, true, $ink);
        $pdf->textCentered($rightSigCenter, $sigTopY + 18, 'CIPTA SINERGI SEJAHTERA', 8.5, true, $ink);

        $sigParenY = $botEndY - 12.0;
        $pdf->textCentered($leftSigCenter, $sigParenY, '(                                   )', 9.0, false, $ink);
        $pdf->textCentered($rightSigCenter, $sigParenY, '(                                   )', 9.0, false, $ink);

        return $pdf->output($paper);
    }

    /**
     * Build a multi-page A4 Landscape Container Washing Report PDF.
     */
    public static function buildWashingReportDocument(array $rows, array $filterMeta = []): string
    {
        $pageW = 841.89;
        $pageH = 595.28;
        $pdf = new self($pageW, $pageH);

        $margin = 30.0;
        $totalW = $pageW - (2.0 * $margin); // 781.89
        $xEnd = $margin + $totalW;

        $ink = '0.07 0.09 0.14';
        $navy = '0.06 0.16 0.48';
        $muted = '0.35 0.40 0.48';
        $border = '0.78 0.82 0.88';

        $includeTariff = (bool) ($filterMeta['include_tariff'] ?? false);
        $grandTotalCost = (float) ($filterMeta['grand_total_cost'] ?? 0.0);
        if ($includeTariff && $grandTotalCost <= 0 && !empty($rows)) {
            $grandTotalCost = array_sum(array_map(fn ($r) => (float) ($r['tariff_rate'] ?? 0), $rows));
        }
        $formatRp = static function (float $amount): string {
            return 'Rp ' . number_format($amount, 0, ',', '.');
        };

        // Column widths summing to 781.89 pt (without ID column)
        if ($includeTariff) {
            $cols = [
                ['label' => 'No', 'w' => 26.0, 'align' => 'left'],
                ['label' => 'No. Kontainer', 'w' => 94.0, 'align' => 'left'],
                ['label' => 'Ukuran', 'w' => 48.0, 'align' => 'left'],
                ['label' => 'Customer', 'w' => 126.0, 'align' => 'left'],
                ['label' => 'PIC Team Washing', 'w' => 128.0, 'align' => 'left'],
                ['label' => 'Tipe Washing', 'w' => 86.0, 'align' => 'left'],
                ['label' => 'Cleaning', 'w' => 58.0, 'align' => 'left'],
                ['label' => 'Tanggal Washing', 'w' => 125.89, 'align' => 'left'],
                ['label' => 'Tarif (Rp)', 'w' => 90.0, 'align' => 'right'],
            ];
        } else {
            $cols = [
                ['label' => 'No', 'w' => 30.0, 'align' => 'left'],
                ['label' => 'No. Kontainer', 'w' => 106.0, 'align' => 'left'],
                ['label' => 'Ukuran', 'w' => 56.0, 'align' => 'left'],
                ['label' => 'Customer', 'w' => 148.0, 'align' => 'left'],
                ['label' => 'PIC Team Washing', 'w' => 152.0, 'align' => 'left'],
                ['label' => 'Tipe Washing', 'w' => 96.0, 'align' => 'left'],
                ['label' => 'Tipe Cleaning', 'w' => 72.0, 'align' => 'left'],
                ['label' => 'Tanggal Washing', 'w' => 121.89, 'align' => 'left'],
            ];
        }

        $totalRows = count($rows);
        $onChassis = count(array_filter($rows, fn ($r) => ($r['type_washing'] ?? '') === 'on chassis'));
        $onYard = count(array_filter($rows, fn ($r) => ($r['type_washing'] ?? '') === 'on container yard'));
        $sapu = count(array_filter($rows, fn ($r) => ($r['type_cleaning'] ?? '') === 'sapu'));
        $cuci = count(array_filter($rows, fn ($r) => ($r['type_cleaning'] ?? '') === 'cuci'));

        $filterSummary = trim((string) ($filterMeta['summary'] ?? 'Semua Data (Tanpa Filter)'));
        $printedAt = date('d/m/Y H:i:s') . ' WIB';

        $logoPath = function_exists('public_path')
            ? public_path('images/css-logo.png')
            : (__DIR__ . '/../../public/images/css-logo.png');

        $drawPageHeader = function (bool $isFirstPage) use ($pdf, $margin, $totalW, $xEnd, $ink, $navy, $muted, $border, $filterSummary, $printedAt, $totalRows, $onChassis, $onYard, $sapu, $cuci, $cols, $logoPath, $includeTariff, $grandTotalCost, $formatRp): float {
            $y = 28.0;
            // Top bar
            $pdf->rect($margin, $y, $totalW, 44.0, '0.97 0.98 1.00', $navy, 1.0);
            if (!$pdf->drawImage('Im1', $margin + 9, $y + 8, 28.0, 28.0, $logoPath, [247, 250, 255])) {
                $pdf->drawCssLogoMark($margin + 10, $y + 12, 18.0);
            }
            $pdf->text($margin + 44, $y + 21, 'PT. CIPTA SINERGI SEJAHTERA - DEPO KONTAINER', 9.5, true, $navy);
            $pdf->text($margin + 44, $y + 34, 'LAPORAN DATA CONTAINER WASHING & CLEANING', 8.5, true, $ink);
            $pdf->textRight($xEnd - 10, $y + 21, 'Dicetak: ' . $printedAt, 7.8, false, $muted);
            $pdf->textRight($xEnd - 10, $y + 34, 'Filter: ' . mb_strimwidth($filterSummary, 0, 58, '...'), 7.8, false, $navy);

            $y += 50.0;

            if ($isFirstPage) {
                $kpiText = sprintf(
                    'Ringkasan Data (%d record):   On Chassis: %d   |   On Container Yard: %d   |   Sapu: %d   |   Cuci: %d',
                    $totalRows,
                    $onChassis,
                    $onYard,
                    $sapu,
                    $cuci
                );
                if ($includeTariff) {
                    $kpiText .= '   |   Total Biaya: ' . $formatRp($grandTotalCost);
                }
                $pdf->rect($margin, $y, $totalW, 20.0, '0.94 0.96 0.99', $border, 0.7);
                $pdf->text($margin + 10, $y + 13.0, mb_strimwidth($kpiText, 0, 145, '...'), 7.9, true, $ink);
                $y += 26.0;
            }

            // Table Header Row
            $hdrH = 22.0;
            $pdf->rect($margin, $y, $totalW, $hdrH, '0.12 0.22 0.50', $navy, 0.8);
            $cx = $margin;
            foreach ($cols as $idx => $col) {
                if ($idx > 0) {
                    $pdf->line($cx, $y, $cx, $y + $hdrH, '0.32 0.42 0.70', 0.6);
                }
                if (($col['align'] ?? 'left') === 'right') {
                    $pdf->textRight($cx + $col['w'] - 5, $y + 14.0, $col['label'], 7.6, true, '1 1 1');
                } else {
                    $pdf->text($cx + 5, $y + 14.0, $col['label'], 7.6, true, '1 1 1');
                }
                $cx += $col['w'];
            }

            return $y + $hdrH;
        };

        $y = $drawPageHeader(true);
        $maxY = $pageH - 42.0; // leave room for footer
        $rowH = 21.0;

        if ($totalRows === 0) {
            $pdf->rect($margin, $y, $totalW, 34.0, '1 1 1', $border, 0.6);
            $pdf->textCentered($margin + ($totalW / 2), $y + 20.0, 'Tidak ada data Container Washing yang sesuai filter.', 9.0, false, $muted);
        } else {
            foreach ($rows as $idx => $item) {
                if ($y + $rowH > $maxY) {
                    $pdf->nextPage();
                    $y = $drawPageHeader(false);
                }

                $bg = ($idx % 2 === 0) ? '1 1 1' : '0.97 0.98 0.99';
                $pdf->rect($margin, $y, $totalW, $rowH, $bg, $border, 0.5);

                $twLabel = (($item['type_washing'] ?? '') === 'on chassis') ? 'On Chassis' : 'On Container Yard';
                $tcRaw = (string) ($item['type_cleaning'] ?? '-');
                $tcLabel = ucfirst($tcRaw ?: '-');

                $cells = [
                    (string) ($idx + 1),
                    mb_strimwidth((string) ($item['container_number'] ?? '-'), 0, $includeTariff ? 15 : 18, '...'),
                    mb_strimwidth((string) ($item['size'] ?? '-'), 0, 8, '...'),
                    mb_strimwidth((string) ($item['customer'] ?? '-'), 0, $includeTariff ? 20 : 24, '...'),
                    mb_strimwidth((string) ($item['pic_name'] ?? '-'), 0, $includeTariff ? 20 : 25, '...'),
                    $twLabel,
                    $tcLabel,
                    mb_strimwidth((string) ($item['washing_date_display'] ?? '-'), 0, 22, '...'),
                ];
                if ($includeTariff) {
                    $cells[] = $formatRp((float) ($item['tariff_rate'] ?? 0));
                }

                $cx = $margin;
                foreach ($cols as $cIdx => $col) {
                    if ($cIdx > 0) {
                        $pdf->line($cx, $y, $cx, $y + $rowH, $border, 0.45);
                    }
                    $isRight = (($col['align'] ?? 'left') === 'right');
                    $isBoldCell = ($cIdx === 1) || $isRight;
                    $cellColor = ($cIdx === 1 || $isRight) ? $navy : $ink;
                    if ($isRight) {
                        $pdf->textRight($cx + $col['w'] - 5, $y + 13.5, $cells[$cIdx], 7.4, $isBoldCell, $cellColor);
                    } else {
                        $pdf->text($cx + 5, $y + 13.5, $cells[$cIdx], 7.4, $isBoldCell, $cellColor);
                    }
                    $cx += $col['w'];
                }

                $y += $rowH;
            }

            if ($includeTariff) {
                $mainGtH = 22.0;
                if ($y + $mainGtH > $maxY) {
                    $pdf->nextPage();
                    $y = $drawPageHeader(false);
                }
                $tariffColW = $cols[count($cols) - 1]['w'];
                $labelW = $totalW - $tariffColW;
                $pdf->rect($margin, $y, $totalW, $mainGtH, '0.88 0.91 0.98', $navy, 0.7);
                $pdf->textRight($margin + $labelW - 10.0, $y + 14.0, 'TOTAL BIAYA WASHING KESELURUHAN', 8.0, true, $navy);
                $pdf->line($margin + $labelW, $y, $margin + $labelW, $y + $mainGtH, $navy, 0.5);
                $pdf->textRight($margin + $totalW - 5.0, $y + 14.0, $formatRp($grandTotalCost), 8.0, true, $navy);
                $y += $mainGtH;
            }
        }

        // =====================================================================
        // Bagian Setelah Data: Lampiran Dokumentasi File & Gambar (Before, After & Box)
        // =====================================================================
        $includeImages = !array_key_exists('include_images', $filterMeta) || (bool) $filterMeta['include_images'];
        if ($includeImages) {
            $rowsWithFiles = array_values(array_filter($rows, fn ($r) => !empty($r['files'])));

        $drawAttachmentSectionHeader = function () use ($pdf, $margin, $totalW, $navy, &$y): void {
            $pdf->rect($margin, $y, $totalW, 22.0, '0.06 0.46 0.43', $navy, 0.8);
            $pdf->text($margin + 8, $y + 14.5, 'LAMPIRAN DOKUMENTASI FILE & GAMBAR WASHING (BEFORE, AFTER & FISIK BOX)', 8.2, true, '1 1 1');
            $y += 26.0;
        };

        $y += 14.0;
        if ($y + 60.0 > $maxY) {
            $pdf->nextPage();
            $y = 28.0;
        }
        $drawAttachmentSectionHeader();

        if (empty($rowsWithFiles)) {
            $pdf->rect($margin, $y, $totalW, 28.0, '1 1 1', $border, 0.6);
            $pdf->textCentered($margin + ($totalW / 2), $y + 17.0, 'Belum ada file atau gambar dokumentasi (Before / After / Box) yang diunggah untuk data terfilter.', 8.0, false, $muted);
            $y += 32.0;
        } else {
            $stageDefinitions = [
                'before' => ['title' => 'BEFORE WASHING', 'bg' => '0.99 0.96 0.88', 'fg' => '0.57 0.25 0.05'],
                'after'  => ['title' => 'AFTER WASHING',  'bg' => '0.90 0.98 0.94', 'fg' => '0.04 0.47 0.34'],
                'box'    => ['title' => 'FISIK BOX CONTAINER', 'bg' => '0.93 0.95 1.00', 'fg' => '0.19 0.20 0.58'],
            ];

            // 2x2 grid per page (1 Container Number = 1 Page) with 16:9 enlarged images (320 x 180 pt)
            $gapX = 12.0;
            $gapY = 8.0;
            $cardW = ($totalW - $gapX) / 2.0; // 384.94 pt
            $imgW = 320.0;                   // 16:9 width
            $imgH = 180.0;                   // 16:9 height (320 * 9 / 16 = 180)
            $stageHdrH = 16.0;
            $cardH = $stageHdrH + 6.0 + $imgH + 22.0; // 224.0 pt

            $drawRecordHeader = function (array $item, bool $isContinuation = false) use ($pdf, $margin, $totalW, $border, $navy, &$y): void {
                $pdf->rect($margin, $y, $totalW, 22.0, '0.94 0.96 0.99', $border, 0.7);
                $suffix = $isContinuation ? ' (Lanjutan)' : '';
                $recHeader = sprintf(
                    '%s%s  (%s • %s)   |   PIC: %s   |   Tanggal: %s',
                    (string) ($item['container_number'] ?? '-'),
                    $suffix,
                    (string) ($item['size'] ?? '-'),
                    (string) ($item['customer'] ?? '-'),
                    (string) ($item['pic_name'] ?? '-'),
                    (string) ($item['washing_date_display'] ?? '-')
                );
                $pdf->text($margin + 8, $y + 14.0, mb_strimwidth($recHeader, 0, 128, '...'), 8.2, true, $navy);
                $y += 26.0;
            };

            $drawStageCard = function (float $cx, float $cy, string $sKey, ?array $f, int $fileCount, array $stageMeta) use ($pdf, $cardW, $cardH, $stageHdrH, $imgW, $imgH, $border, $ink, $navy, $muted, &$imgCounter): void {
                $pdf->rect($cx, $cy, $cardW, $cardH, '1 1 1', $border, 0.5);
                $pdf->rect($cx, $cy, $cardW, $stageHdrH, $stageMeta['bg'], $border, 0.5);
                $pdf->text($cx + 8, $cy + 11.0, $stageMeta['title'] . ' (' . $fileCount . ' file)', 7.5, true, $stageMeta['fg']);

                $imgX = $cx + (($cardW - $imgW) / 2.0);
                $imgY = $cy + $stageHdrH + 5.0;

                if ($f === null) {
                    $pdf->rect($imgX, $imgY, $imgW, $imgH, '0.98 0.98 0.99', $border, 0.4);
                    $pdf->textCentered($cx + ($cardW / 2.0), $imgY + ($imgH / 2.0), '- Tidak ada file -', 8.0, false, $muted);
                    return;
                }

                $origName = mb_strimwidth((string) ($f['original_name'] ?? 'File'), 0, 48, '...');
                $sizeInfo = (string) ($f['file_size_label'] ?? '');
                $relPath = (string) ($f['file_path'] ?? '');
                $absPath = $relPath !== ''
                    ? (function_exists('public_path') ? public_path($relPath) : (__DIR__ . '/../../public/' . $relPath))
                    : '';

                $drewImg = false;
                if (empty($f['is_pdf']) && $absPath !== '' && is_file($absPath)) {
                    $imgKey = 'Im' . ($imgCounter++);
                    $drewImg = $pdf->drawImage($imgKey, $imgX, $imgY, $imgW, $imgH, $absPath, [255, 255, 255], 720);
                    if ($drewImg) {
                        $pdf->rect($imgX, $imgY, $imgW, $imgH, null, $border, 0.4);
                    }
                }

                if ($drewImg) {
                    $pdf->text($imgX, $imgY + $imgH + 10.5, '[IMG] ' . $origName, 7.0, true, $ink);
                    $pdf->text($imgX, $imgY + $imgH + 19.0, $sizeInfo . ' • ' . ($f['created_at_display'] ?? ''), 6.5, false, $muted);
                } else {
                    $tag = !empty($f['is_pdf']) ? 'DOKUMEN PDF' : 'FILE GAMBAR';
                    $pdf->rect($imgX, $imgY, $imgW, 54.0, '0.97 0.98 1.00', $border, 0.5);
                    $pdf->text($imgX + 10, $imgY + 18.0, '[' . $tag . ']', 8.0, true, $navy);
                    $pdf->text($imgX + 10, $imgY + 32.0, $origName, 7.2, false, $ink);
                    $pdf->text($imgX + 10, $imgY + 44.0, $sizeInfo . ' • ' . ($f['created_at_display'] ?? ''), 6.6, false, $muted);
                }
            };

            $imgCounter = 2;
            foreach ($rowsWithFiles as $recIdx => $item) {
                $files = $item['files'] ?? [];
                $grouped = [
                    'before' => array_values(array_filter($files, fn ($f) => ($f['stage'] ?? '') === 'before')),
                    'after'  => array_values(array_filter($files, fn ($f) => ($f['stage'] ?? '') === 'after')),
                    'box'    => array_values(array_filter($files, fn ($f) => ($f['stage'] ?? '') === 'box')),
                ];

                $maxStageCount = max(1, count($grouped['before']), count($grouped['after']), count($grouped['box']));

                for ($slotIdx = 0; $slotIdx < $maxStageCount; $slotIdx++) {
                    // Always place each container (and any extra slot page) on its own dedicated page
                    if ($recIdx > 0 || $slotIdx > 0 || $y > 80.0) {
                        $pdf->nextPage();
                        $y = 28.0;
                        $drawAttachmentSectionHeader();
                    }

                    $drawRecordHeader($item, $slotIdx > 0);

                    // Top Row: Before Washing (left) & After Washing (right)
                    $drawStageCard($margin, $y, 'before', $grouped['before'][$slotIdx] ?? null, count($grouped['before']), $stageDefinitions['before']);
                    $drawStageCard($margin + $cardW + $gapX, $y, 'after', $grouped['after'][$slotIdx] ?? null, count($grouped['after']), $stageDefinitions['after']);

                    $row2Y = $y + $cardH + $gapY;

                    // Bottom Row Left: Fisik Box Container
                    $drawStageCard($margin, $row2Y, 'box', $grouped['box'][$slotIdx] ?? null, count($grouped['box']), $stageDefinitions['box']);

                    // Bottom Row Right: Container Washing Summary Card
                    $infoX = $margin + $cardW + $gapX;
                    $pdf->rect($infoX, $row2Y, $cardW, $cardH, '0.98 0.99 1.00', $border, 0.5);
                    $pdf->rect($infoX, $row2Y, $cardW, $stageHdrH, '0.94 0.96 0.99', $border, 0.5);
                    $pdf->text($infoX + 8, $row2Y + 11.0, 'DETAIL DATA WASHING KONTAINER', 7.5, true, $navy);

                    $twLabel = (($item['type_washing'] ?? '') === 'on chassis') ? 'On Chassis' : 'On Container Yard';
                    $tcLabel = ucfirst((string) ($item['type_cleaning'] ?? '-'));
                    $detailLines = [
                        ['No. Kontainer', (string) ($item['container_number'] ?? '-')],
                        ['Ukuran', (string) ($item['size'] ?? '-')],
                        ['Customer', (string) ($item['customer'] ?? '-')],
                        ['PIC Team Washing', (string) ($item['pic_name'] ?? '-')],
                        ['Tipe Washing', $twLabel],
                        ['Tipe Cleaning', $tcLabel],
                        ['Tanggal Washing', (string) ($item['washing_date_display'] ?? '-')],
                        ['Total Dokumentasi', count($files) . ' file (Before: ' . count($grouped['before']) . ', After: ' . count($grouped['after']) . ', Box: ' . count($grouped['box']) . ')'],
                    ];
                    if ($includeTariff) {
                        $detailLines[] = ['Tarif Washing', $formatRp((float) ($item['tariff_rate'] ?? 0))];
                    }

                    $dyStep = $includeTariff ? 19.5 : 22.0;
                    $dy = $row2Y + $stageHdrH + ($includeTariff ? 16.0 : 18.0);
                    foreach ($detailLines as $dLine) {
                        $pdf->text($infoX + 12, $dy, $dLine[0], 7.4, true, $muted);
                        $pdf->text($infoX + 125, $dy, ': ' . mb_strimwidth($dLine[1], 0, 42, '...'), 7.6, true, $ink);
                        $dy += $dyStep;
                    }
                }
            }
        }
        }

        // =====================================================================
        // Halaman Sebelum Rekap Per Bulan: Rekapitulasi Total Box per Hari & Size
        // =====================================================================
        $monthlySizes = $filterMeta['monthly_sizes'] ?? null;
        $monthlySummary = $filterMeta['monthly_summary'] ?? null;
        $dailySummary = $filterMeta['daily_summary'] ?? null;
        $monthNamesId = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
        ];

        if (!is_array($monthlySizes)) {
            $sizeCounts = [];
            foreach ($rows as $r) {
                $sz = trim((string) ($r['size'] ?? '-')) ?: '-';
                $sizeCounts[$sz] = ($sizeCounts[$sz] ?? 0) + 1;
            }
            arsort($sizeCounts);
            $monthlySizes = array_keys($sizeCounts);
            if (count($monthlySizes) > 6) {
                $monthlySizes = array_slice($monthlySizes, 0, 5);
                $monthlySizes[] = 'Lainnya';
            } else {
                natsort($monthlySizes);
                $monthlySizes = array_values($monthlySizes);
            }
        }

        if (!is_array($dailySummary)) {
            $groupedDay = [];
            foreach ($rows as $r) {
                $iso = (string) ($r['washing_date_iso'] ?? '');
                $ymd = strlen($iso) >= 10 ? substr($iso, 0, 10) : '0000-00-00';
                if ($ymd === '0000-00-00' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $ymd)) {
                    $sortKey = '9999-99-99';
                    $label = 'Tanpa Tanggal';
                } else {
                    [$yr, $mo, $dy] = explode('-', $ymd);
                    $sortKey = $ymd;
                    $label = $dy . ' ' . ($monthNamesId[$mo] ?? $mo) . ' ' . $yr;
                }
                if (!isset($groupedDay[$sortKey])) {
                    $groupedDay[$sortKey] = [
                        'date_key' => $sortKey,
                        'date_label' => $label,
                        'sizes' => array_fill_keys($monthlySizes, 0),
                        'on_chassis' => 0,
                        'on_yard' => 0,
                        'sapu' => 0,
                        'cuci' => 0,
                        'total' => 0,
                    ];
                }
                $sz = trim((string) ($r['size'] ?? '-')) ?: '-';
                if (array_key_exists($sz, $groupedDay[$sortKey]['sizes'])) {
                    $groupedDay[$sortKey]['sizes'][$sz]++;
                } elseif (array_key_exists('Lainnya', $groupedDay[$sortKey]['sizes'])) {
                    $groupedDay[$sortKey]['sizes']['Lainnya']++;
                }
                if (($r['type_washing'] ?? '') === 'on chassis') {
                    $groupedDay[$sortKey]['on_chassis']++;
                } elseif (($r['type_washing'] ?? '') === 'on container yard') {
                    $groupedDay[$sortKey]['on_yard']++;
                }
                if (($r['type_cleaning'] ?? '') === 'sapu') {
                    $groupedDay[$sortKey]['sapu']++;
                } elseif (($r['type_cleaning'] ?? '') === 'cuci') {
                    $groupedDay[$sortKey]['cuci']++;
                }
                $groupedDay[$sortKey]['total']++;
            }
            ksort($groupedDay);
            $dailySummary = array_values($groupedDay);
        }

        $dayCount = count($dailySummary);
        $daySizeTotals = array_fill_keys($monthlySizes, 0);
        foreach ($dailySummary as $dItem) {
            foreach ($monthlySizes as $sz) {
                $daySizeTotals[$sz] += (int) ($dItem['sizes'][$sz] ?? 0);
            }
        }
        $daySizeParts = [];
        foreach ($daySizeTotals as $sz => $szTot) {
            $daySizeParts[] = 'Size ' . $sz . ': ' . $szTot;
        }
        $dKpiText = sprintf(
            'Ringkasan Harian (%d Hari, %d Box):   %s',
            $dayCount,
            $totalRows,
            empty($daySizeParts) ? 'Belum ada data' : implode('   |   ', $daySizeParts)
        );

        $dSizeColW = count($monthlySizes) > 4 ? ($includeTariff ? 44.0 : 50.0) : ($includeTariff ? 50.0 : 58.0);
        $dCostColW = $includeTariff ? 86.0 : 0.0;
        $dFixedRightW = 58.0 + 58.0 + 48.0 + 48.0 + 62.0 + $dCostColW;
        if (!$includeTariff) {
            $dFixedRightW = 64.0 + 64.0 + 54.0 + 54.0 + 68.0;
        }
        $dAllSizeW = count($monthlySizes) * $dSizeColW;
        $dNoColW = 32.0;
        $dTglColW = max(105.0, $totalW - $dNoColW - $dAllSizeW - $dFixedRightW);

        $dCols = [
            ['label' => 'No', 'w' => $dNoColW, 'align' => 'center'],
            ['label' => 'Tanggal', 'w' => $dTglColW, 'align' => 'left'],
        ];
        foreach ($monthlySizes as $sz) {
            $dCols[] = ['label' => 'Size ' . mb_strimwidth((string) $sz, 0, 8, ''), 'w' => $dSizeColW, 'align' => 'center'];
        }
        $dCols[] = ['label' => 'Chassis', 'w' => $includeTariff ? 58.0 : 64.0, 'align' => 'center'];
        $dCols[] = ['label' => 'Yard', 'w' => $includeTariff ? 58.0 : 64.0, 'align' => 'center'];
        $dCols[] = ['label' => 'Sapu', 'w' => $includeTariff ? 48.0 : 54.0, 'align' => 'center'];
        $dCols[] = ['label' => 'Cuci', 'w' => $includeTariff ? 48.0 : 54.0, 'align' => 'center'];
        $dCols[] = ['label' => 'Total Box', 'w' => $includeTariff ? 62.0 : 68.0, 'align' => 'center'];
        if ($includeTariff) {
            $dCols[] = ['label' => 'Total Biaya', 'w' => $dCostColW, 'align' => 'right'];
        }

        $drawDailyHeader = function (bool $isContinuation = false) use (
            $pdf, $margin, $totalW, $xEnd, $navy, $ink, $muted, $border, $logoPath, $printedAt, $filterSummary, $dKpiText, $dCols
        ): float {
            $pdf->nextPage();
            $yPos = 28.0;
            $pdf->rect($margin, $yPos, $totalW, 44.0, '0.97 0.98 1.00', $navy, 1.0);
            if (!$pdf->drawImage('Im1', $margin + 9, $yPos + 8, 28.0, 28.0, $logoPath, [247, 250, 255])) {
                $pdf->drawCssLogoMark($margin + 10, $yPos + 12, 18.0);
            }
            $pdf->text($margin + 44, $yPos + 21, 'PT. CIPTA SINERGI SEJAHTERA - DEPO KONTAINER', 9.5, true, $navy);
            $subtitle = $isContinuation
                ? 'REKAPITULASI TOTAL BOX PER HARI & SIZE CONTAINER (LANJUTAN)'
                : 'REKAPITULASI TOTAL BOX PER HARI & SIZE CONTAINER';
            $pdf->text($margin + 44, $yPos + 34, $subtitle, 8.5, true, $ink);
            $pdf->textRight($xEnd - 10, $yPos + 21, 'Dicetak: ' . $printedAt, 7.8, false, $muted);
            $pdf->textRight($xEnd - 10, $yPos + 34, 'Filter: ' . mb_strimwidth($filterSummary, 0, 58, '...'), 7.8, false, $navy);

            $yPos += 50.0;
            if (!$isContinuation) {
                $pdf->rect($margin, $yPos, $totalW, 20.0, '0.94 0.96 0.99', $border, 0.7);
                $pdf->text($margin + 10, $yPos + 13.0, mb_strimwidth($dKpiText, 0, 140, '...'), 7.8, true, $ink);
                $yPos += 26.0;
            }

            $hdrH = 22.0;
            $pdf->rect($margin, $yPos, $totalW, $hdrH, '0.12 0.22 0.50', $navy, 0.8);
            $cxPos = $margin;
            foreach ($dCols as $idx => $col) {
                if ($idx > 0) {
                    $pdf->line($cxPos, $yPos, $cxPos, $yPos + $hdrH, '0.32 0.42 0.70', 0.6);
                }
                if ($col['align'] === 'center') {
                    $pdf->textCentered($cxPos + ($col['w'] / 2.0), $yPos + 14.0, $col['label'], 7.4, true, '1 1 1');
                } elseif ($col['align'] === 'right') {
                    $pdf->textRight($cxPos + $col['w'] - 5, $yPos + 14.0, $col['label'], 7.4, true, '1 1 1');
                } else {
                    $pdf->text($cxPos + 6, $yPos + 14.0, $col['label'], 7.4, true, '1 1 1');
                }
                $cxPos += $col['w'];
            }
            return $yPos + $hdrH;
        };

        $y = $drawDailyHeader(false);

        if ($dayCount === 0) {
            $pdf->rect($margin, $y, $totalW, 34.0, '1 1 1', $border, 0.6);
            $pdf->textCentered($margin + ($totalW / 2), $y + 20.0, 'Tidak ada data harian yang sesuai filter.', 9.0, false, $muted);
        } else {
            $dRowH = 18.0;
            $dFont = 7.6;
            $dTextOff = ($dRowH / 2.0) + ($dFont * 0.35);
            $dLastColIdx = count($dCols) - 1;

            foreach ($dailySummary as $dIdx => $dItem) {
                if (($y + $dRowH) > ($maxY - 26.0)) {
                    $y = $drawDailyHeader(true);
                }

                $bg = ($dIdx % 2 === 0) ? '1 1 1' : '0.97 0.98 0.99';
                $pdf->rect($margin, $y, $totalW, $dRowH, $bg, $border, 0.5);

                $dCells = [
                    (string) ($dIdx + 1),
                    mb_strimwidth((string) ($dItem['date_label'] ?? '-'), 0, 32, '...'),
                ];
                foreach ($monthlySizes as $sz) {
                    $dCells[] = (string) ($dItem['sizes'][$sz] ?? 0);
                }
                $dCells[] = (string) ($dItem['on_chassis'] ?? 0);
                $dCells[] = (string) ($dItem['on_yard'] ?? 0);
                $dCells[] = (string) ($dItem['sapu'] ?? 0);
                $dCells[] = (string) ($dItem['cuci'] ?? 0);
                $dCells[] = (string) ($dItem['total'] ?? 0);
                if ($includeTariff) {
                    $dCells[] = $formatRp((float) ($dItem['total_cost'] ?? 0));
                }

                $cx = $margin;
                foreach ($dCols as $cIdx => $col) {
                    if ($cIdx > 0) {
                        $pdf->line($cx, $y, $cx, $y + $dRowH, $border, 0.45);
                    }
                    $isTotalCol = ($cIdx === $dLastColIdx) || ($includeTariff && $cIdx === ($dLastColIdx - 1));
                    $isBold = $isTotalCol || ($cIdx === 1);
                    $cellColor = $isTotalCol ? $navy : $ink;
                    if ($col['align'] === 'center') {
                        $pdf->textCentered($cx + ($col['w'] / 2.0), $y + $dTextOff, $dCells[$cIdx], $dFont, $isBold, $cellColor);
                    } elseif ($col['align'] === 'right') {
                        $pdf->textRight($cx + $col['w'] - 5, $y + $dTextOff, $dCells[$cIdx], 7.1, $isBold, $cellColor);
                    } else {
                        $pdf->text($cx + 6, $y + $dTextOff, $dCells[$cIdx], $dFont, $isBold, $cellColor);
                    }
                    $cx += $col['w'];
                }
                $y += $dRowH;
            }

            // Grand Total Row (Daily)
            $dGtH = 22.0;
            if (($y + $dGtH) > $maxY) {
                $y = $drawDailyHeader(true);
            }
            $pdf->rect($margin, $y, $totalW, $dGtH, '0.88 0.91 0.98', $navy, 0.7);
            $dLabelW = $dNoColW + $dTglColW;
            $pdf->textRight($margin + $dLabelW - 10.0, $y + 14.0, 'TOTAL KESELURUHAN', 8.0, true, $navy);

            $dGtValues = [];
            foreach ($monthlySizes as $sz) {
                $dGtValues[] = (string) ($daySizeTotals[$sz] ?? 0);
            }
            $dGtValues[] = (string) $onChassis;
            $dGtValues[] = (string) $onYard;
            $dGtValues[] = (string) $sapu;
            $dGtValues[] = (string) $cuci;
            $dGtValues[] = (string) $totalRows;
            if ($includeTariff) {
                $dGtValues[] = $formatRp($grandTotalCost);
            }

            $cx = $margin + $dLabelW;
            foreach ($dGtValues as $gIdx => $gVal) {
                $colSpec = $dCols[$gIdx + 2];
                $colW = $colSpec['w'];
                $pdf->line($cx, $y, $cx, $y + $dGtH, $navy, 0.5);
                if (($colSpec['align'] ?? 'center') === 'right') {
                    $pdf->textRight($cx + $colW - 5, $y + 14.0, $gVal, 7.2, true, $navy);
                } else {
                    $pdf->textCentered($cx + ($colW / 2.0), $y + 14.0, $gVal, 8.0, true, $navy);
                }
                $cx += $colW;
            }
        }

        // =====================================================================
        // Halaman Sebelum Rekap PIC: Rekapitulasi Total Box per Bulan & Size
        // (Hanya tampil jika filter 1 bulan penuh / semua data, bukan custom range)
        // =====================================================================
        $showMonthlySummary = !array_key_exists('show_monthly_summary', $filterMeta) || (bool) $filterMeta['show_monthly_summary'];
        if ($showMonthlySummary) {
        if (!is_array($monthlySummary)) {
            $monthNamesId = [
                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
                '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
                '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
            ];
            $sizeCounts = [];
            foreach ($rows as $r) {
                $sz = trim((string) ($r['size'] ?? '-')) ?: '-';
                $sizeCounts[$sz] = ($sizeCounts[$sz] ?? 0) + 1;
            }
            arsort($sizeCounts);
            $monthlySizes = array_keys($sizeCounts);
            if (count($monthlySizes) > 6) {
                $monthlySizes = array_slice($monthlySizes, 0, 5);
                $monthlySizes[] = 'Lainnya';
            } else {
                natsort($monthlySizes);
                $monthlySizes = array_values($monthlySizes);
            }

            $groupedMonth = [];
            foreach ($rows as $r) {
                $iso = (string) ($r['washing_date_iso'] ?? '');
                $ym = strlen($iso) >= 7 ? substr($iso, 0, 7) : '0000-00';
                if ($ym === '0000-00' || !preg_match('/^\d{4}-\d{2}$/', $ym)) {
                    $sortKey = '9999-99';
                    $label = 'Tanpa Tanggal';
                } else {
                    [$yr, $mo] = explode('-', $ym);
                    $sortKey = $ym;
                    $label = ($monthNamesId[$mo] ?? $mo) . ' ' . $yr;
                }
                if (!isset($groupedMonth[$sortKey])) {
                    $groupedMonth[$sortKey] = [
                        'month_key' => $sortKey,
                        'month_label' => $label,
                        'sizes' => array_fill_keys($monthlySizes, 0),
                        'on_chassis' => 0,
                        'on_yard' => 0,
                        'sapu' => 0,
                        'cuci' => 0,
                        'total' => 0,
                    ];
                }
                $sz = trim((string) ($r['size'] ?? '-')) ?: '-';
                if (array_key_exists($sz, $groupedMonth[$sortKey]['sizes'])) {
                    $groupedMonth[$sortKey]['sizes'][$sz]++;
                } elseif (array_key_exists('Lainnya', $groupedMonth[$sortKey]['sizes'])) {
                    $groupedMonth[$sortKey]['sizes']['Lainnya']++;
                }
                if (($r['type_washing'] ?? '') === 'on chassis') {
                    $groupedMonth[$sortKey]['on_chassis']++;
                } elseif (($r['type_washing'] ?? '') === 'on container yard') {
                    $groupedMonth[$sortKey]['on_yard']++;
                }
                if (($r['type_cleaning'] ?? '') === 'sapu') {
                    $groupedMonth[$sortKey]['sapu']++;
                } elseif (($r['type_cleaning'] ?? '') === 'cuci') {
                    $groupedMonth[$sortKey]['cuci']++;
                }
                $groupedMonth[$sortKey]['total']++;
            }
            ksort($groupedMonth);
            $monthlySummary = array_values($groupedMonth);
        }

        $pdf->nextPage();
        $y = 28.0;
        $pdf->rect($margin, $y, $totalW, 44.0, '0.97 0.98 1.00', $navy, 1.0);
        if (!$pdf->drawImage('Im1', $margin + 9, $y + 8, 28.0, 28.0, $logoPath, [247, 250, 255])) {
            $pdf->drawCssLogoMark($margin + 10, $y + 12, 18.0);
        }
        $pdf->text($margin + 44, $y + 21, 'PT. CIPTA SINERGI SEJAHTERA - DEPO KONTAINER', 9.5, true, $navy);
        $pdf->text($margin + 44, $y + 34, 'REKAPITULASI TOTAL BOX PER BULAN & SIZE CONTAINER', 8.5, true, $ink);
        $pdf->textRight($xEnd - 10, $y + 21, 'Dicetak: ' . $printedAt, 7.8, false, $muted);
        $pdf->textRight($xEnd - 10, $y + 34, 'Filter: ' . mb_strimwidth($filterSummary, 0, 58, '...'), 7.8, false, $navy);

        $y += 50.0;
        $monthCount = count($monthlySummary);
        $sizeSummaryParts = [];
        $sizeTotals = array_fill_keys($monthlySizes, 0);
        foreach ($monthlySummary as $mItem) {
            foreach ($monthlySizes as $sz) {
                $sizeTotals[$sz] += (int) ($mItem['sizes'][$sz] ?? 0);
            }
        }
        foreach ($sizeTotals as $sz => $szTot) {
            $sizeSummaryParts[] = 'Size ' . $sz . ': ' . $szTot;
        }
        $mKpiText = sprintf(
            'Ringkasan Bulanan (%d Bulan, %d Box):   %s',
            $monthCount,
            $totalRows,
            empty($sizeSummaryParts) ? 'Belum ada data' : implode('   |   ', $sizeSummaryParts)
        );
        $pdf->rect($margin, $y, $totalW, 20.0, '0.94 0.96 0.99', $border, 0.7);
        $pdf->text($margin + 10, $y + 13.0, mb_strimwidth($mKpiText, 0, 140, '...'), 7.8, true, $ink);
        $y += 26.0;

        $mHdrH = 22.0;
        $sizeColW = count($monthlySizes) > 4 ? ($includeTariff ? 44.0 : 50.0) : ($includeTariff ? 50.0 : 58.0);
        $mCostColW = $includeTariff ? 86.0 : 0.0;
        $fixedRightW = $includeTariff
            ? (58.0 + 58.0 + 48.0 + 48.0 + 62.0 + $mCostColW)
            : (64.0 + 64.0 + 54.0 + 54.0 + 68.0);
        $allSizeW = count($monthlySizes) * $sizeColW;
        $noColW = 32.0;
        $bulanColW = max(105.0, $totalW - $noColW - $allSizeW - $fixedRightW);

        $mCols = [
            ['label' => 'No', 'w' => $noColW, 'align' => 'center'],
            ['label' => 'Bulan', 'w' => $bulanColW, 'align' => 'left'],
        ];
        foreach ($monthlySizes as $sz) {
            $mCols[] = ['label' => 'Size ' . mb_strimwidth((string) $sz, 0, 8, ''), 'w' => $sizeColW, 'align' => 'center'];
        }
        $mCols[] = ['label' => 'Chassis', 'w' => $includeTariff ? 58.0 : 64.0, 'align' => 'center'];
        $mCols[] = ['label' => 'Yard', 'w' => $includeTariff ? 58.0 : 64.0, 'align' => 'center'];
        $mCols[] = ['label' => 'Sapu', 'w' => $includeTariff ? 48.0 : 54.0, 'align' => 'center'];
        $mCols[] = ['label' => 'Cuci', 'w' => $includeTariff ? 48.0 : 54.0, 'align' => 'center'];
        $mCols[] = ['label' => 'Total Box', 'w' => $includeTariff ? 62.0 : 68.0, 'align' => 'center'];
        if ($includeTariff) {
            $mCols[] = ['label' => 'Total Biaya', 'w' => $mCostColW, 'align' => 'right'];
        }

        $pdf->rect($margin, $y, $totalW, $mHdrH, '0.12 0.22 0.50', $navy, 0.8);
        $cx = $margin;
        foreach ($mCols as $idx => $col) {
            if ($idx > 0) {
                $pdf->line($cx, $y, $cx, $y + $mHdrH, '0.32 0.42 0.70', 0.6);
            }
            if ($col['align'] === 'center') {
                $pdf->textCentered($cx + ($col['w'] / 2.0), $y + 14.0, $col['label'], 7.4, true, '1 1 1');
            } elseif ($col['align'] === 'right') {
                $pdf->textRight($cx + $col['w'] - 5, $y + 14.0, $col['label'], 7.4, true, '1 1 1');
            } else {
                $pdf->text($cx + 6, $y + 14.0, $col['label'], 7.4, true, '1 1 1');
            }
            $cx += $col['w'];
        }
        $y += $mHdrH;

        if ($monthCount === 0) {
            $pdf->rect($margin, $y, $totalW, 34.0, '1 1 1', $border, 0.6);
            $pdf->textCentered($margin + ($totalW / 2), $y + 20.0, 'Tidak ada data bulanan yang sesuai filter.', 9.0, false, $muted);
        } else {
            $mAvailH = $maxY - $y - 24.0;
            $mRowH = min(22.0, max(13.0, floor($mAvailH / $monthCount)));
            $mFont = $mRowH >= 18.0 ? 7.8 : 6.9;
            $mTextOff = ($mRowH / 2.0) + ($mFont * 0.35);

            foreach ($monthlySummary as $mIdx => $mItem) {
                $bg = ($mIdx % 2 === 0) ? '1 1 1' : '0.97 0.98 0.99';
                $pdf->rect($margin, $y, $totalW, $mRowH, $bg, $border, 0.5);

                $mCells = [
                    (string) ($mIdx + 1),
                    mb_strimwidth((string) ($mItem['month_label'] ?? '-'), 0, 32, '...'),
                ];
                foreach ($monthlySizes as $sz) {
                    $mCells[] = (string) ($mItem['sizes'][$sz] ?? 0);
                }
                $mCells[] = (string) ($mItem['on_chassis'] ?? 0);
                $mCells[] = (string) ($mItem['on_yard'] ?? 0);
                $mCells[] = (string) ($mItem['sapu'] ?? 0);
                $mCells[] = (string) ($mItem['cuci'] ?? 0);
                $mCells[] = (string) ($mItem['total'] ?? 0);
                if ($includeTariff) {
                    $mCells[] = $formatRp((float) ($mItem['total_cost'] ?? 0));
                }

                $lastColIdx = count($mCols) - 1;
                $cx = $margin;
                foreach ($mCols as $cIdx => $col) {
                    if ($cIdx > 0) {
                        $pdf->line($cx, $y, $cx, $y + $mRowH, $border, 0.45);
                    }
                    $isTotalCol = ($cIdx === $lastColIdx) || ($includeTariff && $cIdx === ($lastColIdx - 1));
                    $isBold = $isTotalCol || ($cIdx === 1);
                    $cellColor = $isTotalCol ? $navy : $ink;
                    if ($col['align'] === 'center') {
                        $pdf->textCentered($cx + ($col['w'] / 2.0), $y + $mTextOff, $mCells[$cIdx], $mFont, $isBold, $cellColor);
                    } elseif ($col['align'] === 'right') {
                        $pdf->textRight($cx + $col['w'] - 5, $y + $mTextOff, $mCells[$cIdx], 7.1, $isBold, $cellColor);
                    } else {
                        $pdf->text($cx + 6, $y + $mTextOff, $mCells[$cIdx], $mFont, $isBold, $cellColor);
                    }
                    $cx += $col['w'];
                }
                $y += $mRowH;
            }

            // Grand Total Row
            $gtH = 22.0;
            $pdf->rect($margin, $y, $totalW, $gtH, '0.88 0.91 0.98', $navy, 0.7);
            $mLabelW = $noColW + $bulanColW;
            $pdf->textRight($margin + $mLabelW - 10.0, $y + 14.0, 'TOTAL KESELURUHAN', 8.0, true, $navy);

            $mGtValues = [];
            foreach ($monthlySizes as $sz) {
                $mGtValues[] = (string) ($sizeTotals[$sz] ?? 0);
            }
            $mGtValues[] = (string) $onChassis;
            $mGtValues[] = (string) $onYard;
            $mGtValues[] = (string) $sapu;
            $mGtValues[] = (string) $cuci;
            $mGtValues[] = (string) $totalRows;
            if ($includeTariff) {
                $mGtValues[] = $formatRp($grandTotalCost);
            }

            $cx = $margin + $mLabelW;
            foreach ($mGtValues as $vIdx => $gtVal) {
                $colSpec = $mCols[$vIdx + 2];
                $pdf->line($cx, $y, $cx, $y + $gtH, $navy, 0.5);
                if (($colSpec['align'] ?? 'center') === 'right') {
                    $pdf->textRight($cx + $colSpec['w'] - 5, $y + 14.0, $gtVal, 7.2, true, $navy);
                } else {
                    $pdf->textCentered($cx + ($colSpec['w'] / 2.0), $y + 14.0, $gtVal, 8.0, true, $navy);
                }
                $cx += $colSpec['w'];
            }
        }
        }

        // =====================================================================
        // Halaman Rekapitulasi Total per PIC Washing (1 Halaman)
        // =====================================================================
        $picSummary = $filterMeta['pic_summary'] ?? null;
        if (!is_array($picSummary)) {
            $groupedPic = [];
            foreach ($rows as $r) {
                $pId = (int) ($r['pic_washing_id'] ?? 0);
                $pName = (string) ($r['pic_name'] ?? '-');
                $key = $pId . '|' . $pName;
                if (!isset($groupedPic[$key])) {
                    $groupedPic[$key] = [
                        'pic_washing_id' => $pId,
                        'pic_name' => $pName,
                        'pic_email' => (string) ($r['pic_email'] ?? '-'),
                        'on_chassis' => 0,
                        'on_yard' => 0,
                        'sapu' => 0,
                        'cuci' => 0,
                        'total' => 0,
                    ];
                }
                if (($r['type_washing'] ?? '') === 'on chassis') {
                    $groupedPic[$key]['on_chassis']++;
                } elseif (($r['type_washing'] ?? '') === 'on container yard') {
                    $groupedPic[$key]['on_yard']++;
                }
                if (($r['type_cleaning'] ?? '') === 'sapu') {
                    $groupedPic[$key]['sapu']++;
                } elseif (($r['type_cleaning'] ?? '') === 'cuci') {
                    $groupedPic[$key]['cuci']++;
                }
                $groupedPic[$key]['total']++;
            }
            $picSummary = array_values($groupedPic);
            usort($picSummary, function (array $a, array $b): int {
                if ($b['total'] !== $a['total']) {
                    return $b['total'] <=> $a['total'];
                }
                return strcasecmp($a['pic_name'], $b['pic_name']);
            });
        }

        $pdf->nextPage();
        $y = 28.0;
        $pdf->rect($margin, $y, $totalW, 44.0, '0.97 0.98 1.00', $navy, 1.0);
        if (!$pdf->drawImage('Im1', $margin + 9, $y + 8, 28.0, 28.0, $logoPath, [247, 250, 255])) {
            $pdf->drawCssLogoMark($margin + 10, $y + 12, 18.0);
        }
        $pdf->text($margin + 44, $y + 21, 'PT. CIPTA SINERGI SEJAHTERA - DEPO KONTAINER', 9.5, true, $navy);
        $pdf->text($margin + 44, $y + 34, 'REKAPITULASI TOTAL CONTAINER PER PIC WASHING', 8.5, true, $ink);
        $pdf->textRight($xEnd - 10, $y + 21, 'Dicetak: ' . $printedAt, 7.8, false, $muted);
        $pdf->textRight($xEnd - 10, $y + 34, 'Filter: ' . mb_strimwidth($filterSummary, 0, 58, '...'), 7.8, false, $navy);

        $y += 50.0;
        $picCount = count($picSummary);
        $picKpiText = sprintf(
            'Ringkasan PIC Washing (%d PIC, %d Container):   On Chassis: %d   |   On Container Yard: %d   |   Sapu: %d   |   Cuci: %d',
            $picCount,
            $totalRows,
            $onChassis,
            $onYard,
            $sapu,
            $cuci
        );
        $pdf->rect($margin, $y, $totalW, 20.0, '0.94 0.96 0.99', $border, 0.7);
        $pdf->text($margin + 10, $y + 13.0, $picKpiText, 8.0, true, $ink);
        $y += 26.0;

        $hdrH = 22.0;
        $availH = $maxY - $y - $hdrH - 24.0; // leave room for table header & grand total row on this single page

        if ($picCount === 0) {
            $picCols = [
                ['label' => 'No', 'w' => 40.0, 'align' => 'center'],
                ['label' => 'Nama PIC Team Washing', 'w' => 341.89, 'align' => 'left'],
                ['label' => 'On Chassis', 'w' => 80.0, 'align' => 'center'],
                ['label' => 'On Container Yard', 'w' => 90.0, 'align' => 'center'],
                ['label' => 'Sapu', 'w' => 75.0, 'align' => 'center'],
                ['label' => 'Cuci', 'w' => 75.0, 'align' => 'center'],
                ['label' => 'Total', 'w' => 80.0, 'align' => 'center'],
            ];
            $pdf->rect($margin, $y, $totalW, $hdrH, '0.12 0.22 0.50', $navy, 0.8);
            $cx = $margin;
            foreach ($picCols as $idx => $col) {
                if ($idx > 0) {
                    $pdf->line($cx, $y, $cx, $y + $hdrH, '0.32 0.42 0.70', 0.6);
                }
                if ($col['align'] === 'center') {
                    $pdf->textCentered($cx + ($col['w'] / 2.0), $y + 14.0, $col['label'], 7.6, true, '1 1 1');
                } else {
                    $pdf->text($cx + 6, $y + 14.0, $col['label'], 7.6, true, '1 1 1');
                }
                $cx += $col['w'];
            }
            $y += $hdrH;
            $pdf->rect($margin, $y, $totalW, 34.0, '1 1 1', $border, 0.6);
            $pdf->textCentered($margin + ($totalW / 2), $y + 20.0, 'Tidak ada data PIC Washing yang sesuai filter.', 9.0, false, $muted);
        } elseif ($picCount <= 25) {
            $picCols = [
                ['label' => 'No', 'w' => 40.0, 'align' => 'center'],
                ['label' => 'Nama PIC Team Washing', 'w' => 341.89, 'align' => 'left'],
                ['label' => 'On Chassis', 'w' => 80.0, 'align' => 'center'],
                ['label' => 'On Container Yard', 'w' => 90.0, 'align' => 'center'],
                ['label' => 'Sapu', 'w' => 75.0, 'align' => 'center'],
                ['label' => 'Cuci', 'w' => 75.0, 'align' => 'center'],
                ['label' => 'Total', 'w' => 80.0, 'align' => 'center'],
            ];

            $pdf->rect($margin, $y, $totalW, $hdrH, '0.12 0.22 0.50', $navy, 0.8);
            $cx = $margin;
            foreach ($picCols as $idx => $col) {
                if ($idx > 0) {
                    $pdf->line($cx, $y, $cx, $y + $hdrH, '0.32 0.42 0.70', 0.6);
                }
                if ($col['align'] === 'center') {
                    $pdf->textCentered($cx + ($col['w'] / 2.0), $y + 14.0, $col['label'], 7.6, true, '1 1 1');
                } else {
                    $pdf->text($cx + 6, $y + 14.0, $col['label'], 7.6, true, '1 1 1');
                }
                $cx += $col['w'];
            }
            $y += $hdrH;

            $pRowH = min(22.0, max(14.0, floor($availH / $picCount)));
            $pFont = $pRowH >= 18.0 ? 7.8 : 6.9;
            $textOff = ($pRowH / 2.0) + ($pFont * 0.35);

            foreach ($picSummary as $pIdx => $pic) {
                $bg = ($pIdx % 2 === 0) ? '1 1 1' : '0.97 0.98 0.99';
                $pdf->rect($margin, $y, $totalW, $pRowH, $bg, $border, 0.5);

                $cells = [
                    (string) ($pIdx + 1),
                    mb_strimwidth((string) ($pic['pic_name'] ?? '-'), 0, 50, '...'),
                    (string) ($pic['on_chassis'] ?? 0),
                    (string) ($pic['on_yard'] ?? 0),
                    (string) ($pic['sapu'] ?? 0),
                    (string) ($pic['cuci'] ?? 0),
                    (string) ($pic['total'] ?? 0),
                ];

                $cx = $margin;
                foreach ($picCols as $cIdx => $col) {
                    if ($cIdx > 0) {
                        $pdf->line($cx, $y, $cx, $y + $pRowH, $border, 0.45);
                    }
                    $isTotalCol = ($cIdx === 6);
                    $isNameCol = ($cIdx === 1);
                    $cellColor = $isTotalCol ? $navy : $ink;
                    $isBold = $isTotalCol || $isNameCol;
                    if ($col['align'] === 'center') {
                        $pdf->textCentered($cx + ($col['w'] / 2.0), $y + $textOff, $cells[$cIdx], $pFont, $isBold, $cellColor);
                    } else {
                        $pdf->text($cx + 6, $y + $textOff, $cells[$cIdx], $pFont, $isBold, $cellColor);
                    }
                    $cx += $col['w'];
                }
                $y += $pRowH;
            }

            // Grand Total Row
            $gtH = 22.0;
            $pdf->rect($margin, $y, $totalW, $gtH, '0.88 0.91 0.98', $navy, 0.7);
            $labelW = $picCols[0]['w'] + $picCols[1]['w'];
            $pdf->textRight($margin + $labelW - 10.0, $y + 14.0, 'TOTAL KESELURUHAN', 8.0, true, $navy);

            $gtValues = [
                2 => (string) $onChassis,
                3 => (string) $onYard,
                4 => (string) $sapu,
                5 => (string) $cuci,
                6 => (string) $totalRows,
            ];
            $cx = $margin + $labelW;
            for ($cIdx = 2; $cIdx <= 6; $cIdx++) {
                $pdf->line($cx, $y, $cx, $y + $gtH, $navy, 0.5);
                $pdf->textCentered($cx + ($picCols[$cIdx]['w'] / 2.0), $y + 14.0, $gtValues[$cIdx], 8.2, true, $navy);
                $cx += $picCols[$cIdx]['w'];
            }
        } else {
            // Compact 2-column side-by-side table so >25 PICs still fit on 1 page only
            $gap = 12.0;
            $halfW = ($totalW - $gap) / 2.0; // 384.945 pt
            $halfCols = [
                ['label' => 'No', 'w' => 24.0, 'align' => 'center'],
                ['label' => 'Nama PIC', 'w' => 140.945, 'align' => 'left'],
                ['label' => 'Chassis', 'w' => 42.0, 'align' => 'center'],
                ['label' => 'Yard', 'w' => 42.0, 'align' => 'center'],
                ['label' => 'Sapu', 'w' => 42.0, 'align' => 'center'],
                ['label' => 'Cuci', 'w' => 42.0, 'align' => 'center'],
                ['label' => 'Total', 'w' => 52.0, 'align' => 'center'],
            ];

            $leftCount = (int) ceil($picCount / 2);
            $pRowH = min(20.0, max(10.0, floor($availH / $leftCount)));
            $pFont = $pRowH >= 15.0 ? 7.0 : 6.1;
            $textOff = ($pRowH / 2.0) + ($pFont * 0.35);

            $chunks = [
                array_slice($picSummary, 0, $leftCount),
                array_slice($picSummary, $leftCount),
            ];
            $tableStartY = $y;

            foreach ($chunks as $chunkIdx => $chunkRows) {
                $tx = $margin + ($chunkIdx * ($halfW + $gap));
                $ty = $tableStartY;

                $pdf->rect($tx, $ty, $halfW, $hdrH, '0.12 0.22 0.50', $navy, 0.8);
                $cx = $tx;
                foreach ($halfCols as $idx => $col) {
                    if ($idx > 0) {
                        $pdf->line($cx, $ty, $cx, $ty + $hdrH, '0.32 0.42 0.70', 0.6);
                    }
                    if ($col['align'] === 'center') {
                        $pdf->textCentered($cx + ($col['w'] / 2.0), $ty + 14.0, $col['label'], 7.0, true, '1 1 1');
                    } else {
                        $pdf->text($cx + 4, $ty + 14.0, $col['label'], 7.0, true, '1 1 1');
                    }
                    $cx += $col['w'];
                }
                $ty += $hdrH;

                foreach ($chunkRows as $rIdx => $pic) {
                    $globalNo = ($chunkIdx * $leftCount) + $rIdx + 1;
                    $bg = ($rIdx % 2 === 0) ? '1 1 1' : '0.97 0.98 0.99';
                    $pdf->rect($tx, $ty, $halfW, $pRowH, $bg, $border, 0.45);

                    $cells = [
                        (string) $globalNo,
                        mb_strimwidth((string) ($pic['pic_name'] ?? '-'), 0, 24, '...'),
                        (string) ($pic['on_chassis'] ?? 0),
                        (string) ($pic['on_yard'] ?? 0),
                        (string) ($pic['sapu'] ?? 0),
                        (string) ($pic['cuci'] ?? 0),
                        (string) ($pic['total'] ?? 0),
                    ];

                    $cx = $tx;
                    foreach ($halfCols as $cIdx => $col) {
                        if ($cIdx > 0) {
                            $pdf->line($cx, $ty, $cx, $ty + $pRowH, $border, 0.4);
                        }
                        $isTotalCol = ($cIdx === 6);
                        $isBold = $isTotalCol || ($cIdx === 1);
                        $cellColor = $isTotalCol ? $navy : $ink;
                        if ($col['align'] === 'center') {
                            $pdf->textCentered($cx + ($col['w'] / 2.0), $ty + $textOff, $cells[$cIdx], $pFont, $isBold, $cellColor);
                        } else {
                            $pdf->text($cx + 4, $ty + $textOff, $cells[$cIdx], $pFont, $isBold, $cellColor);
                        }
                        $cx += $col['w'];
                    }
                    $ty += $pRowH;
                }
            }

            $gtY = $tableStartY + $hdrH + ($leftCount * $pRowH) + 4.0;
            $gtH = 20.0;
            $pdf->rect($margin, $gtY, $totalW, $gtH, '0.88 0.91 0.98', $navy, 0.7);
            $gtText = sprintf(
                'TOTAL KESELURUHAN (%d PIC):   On Chassis: %d   |   On Container Yard: %d   |   Sapu: %d   |   Cuci: %d   |   TOTAL CONTAINER: %d',
                $picCount,
                $onChassis,
                $onYard,
                $sapu,
                $cuci,
                $totalRows
            );
            $pdf->textCentered($margin + ($totalW / 2.0), $gtY + 13.0, $gtText, 8.0, true, $navy);
        }

        // =====================================================================
        // Halaman Terakhir (1 Halaman): Grafik Box per Bulan & per PIC Washing
        // =====================================================================
        $pdf->nextPage();
        $y = 28.0;
        $pdf->rect($margin, $y, $totalW, 44.0, '0.97 0.98 1.00', $navy, 1.0);
        if (!$pdf->drawImage('Im1', $margin + 9, $y + 8, 28.0, 28.0, $logoPath, [247, 250, 255])) {
            $pdf->drawCssLogoMark($margin + 10, $y + 12, 18.0);
        }
        $pdf->text($margin + 44, $y + 21, 'PT. CIPTA SINERGI SEJAHTERA - DEPO KONTAINER', 9.5, true, $navy);
        $pdf->text($margin + 44, $y + 34, 'GRAFIK TOTAL BOX CONTAINER WASHING PER BULAN & PER PIC WASHING', 8.5, true, $ink);
        $pdf->textRight($xEnd - 10, $y + 21, 'Dicetak: ' . $printedAt, 7.8, false, $muted);
        $pdf->textRight($xEnd - 10, $y + 34, 'Filter: ' . mb_strimwidth($filterSummary, 0, 58, '...'), 7.8, false, $navy);

        $y += 52.0;
        $chartGap = 14.0;
        $panelW = ($totalW - $chartGap) / 2.0; // 383.945 pt
        $panelH = $maxY - $y; // ~473 pt
        $panelHdrH = 22.0;

        // Helper: draw horizontal bar chart inside a panel
        $drawHorizontalBarChart = function (
            float $px,
            float $py,
            float $pw,
            float $ph,
            string $title,
            string $hdrBg,
            string $barRgb,
            array $items,
            string $emptyMsg
        ) use ($pdf, $panelHdrH, $border, $ink, $muted, $navy): void {
            $pdf->rect($px, $py, $pw, $ph, '1 1 1', $border, 0.7);
            $pdf->rect($px, $py, $pw, $panelHdrH, $hdrBg, $navy, 0.7);
            $pdf->text($px + 10, $py + 14.5, $title, 8.0, true, '1 1 1');

            $bodyY = $py + $panelHdrH + 10.0;
            $bodyH = $ph - $panelHdrH - 20.0;

            if (empty($items)) {
                $pdf->textCentered($px + ($pw / 2.0), $bodyY + ($bodyH / 2.0), $emptyMsg, 8.5, false, $muted);
                return;
            }

            $maxVal = max(1, max(array_column($items, 'value')));
            $count = count($items);
            $labelW = 112.0;
            $valW = 36.0;
            $barAreaX = $px + 10.0 + $labelW;
            $barAreaW = $pw - 20.0 - $labelW - $valW;

            // Vertical grid lines (0%, 25%, 50%, 75%, 100%)
            $gridTop = $bodyY;
            $gridBottom = $bodyY + $bodyH - 16.0;
            for ($g = 0; $g <= 4; $g++) {
                $gx = $barAreaX + ($barAreaW * ($g / 4.0));
                $pdf->line($gx, $gridTop, $gx, $gridBottom, '0.90 0.92 0.95', 0.45);
                $tickVal = (int) round($maxVal * ($g / 4.0));
                $pdf->textCentered($gx, $gridBottom + 10.0, (string) $tickVal, 6.4, false, $muted);
            }
            $pdf->line($barAreaX, $gridTop, $barAreaX, $gridBottom, $border, 0.7);
            $pdf->line($barAreaX, $gridBottom, $barAreaX + $barAreaW, $gridBottom, $border, 0.7);

            $availRowsH = $gridBottom - $gridTop - 4.0;
            $slotH = $availRowsH / max(1, $count);
            $barH = min(18.0, max(6.0, $slotH * 0.66));
            $fontSz = $slotH >= 16.0 ? 7.2 : ($slotH >= 11.0 ? 6.5 : 5.8);

            foreach ($items as $idx => $item) {
                $rowCenterY = $gridTop + 2.0 + ($idx * $slotH) + ($slotH / 2.0);
                $barY = $rowCenterY - ($barH / 2.0);
                $textY = $rowCenterY + ($fontSz * 0.35);

                $label = mb_strimwidth((string) $item['label'], 0, 20, '..');
                $pdf->textRight($barAreaX - 6.0, $textY, $label, $fontSz, false, $ink);

                $val = (int) $item['value'];
                $bw = $val > 0 ? max(2.0, ($val / $maxVal) * $barAreaW) : 0.0;
                if ($bw > 0) {
                    $pdf->rect($barAreaX, $barY, $bw, $barH, $barRgb, null, 0.0);
                }
                $pdf->text($barAreaX + $bw + 5.0, $textY, $val . ' box', $fontSz, true, $navy);
            }
        };

        // Left Panel: Grafik Total Box per Bulan
        $leftPx = $margin;
        if (count($monthlySummary) > 0 && count($monthlySummary) <= 12) {
            // Vertical bar chart for <= 12 months
            $pdf->rect($leftPx, $y, $panelW, $panelH, '1 1 1', $border, 0.7);
            $pdf->rect($leftPx, $y, $panelW, $panelHdrH, '0.12 0.22 0.50', $navy, 0.7);
            $pdf->text($leftPx + 10, $y + 14.5, 'GRAFIK TOTAL BOX PER BULAN', 8.0, true, '1 1 1');

            $chartLeft = $leftPx + 36.0;
            $chartRight = $leftPx + $panelW - 14.0;
            $chartTop = $y + $panelHdrH + 22.0;
            $chartBottom = $y + $panelH - 36.0;
            $chartW = $chartRight - $chartLeft;
            $chartH = $chartBottom - $chartTop;

            $mMaxVal = max(1, max(array_map(fn ($m) => (int) ($m['total'] ?? 0), $monthlySummary)));
            for ($g = 0; $g <= 4; $g++) {
                $gy = $chartBottom - ($chartH * ($g / 4.0));
                $pdf->line($chartLeft, $gy, $chartRight, $gy, '0.90 0.92 0.95', 0.45);
                $tickVal = (int) round($mMaxVal * ($g / 4.0));
                $pdf->textRight($chartLeft - 5.0, $gy + 2.5, (string) $tickVal, 6.5, false, $muted);
            }
            $pdf->line($chartLeft, $chartTop, $chartLeft, $chartBottom, $border, 0.7);
            $pdf->line($chartLeft, $chartBottom, $chartRight, $chartBottom, $border, 0.7);

            $mCnt = count($monthlySummary);
            $slotW = $chartW / $mCnt;
            $barW = min(38.0, max(10.0, $slotW * 0.58));

            foreach ($monthlySummary as $idx => $mItem) {
                $val = (int) ($mItem['total'] ?? 0);
                $bh = $val > 0 ? max(2.0, ($val / $mMaxVal) * $chartH) : 0.0;
                $bx = $chartLeft + ($idx * $slotW) + (($slotW - $barW) / 2.0);
                $by = $chartBottom - $bh;

                if ($bh > 0) {
                    $pdf->rect($bx, $by, $barW, $bh, '0.20 0.35 0.78', null, 0.0);
                }
                $pdf->textCentered($bx + ($barW / 2.0), $by - 5.0, (string) $val, 7.2, true, $navy);

                $shortLabel = (string) ($mItem['month_label'] ?? '-');
                if (preg_match('/^([A-Za-z]{3})[a-z]*\s+(\d{4})$/', $shortLabel, $mm)) {
                    $shortLabel = $mm[1] . ' ' . substr($mm[2], 2);
                }
                $pdf->textCentered($bx + ($barW / 2.0), $chartBottom + 12.0, mb_strimwidth($shortLabel, 0, 10, ''), 6.8, false, $ink);
            }
            $pdf->textCentered($leftPx + ($panelW / 2.0), $y + $panelH - 10.0, 'Total Keseluruhan: ' . $totalRows . ' box (' . $mCnt . ' bulan)', 7.2, true, $muted);
        } else {
            $monthChartItems = array_map(fn ($m) => [
                'label' => (string) ($m['month_label'] ?? '-'),
                'value' => (int) ($m['total'] ?? 0),
            ], $monthlySummary);
            $drawHorizontalBarChart(
                $leftPx,
                $y,
                $panelW,
                $panelH,
                'GRAFIK TOTAL BOX PER BULAN',
                '0.12 0.22 0.50',
                '0.20 0.35 0.78',
                $monthChartItems,
                'Belum ada data bulanan.'
            );
        }

        // Right Panel: Grafik Total Box per PIC Washing
        $rightPx = $margin + $panelW + $chartGap;
        $picChartItems = array_map(fn ($p) => [
            'label' => (string) ($p['pic_name'] ?? '-'),
            'value' => (int) ($p['total'] ?? 0),
        ], $picSummary);
        $drawHorizontalBarChart(
            $rightPx,
            $y,
            $panelW,
            $panelH,
            'GRAFIK TOTAL BOX PER PIC WASHING',
            '0.06 0.46 0.43',
            '0.06 0.56 0.50',
            $picChartItems,
            'Belum ada data PIC Washing.'
        );

        // Append final page stream
        $pdf->pages[] = $pdf->stream;
        $totalPages = count($pdf->pages);

        // Stamp page footers on each page stream
        $objects = [];
        $objects[] = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
        $pageObjIds = [];
        $nextObjId = 5; // 1=Catalog, 2=Pages, 3=Helvetica, 4=Helvetica-Bold

        // Build XObject image resources if present
        $imageObjects = [];
        $xObjectEntries = [];
        foreach ($pdf->images as $imgName => $imgInfo) {
            $imgObjId = $nextObjId++;
            $xObjectEntries[] = sprintf('/%s %d 0 R', $imgName, $imgObjId);
            $imageObjects[] = sprintf(
                "%d 0 obj\n<< /Type /XObject /Subtype /Image /Width %d /Height %d /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /FlateDecode /Length %d >>\nstream\n%s\nendstream\nendobj\n",
                $imgObjId,
                $imgInfo['w'],
                $imgInfo['h'],
                strlen($imgInfo['data']),
                $imgInfo['data']
            );
        }
        $xObjectDict = empty($xObjectEntries) ? '' : (' /XObject << ' . implode(' ', $xObjectEntries) . ' >>');

        // Build per-page streams with footer
        $pageObjects = [];
        foreach ($pdf->pages as $pIdx => $rawStream) {
            $pageObjId = $nextObjId++;
            $contentObjId = $nextObjId++;
            $pageObjIds[] = $pageObjId;

            $footerStream = $rawStream
                . sprintf("0.60 w\n0.80 0.83 0.88 RG\n%.2f %.2f m %.2f %.2f l S\n", $margin, 32.0, $xEnd, 32.0)
                . sprintf("BT\n/F1 7.50 Tf\n0.42 0.46 0.54 rg\n1 0 0 1 %.2f 18.00 Tm\n(Dokumen resmi CSS Depo Container Management - Sumber tabel: container_washing) Tj\nET\n", $margin)
                . sprintf("BT\n/F2 7.50 Tf\n0.42 0.46 0.54 rg\n1 0 0 1 %.2f 18.00 Tm\n(Halaman %d / %d) Tj\nET\n", $xEnd - 65.0, $pIdx + 1, $totalPages);

            $pageObjects[] = sprintf(
                "%d 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2f %.2f] /Resources << /Font << /F1 3 0 R /F2 4 0 R >>%s >> /Contents %d 0 R >>\nendobj\n",
                $pageObjId,
                $pageW,
                $pageH,
                $xObjectDict,
                $contentObjId
            );
            $pageObjects[] = sprintf(
                "%d 0 obj\n<< /Length %d >>\nstream\n%sendstream\nendobj\n",
                $contentObjId,
                strlen($footerStream),
                $footerStream
            );
        }

        $kidsStr = implode(' ', array_map(fn ($id) => "{$id} 0 R", $pageObjIds));
        $objects[] = "2 0 obj\n<< /Type /Pages /Kids [{$kidsStr}] /Count {$totalPages} >>\nendobj\n";
        $objects[] = "3 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>\nendobj\n";
        $objects[] = "4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>\nendobj\n";
        foreach ($imageObjects as $io) {
            $objects[] = $io;
        }
        foreach ($pageObjects as $po) {
            $objects[] = $po;
        }

        $out = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $obj) {
            $offsets[] = strlen($out);
            $out .= $obj;
        }

        $xrefOffset = strlen($out);
        $count = count($objects) + 1;
        $out .= "xref\n0 {$count}\n";
        $out .= "0000000000 65535 f \n";
        for ($i = 1; $i < $count; $i++) {
            $out .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $out .= "trailer\n<< /Size {$count} /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF\n";

        return $out;
    }
}
