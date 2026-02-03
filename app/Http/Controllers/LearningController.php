<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningController extends Controller
{
    public function StoreTask(Request $request)
    {
        $validation = $request->validate([
            'application_course' => 'required|string',
            'application_lesson' => 'required|string|min:10'
        ]);

        $data = Course::create([
            'application_course' => $validation['application_course'],
            'application_lesson' => $validation['application_lesson'],
            'user_id' => Auth::user()->user_id,
        ]);

        if($data){
            return redirect()->route('dashboard')->with('success','user signUp successfully');
        }

        return back()->with('error', 'Something went wrong');
    }


    public function dashboardPage()
    {
        $departments = Course::where('user_id',Auth::user()->user_id)->get();
        return view('dashboard', compact('Course'));
    }

    public function dashboardAdmin()
    {
        $departments = Course::all();
        return view('dashboard_admin', compact('Course'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'review_status' => 'required|string',
            'comments'    => 'required|string',
        ]);

        $department = Course::findOrFail($id);
        $department->task_status = $request->task_status;
        $department->comments = $request->comments;
        $department->save();

        return redirect()->back()->with('success', 'Task status updated successfully');
    }
}
