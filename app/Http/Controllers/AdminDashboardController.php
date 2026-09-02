<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        // Get the currently logged-in user
        $user = Auth::user();

        // Start building the admissions query
        $query = Admission::with(['user', 'course'])
            ->orderBy('created_at', 'desc');

        // Search student by name
        if ($request->filled('search')) {

            $search = $request->search;

                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%');
                });

                if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        }

        // Execute the query
        $admissions = $query->get();

        $courses = \App\Models\Course::all();

        // Send user and admissions to the Blade view
        return view('admin.dashboard', compact(
            'user',
            'admissions',
            'courses'
        ));
    }


    public function approve($id)
    {
        $admission = Admission::findOrFail($id);

        $admission->status = 'approved';

        $admission->rejected_reason = null;

        $admission->save();

        return redirect('/admin/dashboard')
            ->with('success', 'Admission approved successfully.');
    }


    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejected_reason' => 'required|string|max:1000',
        ]);

        $admission = Admission::findOrFail($id);

        $admission->status = 'rejected';

        $admission->rejected_reason = $request->rejected_reason;

        $admission->save();

        return redirect('/admin/dashboard')
            ->with('success', 'Admission rejected successfully.');
    }


    public function destroy($id)
    {
        $admission = Admission::findOrFail($id);

        $admission->delete();

        return redirect('/admin/dashboard')
            ->with('success', 'Admission deleted successfully.');
    }
}