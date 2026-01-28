<?php
namespace App\Http\Controllers;

use App\Mail\AjkApprovedMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Models\AjkPakej;
use App\Models\AjkRegister;
use App\Models\User;
use App\Models\Masjid;
use App\Models\Ajks;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;





class AjkApprovalController extends Controller
{
public function dashboard(Request $request)
{
    // kira total
    $total = AjkRegister::count();
    $pending = AjkRegister::where('status', 0)->count();
    $approved = AjkRegister::where('status', 1)->count();
    $rejected = AjkRegister::where('status', 2)->count();

    // base query
    $query = AjkRegister::orderBy('created_at', 'desc');

    // filter status (jika ada)
    if ($request->status !== null && $request->status !== '') {
        $query->where('status', $request->status);
    }

    $applications = $query->get();

    return view('admin.dashboard', compact(
        'applications',
        'total',
        'pending',
        'approved',
        'rejected'
    ));
}



    public function view($id)
{
    $app = AjkRegister::with(['package'])->findOrFail($id);

    return view('admin.view', compact('app'));
}


public function approveRegister($id)
{
    DB::beginTransaction();

    try {
        $app = AjkRegister::findOrFail($id);

        // ❌ Elak approve dua kali
        if ($app->status != 0) {
            return back()->with('error', 'Permohonan ini telah diproses.');
        }

        /* =====================================================
         * 1️⃣ CREATE MASJID
         * ===================================================== */
        $masjid = Masjid::create([
            'nama'    => $app->nama_masjid,
            'type'    => $app->type,
            'negeri'  => $app->negeri,
            'alamat'  => $app->alamat,
            'alamat2' => $app->alamat2,
            'poskod'  => $app->poskod,
            'bandar'  => $app->bandar,
            'kariah'  => $app->kariah,
            'status'  => 'active',
        ]);

        /* =====================================================
         * 2️⃣ CREATE USER (AJK)
         * ===================================================== */
        $user = User::create([
            'nama'        => $app->nama_pendaftar,
            'ic_number'   => $app->ic,
            'email'       => $app->email,
            'telefon_bimbit' => $app->telefon,
            'password'      => $app->password,
            'masjid_id'   => $masjid->id,
            'role'        => '1',
            'status'      => 'active',
            'agree_terms' => 1,
        ]);

        /* =====================================================
         * 3️⃣ CREATE AJK (LINK USER ↔ MASJID)
         * ===================================================== */
        Ajks::create([
            'user_id'   => $user->id,
            'masjid_id' => $masjid->id,
            'position'  => $app->jawatan ?? 'AJK',
            'ic'        => $app->ic,
            'notel'     => $app->notel,
        ]);

        /* =====================================================
         * 4️⃣ UPDATE STATUS PERMOHONAN
         * ===================================================== */
        $app->update([
            'status' => 1, // approved
        ]);

        /* =====================================================
         * 5️⃣ HANTAR EMAIL
         * ===================================================== */
        Mail::to($app->email)->send(new AjkApprovedMail($app));

        DB::commit();

        return redirect()->back()
            ->with('success', 'Permohonan diluluskan, user & masjid berjaya diwujudkan.');


    } catch (\Exception $e) {
        DB::rollBack();

        dd(
            $e->getMessage(),
            $e->getFile(),
            $e->getLine()
        );
    }
}



public function reject($id)
{
    $app = AjkRegister::findOrFail($id);

    if ($app->status != 0) {
        return redirect()->back()
            ->with('error', 'Permohonan ini telah diproses.');
    }

    $app->update(['status' => 2]);

    return redirect()->route('admin.dashboard')->with('success', 'Permohonan ditolak.');
}


public function listMasjid(Request $request)
{
    $packages = AjkPakej::select('pakej')->distinct()->get();

    // Base query: hanya yang status=1 (approved)
    $query = AjkRegister::with('package')
        ->where('status', 1)
        ->orderBy('nama_masjid', 'asc'); // 🔹 sort alphabetically

    // Kalau user pilih pakej
    if ($request->package) {
        $query->whereHas('package', function($q) use ($request) {
            $q->where('pakej', $request->package);
        });
    }

    $approved = $query->get();

    return view('admin.approved', compact('approved', 'packages'));
}

public function details($id)
{
    $app = AjkRegister::with(['package'])->findOrFail($id);

    return view('admin.details', compact('app'));
}



}
