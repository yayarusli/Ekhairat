<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Tanggungan;
use App\Models\AjkRegister;
use App\Models\TuntutanKhairat;
use App\Models\PembayaranKhairat;
use App\Models\AhliKariah;

class AjkDashboardController extends Controller
{

   protected function checkAjkSetup($ajk)
{
    $masjidId = $ajk->masjid_id;

    if (!$masjidId) {
        return false;
    }

    $harga = \App\Models\HargaKhairat::where('masjid_id', $masjidId)->exists();
    $bank  = \App\Models\Bank::where('masjid_id', $masjidId)->exists();

    return $harga && $bank;
}


public function dashboard()
{

    // Use default auth() helper instead of guard('ajk')
    $user = auth()->user(); // This will get the currently authenticated user
    
    // Check if user is AJK (role 1)
    if ($user->role != 1) {
        return redirect()->route('login')
            ->with('error', 'Akses tidak dibenarkan. Sila log masuk sebagai AJK.');
    }
    
    $masjidId = $user->masjid_id; // Now using $user instead of $ajk

    if (!$this->checkAjkSetup($user)) {
        return redirect()->route('ajk.setup')
            ->with('warning', 'Sila lengkapkan maklumat AJK terlebih dahulu.');
    }

    // ===============================
    // KIRA TUNTUTAN KHAIRAT PENDING
    // ===============================
    $jumlahTuntutanPending = TuntutanKhairat::where('status', 'PENDING')
        ->whereIn('user_id', function ($q) use ($user) {
            $q->select('id')
            ->from('users')
            ->where('masjid_id', $user->masjid_id);
        })
        ->count();

    // ===============================
    // SENARAI AHLI
    // ===============================
    $ahli = AhliKariah::with('tanggungan') // pastikan ada relasi tanggungan
    ->where('masjid_id', $masjidId)
    ->orderBy('umur', 'asc') // atau nama kalau ada
    ->get();

    // ===============================
    // KIRAAN AHLI
    // ===============================
    $jumlahKetua = AhliKariah::where('masjid_id', $masjidId)->count();

    $jumlahTanggungan = Tanggungan::whereIn(
        'user_id', AhliKariah::where('masjid_id', $masjidId)->pluck('user_id')
    )->count();

    $jumlahAhli = $jumlahKetua + $jumlahTanggungan;

    $jumlahLelaki = AhliKariah::where('masjid_id', $masjidId)->where('Jantina','LELAKI')->count()
        + Tanggungan::whereIn('user_id', AhliKariah::where('masjid_id', $masjidId)->pluck('user_id'))
            ->where('jantina','LELAKI')->count();

    $jumlahPerempuan = AhliKariah::where('masjid_id', $masjidId)->where('Jantina','PEREMPUAN')->count()
        + Tanggungan::whereIn('user_id', AhliKariah::where('masjid_id', $masjidId)->pluck('user_id'))
            ->where('jantina','PEREMPUAN')->count();
        return view('pic.dashboard', compact (
            'ahli',
            'jumlahAhli',
            'jumlahKetua',
            'jumlahTanggungan',
            'jumlahLelaki',
            'jumlahPerempuan',
            'jumlahTuntutanPending'
        ));
    }


  public function index()
{
    $ajk = auth()->guard('ajk')->user();
    $masjidId = $ajk->masjid_id;

    if (!$this->checkAjkSetup($ajk)) {
        return redirect()->route('ajk.setup')
            ->with('warning', 'Sila lengkapkan maklumat AJK terlebih dahulu.');
    }

    $users = User::with(['tanggungan.tuntutan', 'tuntutan'])
        ->where('masjid_id', $masjidId)
        ->orderBy('nama', 'asc')
        ->get();

    $senarai = collect();

    foreach ($users as $user) {
        // ===== STATUS KETUA =====
        $tuntutanUser = $user->tuntutan
            ->where('status', 'APPROVED')
            ->first();

        $userAktif = $user->status === 'ACTIVE' && !$tuntutanUser;

        // 👉 MASUK KETUA (GUNAKAN ID SAHAJA, TANPA 'U')
        $senarai->push((object)[
            'id'     => $user->id, // HANYA ID, TANPA 'U'
            'nama'   => $user->nama,
            'alamat' => $user->alamat,
            'jenis'  => $user->statususer, // BERKELUARGA / INDIVIDU
            'status' => $userAktif ? 'Aktif' : 'Tidak Aktif',
            'type'   => 'user', // tambah type untuk bezakan
            'hubungan' => 'Ketua Keluarga'
        ]);

        // ===== TANGGUNGAN =====
        foreach ($user->tanggungan as $tan) {
            $tuntutanTan = $tan->tuntutan
                ->where('status', 'APPROVED')
                ->first();

            // Tanggungan auto tak aktif jika ketua tak aktif
            $tanAktif = $userAktif && !$tuntutanTan;
            $senarai->push((object)[
                'id'     => $user->id, // ID KETUA (sama seperti atas)
                'nama'   => $tan->nama,
                'alamat' => $user->alamat,
                'jenis'  => 'BERKELUARGA',
                'status' => $tanAktif ? 'Aktif' : 'Tidak Aktif',
                'type'   => 'tanggungan',
                'hubungan' => ucfirst($tan->hubungan),
                'tanggungan_id' => $tan->id // simpan ID tanggungan jika perlu
            ]);
        }
    }
    $page    = request()->get('page', 1);
    $perPage = 10;

    $ahli = new \Illuminate\Pagination\LengthAwarePaginator(
        $senarai->forPage($page, $perPage),
        $senarai->count(),
        $perPage,
        $page,
        [
            'path'  => request()->url(),
            'query' => request()->query(),
        ]
    );

    $jumlahKetua = User::where('masjid_id', $masjidId)->count();

    $jumlahTanggungan = Tanggungan::whereIn(
        'user_id',
        User::where('masjid_id', $masjidId)->pluck('id')
    )->count();

    // ❗ KEKAL
    $jumlahAhli = $jumlahKetua + $jumlahTanggungan;

    $aktif = $senarai->where('status', 'Aktif')->count();
    $takAktif = $senarai->where('status', 'Tidak Aktif')->count();
    return view('khairat.list', compact(
        'ahli',
        'jumlahAhli',
        'jumlahKetua',
        'jumlahTanggungan',
        'aktif',
        'takAktif'
    ));
}


public function butiranAhli($id)
{
    $ajk = auth()->guard('ajk')->user();
    $masjidId = $ajk->masjid_id;

    if (!$this->checkAjkSetup($ajk)) {
        return redirect()->route('ajk.setup')
            ->with('warning', 'Sila lengkapkan maklumat AJK terlebih dahulu.');
    }

    // Langsung cari user berdasarkan ID
    $ahli = User::with(['tanggungan', 'waris'])
        ->where('masjid_id', $masjidId)
        ->findOrFail($id);

    // AMBIL SEMUA DATA PEMBAYARAN (ALL RECORDS)
    $pembayaran = PembayaranKhairat::whereHas('tuntutan', function ($q) use ($ahli, $ajk) {
        $q->where('user_id', $ahli->id)
        ->whereHas('user', function ($u) use ($ajk) {
            $u->where('masjid', $ajk->id);
        });
    })->get();

    return view('khairat.butiran', [
        'ahli'        => $ahli,
        'tanggungan'  => $ahli->tanggungan ?? collect(),
        'waris'       => $ahli->waris ?? collect(), // tambah ini jika perlu
        'tuntutan'    => null,
        'pembayaran'  => $pembayaran,
    ]);
}

}