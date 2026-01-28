<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Tanggungan;
use Carbon\Carbon;

class TanggunganController extends Controller
{
    public function create()
    {
        return view('user.tanggungan');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama.*'         => 'required|string|max:255',
            'ic_number.*'    => 'required|string|max:20',
            'hubungan.*'     => 'required|in:ISTERI,SUAMI,ANAK,IBU,AYAH',
            'tarikh_lahir.*' => 'required|date',
        ]);

        $userId = Auth::id();
        $total  = count($request->nama);

        for ($i = 0; $i < $total; $i++) {

            // 🔹 Kira umur
            $umur = Carbon::parse($request->tarikh_lahir[$i])->age;

            // 🔴 Validasi khas ANAK
            if (
                $request->hubungan[$i] === 'ANAK'
                && $umur < 24
                && !isset($request->oku[$i])
            ) {
                return back()
                    ->withErrors([
                        "hubungan.$i" => 'Anak mestilah berumur 24 tahun ke atas kecuali OKU'
                    ])
                    ->withInput();
            }

            Tanggungan::create([
                'user_id'   => $userId,
                'nama'      => $request->nama[$i],
                'ic_number' => $request->ic_number[$i],
                'hubungan'  => $request->hubungan[$i],
                'oku'       => isset($request->oku[$i]) ? 1 : 0,
            ]);
        }

        return redirect()
            ->route('ahlikeluarga')
            ->with('success', 'Semua tanggungan berjaya disimpan');
    }
}
