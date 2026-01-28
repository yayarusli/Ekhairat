<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\HargaKhairat;
use App\Models\Bank;

class AjkSetupController extends Controller
{
    public function index()
    {
        $ajk = Auth::user();

        $adaHarga = HargaKhairat::where('masjid_id', $ajk->masjid_id)->exists();

        if ($adaHarga) {
            // kalau dah setup, nanti kita redirect
            return redirect()->route('pic.dashboard');
        }

        // kalau belum setup
        return view('pic.setup');
    }

    public function store(Request $request)
    {
        $ajk = Auth::user();

        DB::transaction(function () use ($request, $ajk) {
            // Simpan ke table hargakhairat
            HargaKhairat::create([
                'masjid_id' => $ajk->masjid_id,
                'bayaran_tahunan' => $request->bayaran_tahunan,
                'yuran_pendaftaran' => $request->yuran_pendaftaran,
            ]);

            // Simpan ke table bank
            Bank::create([
                'masjid_id' => $ajk->masjid_id,
                'nama_bank' => $request->nama_bank,
                'nama_akaun' => $request->nama_akaun,
                'no_akaun' => $request->no_akaun,
            ]);
        });

        return redirect()->route('pic.dashboard')
            ->with('success', 'Maklumat berjaya disimpan.');
    }

}
