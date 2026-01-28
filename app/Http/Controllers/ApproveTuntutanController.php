<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TuntutanKhairat;
use App\Models\User;
use App\Models\Tanggungan;
use App\Models\PembayaranKhairat;

class ApproveTuntutanController extends Controller
{
public function index()
{
    $ajk = auth()->guard('ajk')->user();
    $masjidId = $ajk->masjid_id;

    $tuntutan = TuntutanKhairat::with(['tanggungan', 'user'])
        ->where('status', 'PENDING')
        ->whereIn('user_id', function ($q) use ($masjidId) {
            $q->select('id')
              ->from('users')
              ->where('masjid_id', $masjidId);
        })
        ->orderBy('created_at', 'desc')
        ->get();

    return view('khairat.khairatquest', compact('tuntutan'));
}

public function show($user)
{
    $ajk = auth()->guard('ajk')->user();

    $ahli = User::where('id', $user)
        ->where('masjid', $ajk->id)
        ->firstOrFail();

    // Ambil data pembayaran yang benar
    $pembayaran = PembayaranKhairat::whereHas('tuntutan', function ($q) use ($ahli) {
        $q->where('user_id', $ahli->id);
    })
    ->with('tuntutan.dokumen')
    ->orderBy('tarikh_kelulusan', 'desc')
    ->get();

    $tanggungan = Tanggungan::where('user_id', $ahli->id)
        ->with(['tuntutan' => function ($q) {
            $q->whereIn('status', ['PENDING', 'APPROVED', 'REJECTED']);
        }])
        ->get();

    $tuntutan = TuntutanKhairat::with('pembayaran')
        ->where('user_id', $ahli->id)
        ->where('ahli_id', $ahli->id)
        ->latest()
        ->first();

    return view('khairat.butiran', compact(
        'ahli',
        'tanggungan',
        'tuntutan',
        'pembayaran' // Pastikan ini ada
    ));
}


public function showForm($id)
{
    $tuntutan = TuntutanKhairat::with([
        'user',
        'tanggungan',
        'dokumen',
    ])->findOrFail($id);

    return view('khairat.approveform', compact('tuntutan'));
}


public function update(Request $request, $id)
{
    $tuntutan = TuntutanKhairat::findOrFail($id);

    if ($request->action === 'approve') {

        // 1. Update status tuntutan
        $tuntutan->update(['status' => 'APPROVED']);

        // 2. Create rekod pembayaran (anti duplicate)
        PembayaranKhairat::firstOrCreate(
            ['tuntutan_id' => $tuntutan->id], // UNIQUE CHECK
            [
                'tarikh_kelulusan' => now(),
                'ic_penerima'      => $tuntutan->ic_ahli,
                'nama_penerima'    => $tuntutan->nama_ahli,
                'status'           => 'PROCESSING',
            ]
        );

    } else {

        $tuntutan->update(['status' => 'REJECTED']);
    }

    return redirect()
        ->route('butiran.ahli', $tuntutan->user_id)
        ->with('success', 'Tuntutan berjaya dikemaskini.');
}


}