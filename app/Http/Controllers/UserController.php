<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\TuntutanKhairat;
use App\Models\PembayaranKhairat;
use App\Models\User;
use App\Models\Masjid;
use Carbon\Carbon;

class UserController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $user->load('waris', 'tanggungan', 'ahliKariah.masjid');

        /**
         * ============================
         * AMBIL SEMUA TUNTUTAN USER
         * ============================
         */
        $tuntutan = TuntutanKhairat::where('user_id', $user->id)
            ->whereIn('status', ['DRAFT', 'PENDING', 'APPROVED', 'REJECTED'])
            ->get()
            ->keyBy('ahli_id');

        /**
         * ============================
         * PEMBAYARAN
         * ============================
         */
        $pembayaran = PembayaranKhairat::whereHas('tuntutan', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
        ->orderBy('tarikh_kelulusan', 'desc')
        ->get();

        /**
         * ============================
         * STATUS AKTIF KHAIRAT
         * ============================
         */
        $statusAktif =
            $user->status === 'ACTIVE' &&
            $user->membership_end &&
            Carbon::now()->lte(Carbon::parse($user->membership_end));

        /**
         * ============================
         * DATA PEMOHON UTAMA
         * ============================
         */
        // TUNTUTAN PEMOHON UTAMA
        $tuntutanAhli = TuntutanKhairat::where('user_id', $user->id)
            ->whereNull('ahli_id')
            ->latest()
            ->first();

        // TUNTUTAN TANGGUNGAN
        $tuntutan = TuntutanKhairat::where('user_id', $user->id)
            ->whereNotNull('ahli_id')
            ->get()
            ->keyBy('ahli_id');

        $statusTuntutan = $tuntutanAhli->status ?? null;

        $isApproved = $statusTuntutan === 'APPROVED';
        $isPending  = $statusTuntutan === 'PENDING';
        $isRejected = $statusTuntutan === 'REJECTED';

        // ❗ INI YANG HILANG SEBELUM NI
        $isTakLayak = $isApproved || $isPending;
        $isLayak    = $statusAktif && !$isTakLayak;

        return view('user.dashboard', compact(
            'user',
            'tuntutan',
            'pembayaran',
            'statusAktif',
            'tuntutanAhli',
            'isApproved',
            'isPending',
            'isRejected',
            'isTakLayak',
            'isLayak'
        ));
    }



public function Keluarga()
{
    $user = Auth::user();
    $user = Auth::user()->load('ahliKariah');

    // Ambil semua tanggungan user
    $tanggungan = $user->tanggungan;

    // Tambah umur & kelayakan
    $tanggungan = $tanggungan->map(function ($t) {
        if ($t->tarikh_lahir) {
            $umur = Carbon::parse($t->tarikh_lahir)->age;
        } else {
            $tahun = substr($t->ic_number, 0, 2);
            $bulan = substr($t->ic_number, 2, 2);
            $hari  = substr($t->ic_number, 4, 2);
            $tahunPenuh = $tahun > now()->format('y') ? '19'.$tahun : '20'.$tahun;
            $umur = Carbon::createFromDate($tahunPenuh, $bulan, $hari)->age;
        }

        $t->umur = $umur;
        $t->layak = !($t->hubungan === 'ANAK' && $umur < 24);

        return $t;
    });


        /**
         * ============================
         * STATUS TUNTUTAN KETUA
         * ============================
         */
       // Ambil tuntutan ketua
    $tuntutanKetua = TuntutanKhairat::where('user_id', $user->id)
        ->whereNull('ahli_id')
        ->latest()
        ->first();

    // Status ketua
    $statusKetua = $tuntutanKetua?->status ?? 'TIADA';

    // Boleh mohon atau tak
    $bolehMohonKetua = !in_array($statusKetua, ['PENDING', 'APPROVED']);

    foreach ($tanggungan as $t) {

    // ambil tuntutan latest untuk tanggungan ni
    $tuntutanT = TuntutanKhairat::where('user_id', $user->id)
        ->where('ahli_id', $t->id)
        ->latest()
        ->first();

    // STATUS (string je, simple)
    $t->statusTuntutan = $tuntutanT?->status ?? 'TIADA';

    // BOLEH MOHON ATAU TIDAK
    $t->bolehMohon = !in_array($t->statusTuntutan, ['PENDING', 'APPROVED']);
}

    // Summary
    $jumlahAhli = 1 + $tanggungan->count();
    $jumlahTuntutan = TuntutanKhairat::where('user_id', $user->id)->count();

    return view('user.keluarga', compact(
        'user',
        'tanggungan',
        'jumlahAhli',
        'jumlahTuntutan',
        'statusKetua',
        'bolehMohonKetua',
    ));
}

}
