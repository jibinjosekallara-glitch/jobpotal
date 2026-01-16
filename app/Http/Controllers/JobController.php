<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;   // <-- Required
use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Mail;
use App\Mail\JobAppliedMail;

class JobController extends Controller
{
    public function postJob()
    {
        return view('company.post_job');
    }
    public function postJobProcess(Request $request)
    {
        // Validate
        $request->validate([
            'job_title'       => 'required|string|max:255',
            'job_type'        => 'required|string|max:100',
            'location'        => 'required|string|max:255',
            'salary'          => 'nullable|string|max:100',
            'description'     => 'required|string',
            'requirements'    => 'nullable|string',
            'job_link'        => 'nullable|url|max:255',
            'email'           => 'required|email|max:255',
            'keywords'        => 'nullable|string|max:255',
        ]);

            

        // Handle file upload

        $companyName = Auth::user()->full_name; 

        // Insert into DB
        $jobId = DB::table('jobs')->insertGetId([
            'company_id'   => Auth::id(), // logged in user
            'company_name' => $companyName,
            'job_title'    => $request->job_title,
            'job_type'     => $request->job_type,
            'location'     => $request->location,
            'salary'       => $request->salary,
            'description'  => $request->description,
            'requirements' => $request->requirements,
            'job_link'     => $request->job_link,
            'email'        => $request->email,
            'keywords'     => $request->keywords,
            'createtime'   => time(),
            'updatetime'   => time(),
            'createip'     => $request->ip(),
            'status'       => 1
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Job posted successfully!',
            'job_id'  => $jobId
        ]);
    }
    public function viewJob()
    {
        $companyId = Auth::id();

        $jobs = DB::table('jobs')
                    ->join('users', 'users.id', '=', 'jobs.company_id')
                    ->where('jobs.company_id', $companyId)
                    ->orderBy('jobs.createtime', 'desc')
                    ->select('jobs.*', 'users.photo as user_photo')
                    ->paginate(10);

        return view('company.list_jobs', compact('jobs'));
    }


    // Edit Job
    public function editJob($id)
    {
        $job = DB::table('jobs')->where('id', $id)->where('company_id', Auth::id())->first();

        if (!$job) {
            return redirect()->route('job.view-job')->with('error', 'Job not found.');
        }

        return view('company.edit_jobs', compact('job'));
    }

    // Update Job
    public function updateJob(Request $request)
    {   
        $request->validate([
            'job_title'   => 'required|string|max:255',
            'job_type'    => 'required|string|max:100',
            'location'    => 'required|string|max:255',
            'salary'      => 'nullable|string|max:100',
            'description' => 'required|string',
            'job_link'    => 'nullable|url|max:255',
            'email'       => 'required|email|max:255',
        ]);

        $id = $request->job_id;

        DB::table('jobs')->where('id', $id)->where('company_id', Auth::id())->update([
            'job_title'   => $request->job_title,
            'job_type'    => $request->job_type,
            'location'    => $request->location,
            'salary'      => $request->salary,
            'description' => $request->description,
            'job_link'    => $request->job_link,
            'email'       => $request->email,
            'updatetime'  => time(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Job updated successfully!'
        ]);
    }

    // Delete Job
    public function deleteJob($id)
    {
        DB::table('jobs')->where('id', $id)->where('company_id', Auth::id())->delete();

        return redirect()->route('job.view-job')->with('success', 'Job deleted successfully.');
    }
    public function listJobs(Request $request)
    {
        $jobs = DB::table('jobs')
            ->join('users', 'users.id', '=', 'jobs.company_id')
            ->select(
                'jobs.*',
                'users.full_name as company_name',
                'users.photo as company_photo'
            )
            ->where('jobs.status', 1);

        // Keyword (Job title / Company)
        if ($request->filled('keyword')) {
            $jobs->where(function ($q) use ($request) {
                $q->where('jobs.job_title', 'like', '%' . $request->keyword . '%')
                  ->orWhere('users.full_name', 'like', '%' . $request->keyword . '%');
            });
        }

        // Location
        if ($request->filled('location')) {
            $jobs->where('jobs.location', $request->location);
        }

        // Job Type
        if ($request->filled('job_type')) {
            $jobs->where('jobs.job_type', $request->job_type);
        }

        $jobs = $jobs->orderBy('jobs.createtime', 'desc')
                     ->paginate(10)
                     ->withQueryString();

        // For dropdown (optional)
        $locations = DB::table('jobs')
            ->select('location')
            ->distinct()
            ->pluck('location');

        return view('all_jobs', compact('jobs', 'locations'));
    }

    public function viewSingleJob($id)
    {
        $job = DB::table('jobs')
                ->join('users', 'users.id', '=', 'jobs.company_id')
                ->select('jobs.*', 'users.full_name as company_name', 'users.photo as company_photo')
                ->where('jobs.id', $id)
                ->first();

        if (!$job) {
            abort(404);
        }

        return view('view_single', compact('job'));
    }
    public function apply($id)
    {
        $job  = Job::findOrFail($id);
        $user = auth()->user(); // optional if login system exists

        return view('apply', compact('job', 'user'));
    }
    public function applySubmit(Request $request)
    {
        $request->validate([
            'job_id' => 'required|integer',
            'name'   => 'required|string|max:255',
            'email'  => 'required|email',
            'resume' => 'required|mimes:pdf,doc,docx|max:2048'
        ]);

        $exists = JobApplication::where('job_id', $request->job_id)
                                ->where('email', $request->email)
                                ->exists();

        if ($exists) {
            return response()->json([
                'status' => 'error',
                'message' => 'You already applied for this job.'
            ]);
            die();
        }

        // store resume
        $resumePath = $request->file('resume')->store('resumes', 'public');

        // save application
        JobApplication::create([
            'job_id' => $request->job_id,
            'name'   => $request->name,
            'email'  => $request->email,
            'resume' => $resumePath,
            'createtime' => time(),
        ]);

        // fetch job safely
        $job = Job::findOrFail($request->job_id);
        $companyEmail = Auth::user()->email;

        Mail::to($companyEmail)->queue(
            new JobAppliedMail(
                $job->id,
                $request->name,
                $request->email
            )
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Your application has been submitted successfully.'
        ]);
    }


}


