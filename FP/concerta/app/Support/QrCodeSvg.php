<?php

namespace App\Support;

class QrCodeSvg
{
    /**
     * Render a deterministic crisp 21x21 QR-style matrix SVG for a ticket token.
     */
    public static function make(string $token, int $size = 132): string
    {
        $n = 21;
        $grid = array_fill(0, $n, array_fill(0, $n, false));
        $reserved = array_fill(0, $n, array_fill(0, $n, false));

        $drawFinder = function (int $r0, int $c0) use (&$grid, &$reserved, $n) {
            for ($r = -1; $r <= 7; $r++) {
                for ($c = -1; $c <= 7; $c++) {
                    $rr = $r0 + $r;
                    $cc = $c0 + $c;
                    if ($rr < 0 || $rr >= $n || $cc < 0 || $cc >= $n) {
                        continue;
                    }
                    $reserved[$rr][$cc] = true;
                    $isBorder = ($r === 0 || $r === 6 || $c === 0 || $c === 6) && $r >= 0 && $r <= 6 && $c >= 0 && $c <= 6;
                    $isCenter = ($r >= 2 && $r <= 4 && $c >= 2 && $c <= 4);
                    $grid[$rr][$cc] = $isBorder || $isCenter;
                }
            }
        };

        $drawFinder(0, 0);
        $drawFinder(0, $n - 7);
        $drawFinder($n - 7, 0);

        for ($i = 8; $i < $n - 8; $i++) {
            $reserved[6][$i] = $reserved[$i][6] = true;
            $grid[6][$i] = $grid[$i][6] = ($i % 2 === 0);
        }

        $hash = hash('sha256', $token) . hash('sha256', strrev($token));
        $bits = '';
        for ($i = 0; $i < strlen($hash); $i++) {
            $bits .= str_pad(base_convert($hash[$i], 16, 2), 4, '0', STR_PAD_LEFT);
        }

        $bitIdx = 0;
        for ($r = 0; $r < $n; $r++) {
            for ($c = 0; $c < $n; $c++) {
                if (! $reserved[$r][$c]) {
                    $grid[$r][$c] = ($bits[$bitIdx % strlen($bits)] === '1');
                    $bitIdx++;
                }
            }
        }

        $quiet = 2;
        $total = $n + ($quiet * 2);
        $rects = '';
        for ($r = 0; $r < $n; $r++) {
            for ($c = 0; $c < $n; $c++) {
                if ($grid[$r][$c]) {
                    $x = $c + $quiet;
                    $y = $r + $quiet;
                    $rects .= "<rect x=\"{$x}\" y=\"{$y}\" width=\"1\" height=\"1\" fill=\"#111111\"/>";
                }
            }
        }

        return "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"{$size}\" height=\"{$size}\" viewBox=\"0 0 {$total} {$total}\" shape-rendering=\"crispEdges\"><rect width=\"{$total}\" height=\"{$total}\" fill=\"#FFFFFF\"/>{$rects}</svg>";
    }
}
