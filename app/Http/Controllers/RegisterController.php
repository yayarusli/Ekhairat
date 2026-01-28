<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Tanggungan;
use App\Models\Waris;
use App\Models\Negeri;
use App\Models\Masjid;
use App\Models\AjkRegister;
use App\Models\HargaKhairat;
use App\Models\Payment;
use App\Models\UserRegister;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class RegisterController extends Controller
{
    public function showForm(Request $request)
    {
        $negeri = Negeri::orderBy('nama')->get();
        return view('user.register', compact('negeri'));
    }

        public function store(Request $request)
        {

            // ✅ BASIC VALIDATION
            $request->validate([
                'nama' => 'required|string',
                'ic_number' => 'required|string|unique:users,ic_number',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:6',
                'masjid_id' => 'required|exists:masjids,id',
            ]);

            // ✅ CHECK UMUR PEMOHON (FROM IC)
                    $info = $this->extractDobAgeFromIc($request->ic_number);
                     if (!$info) {
                        return back()->withErrors([
                            'ic_number' => 'Nombor IC tidak sah.'
                        ])->withInput();
                    }
                    $umur = $info['umur'];

                    if ($umur < 18) {
                        return back()->withErrors([
                            'ic_number' => 'Pendaftaran hanya dibenarkan untuk umur 18 tahun ke atas.'
                        ])->withInput();
                    }

                if (!empty($request->tanggungan)) {
                


                foreach ($request->tanggungan as $t) {

            if (empty($t['nama']) || empty($t['ic'])) continue;

            $infoT = $this->extractDobAgeFromIc($t['ic']);

            if (!$infoT) continue; // skip tanggungan tak lengkap

            $ageT = $infoT['umur'];


            // Normalize hubungan → lowercase, trim spaces
            $hubungan = strtolower(trim((string)$t['hubungan']));

            // Check OKU
            $isOku = !empty($t['oku']);

            // Auto layak kalau OKU
            if ($isOku) continue;

            // Auto layak kalau warga emas
            if ($ageT >= 60) continue;

            // RULE KHAS: ANAK umur > 24 tidak layak
            if ($hubungan === 'anak') {

                if ($ageT > 24) {
                    return back()->withErrors([
                        'tanggungan' => 'Anak bernama ' . $t['nama'] .
                            ' tidak layak (umur lebih 24 tahun kecuali OKU atau warga emas).'
                    ])->withInput();
                }

                continue;
            }
        }
}



        // ✅ VALIDATE WARIS
        if ($request->waris_ic) {

            $infoW = $this->extractDobAgeFromIc($request->waris_ic);

            // Jika IC waris tak valid → bagi error
            if (!$infoW) {
                return back()->withErrors([
                    'waris_ic' => 'Nombor IC waris tidak sah.'
                ])->withInput();
            }

            $ageW = $infoW['umur'];

            if ($ageW < 18) {
                return back()->withErrors([
                    'waris_ic' => 'Waris mestilah berumur 18 tahun ke atas.'
                ])->withInput();
            }
        }

        DB::beginTransaction();

        try {

            // ✅ SIMPAN USER
            $user = UserRegister::create([
                'nama'          => $request->nama,
                'ic_number'     => $request->ic_number,
                'tarikh_lahir'  => $info['tarikh_lahir'],
                'umur'          => $umur,
                'jantina'       => $request->jantina,
                'bangsa'        => $request->bangsa,
                'statususer'    => $request->statususer,
                'alamat'        => $request->alamat,
                'telefon_bimbit'=> $request->telefon_bimbit,
                'email'         => $request->email,
                'password'      => Hash::make($request->password),
                'masjid_id'     => $request->masjid_id,
                'agree_terms'   => $request->agree_terms ? 1 : 0,
                'paid'          => $request -> paid ? 1:0,

                // STATUS
                'status' => 'active',
                
                // WARIS
                'waris_nama' => $request->waris_nama,
                'waris_ic' => $request->waris_ic,
                'waris_alamat' => $request->waris_alamat,
                'waris_telefon_pejabat' => $request->waris_telefon_pejabat,
                'waris_telefon_bimbit' => $request->waris_telefon_bimbit,
                ]);
            

            // ✅ DAPATKAN HARGA
                $harga = HargaKhairat::where('masjid_id', $request->masjid_id)->first();

                if (!$harga) {
                    throw new \Exception('Harga khairat belum ditetapkan oleh masjid ini.');
                }

                $wakalah = 10;

                $jumlahBayaran =
                    ($harga->bayaran_tahunan ?? 0) +
                    ($harga->yuran_pendaftaran ?? 0) +
                    $wakalah;

                // ✅ SIMPAN PAYMENT
                $payment = Payment::create([
                    'user_id'        => $user->id,
                    'masjid_id'      => $request->masjid_id,
                    'amount'         => $jumlahBayaran,
                    'payment_method' => 'MANUAL',
                    'status'         => 'DRAFT',
                    'remarks'        => 'Menunggu resit pembayaran',
                ]);

                // ✅ UPLOAD RESIT (JIKA ADA)
                if ($request->hasFile('resit_file')) {

                    $resitPath = $request->file('resit_file')
                        ->store('resit_pembayaran', 'public');

                    $payment->update([
                        'resit_path' => $resitPath,
                        'status'     => 'PENDING',
                    ]);
                }

                // ✅ COMMIT (PALING PENTING)
                DB::commit();

                return redirect()
                    ->route('login.form')
                    ->with('success', 'Pendaftaran berjaya. Sila tunggu pengesahan pembayaran.');

            } catch (\Throwable $e) {

                DB::rollBack();

                dd(
                    $e->getMessage(),
                    $e->getFile(),
                    $e->getLine()
                );
            }
        }
    public function getHargaKhairat($masjidId)
{
    $harga = HargaKhairat::where('masjid_id', $masjidId)->first();

    if (!$harga) {
        return response()->json(null, 404);
    }

    return response()->json([
        'bayaran_tahunan'     => $harga->bayaran_tahunan,
        'yuran_pendaftaran'  => $harga->yuran_pendaftaran,
    ]);
}

   private function extractDobAgeFromIc($ic)
{
    // Remove ANY non-digit
    $ic = preg_replace('/[^0-9]/', '', $ic);

    // Skip if empty or not 12 digits
    if (strlen($ic) !== 12) {
        return null;
    }

    $dob = substr($ic, 0, 6);

    $year  = (int) substr($dob, 0, 2);
    $month = (int) substr($dob, 2, 2);
    $day   = (int) substr($dob, 4, 2);

    // Validate date parts
    if ($month < 1 || $month > 12 || $day < 1 || $day > 31) {
        return null;
    }

    $year = $year < 30 ? 2000 + $year : 1900 + $year;

    $tarikh_lahir = "$year-$month-$day";

    return [
        'tarikh_lahir' => $tarikh_lahir,
        'umur' => \Carbon\Carbon::parse($tarikh_lahir)->age
    ];
}



    // ✅ AJAX: GET BANDAR
    public function getBandar($negeri)
    {
        return AjkRegister::where('negeri', $negeri)
            ->select('bandar')
            ->distinct()
            ->orderBy('bandar')
            ->get();
    }

    public function getKariah($bandar)
    {
        return AjkRegister::where('bandar', $bandar)
            ->select('kariah')
            ->distinct()
            ->orderBy('kariah')
            ->get();
    }

    // ✅ AJAX: GET MASJID
    public function getMasjid($kariah)
    {
        return Masjid::where('kariah', $kariah)
            ->where('status', 'active')
            ->select('id', 'nama')
            ->orderBy('nama')
            ->get();
    }

    // ✅ AJAX: GET POSKOD
    public function getPoskod($bandar)
    {
        $poskod = AjkRegister::where('bandar', $bandar)
            ->select('poskod')
            ->first();

        return response()->json([
            'poskod' => $poskod->poskod ?? null
        ]);
    }


}
