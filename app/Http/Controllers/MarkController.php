<?php

namespace App\Http\Controllers;

use App\Models\Mark;
use App\Models\Applicant;
use App\Models\JobPosition;
use Illuminate\Http\Request;

class MarkController extends Controller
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
        $marks = Mark::with(['applicant', 'jobPosition'])->paginate(15);
        return view('marks.index', compact('marks'));
    }

    public function create()
    {
        $applicants = Applicant::all();
        $jobPositions = JobPosition::all();
        return view('marks.create', compact('applicants', 'jobPositions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'applicant_id' => 'required|exists:applicants,id',
            'job_position_id' => 'required|exists:job_positions,id',
            'score' => 'required|numeric|min:0|max:100',
        ]);

        $existing = Mark::where('applicant_id', $request->applicant_id)
            ->where('job_position_id', $request->job_position_id)
            ->first();

        if ($existing) {
            return back()->with('error', 'This applicant already has a mark for this position.')->withInput();
        }

        Mark::create($request->all());
        return redirect('/marks')->with('success', 'Mark added successfully!');
    }

    public function edit(Mark $mark)
    {
        $applicants = Applicant::all();
        $jobPositions = JobPosition::all();
        return view('marks.edit', compact('mark', 'applicants', 'jobPositions'));
    }

    public function update(Request $request, Mark $mark)
    {
        $request->validate([
            'applicant_id' => 'required|exists:applicants,id',
            'job_position_id' => 'required|exists:job_positions,id',
            'score' => 'required|numeric|min:0|max:100',
        ]);

        $existing = Mark::where('applicant_id', $request->applicant_id)
            ->where('job_position_id', $request->job_position_id)
            ->where('id', '!=', $mark->id)
            ->first();

        if ($existing) {
            return back()->with('error', 'This applicant already has a mark for this position.')->withInput();
        }

        $mark->update($request->all());
        return redirect('/marks')->with('success', 'Mark updated successfully!');
    }

    public function destroy(Mark $mark)
    {
        $mark->delete();
        return redirect('/marks')->with('success', 'Mark deleted successfully!');
    }

    public function show(Mark $mark)
    {
        return view('marks.show', compact('mark'));
    }
}
