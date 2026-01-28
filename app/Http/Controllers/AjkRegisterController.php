<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Models\AjkRegister;
use App\Models\AjkDocs;
use App\Models\AjkPakej;
use App\Models\Negeri;

class AjkRegisterController extends Controller
{
    public function showForm()
    {
        $negeri = Negeri::all();
        return view('register.form', compact('negeri'));
    }


    public function completeRegistration(Request $request)
    {

        try {
            // Validation rules
            $validator = Validator::make($request->all(), [
                // Tab 1: Maklumat Diri & Masjid
                'negeri' => 'required|string|max:50',
                'type' => 'required|string|max:20',
                'kariah' => 'required|string|max:150',
                'nama_masjid' => 'required|string|max:150',
                'alamat' => 'required|string|max:255',
                'alamat2' => 'nullable|string|max:255',
                'poskod' => 'required|string|max:10',
                'bandar' => 'required|string|max:100',
                'email' => 'required|email|max:150|unique:ajk_register,email',
                'password' => 'required|min:6|confirmed',

                // Tab 2: Dokumen
                'salinan_ic' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
                'sijil_pendaftaran' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
                'slip_akaun' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',


                // Maklumat Pendaftar
                'nama_pendaftar' => 'required|string|max:255',
                'notel' => 'required|string|max:30',
                'ic' => 'required|string|max:30',


                // Tab 3: Pakej
                'pakej' => 'required|in:Basic,Premium',
                'terms' => 'required|accepted',
                'bank_name' => 'required|string|max:100',
                'bank_account_no' => 'required|string|max:50',
                'bank_holder_name' => 'required|string|max:150',


            ], [
                'email.unique' => 'Alamat e-mel ini sudah didaftarkan. Sila gunakan e-mel lain.',
                'terms.accepted' => 'Anda mesti menerima terma dan syarat.',
                'password.confirmed' => 'Pengesahan kata laluan tidak sepadan.',
                '*.file' => 'Sila muat naik fail yang sah.',
                '*.mimes' => 'Hanya fail PDF',
                '*.max' => 'Saiz fail tidak boleh melebihi 3MB.',
                'salinan_ic.required' => 'Sila muat naik salinan IC.',
                'sijil_pendaftaran.required' => 'Sila muat naik sijil pendaftaran.',
                'slip_akaun.required' => 'Sila muat naik slip akaun.',
                'bank_name.required' => 'Sila pilih bank.',
                'bank_account_no.required' => 'Nombor akaun diperlukan.',
                'bank_holder_name.required' => 'Nama pemegang akaun diperlukan.',


            ]);


            if ($validator->fails()) {
                $errorMessage = '';
                foreach ($validator->errors()->all() as $error) {
                    $errorMessage .= '• ' . $error . '\n';
                }

                return redirect()->back()
                    ->withInput()
                    ->with('error', $errorMessage);
            }

            // Begin transaction
            \DB::beginTransaction();

            // Create AJK Registration
            $ajkRegister = AjkRegister::create([
                'nama_masjid' => $request->nama_masjid,
                'type' => $request->type,
                'kariah' => $request->kariah,
                'negeri' => $request->negeri,
                'alamat' => $request->alamat,
                'alamat2' => $request->alamat2,
                'poskod' => $request->poskod,
                'bandar' => $request->bandar,
                'nama_pendaftar' => $request->nama_pendaftar,  // ✅
                'notel' => $request->notel,                     // ✅
                'ic' => $request->ic,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'status' => 0,
                'trial_start' => now(),
                'trial_end' => now()->addMonths(2),
            ]);
            $ajkId = $ajkRegister->id; // ✅ ID sekarang ada

            $ajkRegister->update([
                'salinan_ic' => $this->storeFile($request->file('salinan_ic'), $ajkId),
                'sijil_pendaftaran' => $this->storeFile($request->file('sijil_pendaftaran'), $ajkId),
                'slip_akaun' => $this->storeFile($request->file('slip_akaun'), $ajkId),
            ]);

            // // $docData = [
            // //     'ajk_id' => $ajkId,
            // //     'nama_pendaftar' => $request->nama_pendaftar,
            // //     'notel' => $request->notel,
            // //     'ic' => $request->ic,
            // //     'salinan_ic' => $this->storeFile($request->file('salinan_ic'), $ajkId),
            // //     'sijil_pendaftaran' => $this->storeFile($request->file('sijil_pendaftaran'), $ajkId),
            // //     'slip_akaun' => $this->storeFile($request->file('slip_akaun'), $ajkId),
            // // ];
            // AjkDocs::create($docData);

            // Create Package record
            AjkPakej::create([
                'ajk_id' => $ajkRegister->id,
                'pakej' => $request->pakej,
                'price' => $this->getPrice($request->pakej),
                'bank_name' => $request->bank_name,
                'bank_account_no' => $request->bank_account_no,
                'bank_holder_name' => $request->bank_holder_name,
            ]);

            \DB::commit();

            // Log the registration
            \Log::info('New AJK Registration', [
                'id' => $ajkRegister->id,
                'masjid' => $ajkRegister->nama_masjid,
                'email' => $ajkRegister->email,
                'pakej' => $request->pakej
            ]);

            // Return success response
            return back()->with(
                'success',
                'Pendaftaran anda telah diterima. ' .
                    'Permohonan anda akan disahkan dalam tempoh 24 jam. ' .
                    'Sila tunggu sementara pihak kami memproses maklumat anda. ' .
                    'Anda akan dimaklumkan melalui notifikasi atau e-mel setelah pendaftaran disahkan.'
            );
        } catch (\Exception $e) {
            \DB::rollBack();

            // Log error
            \Log::error('AJK Registration Failed', [
                'error' => $e->getMessage(),
                'email' => $request->email ?? 'unknown'
            ]);

            return redirect()->back()
                ->withInput()
                ->with(
                    'error',
                    'Ralat sistem semasa pendaftaran. ' .
                        'Sila hubungi pihak admin jika masalah berterusan. ' .
                        'Ralat: ' . $e->getMessage()
                );
        }
    }

    public function docs()
    {
        return $this->hasOne(AjkDocs::class, 'ajk_id', 'id');
    }


    public function package()
    {
        return $this->hasOne(AjkPakej::class, 'ajk_id');
    }

    /**
     * Store uploaded file and return filename
     */
    private function storeFile($file, $ajkId)
    {
        if (!$file) return null;

        // Folder ikut ajk_id → confirm unique
        $path = public_path("uploads/ajk_docs/" . $ajkId);

        // Create folder kalau belum ada
        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }

        // Unique filename
        $filename = time() . '_' . $file->getClientOriginalName();

        // Move file
        $file->move($path, $filename);

        // Return relative path simpan dalam DB
        return "uploads/ajk_docs/$ajkId/$filename";
    }


    /**
     * Check email availability (for AJAX)
     */
    public function checkEmail(Request $request)
    {
        $email = $request->email;
        $exists = AjkRegister::where('email', $email)->exists();

        return response()->json([
            'available' => !$exists,
            'message' => $exists ? 'E-mel sudah didaftarkan' : 'E-mel tersedia'
        ]);
    }

    /**
     * Get registration status
     */
    public function getStatus($email)
    {
        $registration = AjkRegister::with(['documents', 'package'])
            ->where('email', $email)
            ->first();

        if (!$registration) {
            return response()->json(['error' => 'Pendaftaran tidak dijumpai'], 404);
        }

        return response()->json([
            'status' => $registration->status,
            'status_text' => $this->getStatusText($registration->status),
            'masjid' => $registration->nama_masjid,
            'created_at' => $registration->created_at->format('d/m/Y H:i'),
        ]);
    }

    /**
     * Get status text
     */
    private function getStatusText($status)
    {
        $statuses = [
            0 => 'Menunggu Kelulusan',
            1 => 'Telah Diluluskan',
            2 => 'Ditolak'
        ];

        return $statuses[$status] ?? 'Tidak Diketahui';
    }

    private function getPrice($pakej)
    {
        return $pakej === 'Basic' ? 99 : 149;
    }

    public function showCompleteForm()
    {
        return view('ajk.complete-profile');
    }
}
