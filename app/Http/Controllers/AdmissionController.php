<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\Course;
use Illuminate\Http\Request;

class AdmissionController extends Controller
{
    public function create()
    {
        $courses = Course::all();
        return view('student.admission', compact('courses'));
    }

     public function review(Request $request)
    {
        $validated = $request->validate([
            'date_of_birth' => 'required|date',
            'gender' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'pincode' => 'required',
            'parent_name' => 'required',
            'parent_phone' => 'required',
            'tenth_percentage' => 'required|numeric|min:0|max:100',
            'twelfth_percentage' => 'required|numeric|min:0|max:100',
            'course_id' => 'required|exists:courses,id',
        ]);

        $course = Course::findOrFail($validated['course_id']);

        return view('student.admission-summary', compact('validated', 'course'));
    }

    public function submit(Request $request)
{
    $validated = $request->validate([
        'date_of_birth' => 'required|date',
        'gender' => 'required',
        'phone' => 'required',
        'address' => 'required',
        'city' => 'required',
        'state' => 'required',
        'pincode' => 'required',
        'parent_name' => 'required',
        'parent_phone' => 'required',
        'tenth_percentage' => 'required|numeric|min:0|max:100',
        'twelfth_percentage' => 'required|numeric|min:0|max:100',
        'course_id' => 'required|exists:courses,id',
    ]);

    $validated['user_id'] = auth()->id();

    $validated['application_number'] =
        'ADM' . date('Y') . strtoupper(uniqid());

    $validated['status'] = 'pending';

    $validated['submitted_at'] = now();

    $admission = Admission::create($validated);

    return redirect()->route('student.thankyou', [
        'id' => $admission->id
    ]);
}
}
