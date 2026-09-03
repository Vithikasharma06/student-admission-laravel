<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\ResetPasswordRequest;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }


    public function showRegister()
    {
        return view('auth.register');
    }

    public function showPasswordReset()
    {
        return view('auth.passwords.reset');
    }


    public function register(RegisterRequest $request)
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'student',
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        return redirect('/student/dashboard');
    }


    public function login(LoginRequest $request)
    {
        $credentials = $request->validateD();

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            $user = Auth::user();


            if ($user->role === 'student') {
                return redirect('/student/dashboard');
            }


            if ($user->role === 'teacher') {
                return redirect('/teacher/dashboard');
            }


            if ($user->role === 'admin') {
                return redirect('/admin/dashboard');
            }


            if ($user->role === 'principal') {
                return redirect('/principal/dashboard');
            }
        }


        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    public function resetPassword(ResetPasswordRequest $request)
{
    $validated = $request->validated();
    
    $user = User::where('email', $validated['email'])->first();

    $user->password = Hash::make($validated['password']);
    $user->save();

    return redirect('/login')
        ->with('success', 'Password reset successfully. You can now login.');
}
}