<?php

namespace App\Http\Controllers;

use App\Models\UserRegister;
use App\Models\User;
use App\Models\AhliKariah;
use App\Models\Waris;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class UserApprovalController extends Controller
{

public function index(Request $request)
    {
        $status = $request->status;

        $applications = UserRegister::when($status !== null && $status !== '', function ($q) use ($status) {
                $q->where('approval_status', $status);
            })
            ->latest()
            ->get();

        return view('admin.user', [
            'applications' => $applications,
            'total'    => UserRegister::count(),
            'pending'  => UserRegister::where('approval_status', 'PENDING')->count(),
            'approved' => UserRegister::where('approval_status', 'APPROVED')->count(),
            'rejected' => UserRegister::where('approval_status', 'REJECTED')->count(),
        ]);
    }

    public function show($id)
    {
        $user = UserRegister::findOrFail($id);
        $payment = Payment::where('user_id', $user->id)->latest()->first();
        return view('user.approve', compact('user', 'payment'));
    }
    public function approve($id)
    {
        DB::beginTransaction();

        try {
            // 1️⃣ Ambil data pendaftaran
            $register = UserRegister::findOrFail($id);

            // Elak approve dua kali
            if ($register->approval_status === 'APPROVED') {
                return back()->with('error', 'Permohonan ini telah diluluskan.');
            }

            // 2️⃣ Create USER (login table)
            $user = User::create([
                'nama'          => $register->nama,
                'ic_number'     => $register->ic_number,
                'tarikh_lahir'  => $register->tarikh_lahir,
                'umur'          => $register->umur,
                'jantina'    => $register->jantina,
                'bangsa'     =>$register->bangsa,
                'statususer' =>$register->statususer,
                'alamat'     =>$register->alamat,
                'telefon_bimbit'     =>$register->telefon_bimbit,
                'email'      => $register->email,
                'password'   => $register->password,
                'masjid_id'  => $register->masjid_id,
                'role'        => '2',
                'status'     => 'ACTIVE',
                'membership_start' => now(),
                'membership_end'   => now()->addYear(),
            ]);

            // 3️⃣ Create AHLI KARIAH
            AhliKariah::create([
                'user_id'  => $user->id,
                'masjid_id'=> $register->masjid_id,
                'ic'       => $register->ic_number,
                'notel'    => $register->telefon_bimbit,
                'alamat'   => $register->alamat,
                'status'   => 'active',
                'membership_start' => now(),
                'membership_end'   => now()->addYear(),
            ]);

            // 4️⃣ Create WARIS
            Waris::create([
                'user_id'          => $user->id,
                'nama'             => $register->waris_nama,
                'ic_number'        => $register->waris_ic,
                'alamat'           => $register->waris_alamat,
                'telefon_pejabat'  => $register->waris_telefon_pejabat,
                'telefon_bimbit'   => $register->waris_telefon_bimbit,
            ]);

            // 5️⃣ Update USER REGISTER
            $register->update([
                'approval_status' => 'APPROVED',
            ]);

            // 6️⃣ Update PAYMENT → SUCCESS
            Payment::where('user_id', $user->id)
                ->where('masjid_id', $register->masjid_id)
                ->update([
                    'status'  => 'SUCCESS',
                    'paid_at'=> now(),
                ]);

            DB::commit();

            return back()->with('success', 'Ahli berjaya diluluskan.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with(
                'error',
                'Ralat semasa kelulusan: ' .dd($e->getMessage())
            );
        }
    }

            public function reject($id)
        {
            $register = UserRegister::findOrFail($id);

            if ($register->approval_status === 'REJECTED') {
                return back()->with('error', 'Permohonan ini telah ditolak.');
            }

            $register->update([
                'approval_status' => 'REJECTED',
            ]);

            return back()->with('success', 'Permohonan telah ditolak.');
        }

}
