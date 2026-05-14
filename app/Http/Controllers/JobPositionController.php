<?php

namespace App\Http\Controllers;

use App\Models\JobPosition;
use Illuminate\Http\Request;

class JobPositionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->isAdmin()) {
                return redirect('/')->with('error', 'Unauthorized access.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $jobPositions = JobPosition::all();
        return view('job-positions.index', compact('jobPositions'));
    }

    public function create()
    {
        return view('job-positions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'position_name' => 'required|string|max:255|unique:job_positions',
            'department' => 'required|string|max:255',
            'required_qualification' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        JobPosition::create($request->all());
        return redirect('/job-positions')->with('success', 'Job Position added successfully!');
    }

    public function show(JobPosition $jobPosition)
    {
        return view('job-positions.show', compact('jobPosition'));
    }
}
