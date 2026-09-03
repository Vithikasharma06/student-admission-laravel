<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\Course;
use Illuminate\Http\Request;
use App\Http\Requests\AdmissionRequest;

class AdmissionController extends Controller
{
    public function create()
    {
        $courses = Course::all();
        return view('student.admission', compact('courses'));
    }

     public function review(AdmissionRequest $request)
    {
        $validated = $request->validated();

        $course = Course::findOrFail($validated['course_id']);

        return view('student.admission-summary', compact('validated', 'course'));
    }

    public function submit(AdmissionRequest $request)
{
    $validated = $request->validated();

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
