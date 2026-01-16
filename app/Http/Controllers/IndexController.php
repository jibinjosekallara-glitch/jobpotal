<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

class IndexController extends Controller
{
    /**
     * Show the homepage (index page)
     */
    public function index()
    {
        $jobs = DB::table('jobs')
            ->join('users', 'users.id', '=', 'jobs.company_id')
            ->select(
                'jobs.*',
                'users.full_name as company_name',
                'users.photo as company_photo'
            )
            ->orderBy('jobs.createtime', 'desc')
            ->paginate(5);

            $locations = DB::table('jobs')
            ->select('location')
            ->distinct()
            ->pluck('location');

        return view('index', compact('jobs', 'locations'));
    }
    public function about()
    {
        // You can fetch any data from models here if needed
        // e.g., $jobs = Job::latest()->take(5)->get();

        return view('about'); // loads resources/views/index.blade.php
    }
}
