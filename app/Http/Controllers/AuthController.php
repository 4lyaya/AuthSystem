<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Mail\VerificationEmail;
use App\Models\PasswordResetToken;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // Show Login Page
    public function showLogin()
    {
        return view('auth.login');
    }

    // Show Register Page
    public function showRegister()
    {
        return view('auth.register');
    }

    // Handle Login
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->has('remember'))) {
            $request->session()->regenerate();

            return response()->json([
                'success' => true,
                'redirect' => route('dashboard'),
                'message' => 'Login berhasil!'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Email atau password salah!'
        ], 401);
    }

    // Handle Register
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'terms' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'email_verified_at' => now(), // Untuk demo, langsung verifikasi
        ]);

        Auth::login($user);

        return response()->json([
            'success' => true,
            'redirect' => route('dashboard'),
            'message' => 'Registrasi berhasil! Selamat datang.'
        ]);
    }

    // Handle Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // Show Forgot Password Page
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    // Handle Forgot Password
    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Generate token
        $token = Str::random(60);
        $email = $request->email;

        // Simpan ke database
        PasswordResetToken::updateOrCreate(
            ['email' => $email],
            [
                'token' => hash('sha256', $token),
                'created_at' => Carbon::now()
            ]
        );

        // Generate reset link
        $resetLink = route('reset-password', [
            'token' => $token,
            'email' => $email
        ]);

        // TODO: Kirim email dengan reset link
        // Mail::to($email)->send(new PasswordResetMail($resetLink));

        return response()->json([
            'success' => true,
            'message' => 'Link reset password telah dikirim ke email Anda!'
        ]);
    }

    public function showResetPassword($token, $email)
    {
        // Validasi token
        $tokenData = PasswordResetToken::where('email', $email)
            ->where('token', hash('sha256', $token))
            ->first();

        if (!$tokenData) {
            return redirect()->route('login')
                ->with('error', 'Token reset password tidak valid atau telah kadaluarsa.');
        }

        // Cek apakah token masih valid (misal: 60 menit)
        $tokenAge = Carbon::parse($tokenData->created_at)->diffInMinutes(Carbon::now());
        if ($tokenAge > 60) {
            $tokenData->delete();
            return redirect()->route('login')
                ->with('error', 'Token reset password telah kadaluarsa.');
        }

        return view('auth.reset-password', compact('token', 'email'));
    }

    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'token' => 'required',
            'password' => 'required|min:6|confirmed'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Validasi token
        $tokenData = PasswordResetToken::where('email', $request->email)
            ->where('token', hash('sha256', $request->token))
            ->first();

        if (!$tokenData) {
            return response()->json([
                'success' => false,
                'message' => 'Token reset password tidak valid!'
            ], 400);
        }

        // Cek expiry
        $tokenAge = Carbon::parse($tokenData->created_at)->diffInMinutes(Carbon::now());
        if ($tokenAge > 60) {
            $tokenData->delete();
            return response()->json([
                'success' => false,
                'message' => 'Token reset password telah kadaluarsa!'
            ], 400);
        }

        // Update password user
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        // Hapus token
        $tokenData->delete();

        return response()->json([
            'success' => true,
            'redirect' => route('login'),
            'message' => 'Password berhasil direset! Silakan login.'
        ]);
    }
}