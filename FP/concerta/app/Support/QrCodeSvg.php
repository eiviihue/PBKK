<?php

namespace App\Support;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class QrCodeSvg
{
    /**
     * Build a standards-compliant ISO-18004 QR code boolean matrix (scannable by any camera/QR reader).
     *
     * @return array{size:int, modules:array<int, array<int, bool>>}
     */
    public static function matrix(string $token): array
    {
        $options = new QROptions([
            'eccLevel'      => EccLevel::M,
            'addQuietzone'  => true,
            'quietzoneSize' => 2,
        ]);

        $qrMatrix = (new QRCode($options))->getQRMatrix($token);
        $size     = $qrMatrix->getSize();
        $modules  = [];

        for ($y = 0; $y < $size; $y++) {
            $row = [];
            for ($x = 0; $x < $size; $x++) {
                $row[] = $qrMatrix->check($x, $y);
            }
            $modules[] = $row;
        }

        return ['size' => $size, 'modules' => $modules];
    }

    /**
     * Render a crisp ISO-18004 scannable QR Code SVG for web E-Ticket Identification Cards.
     */
    public static function make(string $token, int $size = 132): string
    {
        $data    = self::matrix($token);
        $n       = $data['size'];
        $modules = $data['modules'];
        $rects   = '';

        for ($y = 0; $y < $n; $y++) {
            for ($x = 0; $x < $n; $x++) {
                if ($modules[$y][$x]) {
                    $rects .= "<rect x=\"{$x}\" y=\"{$y}\" width=\"1\" height=\"1\" fill=\"#111111\"/>";
                }
            }
        }

        return "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"{$size}\" height=\"{$size}\" viewBox=\"0 0 {$n} {$n}\" shape-rendering=\"crispEdges\"><rect width=\"{$n}\" height=\"{$n}\" fill=\"#FFFFFF\"/>{$rects}</svg>";
    }
}
