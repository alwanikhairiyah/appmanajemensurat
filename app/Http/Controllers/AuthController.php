<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\OtpMail;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

  public function login(Request $request)
{
    $credentials = [
        'username' => $request->username,
        'password' => $request->password
    ];

    if (Auth::attempt($credentials)) {

        $request->session()->regenerate();

        $user = Auth::user();

        if ($user->role == 'admin') {
            return redirect('/admin/dashboard');
        }

        if ($user->role == 'pegawai') {

            if ($user->level_pegawai == 'operator') {
                return redirect('/operator/dashboard');
            }

            return redirect('/pegawai/dashboard');
        }

        if ($user->role == 'pejabat') {
            return redirect('/pejabat/dashboard');
        }

        return redirect('/auth/pemohon/dashboard');
    }

    return back()->with(
        'error',
        'Username atau Password salah'
    );
}
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'username' => 'required|unique:tbl_user,username',
            'email' => 'required|email|unique:tbl_user,email',
            'password' => 'required|min:8'
        ]);

        User::create([
            'id_jabatan' => 4,
            'nama' => $request->nama,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pemohon'
        ]);

        return redirect('/')
            ->with('success','Akun berhasil dibuat');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }

    public function jabatan()
{
    return $this->belongsTo(Jabatan::class, 'id_jabatan');
}

public function showForgotPassword()
{
    return view('auth.forgot-password');
}

public function sendOtp(Request $request)
{
    $request->validate([
        'email' => 'required|email'
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user) {
        return back()->with('error', 'Email tidak terdaftar.');
    }

    $otp = random_int(100000, 999999);

    $user->otp_code = $otp;
    $user->otp_expired_at = now()->addMinutes(5);
    $user->save();

    Mail::to($user->email)->send(new OtpMail($otp));

session([
    'reset_email' => $user->email
]);

return redirect()->route('otp.form');
}
public function showVerifyOtp()
{
    return view('auth.verify-otp');
}
public function verifyOtp(Request $request)
{
    $request->validate([
        'otp'=>'required'
    ]);

    $user = User::where('email',session('reset_email'))->first();

    if(!$user){
        return back()->with('error','User tidak ditemukan');
    }

    if($user->otp_code != $request->otp){
        return back()->with('error','OTP salah');
    }

    if(Carbon::now()->gt($user->otp_expired_at)){
        return back()->with('error','OTP sudah kadaluarsa');
    }

    return redirect()->route('password.reset.form');
}
public function showResetPassword()
{
    return view('auth.reset-password');
}

public function resetPassword(Request $request)
{
    $request->validate([
        'password' => 'required|min:8|confirmed',
    ]);

    $user = User::where('email', session('reset_email'))->first();

    if (!$user) {
        return redirect()->route('forgot.password')
                         ->with('error', 'User tidak ditemukan.');
    }

    $user->password = Hash::make($request->password);
    $user->otp_code = null;
    $user->otp_expired_at = null;
    $user->save();

    session()->forget('reset_email');

    return redirect('/')
            ->with('success', 'Password berhasil diubah. Silakan login.');
}

}