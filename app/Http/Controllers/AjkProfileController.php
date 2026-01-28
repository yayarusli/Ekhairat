<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Ajks;
use App\Models\HargaKhairat;
use App\Models\Bank;

class AjkProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // pastikan hanya AJK (role = 1)
        if ($user->role !== 1) {
            abort(403);
        }

        // dapatkan rekod AJK
        $ajk = Ajks::where('user_id', $user->id)->first();

        // dapatkan harga khairat & bank ikut masjid_id
        $harga = HargaKhairat::where('masjid_id', $user->masjid_id)->first();
        $bank  = Bank::where('masjid_id', $user->masjid_id)->first();

        // pass semua ke view
        return view('pic.profile', compact('user', 'ajk', 'harga', 'bank'));
    }


    public function update(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 1) {   // 🔹 integer 1
            abort(403);
        }

        $request->validate([
            'position' => 'required|string',
            'ic'       => 'required|string',
        ]);

        Ajks::updateOrCreate(
            ['user_id' => $user->id],
            [
                'masjid_id' => $user->masjid_id,
                'position'  => $request->position,
                'ic'        => $request->ic,
            ]
        );

        return redirect()->route('ajk.profile')
            ->with('success', 'Profil AJK berjaya dikemaskini.');
    }
}
