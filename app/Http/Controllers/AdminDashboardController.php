<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $admissions = Admission::with(['user', 'course'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.dashboard', compact(
            'user',
            'admissions'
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