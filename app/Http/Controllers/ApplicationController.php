<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    // =========================
    // 🔥 LIST (SMART: Student vs Recruiter)
    // =========================
    public function index()
    {
        $user = auth()->user();

        // 🔥 STUDENT → own applications
        if ($user->role === 'student') {

            $apps = Application::with('job')
                ->where('user_id', $user->id)
                ->latest()
                ->get();

            return view('applications.index', compact('apps'));
        }

        // 🔥 RECRUITER → all applicants of their jobs
        if ($user->role === 'recruiter') {

            $applications = Application::with(['user', 'job'])
                ->whereHas('job', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })
                ->latest()
                ->get();

            return view('recruiter.jobs.applicants_all', compact('applications'));
        }

        abort(403);
    }


    // =========================
    // 🔥 CREATE (Apply page)
    // =========================
    public function create(Job $job)
    {
        $alreadyApplied = Application::where('user_id', auth()->id())
            ->where('job_id', $job->id)
            ->exists();

        return view('applications.create', compact('job', 'alreadyApplied'));
    }


    // =========================
    // 🔥 STORE (Apply submit)
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'job_id' => 'required|exists:jobs,id',
            'message' => 'nullable|string|max:2000',
            'cv' => 'nullable|mimes:pdf,doc,docx|max:5120'
        ]);

        $user = auth()->user();
        $job = Job::findOrFail($request->job_id);

        // 🔥 prevent duplicate
        if (Application::where('user_id', $user->id)
            ->where('job_id', $job->id)
            ->exists()) {

            return back()->withErrors([
                'error' => 'You already applied for this job.'
            ]);
        }

        // 🔥 CV handling
        $cvPath = $request->hasFile('cv')
            ? $request->file('cv')->store('cvs', 'public')
            : ($user->cv ?? null);

        if (!$cvPath) {
            return back()->withErrors([
                'cv' => 'Please upload a CV.'
            ]);
        }

        // 🔥 SAVE
        Application::create([
            'user_id' => $user->id,
            'job_id' => $job->id,
            'job_title' => $job->title,
            'company' => $job->company,
            'message' => $request->message,
            'cv' => $cvPath,
            'status' => 'pending'
        ]);

        return redirect()
            ->route('jobs.show', $job->id)
            ->with('success', 'Application submitted successfully 🚀');
    }

    


    // =========================
    // 🔥 STATUS UPDATE (Recruiter Only)
    // =========================
    public function updateStatus(Request $request, Application $application)
    {
        $request->validate([
            'status' => 'required|in:accepted,rejected'
        ]);

        // 🔥 SECURITY: only recruiter of that job can update
        if ($application->job->user_id !== auth()->id()) {
            abort(403);
        }

        $application->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Application status updated.');
    }


    // =========================
    // 🔥 EDIT (Student only)
    // =========================
    public function edit(Application $application)
    {
        if ($application->user_id !== auth()->id()) {
            abort(403);
        }

        return view('applications.edit', compact('application'));
    }


    // =========================
    // 🔥 UPDATE (Student only)
    // =========================
    public function update(Request $request, Application $application)
    {
        if ($application->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'message' => 'nullable|string|max:2000'
        ]);

        $application->update([
            'message' => $request->message
        ]);

        return back()->with('success', 'Updated successfully.');
    }


    // =========================
    // 🔥 DELETE (Student only)
    // =========================
    public function destroy(Application $application)
    {
        if ($application->user_id !== auth()->id()) {
            abort(403);
        }

        $application->delete();

        return back()->with('success', 'Deleted successfully.');
    }
}