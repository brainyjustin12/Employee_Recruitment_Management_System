<?php

namespace App\Http\Controllers;

use App\Models\JobPosition;
use App\Models\Mark;
use Illuminate\Http\Request;

class ReportController extends Controller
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
        $jobPositions = JobPosition::with(['marks' => function ($query) {
            $query->with(['applicant' => function ($q) {
                $q->select('id', 'applicant_names', 'contact_number');
            }]);
        }])->get();

        // For each job position, find the applicant with the highest score
        foreach ($jobPositions as $position) {
            $position->topApplicant = $position->marks->sortByDesc('score')->first();
        }

        return view('reports.index', compact('jobPositions'));
    }

    public function exportPDF()
    {
        $jobPositions = JobPosition::with(['marks' => function ($query) {
            $query->with(['applicant' => function ($q) {
                $q->select('id', 'applicant_names', 'contact_number');
            }]);
        }])->get();

        foreach ($jobPositions as $position) {
            $position->topApplicant = $position->marks->sortByDesc('score')->first();
        }

        return view('reports.pdf', compact('jobPositions'));
    }
}
