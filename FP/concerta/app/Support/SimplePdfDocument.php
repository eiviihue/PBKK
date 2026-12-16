<?php

namespace App\Support;

use App\Models\ETicket;

/**
 * Pure-PHP Multi-Page Styled Vector PDF 1.4 Engine for CONCERTA.
 * Renders neo-brutalist Y2K ID-Card E-Tickets with scannable ISO-18004 vector QR codes
 * and rich multi-page Financial, Sales & Attendance Reports without external binaries.
 */
class SimplePdfDocument
{
    private const PAGE_W = 595.0;
    private const PAGE_H = 842.0;

    // Signature CONCERTA palette (RGB 0..1)
    private const C_INK       = [0.067, 0.067, 0.067]; // #111111
    private const C_MUTED     = [0.42, 0.44, 0.49];    // #6B7280
    private const C_WHITE     = [1.0, 1.0, 1.0];
    private const C_PAPER     = [0.98, 0.976, 1.0];    // #FAF9FF
    private const C_LAV_SOFT  = [0.93, 0.914, 0.996];  // #EDE9FE
    private const C_LAV       = [0.769, 0.71, 0.992];  // #C4B5FD
    private const C_VIOLET    = [0.486, 0.227, 0.929]; // #7C3AED
    private const C_BORDER_LT = [0.85, 0.85, 0.88];
    private const C_GREEN     = [0.086, 0.502, 0.239];
    private const C_AMBER     = [0.706, 0.325, 0.035];
    private const C_RED       = [0.725, 0.11, 0.11];

    /** @var string[] */
    private array $pages = [];
    private int $currentPage = -1;

    private function newPage(): void
    {
        $this->pages[] = '';
        $this->currentPage = count($this->pages) - 1;
    }

    private function append(string $cmd): void
    {
        $this->pages[$this->currentPage] .= $cmd . "\n";
    }

    private static function pdfY(float $topY): float
    {
        return self::PAGE_H - $topY;
    }

    private static function fmtRgb(array $rgb): string
    {
        return sprintf('%.3F %.3F %.3F', $rgb[0], $rgb[1], $rgb[2]);
    }

    private static function escape(string $text): string
    {
        $ascii = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
        if ($ascii === false) {
            $ascii = preg_replace('/[^\x20-\x7E]/', '', $text) ?? $text;
        }
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $ascii);
    }

    private static function trunc(string $text, int $max): string
    {
        $clean = trim(preg_replace('/\s+/', ' ', $text) ?? $text);
        return strlen($clean) > $max ? substr($clean, 0, $max - 2) . '..' : $clean;
    }

    private static function rp(int|float $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }

    private function fillRect(float $x, float $y, float $w, float $h, array $rgb): void
    {
        $py = self::pdfY($y + $h);
        $this->append(sprintf('%s rg %.2F %.2F %.2F %.2F re f', self::fmtRgb($rgb), $x, $py, $w, $h));
    }

    private function strokeRect(float $x, float $y, float $w, float $h, array $rgb = self::C_INK, float $lw = 1.4): void
    {
        $py = self::pdfY($y + $h);
        $this->append(sprintf('%.2F w %s RG %.2F %.2F %.2F %.2F re S', $lw, self::fmtRgb($rgb), $x, $py, $w, $h));
    }

    private function boxWithShadow(float $x, float $y, float $w, float $h, array $fill = self::C_WHITE, float $lw = 1.6, float $shadow = 4.0): void
    {
        $this->fillRect($x + $shadow, $y + $shadow, $w, $h, self::C_INK);
        $this->fillRect($x, $y, $w, $h, $fill);
        $this->strokeRect($x, $y, $w, $h, self::C_INK, $lw);
    }

    private function line(float $x1, float $y1, float $x2, float $y2, array $rgb = self::C_INK, float $lw = 0.8, bool $dashed = false): void
    {
        $dash = $dashed ? '[4 3] 0 d ' : '[] 0 d ';
        $this->append(sprintf(
            'q %s%.2F w %s RG %.2F %.2F m %.2F %.2F l S Q',
            $dash,
            $lw,
            self::fmtRgb($rgb),
            $x1,
            self::pdfY($y1),
            $x2,
            self::pdfY($y2)
        ));
    }

    /**
     * @param string $font F1=Helvetica, F2=Helvetica-Bold, F3=Courier, F4=Courier-Bold
     */
    private function text(float $x, float $y, string $text, string $font = 'F1', float $size = 10.0, array $rgb = self::C_INK, string $align = 'left'): void
    {
        $escaped = self::escape($text);
        $charFactor = in_array($font, ['F3', 'F4'], true) ? 0.60 : ($font === 'F2' ? 0.56 : 0.52);
        $estW = strlen($escaped) * $size * $charFactor;
        $tx = match ($align) {
            'right'  => $x - $estW,
            'center' => $x - ($estW / 2),
            default  => $x,
        };
        $py = self::pdfY($y);
        $this->append(sprintf('BT /%s %.2F Tf %s rg %.2F %.2F Td (%s) Tj ET', $font, $size, self::fmtRgb($rgb), $tx, $py, $escaped));
    }

    private function badge(float $x, float $y, float $w, float $h, string $label, array $bg = self::C_INK, array $fg = self::C_WHITE): void
    {
        $this->fillRect($x, $y, $w, $h, $bg);
        $this->strokeRect($x, $y, $w, $h, self::C_INK, 1.0);
        $this->text($x + ($w / 2), $y + $h - 4.5, $label, 'F4', 7.5, $fg, 'center');
    }

    private function drawQr(float $x, float $y, float $sizePt, string $token): void
    {
        $qr      = QrCodeSvg::matrix($token);
        $n       = $qr['size'];
        $modules = $qr['modules'];
        $cell    = $sizePt / $n;

        // Crisp white card + ink border behind QR
        $this->fillRect($x - 5, $y - 5, $sizePt + 10, $sizePt + 10, self::C_WHITE);
        $this->strokeRect($x - 5, $y - 5, $sizePt + 10, $sizePt + 10, self::C_INK, 1.6);

        // Draw dark QR modules as crisp vector squares
        $buf = self::fmtRgb(self::C_INK) . " rg\n";
        for ($row = 0; $row < $n; $row++) {
            for ($col = 0; $col < $n; $col++) {
                if ($modules[$row][$col]) {
                    $mx = $x + ($col * $cell);
                    $my = self::pdfY($y + (($row + 1) * $cell));
                    $buf .= sprintf("%.2F %.2F %.2F %.2F re\n", $mx, $my, $cell + 0.08, $cell + 0.08);
                }
            }
        }
        $buf .= 'f';
        $this->append($buf);
    }

    private function build(): string
    {
        $pageCount = count($this->pages);
        $objects = [];

        // Object 1: Catalog, Object 2: Pages, Objects 3..6: 4 Type1 Fonts
        $objects[1] = "1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n";
        $objects[3] = "3 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj\n";
        $objects[4] = "4 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >> endobj\n";
        $objects[5] = "5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Courier >> endobj\n";
        $objects[6] = "6 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Courier-Bold >> endobj\n";

        $kids = [];
        $nextId = 7;
        foreach ($this->pages as $idx => $stream) {
            // Subtle page footer stamp
            $footer = sprintf(
                "q 0.8 w %s RG 36 34 m 559 34 l S Q\nBT /F3 7.5 Tf %s rg 36 22 Td (CONCERTA OFFICIAL DOCUMENT  |  GENERATED %s WIB) Tj ET\nBT /F4 7.5 Tf %s rg 500 22 Td (PAGE %d OF %d) Tj ET\n",
                self::fmtRgb(self::C_BORDER_LT),
                self::fmtRgb(self::C_MUTED),
                now()->format('d M Y H:i'),
                self::fmtRgb(self::C_INK),
                $idx + 1,
                $pageCount
            );
            $fullStream = $stream . $footer;

            $pageObjId    = $nextId++;
            $contentObjId = $nextId++;
            $kids[] = "{$pageObjId} 0 R";

            $objects[$pageObjId] = "{$pageObjId} 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents {$contentObjId} 0 R /Resources << /Font << /F1 3 0 R /F2 4 0 R /F3 5 0 R /F4 6 0 R >> >> >> endobj\n";
            $objects[$contentObjId] = "{$contentObjId} 0 obj << /Length " . strlen($fullStream) . " >>\nstream\n{$fullStream}endstream\nendobj\n";
        }

        $objects[2] = "2 0 obj << /Type /Pages /Kids [" . implode(' ', $kids) . "] /Count {$pageCount} >> endobj\n";
        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $id => $obj) {
            $offsets[$id] = strlen($pdf);
            $pdf .= $obj;
        }
        $maxId   = max(array_keys($objects));
        $xrefPos = strlen($pdf);
        $pdf .= "xref\n0 " . ($maxId + 1) . "\n0000000000 65535 f \n";
        for ($i = 1; $i <= $maxId; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer << /Size " . ($maxId + 1) . " /Root 1 0 R >>\nstartxref\n{$xrefPos}\n%%EOF";

        return $pdf;
    }

    /**
     * Render a styled CONCERTA Identification Card E-Ticket PDF with a scannable ISO-18004 QR Code.
     */
    public static function renderTicket(ETicket $ticket): string
    {
        $doc = new self();
        $doc->newPage();

        // Top Page Masthead Banner
        $doc->fillRect(36, 32, 523, 56, self::C_INK);
        $doc->fillRect(36, 84, 523, 6, self::C_VIOLET);
        $doc->text(52, 62, 'concerta', 'F2', 22, self::C_WHITE);
        $doc->text(158, 60, 'OFFICIAL K-POP CONCERT E-TICKET & VENUE ACCESS PASS', 'F4', 8.5, self::C_LAV);
        $doc->text(544, 56, 'VERIFIED PASS', 'F4', 8, self::C_WHITE, 'right');
        $doc->text(544, 70, 'ISO-18004 QR', 'F3', 7.5, self::C_LAV, 'right');

        // Main Team CONCERTA Identification Card
        $cardX = 36;
        $cardY = 112;
        $cardW = 523;
        $cardH = 382;
        $doc->boxWithShadow($cardX, $cardY, $cardW, $cardH, self::C_WHITE, 2.0, 5.0);

        // Card Lavender Header Band
        $doc->fillRect($cardX + 1, $cardY + 1, $cardW - 2, 46, self::C_LAV_SOFT);
        $doc->fillRect($cardX + 340, $cardY + 1, $cardW - 341, 46, self::C_LAV);
        $doc->line($cardX, $cardY + 47, $cardX + $cardW, $cardY + 47, self::C_INK, 1.8);

        $doc->text($cardX + 18, $cardY + 29, 'Team concerta', 'F2', 16, self::C_INK);
        $statusBg = $ticket->status === 'Valid' ? self::C_INK : self::C_RED;
        $doc->badge($cardX + 148, $cardY + 14, 58, 18, strtoupper($ticket->status), $statusBg, self::C_WHITE);

        $doc->text($cardX + $cardW - 16, $cardY + 21, 'IDENTIFICATION CARD', 'F4', 8.5, self::C_INK, 'right');
        $doc->text($cardX + $cardW - 16, $cardY + 35, 'NO. ' . $ticket->ticket_code, 'F3', 8.5, self::C_INK, 'right');

        // Left Column: Real Scannable QR Code Matrix
        $qrX = $cardX + 26;
        $qrY = $cardY + 72;
        $qrSize = 152;
        $doc->drawQr($qrX, $qrY, $qrSize, $ticket->qr_token);

        $doc->fillRect($qrX - 5, $qrY + $qrSize + 14, $qrSize + 10, 42, self::C_PAPER);
        $doc->strokeRect($qrX - 5, $qrY + $qrSize + 14, $qrSize + 10, 42, self::C_INK, 1.2);
        $doc->text($qrX + ($qrSize / 2), $qrY + $qrSize + 28, 'SCAN AT VENUE GATE', 'F4', 7.5, self::C_VIOLET, 'center');
        $doc->text($qrX + ($qrSize / 2), $qrY + $qrSize + 44, $ticket->qr_token, 'F4', 7.5, self::C_INK, 'center');

        // Right Column: Event & Attendee Metadata
        $rx = $cardX + 206;
        $rw = $cardW - 224;

        $tierName = $ticket->bookingItem->ticketCategory->ticket_name ?? 'General Admission';
        $doc->badge($rx, $cardY + 64, min(200, max(110, strlen($tierName) * 6.5 + 22)), 18, strtoupper(self::trunc($tierName, 28)), self::C_LAV_SOFT, self::C_INK);

        // Event Name (clean word-boundary wrap up to 2 lines)
        $wrapped = explode("\n", wordwrap(trim($ticket->event->event_name), 32, "\n", true));
        $line1   = self::trunc($wrapped[0] ?? '', 34);
        $line2   = isset($wrapped[1]) ? self::trunc(implode(' ', array_slice($wrapped, 1)), 34) : '';
        $doc->text($rx, $cardY + 104, $line1, 'F2', 14, self::C_INK);
        if ($line2 !== '') {
            $doc->text($rx, $cardY + 122, $line2, 'F2', 14, self::C_INK);
        }

        $infoY = $line2 !== '' ? $cardY + 144 : $cardY + 128;
        $rows = [
            ['HOLDER', self::trunc($ticket->attendee_name, 34)],
            ['EMAIL', self::trunc($ticket->attendee_email, 34)],
            ['DATE & TIME', $ticket->event->event_date->format('D, d M Y') . ' | ' . $ticket->event->start_time . ' - ' . $ticket->event->end_time . ' WIB'],
            ['VENUE', self::trunc($ticket->event->venue, 36)],
            ['ADDRESS', self::trunc($ticket->event->address, 38)],
            ['BOOKING CODE', $ticket->booking->booking_code],
            ['PAYMENT', ($ticket->booking->latestPayment?->payment_method ?? '-') . ' (' . self::rp($ticket->bookingItem->unit_price ?? 0) . ')'],
            ['ISSUED AT', $ticket->issued_at->format('d M Y H:i') . ' WIB'],
        ];

        foreach ($rows as [$label, $value]) {
            $doc->line($rx, $infoY - 11, $rx + $rw, $infoY - 11, self::C_BORDER_LT, 0.7);
            $doc->text($rx, $infoY + 2, $label, 'F4', 7.5, self::C_MUTED);
            $doc->text($rx + $rw, $infoY + 2, $value, 'F2', 8.5, self::C_INK, 'right');
            $infoY += 23;
        }

        // Bottom Accent Bar inside Card
        $doc->fillRect($cardX + 1, $cardY + $cardH - 28, $cardW - 2, 27, self::C_PAPER);
        $doc->line($cardX, $cardY + $cardH - 28, $cardX + $cardW, $cardY + $cardH - 28, self::C_INK, 1.2);
        $doc->text($cardX + 16, $cardY + $cardH - 11, 'OFFICIAL ADMISSION PASS  |  NON-DUPLICATABLE SINGLE-ENTRY QR CODE', 'F4', 7.5, self::C_INK);
        $doc->text($cardX + $cardW - 16, $cardY + $cardH - 11, 'CONCERTA LIVE ID', 'F4', 7.5, self::C_VIOLET, 'right');

        // Perforated Tear-Off Gate Stub
        $stubSepY = 524;
        $doc->line(36, $stubSepY, 559, $stubSepY, self::C_MUTED, 1.2, true);
        $doc->fillRect(225, $stubSepY - 8, 145, 16, self::C_WHITE);
        $doc->text(297.5, $stubSepY + 3, 'GATE ENTRY STUB', 'F4', 8, self::C_MUTED, 'center');

        $stubY = 544;
        $doc->boxWithShadow(36, $stubY, 523, 108, self::C_PAPER, 1.4, 3.0);
        $doc->fillRect(37, $stubY + 1, 14, 106, self::C_VIOLET);
        $doc->text(64, $stubY + 22, 'DETACHABLE GATE RECEIPT  •  ' . $ticket->ticket_code, 'F4', 9, self::C_VIOLET);
        $doc->text(64, $stubY + 42, self::trunc($ticket->event->event_name, 52), 'F2', 11.5, self::C_INK);
        $doc->text(64, $stubY + 58, 'Holder: ' . $ticket->attendee_name . '  |  Tier: ' . $tierName, 'F1', 9, self::C_INK);
        $doc->text(64, $stubY + 74, 'Venue : ' . $ticket->event->venue . ' (' . $ticket->event->event_date->format('d M Y') . ' ' . $ticket->event->start_time . ' WIB)', 'F1', 9, self::C_MUTED);
        $doc->text(64, $stubY + 92, 'QR Token: ' . $ticket->qr_token . '   |   Booking: ' . $ticket->booking->booking_code, 'F4', 8, self::C_INK);

        // Gate Entry Terms & Security Notice
        $noteY = 676;
        $doc->boxWithShadow(36, $noteY, 523, 104, self::C_WHITE, 1.2, 0.0);
        $doc->fillRect(37, $noteY + 1, 521, 22, self::C_LAV_SOFT);
        $doc->line(36, $noteY + 23, 559, $noteY + 23, self::C_INK, 1.0);
        $doc->text(48, $noteY + 15, 'PANDUAN MASUK VENUE & VERIFIKASI KEASLIAN', 'F2', 8.5, self::C_INK);

        $rules = [
            '1. Tunjukkan QR Code pada dokumen ini (cetak atau layar HP) kepada Ticket Officer di gerbang masuk venue.',
            '2. Setiap QR Code bersifat unik dan hanya berlaku untuk 1 kali validasi check-in (anti-duplikat otomatis).',
            '3. Pastikan kecerahan layar ponsel maksimal saat pemindaian kamera QR agar proses verifikasi instan.',
            '4. Simpan dokumen ini dengan aman; jangan membagikan kode QR Token kepada pihak lain sebelum konser.',
        ];
        $ry = $noteY + 40;
        foreach ($rules as $rule) {
            $doc->text(48, $ry, $rule, 'F1', 8.2, self::C_INK);
            $ry += 16;
        }

        return $doc->build();
    }

    /**
     * Render a comprehensive multi-page CONCERTA Financial, Sales & Attendance Report PDF.
     */
    public static function renderFinancialReport(array $data): string
    {
        $doc = new self();
        $doc->newPage();

        // Top Editorial Header
        $doc->fillRect(36, 28, 523, 54, self::C_INK);
        $doc->fillRect(36, 78, 523, 5, self::C_VIOLET);
        $doc->text(50, 54, 'concerta', 'F2', 20, self::C_WHITE);
        $doc->text(146, 53, 'LAPORAN KEUANGAN, PENJUALAN & KEHADIRAN VENUE', 'F4', 8.5, self::C_LAV);
        $doc->text(50, 70, 'Official Financial Ledger & Event Performance Summary', 'F1', 8.5, self::C_WHITE);
        $doc->text(546, 53, 'PERIODE: ' . ($data['periodLabel'] ?? 'SEMUA DATA'), 'F4', 7.5, self::C_WHITE, 'right');
        $doc->text(546, 68, 'DICETAK: ' . now()->format('d M Y H:i') . ' WIB', 'F3', 7.5, self::C_LAV, 'right');

        // 4 KPI Summary Cards
        $summary = $data['summary'];
        $kpis = [
            ['PENDAPATAN VERIFIED', self::rp($summary['verified_revenue']), $summary['paid_count'] . ' Transaksi Paid', self::C_LAV_SOFT],
            ['MENUNGGU APPROVAL', self::rp($summary['waiting_revenue']), $summary['waiting_count'] . ' Perlu Review Admin', self::C_PAPER],
            ['TOTAL TIKET TERJUAL', number_format($summary['tickets_sold']) . ' / ' . number_format($summary['total_quota']), 'Okupansi ' . $summary['occupancy_pct'] . '%', self::C_WHITE],
            ['CHECK-IN VENUE', number_format($summary['total_checkins']) . ' / ' . number_format($summary['total_etickets']), 'E-Ticket Terverifikasi', self::C_WHITE],
        ];
        $kx = 36;
        $kw = 124;
        foreach ($kpis as [$kLabel, $kVal, $kSub, $kBg]) {
            $doc->boxWithShadow($kx, 96, $kw, 54, $kBg, 1.3, 2.5);
            $doc->text($kx + 8, 110, $kLabel, 'F4', 6.8, self::C_MUTED);
            $doc->text($kx + 8, 129, $kVal, 'F2', 10.5, self::C_INK);
            $doc->text($kx + 8, 143, $kSub, 'F1', 7.2, self::C_VIOLET);
            $kx += $kw + 9;
        }

        // Financial Breakdown Strip (Subtotal + Admin Fee - Discount = Gross Verified)
        $doc->fillRect(36, 162, 523, 26, self::C_PAPER);
        $doc->strokeRect(36, 162, 523, 26, self::C_INK, 1.1);
        $doc->text(46, 178, 'Subtotal Tiket (Paid): ' . self::rp($summary['verified_subtotal']), 'F2', 8.2, self::C_INK);
        $doc->text(215, 178, 'Biaya Admin: ' . self::rp($summary['verified_admin_fee']), 'F2', 8.2, self::C_INK);
        $doc->text(345, 178, 'Pending/Unpaid: ' . self::rp($summary['pending_revenue']), 'F1', 8.2, self::C_MUTED);
        $doc->text(548, 178, 'Batal/Tolak: ' . $summary['cancelled_count'], 'F4', 8.0, self::C_RED, 'right');

        $y = 206;

        // Helper for Section Title + Auto Page Break
        $ensureSpace = function (float $needed) use ($doc, &$y): void {
            if ($y + $needed > 792) {
                $doc->newPage();
                $doc->fillRect(36, 28, 523, 24, self::C_INK);
                $doc->text(46, 43, 'concerta  —  LAPORAN KEUANGAN & PENJUALAN (LANJUTAN)', 'F4', 8.2, self::C_LAV);
                $y = 68;
            }
        };

        $sectionTitle = function (string $num, string $title) use ($doc, &$y, $ensureSpace): void {
            $ensureSpace(46);
            $doc->fillRect(36, $y, 18, 16, self::C_INK);
            $doc->text(45, $y + 11.5, $num, 'F4', 8, self::C_WHITE, 'center');
            $doc->text(60, $y + 12, $title, 'F2', 10.5, self::C_INK);
            $doc->line(36, $y + 20, 559, $y + 20, self::C_INK, 1.2);
            $y += 28;
        };

        // SECTION 1: Payment Methods Financial Breakdown
        $sectionTitle('1', 'RINGKASAN PENDAPATAN PER METODE PEMBAYARAN (VERIFIED PAID)');
        $doc->fillRect(36, $y, 523, 18, self::C_LAV_SOFT);
        $doc->strokeRect(36, $y, 523, 18, self::C_INK, 0.9);
        $doc->text(44, $y + 12, 'METODE PEMBAYARAN', 'F4', 7.5, self::C_INK);
        $doc->text(270, $y + 12, 'TRANSAKSI', 'F4', 7.5, self::C_INK, 'right');
        $doc->text(405, $y + 12, 'SUBTOTAL + ADMIN', 'F4', 7.5, self::C_INK, 'right');
        $doc->text(550, $y + 12, 'TOTAL PENDAPATAN', 'F4', 7.5, self::C_INK, 'right');
        $y += 18;

        $methods = $data['paymentMethods'];
        if (empty($methods)) {
            $doc->strokeRect(36, $y, 523, 18, self::C_BORDER_LT, 0.6);
            $doc->text(44, $y + 12, 'Belum ada pembayaran berstatus Paid.', 'F1', 8, self::C_MUTED);
            $y += 24;
        } else {
            foreach ($methods as $i => $m) {
                $ensureSpace(20);
                if ($i % 2 === 1) {
                    $doc->fillRect(36, $y, 523, 18, self::C_PAPER);
                }
                $doc->strokeRect(36, $y, 523, 18, self::C_BORDER_LT, 0.5);
                $doc->text(44, $y + 12, self::trunc($m['method'], 32), 'F2', 8.2, self::C_INK);
                $doc->text(270, $y + 12, (string) $m['count'] . ' trx', 'F3', 8.2, self::C_INK, 'right');
                $doc->text(405, $y + 12, self::rp($m['subtotal']) . ' + ' . self::rp($m['admin_fee']), 'F3', 7.8, self::C_MUTED, 'right');
                $doc->text(550, $y + 12, self::rp($m['total']), 'F2', 8.2, self::C_VIOLET, 'right');
                $y += 18;
            }
            $y += 12;
        }

        // SECTION 2: Rekap Penjualan & Pendapatan per Konser
        $sectionTitle('2', 'REKAP PENJUALAN TIKET & PENDAPATAN PER KONSER');
        $drawEventHeader = function () use ($doc, &$y): void {
            $doc->fillRect(36, $y, 523, 18, self::C_LAV_SOFT);
            $doc->strokeRect(36, $y, 523, 18, self::C_INK, 0.9);
            $doc->text(44, $y + 12, 'NAMA KONSER', 'F4', 7.3, self::C_INK);
            $doc->text(235, $y + 12, 'KATEGORI', 'F4', 7.3, self::C_INK);
            $doc->text(345, $y + 12, 'KUOTA', 'F4', 7.3, self::C_INK, 'right');
            $doc->text(398, $y + 12, 'TERJUAL', 'F4', 7.3, self::C_INK, 'right');
            $doc->text(448, $y + 12, 'SISA', 'F4', 7.3, self::C_INK, 'right');
            $doc->text(550, $y + 12, 'PENDAPATAN PAID', 'F4', 7.3, self::C_INK, 'right');
            $y += 18;
        };
        $drawEventHeader();

        foreach ($data['events'] as $i => $ev) {
            if ($y + 20 > 792) {
                $ensureSpace(40);
                $drawEventHeader();
            }
            $quota = (int) $ev->ticketCategories->sum('quota');
            $sold  = (int) $ev->ticketCategories->sum('sold_qty');
            $avail = (int) $ev->ticketCategories->sum(fn($t) => $t->available);
            $rev   = (int) $ev->bookings->where('status', 'Paid')->sum('total_amount');

            if ($i % 2 === 1) {
                $doc->fillRect(36, $y, 523, 18, self::C_PAPER);
            }
            $doc->strokeRect(36, $y, 523, 18, self::C_BORDER_LT, 0.5);
            $doc->text(44, $y + 12, self::trunc($ev->event_name, 31), 'F2', 8.0, self::C_INK);
            $doc->text(235, $y + 12, self::trunc($ev->category->category_name ?? '-', 14), 'F1', 7.8, self::C_MUTED);
            $doc->text(345, $y + 12, number_format($quota), 'F3', 8.0, self::C_INK, 'right');
            $doc->text(398, $y + 12, number_format($sold), 'F4', 8.0, self::C_INK, 'right');
            $doc->text(448, $y + 12, number_format($avail), 'F3', 8.0, self::C_MUTED, 'right');
            $doc->text(550, $y + 12, self::rp($rev), 'F2', 8.0, self::C_VIOLET, 'right');
            $y += 18;
        }
        $y += 14;

        // SECTION 3: Riwayat Pemesanan & Pembayaran Lengkap (Full Ledger)
        $sectionTitle('3', 'RIWAYAT PEMESANAN & PEMBAYARAN LENGKAP (FINANCIAL LEDGER)');
        $drawLedgerHeader = function () use ($doc, &$y): void {
            $doc->fillRect(36, $y, 523, 18, self::C_LAV_SOFT);
            $doc->strokeRect(36, $y, 523, 18, self::C_INK, 0.9);
            $doc->text(42, $y + 12, 'KODE / TGL', 'F4', 7.0, self::C_INK);
            $doc->text(132, $y + 12, 'CUSTOMER & KONSER', 'F4', 7.0, self::C_INK);
            $doc->text(292, $y + 12, 'METODE & REF', 'F4', 7.0, self::C_INK);
            $doc->text(432, $y + 12, 'SUBTOTAL / TOTAL', 'F4', 7.0, self::C_INK, 'right');
            $doc->text(550, $y + 12, 'STATUS', 'F4', 7.0, self::C_INK, 'right');
            $y += 18;
        };
        $drawLedgerHeader();

        foreach ($data['bookings'] as $i => $b) {
            if ($y + 28 > 792) {
                $ensureSpace(48);
                $drawLedgerHeader();
            }
            if ($i % 2 === 1) {
                $doc->fillRect(36, $y, 523, 26, self::C_PAPER);
            }
            $doc->strokeRect(36, $y, 523, 26, self::C_BORDER_LT, 0.5);

            $doc->text(42, $y + 10, $b->booking_code, 'F4', 7.2, self::C_INK);
            $doc->text(42, $y + 20, $b->booking_date->format('d/m/Y H:i'), 'F3', 6.8, self::C_MUTED);

            $doc->text(132, $y + 10, self::trunc($b->attendee_name, 26), 'F2', 7.6, self::C_INK);
            $doc->text(132, $y + 20, self::trunc($b->event->event_name ?? '-', 28), 'F1', 7.0, self::C_MUTED);

            $pay = $b->latestPayment;
            $doc->text(292, $y + 10, self::trunc($pay?->payment_method ?? '-', 18), 'F1', 7.4, self::C_INK);
            $doc->text(292, $y + 20, self::trunc($pay?->payment_reference ?? '-', 18), 'F3', 6.8, self::C_MUTED);

            $doc->text(432, $y + 10, self::rp($b->total_amount), 'F2', 7.8, self::C_VIOLET, 'right');
            $doc->text(432, $y + 20, 'Sub ' . self::rp($b->subtotal) . ' + ' . self::rp($b->admin_fee), 'F3', 6.4, self::C_MUTED, 'right');

            $stColor = match ($b->status) {
                'Paid'             => self::C_GREEN,
                'Waiting Approval' => self::C_AMBER,
                'Rejected', 'Cancelled' => self::C_RED,
                default            => self::C_MUTED,
            };
            $doc->text(550, $y + 10, strtoupper($b->status), 'F4', 7.2, $stColor, 'right');
            $doc->text(550, $y + 20, 'Pay: ' . ($pay?->payment_status ?? '-'), 'F3', 6.6, self::C_MUTED, 'right');
            $y += 26;
        }
        $y += 14;

        // SECTION 4: Rekap Kehadiran Check-In Venue
        $sectionTitle('4', 'REKAP KEHADIRAN CHECK-IN VENUE');
        $drawCheckHeader = function () use ($doc, &$y): void {
            $doc->fillRect(36, $y, 523, 18, self::C_LAV_SOFT);
            $doc->strokeRect(36, $y, 523, 18, self::C_INK, 0.9);
            $doc->text(44, $y + 12, 'KODE TIKET', 'F4', 7.3, self::C_INK);
            $doc->text(146, $y + 12, 'PEMEGANG TIKET', 'F4', 7.3, self::C_INK);
            $doc->text(275, $y + 12, 'KONSER', 'F4', 7.3, self::C_INK);
            $doc->text(435, $y + 12, 'OFFICER', 'F4', 7.3, self::C_INK);
            $doc->text(550, $y + 12, 'WAKTU CHECK-IN', 'F4', 7.3, self::C_INK, 'right');
            $y += 18;
        };
        $drawCheckHeader();

        if ($data['checkIns']->isEmpty()) {
            $doc->strokeRect(36, $y, 523, 18, self::C_BORDER_LT, 0.5);
            $doc->text(44, $y + 12, 'Belum ada data check-in venue.', 'F1', 8, self::C_MUTED);
        } else {
            foreach ($data['checkIns'] as $i => $ci) {
                if ($y + 20 > 792) {
                    $ensureSpace(40);
                    $drawCheckHeader();
                }
                if ($i % 2 === 1) {
                    $doc->fillRect(36, $y, 523, 18, self::C_PAPER);
                }
                $doc->strokeRect(36, $y, 523, 18, self::C_BORDER_LT, 0.5);
                $doc->text(44, $y + 12, $ci->eTicket->ticket_code ?? '-', 'F4', 7.5, self::C_INK);
                $doc->text(146, $y + 12, self::trunc($ci->eTicket->attendee_name ?? '-', 20), 'F2', 7.6, self::C_INK);
                $doc->text(275, $y + 12, self::trunc($ci->eTicket->event->event_name ?? '-', 25), 'F1', 7.5, self::C_MUTED);
                $doc->text(435, $y + 12, self::trunc($ci->officer->name ?? '-', 14), 'F1', 7.5, self::C_INK);
                $doc->text(550, $y + 12, $ci->checkin_time->format('d/m/Y H:i'), 'F3', 7.5, self::C_INK, 'right');
                $y += 18;
            }
        }

        return $doc->build();
    }

    /**
     * Backward-compatible simple text renderer if called directly.
     */
    public static function render(string $title, array $lines): string
    {
        $doc = new self();
        $doc->newPage();
        $doc->fillRect(36, 32, 523, 44, self::C_INK);
        $doc->text(48, 60, $title, 'F2', 14, self::C_WHITE);
        $y = 100;
        foreach ($lines as $line) {
            if ($y > 790) {
                $doc->newPage();
                $y = 50;
            }
            $doc->text(48, $y, $line, 'F3', 9, self::C_INK);
            $y += 16;
        }
        return $doc->build();
    }
}
