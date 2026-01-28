<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Tanggungan;
use App\Models\TuntutanKhairat;
use App\Models\TuntutanDokumen;
use Symfony\Component\HttpFoundation\Response;


class TuntutanController extends Controller
{
public function modalForm($ahli_id)
{
    $user = auth()->user();

    // 1️⃣ Cuba cari dalam tanggungan
    $ahli = $user->tanggungan()->find($ahli_id);

    // 2️⃣ Kalau tak jumpa → mungkin ketua keluarga
    if (!$ahli) {
        if ($user->id != $ahli_id) {
            abort(404);
        }

        // fake object untuk samakan struktur
        $ahli = (object) [
            'id' => $user->id,
            'nama' => $user->nama,
            'ic_number' => $user->ic_number,
            'hubungan' => 'Ahli Utama',
        ];
    }

    // 3️⃣ Cari draft (ikut ahli_id)
    $draft = TuntutanKhairat::where('user_id', $user->id)
        ->where('ahli_id', $ahli_id)
        ->where('status', 'DRAFT')
        ->first();

    // 4️⃣ Senarai pewaris
    $pewaris = collect();

    // kalau si mati bukan user → user jadi pewaris
    if ($ahli_id != $user->id) {
        $pewaris->push([
            'id' => 'user_' . $user->id,
            'nama' => $user->nama,
            'ic' => $user->ic_number,
            'hubungan' => 'Ketua Keluarga',
        ]);
    }

    // tanggungan lain
    foreach ($user->tanggungan as $t) {
        if ($t->id != $ahli_id) {
            $pewaris->push([
                'id' => 'tanggungan_' . $t->id,
                'nama' => $t->nama,
                'ic' => $t->ic_number,
                'hubungan' => $t->hubungan,
            ]);
        }
    }

    return view('user.borang', compact('user', 'ahli', 'draft', 'pewaris'));
}


    function store(Request $request)
    {
        // 1️⃣ Validate input
        $data = $request->validate([
            'ahli_id'           => 'required|integer',
            'nama_ahli'         => 'required|string',
            'ic_ahli'           => 'required|string',
            'tarikh_meninggal'  => 'required|date',
            'nama_pewaris'      => 'required|string',
            'ic_pewaris'        => 'required|string',
            'hubungan'          => 'required|string',
            'telefon'           => 'required|string',
            'alamat'            => 'required|string',
            'nama_bank'         => 'required|string',
            'no_akaun'          => 'required|string',
            'nama_akaun'        => 'required|string',
            'sijil_kematian'    => 'required|file|mimes:pdf|max:2048',
            'ic_pewaris_file'   => 'required|file|mimes:pdf|max:2048',
            'bukti_bank'        => 'required|file|mimes:pdf|max:2048',
        ]);

        // 2️⃣ Data untuk table tuntutan_khairat sahaja
        $formData = $request->only([
            'ahli_id',
            'nama_ahli',
            'ic_ahli',
            'tarikh_meninggal',
            'nama_pewaris',
            'ic_pewaris',
            'hubungan',
            'telefon',
            'alamat',
            'nama_bank',
            'no_akaun',
            'nama_akaun',
        ]);

        DB::beginTransaction();

        try {


            /* ================= CARI DRAFT ================= */
            $draft = TuntutanKhairat::where('user_id', auth()->id())
                ->where('ahli_id', $request->ahli_id)
                ->where('status', 'DRAFT')
                ->first();

            if ($draft) {
                // ✅ UPDATE DRAFT → PENDING
                $draft->update([
                    ...$formData,
                    'status' => 'PENDING',
                ]);

                $tuntutan = $draft;
            } else {
                // ✅ CREATE BARU TERUS PENDING
                $tuntutan = TuntutanKhairat::create([
                    ...$formData,
                    'user_id' => auth()->id(),
                    'status'  => 'PENDING',
                ]);
            }

            // 4️⃣ Folder upload
            $folder = public_path('uploads/tuntutan');
            if (!file_exists($folder)) {
                mkdir($folder, 0755, true);
            }

            // 5️⃣ Nama fail
            $time  = time();
            $sijil = $time . '_sijil.pdf';
            $ic    = $time . '_ic.pdf';
            $bank  = $time . '_bank.pdf';

            // 6️⃣ Move file
            $request->file('sijil_kematian')->move($folder, $sijil);
            $request->file('ic_pewaris_file')->move($folder, $ic);
            $request->file('bukti_bank')->move($folder, $bank);

            // 7️⃣ Simpan dokumen
            TuntutanDokumen::create([
                'tuntutan_id'    => $tuntutan->id,
                'nama_ahli'      => $data['nama_ahli'],
                'ic_ahli'        => $data['ic_ahli'],
                'sijil_kematian' => 'uploads/tuntutan/' . $sijil,
                'ic_pewaris'     => 'uploads/tuntutan/' . $ic,
                'bukti_bank'     => 'uploads/tuntutan/' . $bank,
            ]);

            DB::commit();

            return redirect()
                ->route('user.dashboard')
                ->with('success', 'Tuntutan berjaya dihantar');
        } catch (\Exception $e) {

            DB::rollBack();
            return back()->withErrors($e->getMessage());
        }
    }

    public function show(TuntutanKhairat $tuntutan)
    {
        abort_if($tuntutan->user_id !== auth()->id(), 403);
        $tuntutan->load('dokumen');
        return view('user.borangtuntut', compact('tuntutan'));
    }

    public function lihatPdf($dokumen)
    {
        $dokumen = TuntutanDokumen::find($dokumen);

        // Pastikan dokumen wujud & milik user
        if (!$dokumen || $dokumen->tuntutan->user_id !== auth()->id()) {
            abort(403);
        }

        $filePath = public_path($dokumen->file_path);

        if (!file_exists($filePath)) {
            abort(404);
        }

        return response()->file($filePath);
    }

public function manualForm($id)
{
    // ambil user (ahli) dari database
    $ahli = User::findOrFail($id);

    // optional draft (kalau belum guna)
    $draft = null;

    return view('khairat.manual', compact('ahli', 'draft'));
}



}
