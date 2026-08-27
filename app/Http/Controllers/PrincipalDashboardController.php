<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

class PrincipalDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalStudents = Admission::count();

        $approved = Admission::where('status', 'approved')->count();

        $pending = Admission::where('status', 'pending')->count();

        $rejected = Admission::where('status', 'rejected')->count();

        $courseStats = Course::withCount([
            'admissions as total_students'
        ])->get();

        return view('principal.dashboard', compact(
            'user',
            'totalStudents',
            'approved',
            'pending',
            'rejected',
            'courseStats'
        ));
    }
}