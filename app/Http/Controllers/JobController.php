<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Application;
use App\Models\JobView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    // =========================
    // 🔥 JOB LIST (Student + Recruiter + Search)
    // =========================
    public function index(Request $request)
    {
        // 🔵 STUDENT / PUBLIC
        if (!auth()->check() || auth()->user()->role !== 'recruiter') {

            $query = Job::where('is_active', true);

            // 🔍 SEARCH
            if ($request->search) {
                $query->where(function ($q) use ($request) {
                    $q->where('title', 'like', '%' . $request->search . '%')
                      ->orWhere('company', 'like', '%' . $request->search . '%')
                      ->orWhere('location', 'like', '%' . $request->search . '%');
                });
            }

            $jobs = $query->latest()->paginate(9);

            return view('jobs.index', compact('jobs'));
        }

        // 🟣 RECRUITER (own jobs only)
        $jobs = Job::where('user_id', auth()->id())
                    ->latest()
                    ->paginate(10);

        return view('recruiter.jobs.index', compact('jobs'));
    }

    // =========================
    // ➕ CREATE PAGE
    // =========================
    public function create()
    {
        return view('recruiter.jobs.create');
    }

    // =========================
    // 👁️ SHOW JOB + TRACK VIEW
    // =========================
    public function show($id)
    {
        $job = Job::findOrFail($id);

        // 🔥 track view (student only)
        if (auth()->check() && auth()->user()->role === 'student') {
            JobView::firstOrCreate([
                'user_id' => auth()->id(),
                'job_id' => $job->id,
            ]);
        }

        // 🔥 count views
        $viewsCount = JobView::where('job_id', $job->id)->count();

        // 🔥 role-based view
        if (auth()->check() && auth()->user()->role === 'recruiter') {
            return view('recruiter.jobs.show', compact('job', 'viewsCount'));
        }

        return view('jobs.show_student', compact('job', 'viewsCount'));
    }
    // =========================
    // 💾 STORE JOB
    // =========================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'location_url' => 'nullable|url',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'salary_range' => 'nullable|string|max:100',
            'job_type' => 'required|in:full-time,part-time,remote,internship',
            'deadline' => 'nullable|date|after:today',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // 🖼 upload image
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('jobs', 'public');
        }

        $validated['user_id'] = Auth::id();

        Job::create($validated);

        return redirect()
            ->route('recruiter.jobs.index')
            ->with('success', 'Job posted successfully 🚀');
    }

    // =========================
    // ✏️ EDIT JOB
    // =========================
    public function edit($id)
    {
        $job = Job::where('user_id', Auth::id())->findOrFail($id);

        return view('recruiter.jobs.edit', compact('job'));
    }

    // =========================
    // 🔄 UPDATE JOB
    // =========================
    public function update(Request $request, $id)
    {
        $job = Job::where('user_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'location_url' => 'nullable|url',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'salary_range' => 'nullable|string|max:100',
            'job_type' => 'required|in:full-time,part-time,remote,internship',
            'deadline' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('jobs', 'public');
        }

        $job->update($validated);

        return redirect()
            ->route('recruiter.jobs.index')
            ->with('success', 'Job updated successfully ✨');
    }

    // =========================
    // 🗑 DELETE JOB
    // =========================
    public function destroy($id)
    {
        $job = Job::where('user_id', Auth::id())->findOrFail($id);

        $job->delete();

        return redirect()
            ->route('recruiter.jobs.index')
            ->with('success', 'Job deleted ❌');
    }

    // =========================
    // 📊 VIEW APPLICANTS
    // =========================
    public function applicants($id)
    {
        $job = Job::where('user_id', Auth::id())->findOrFail($id);

        $applications = Application::with('user')
                        ->where('job_id', $job->id)
                        ->latest()
                        ->get();

        return view('recruiter.jobs.applicants', compact('job', 'applications'));
    }

    // =========================
    // ⏸ TOGGLE STATUS
    // =========================
    public function toggleStatus($id)
    {
        $job = Job::where('user_id', Auth::id())->findOrFail($id);

        $job->is_active = !$job->is_active;
        $job->save();

        return back()->with('success', 'Job status updated 🔄');
    }
}