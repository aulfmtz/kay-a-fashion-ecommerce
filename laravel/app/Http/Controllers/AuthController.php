<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    //------ SIGN UP
    public function showRegistrationForm() {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('signUp');
    }

    public function register(Request $request) {
        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|string|email|max:50|unique:user,email', 
            'password' => 'required|string|min:8|max:16|confirmed', 
            'phone' => 'required|numeric|digits_between:10,15',
            'address' => 'required|string|max:100'
        ]);

        $user = User::create([
            'username' => $request->firstname . ' ' . $request->lastname,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Pendaftaran berhasil! Selamat datang.');
    }

    // --- LOGIN LOGIC ---
    public function showLoginForm() {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email|max:50',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            throw ValidationException::withMessages([
                'email' => ['Email belum terdaftar, silahkan signup.'],
            ]);
        }

        $remember = $request->boolean('remember');
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'))->with('success', 'Login berhasil!');
        }
        throw ValidationException::withMessages([
            'email' => ['Password yang Anda masukkan salah.'],
        ]);
    }

    public function profile(Request $request)
    {
        $currentSection = $request->input('section', 'account');
        $user = Auth::user();
        
        $data = ['currentSection' => $currentSection, 'user' => $user];
        
        // JIKA BAGIAN ORDER DIMINTA, PANGGIL ORDERCONTROLLER UNTUK MENDAPATKAN DATA
        if ($currentSection == 'order') {
            $orderController = new OrderController();
            $orderData = $orderController->getOrderHistoryData(); 
            $data['orders'] = $orderData['orders'];
        } else {
            $data['orders'] = collect([]); 
        }

        return view('profile', $data);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email|max:50|unique:user,email,'.$user->userID.',userID',
            'phone' => 'required|numeric',
            'address' => 'required|string|max:255',
        ]);
        $user->update([
            'username' => $request->username,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        $section = $request->has('address_edit_mode') ? 'address' : 'account';

        return redirect()->route('profile', ['section' => $section])->with('success', 'Data berhasil diperbarui!');
    }

    // --- FORGOT PASSWORD LOGIC ---
    public function showForgotPasswordForm(){
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request) {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email:rfc,dns,filter', 
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email anda salah, tidak terdaftar.',
            'email.rfc' => 'Format email anda salah (RFC Invalid), tidak terdaftar.',
            'email.dns' => 'Format email anda salah (Domain tidak valid), tidak terdaftar.',
            'email.filter' => 'Format email anda salah (Filter Check), tidak terdaftar.',
        ]);

        // jika format salah
        if ($validator->fails()) {
            return back()->withErrors(['email' => 'Format email anda salah, tidak terdaftar.']);
        }

        // cek database
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Format email benar, namun belum terdaftar. Silahkan signup.']);
        }
        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', __($status)); 
        }
        return back()->withErrors(['email' => __($status)]);
    }

    public function showResetPasswordForm(Request $request, $token = null) {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->email]);
    }

    public function resetPassword(Request $request){
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password) 
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new \Illuminate\Auth\Events\PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', __($status));
        }

        return back()->withErrors(['email' => [__($status)]]);
    }

    // --- LOGOUT LOGIC ---
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda telah logout.');
    }

    // --- DELETE ACCOUNT LOGIC ---
    public function deleteAccount(Request $request)
    {
        $user = Auth::user();
        Auth::logout();

        if ($user) {
            $user->delete();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Akun Anda telah berhasil dihapus.');
    }
}