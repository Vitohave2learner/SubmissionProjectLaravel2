<?php

namespace App\Http\Controllers;
use App\Models\Anggota;
use App\Models\Peminjaman;

class PeminjamanController extends Controller
{
    // 1. INNER JOIN (View)
    public function inner() {
        $data = Peminjaman::join('anggotas', 'anggotas.id', '=', 'peminjaman.anggota_id')
            ->join('bukus', 'bukus.id', '=', 'peminjaman.buku_id')
            ->select('anggotas.nama', 'bukus.judul', 'peminjaman.tanggal_pinjam')->get();

        return view('join.inner', compact('data'));
    }

    // 2. LEFT JOIN (View)
    public function left() {
        $data = Anggota::leftJoin('peminjaman', 'anggotas.id', '=', 'peminjaman.anggota_id')
            ->select('anggotas.nama', 'peminjaman.tanggal_pinjam')->get();

        return view('join.left', compact('data'));
    }

    // 3. EAGER LOADING (View)
    public function relasi() {
        $data = Peminjaman::with(['anggota', 'buku'])->get();

        return view('join.relasi', compact('data'));
    }

    // 4. DATA AKTIF (View)
    public function aktif() {
        $data = Anggota::has('peminjaman')->get();

        return view('join.aktif', compact('data'));
    }

    // 5. JUMLAH (View)
    public function jumlah() {
        $data = Anggota::withCount('peminjaman')->get();

        return view('join.jumlah', compact('data'));
    }

    // 6. INNER JOIN JSON
    public function innerJson() {
        $data = Peminjaman::join('anggotas', 'anggotas.id', '=', 'peminjaman.anggota_id')
            ->join('bukus', 'bukus.id', '=', 'peminjaman.buku_id')
            ->select('anggotas.nama', 'bukus.judul', 'peminjaman.tanggal_pinjam')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data Inner Join',
            'data' => $data
        ]);
    }

    // 7. LEFT JOIN JSON
    public function leftJson() {
        $data = Anggota::leftJoin('peminjaman', 'anggotas.id', '=', 'peminjaman.anggota_id')
            ->select('anggotas.nama', 'peminjaman.tanggal_pinjam')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data Left Join',
            'data' => $data
        ]);
    }

    // 8. RELASI JSON
    public function relasiJson() {
        $data = Peminjaman::with(['anggota', 'buku'])->get();

        return response()->json([
            'success' => true,
            'message' => 'Data Relasi Anggota dan Buku',
            'data' => $data
        ]);
    }

    // 9. AKTIF JSON
    public function aktifJson() {
        $data = Anggota::has('peminjaman')->get();

        return response()->json([
            'success' => true,
            'message' => 'Data Anggota Aktif Meminjam',
            'data' => $data
        ]);
    }

    // 10. JUMLAH JSON
    public function jumlahJson() {
        $data = Anggota::withCount('peminjaman')->get();

        return response()->json([
            'success' => true,
            'message' => 'Jumlah Peminjaman Setiap Anggota',
            'data' => $data
        ]);
    }
}
