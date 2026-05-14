@extends('layouts.app')

@section('title', 'Applicant Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-user"></i> {{ $applicant->applicant_names }}</span>
                <a href="/applicants" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Full Name</h6>
                        <p>{{ $applicant->applicant_names }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">National ID</h6>
                        <p>{{ $applicant->national_id }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Email</h6>
                        <p>{{ $applicant->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Contact Number</h6>
                        <p>{{ $applicant->contact_number }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Applied Position</h6>
                        <p>{{ optional($applicant->jobPosition)->position_name ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Application Date</h6>
                        <p>{{ $applicant->application_date->format('M d, Y') }}</p>
                    </div>
                </div>

                @if($applicant->marks->count() > 0)
                <hr>
                <h5>Applications and Scores</h5>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Job Position</th>
                                <th>Department</th>
                                <th>Score</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($applicant->marks as $mark)
                            <tr>
                                <td>{{ $mark->jobPosition->position_name }}</td>
                                <td>{{ $mark->jobPosition->department }}</td>
                                <td>{{ $mark->score }}/100</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="alert alert-info">
                    This applicant has not been scored yet.
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection