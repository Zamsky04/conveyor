<?php

namespace App\Http\Controllers;

use App\Http\Requests\QuoteWaRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Str;
use Throwable;

class QuoteToWaController extends Controller
{
    public function send(QuoteWaRequest $request): RedirectResponse
    {
        $d = $request->safe()->only(['company','name','email','phone','qty','notes','product','page_url']);

// Bersihkan input yang bisa mengacaukan code block
foreach (['company','name','email','phone','product','notes'] as $k) {
    if (isset($d[$k])) $d[$k] = str_replace('`', "'", trim((string)$d[$k]));
}

// URL bersih (tanpa query/UTM). Tampilkan di luar code block agar tetap bisa diklik.
$cleanUrl = !empty($d['page_url']) ? Str::of($d['page_url'])->before('?')->value() : null;
$stamp    = now()->timezone('Asia/Jakarta')->format('Y-m-d H:i');

// ===== 1) Tabel monospace sejajar =====
$fields = array_filter([
    'Produk'     => $d['product'] ?? null,
    'Qty'        => (string) (int) $d['qty'],
    'Perusahaan' => $d['company'] ?? null,
    'PIC'        => $d['name'] ?? null,
    'Email'      => $d['email'] ?? null,
    'Telepon'    => $d['phone'] ?? null,
], fn($v) => $v !== null && $v !== '');

$strlen = fn(string $s) => function_exists('mb_strlen') ? mb_strlen($s) : strlen($s);

// Lebar label terpanjang → supaya " : " sejajar
$maxLabel = 0;
foreach (array_keys($fields) as $label) {
    $maxLabel = max($maxLabel, $strlen($label));
}

$formatLine = function (string $label, string $value) use ($maxLabel, $strlen) {
    $pad = max(0, $maxLabel - $strlen($label));
    return $label . str_repeat(' ', $pad) . ' : ' . $value;
};

$lines = [];
foreach ($fields as $label => $value) {
    $lines[] = $formatLine($label, $value);
}

// helper panjang string aman UTF-8
$strlen = fn(string $s) => function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : strlen($s);
$substr = fn(string $s, int $start, int $len) => function_exists('mb_substr') ? mb_substr($s, $start, $len, 'UTF-8') : substr($s, $start, $len);

// ===== Catatan: wrap per-kata + hanging indent =====
$notes = trim((string) ($d['notes'] ?? ''));

// hitung prefix "Catatan : " supaya kolom nilai sejajar
$padForCatatan = max(0, $maxLabel - $strlen('Catatan'));
$head   = 'Catatan' . str_repeat(' ', $padForCatatan) . ' : ';
$indent = str_repeat(' ', $strlen($head));

// lebar konten (total baris ~ 78 kolom nyaman di WA)
$wrapWidth = max(30, 78 - $strlen($head));

// fungsi wrap TANPA memotong kata
$wrapPara = function (string $para, int $width) use ($strlen, $substr) {
    // normalisasi spasi/newline → sederhanakan jadi satu spasi
    $para = preg_replace("/\r\n?/", "\n", $para);
    $para = preg_replace("/\s*\n\s*/u", " ", $para);
    $para = preg_replace("/[ \t]+/u", " ", trim($para));

    if ($para === '') return [];

    $tokens = preg_split('/\s+/u', $para);
    $lines  = [];
    $line   = '';

    foreach ($tokens as $tok) {
        $len = $strlen($tok);
        // token super panjang (tanpa spasi) → hard wrap terpaksa
        if ($len > $width) {
            if ($line !== '') { $lines[] = $line; $line = ''; }
            for ($i = 0; $i < $len; $i += $width) {
                $lines[] = $substr($tok, $i, $width);
            }
            continue;
        }
        if ($line === '') { $line = $tok; }
        elseif ($strlen($line) + 1 + $len <= $width) { $line .= ' ' . $tok; }
        else { $lines[] = $line; $line = $tok; }
    }
    if ($line !== '') $lines[] = $line;
    return $lines;
};

if ($notes === '') {
    $lines[] = $head . '-';
} else {
    // pisahkan paragraf (1+ baris kosong di catatan)
    $paragraphs = preg_split("/\R{2,}/u", preg_replace("/\r\n?/", "\n", $notes));
    foreach ($paragraphs as $pi => $p) {
        $rows = $wrapPara($p, $wrapWidth);
        if (!$rows) { $lines[] = $head . '-'; continue; }

        // baris pertama menempel dengan label
        $lines[] = $head . array_shift($rows);
        // baris lanjutan diindent
        foreach ($rows as $r) {
            $lines[] = $indent . $r;
        }
        // spasi antar paragraf (tetap ter-indent)
        if ($pi < count($paragraphs) - 1) {
            $lines[] = $indent;
        }
    }
}


// ===== 3) Bungkus code block + URL clickable di luar block =====
$table = "```\n"
       . "[RFQ] Penawaran Conveyor\n"
       . str_repeat('=', 27) . "\n"
       . implode("\n", $lines)
       . "\n```";

$message = $table . ($cleanUrl ? "\nLink produk: {$cleanUrl}" : '');

        $waNumber = preg_replace('/\D/', '', env('WHATSAPP_TARGET', '6285311065944'));
        $url = 'https://wa.me/'.$waNumber.'?text='.rawurlencode($message);

        return redirect()->away($url, 303); // tab baru, POST → GET
    }

}
