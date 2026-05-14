<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\JobPosition;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ApplicantController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (auth()->user()->isAdmin()) {
            $applicants = Applicant::with('user', 'jobPosition', 'marks.jobPosition')->paginate(15);
            return view('applicants.index', compact('applicants'));
        }

        $applicants = Applicant::with('jobPosition', 'marks.jobPosition')->where('user_id', auth()->id())->get();
        return view('applicants.index', compact('applicants'));
    }

    public function create()
    {
        if (auth()->user()->isApplicant()) {
            $positions = JobPosition::all();
            return view('applicants.create', compact('positions'));
        }

        return redirect('/')->with('error', 'Unauthorized access.');
    }

    public function store(Request $request)
    {
        if (auth()->user()->isAdmin()) {
            return redirect('/')->with('error', 'Only applicants can submit applications.');
        }

        $request->validate([
            'applicant_names' => 'required|string|max:255',
            'national_id' => 'required|string|unique:applicants|max:20',
            'email' => 'required|string|email|unique:applicants',
            'contact_number' => 'required|string|max:20',
            'application_date' => 'required|date',
            'job_position_id' => 'required|exists:job_positions,id',
        ]);

        $applicant = Applicant::create([
            'applicant_names' => $request->applicant_names,
            'national_id' => $request->national_id,
            'email' => $request->email,
            'contact_number' => $request->contact_number,
            'application_date' => $request->application_date,
            'user_id' => auth()->id(),
            'job_position_id' => $request->job_position_id,
        ]);

        return redirect('/applicants')->with('success', 'Application submitted successfully!');
    }

    public function show(Applicant $applicant)
    {
        if (auth()->user()->isAdmin() || auth()->id() === $applicant->user_id) {
            return view('applicants.show', compact('applicant'));
        }

        return redirect('/')->with('error', 'Unauthorized access.');
    }
}
