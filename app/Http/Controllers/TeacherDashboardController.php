<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use Illuminate\Http\Request;

class TeacherDashboardController extends Controller
{
    public function index(Request $request)
    {
        // Get the currently logged-in user
        $user = auth()->user();

        // Start building the admissions query
        $query = Admission::with(['user', 'course'])
            ->where('status', 'approved');

        // Search student by name
        if ($request->filled('search')) {

            $search = $request->search;

            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            });
        }

        // If a course was selected from the dropdown,
        // only show admissions belonging to that course
        if ($request->course_id) {
            $query->where('course_id', $request->course_id);
        }

        // Execute the query and get the admissions
        $admissions = $query->get();

        // Get all courses for the filter dropdown
        $courses = \App\Models\Course::all();

        // Send user, admissions and courses to the Blade view
        return view('teacher.dashboard', compact(
            'user',
            'admissions',
            'courses'
        ));
    }
}