<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User_232183;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use App\Mail\OtpMail;

class AuthController extends Controller
{
    // REGISTER
    public function register(Request $request)
    {
        $request->validate([
            'fullname' => 'required',
            'username' => 'required|unique:user_232183,username',
            'password' => 'required|min:6',
        ]);

        $otp = rand(100000, 999999);

        $user = User_232183::create([
            'fullname' => $request->fullname,
            'username' => $request->username,

            'email' => filter_var(
                $request->login,
                FILTER_VALIDATE_EMAIL
            )
                ? $request->login
                : null,

            'phone' => !filter_var(
                $request->login,
                FILTER_VALIDATE_EMAIL
            )
                ? $request->login
                : null,

            'password' => Hash::make(
                $request->password
            ),

            'birth_day' => $request->birth_day,
            'birth_month' => $request->birth_month,
            'birth_year' => $request->birth_year,

            'otp' => $otp,
            'otp_expired_at' => now()->addMinutes(5),
            'is_verified' => false,
        ]);

        // OTP WHATSAPP
        if ($user->phone) {

            $phone = preg_replace(
                '/^0/',
                '62',
                $user->phone
            );

            Http::withHeaders([
                'Authorization' =>
                    'PrJiWA9Dnd5Gm8Hvdez8'
            ])->post(
                'https://api.fonnte.com/send',
                [
                    'target' => $phone,

                    'message' =>
                        "Kode OTP SosialKita Anda: $otp\n\n" .
                        "Jangan berikan kode ini kepada siapa pun."
                ]
            );

        } else {

            // OTP EMAIL
            Mail::to(
                $user->email
            )->send(
                new OtpMail($otp)
            );
        }

        return response()->json([
            'success' => true,
            'message' => $user->phone
                ? 'OTP telah dikirim ke WhatsApp'
                : 'OTP telah dikirim ke Email'
        ]);
    }

    // LOGIN
    public function login(Request $request)
    {
        $user = User_232183::where(
            'email',
            $request->login
        )
            ->orWhere(
                'phone',
                $request->login
            )
            ->orWhere(
                'username',
                $request->login
            )
            ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        if (!$user->is_verified) {
            return response()->json([
                'success' => false,
                'message' => 'Akun belum diverifikasi'
            ], 403);
        }

        if (
            !Hash::check(
                $request->password,
                $user->password
            )
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Password salah'
            ], 401);
        }

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'data' => $user
        ]);
    }

    // VERIFY OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'otp' => 'required'
        ]);

        $user = User_232183::where(
            function ($q) use ($request) {

                $q->where(
                    'email',
                    $request->login
                )
                ->orWhere(
                    'phone',
                    $request->login
                )
                ->orWhere(
                    'username',
                    $request->login
                );
            }
        )
        ->where(
            'otp',
            $request->otp
        )
        ->where(
            'otp_expired_at',
            '>',
            now()
        )
        ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'OTP salah atau kadaluarsa'
            ]);
        }

        $user->update([
            'is_verified' => true,
            'otp' => null,
            'otp_expired_at' => null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Verifikasi berhasil'
        ]);
    }

    // PROFILE
    public function profile($id)
    {
        $user = User_232183::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'user' => $user
        ]);
    }
}