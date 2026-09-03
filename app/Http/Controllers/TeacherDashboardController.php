<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use Illuminate\Http\Request;

class TeacherDashboardController extends Controller
{
    public function index(Request $request)
    {

        $user = auth()->user();


        $query = Admission::with(['user', 'course'])
            ->where('status', 'approved');


        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            });
        }

        if ($request->course_id) {
            $query->where('course_id', $request->course_id);
        }

        $admissions = $query->get();

        $courses = \App\Models\Course::all();

        return view('teacher.dashboard', compact(
            'user',
            'admissions',
            'courses'
        ));
    }
}