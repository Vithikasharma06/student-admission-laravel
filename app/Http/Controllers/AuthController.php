<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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


    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'email' => 'required|email|max:255|unique:users,email',

            'password' => 'required|min:8|confirmed',
        ]);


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


    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',

            'password' => 'required',
        ]);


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

    public function resetPassword(Request $request)
{
    $validated = $request->validate([
        'email' => 'required|email|exists:users,email',
        'password' => 'required|string|min:8|confirmed',
    ]);

    $user = User::where('email', $validated['email'])->first();

    $user->password = Hash::make($validated['password']);
    $user->save();

    return redirect('/login')
        ->with('success', 'Password reset successfully. You can now login.');
}
}