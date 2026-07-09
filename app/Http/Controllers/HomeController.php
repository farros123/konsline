<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman beranda Konsline.
     *
     * Data event di bawah masih dummy. Nanti ganti dengan query Eloquent,
     * misalnya: Event::with('venue')->latest()->take(4)->get()
     */
    public function index()
    {
        $trending = [
            [
                'badge' => 'Hampir habis',
                'badgeColor' => 'rose',
                'image' => 'from-rose-500/70 to-ink-700',
                'tanggal' => '14 NOV',
                'judul' => 'Synchronize Fest 2026',
                'venue' => 'GBK Sport Complex, Jakarta',
                'harga' => '850.000',
                'sisa' => 'Tersisa 7% tiket',
            ],
            [
                'badge' => 'Presale',
                'badgeColor' => 'violet',
                'image' => 'from-violet-500 to-ink-700',
                'tanggal' => '02 OKT',
                'judul' => 'Coldplay — Music of the Spheres',
                'venue' => 'JIS, Jakarta',
                'harga' => '1.250.000',
                'sisa' => null,
            ],
            [
                'badge' => 'Baru',
                'badgeColor' => 'amber',
                'image' => 'from-amber-500/60 to-ink-700',
                'tanggal' => '21 SEP',
                'judul' => 'We The Fest 2026',
                'venue' => 'GBK Senayan, Jakarta',
                'harga' => '675.000',
                'sisa' => null,
            ],
            [
                'badge' => null,
                'badgeColor' => 'amber',
                'image' => 'from-ink-700 to-violet-500/40',
                'tanggal' => '09 AGT',
                'judul' => 'NDX A.K.A — Konser Sound of Jalanan',
                'venue' => 'Stadion Gelora, Bandung',
                'harga' => '225.000',
                'sisa' => null,
            ],
        ];

        return view('home', compact('trending'));
    }
}
