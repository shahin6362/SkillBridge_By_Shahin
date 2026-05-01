<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\JobView;

class DashboardController extends Controller
{
    // 🎯 Redirect
    public function redirect()
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $role = Auth::user()->role;

        return match ($role) {
            'student' => redirect()->route('student.dashboard'),
            'recruiter' => redirect()->route('recruiter.dashboard'),
            'admin' => redirect()->route('admin.dashboard'),
            default => redirect('/login'),
        };
    }

    // 🎓 Student Dashboard
    public function student(Request $request)
    {
        $userId = auth()->id();
        $user = auth()->user();

        $applicationsCount = Application::where('user_id', $user->id)->count();

        $appliedJobIds = Application::where('user_id', $user->id)
                            ->pluck('job_id')
                            ->toArray();

        $query = Job::where('is_active', true);

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                ->orWhere('company', 'like', '%' . $request->search . '%')
                ->orWhere('location', 'like', '%' . $request->search . '%');
        });
    }


        // 🔥 total viewed jobs
        $jobsViewed = JobView::where('user_id', $userId)->count();
         // 🔥 recommended jobs
        $jobs = $query->latest()->take(6)->get();

        $score = $this->calculateProfileScore($user);

        return view('dashboard.student', compact(
            'applicationsCount',
            'score',
            'jobsViewed',
            'jobs',
            'appliedJobIds'
        ));
    }

    // 👤 Profile
    public function profile()
    {
        return view('dashboard.profile');
    }

    public function profileView()
    {
        return view('dashboard.profile-view');
    }

    public function settings()
    {
        return view('dashboard.settings');
    }

    // 🔹 Update name/email
    public function updateProfileInfo(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email'
        ]);

        auth()->user()->update($request->only('name', 'email'));

        return back()->with('success', 'Profile updated ✅');
    }

    // 🔐 Change password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|confirmed|min:6'
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Wrong password ❌']);
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'Password updated 🔐');
    }

    // ❌ Delete account
    public function deleteAccount()
    {
        $user = auth()->user();

        auth()->logout();
        $user->delete();

        return redirect('/')->with('success', 'Account deleted ❌');
    }

    // 🎯 Profile Score
    public function calculateProfileScore($user)
    {
        $score = 0;

        if ($user->name) $score += 10;
        if ($user->phone) $score += 10;
        if ($user->university) $score += 10;
        if ($user->skills) $score += 15;
        if ($user->bio) $score += 15;
        if ($user->profile_photo) $score += 10;
        if ($user->cv) $score += 10;
        if ($user->experience) $score += 10;
        if ($user->certificate) $score += 10;

        return $score;
    }

    // 💼 Recruiter
    public function recruiter()
    {
        $user = auth()->user();

    // recruiter jobs
        $jobs = Job::where('user_id', $user->id)->latest()->get();

        // stats
        $jobsCount = $jobs->count();

        $applicationsCount = Application::whereIn('job_id', $jobs->pluck('id'))->count();

        return view('dashboard.recruiter', compact('jobs', 'jobsCount', 'applicationsCount'));
    }
    

    // 🔥 Admin
    public function admin()
    {
        return view('dashboard.admin');
    }

    // 👤 Update Profile (FULL)
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'university' => 'required',
            'skills' => 'required',
            'bio' => 'required',
            'profile_photo' => 'nullable|image|max:2048',
            'cv' => 'nullable|mimes:pdf,doc,docx|max:5120',
        ]);

        $user = Auth::user();

        // 📸 Image
        if ($request->hasFile('profile_photo')) {
            $user->profile_photo = $request->file('profile_photo')->store('profiles', 'public');
        }

        // 📄 CV
        if ($request->hasFile('cv')) {
            $user->cv = $request->file('cv')->store('cvs', 'public');
        }

        // 🏆 Certificate
        if ($request->hasFile('certificate')) {
            $user->certificate = $request->file('certificate')->store('certificates', 'public');
        }

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'university' => $request->university,
            'skills' => $request->skills,
            'bio' => $request->bio,
            'experience' => $request->experience,
            'achievements' => $request->achievements,
        ]);

        return back()->with('success', 'Profile updated successfully 🚀');
    }
}