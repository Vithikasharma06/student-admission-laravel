<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $admissions = Admission::with('course')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('student.dashboard', compact(
            'user',
            'admissions'
        ));
    }
}