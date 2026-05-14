@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Employment Records Report - DAB Enterprise Ltd.</span>
                <a href="/reports/export-pdf" class="btn btn-sm btn-danger" target="_blank">
                    Export to PDF
                </a>
            </div>
            <div class="card-body">
                <h5 class="mb-4">Job Positions and Applicants Report</h5>

                @if($jobPositions->isEmpty())
                <div class="alert alert-info">
                    No job positions available.
                </div>
                @else
                @foreach($jobPositions as $position)
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0">{{ $position->position_name }}</h6>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Department:</strong> {{ $position->department }}
                            </div>
                            <div class="col-md-6">
                                <strong>Qualification:</strong> {{ $position->required_qualification }}
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <strong>Description:</strong> {{ $position->description }}
                            </div>
                        </div>

                        @if($position->marks->isEmpty())
                        <div class="alert alert-warning">
                            No applicants have applied for this position yet.
                        </div>
                        @else
                        <h6 class="mt-4 mb-3">Applicants and Scores:</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Applicant Name</th>
                                        <th>Contact Number</th>
                                        <th>Email</th>
                                        <th>Score</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($position->marks->sortByDesc('score') as $mark)
                                    <tr>
                                        <td>{{ $mark->applicant->applicant_names }}</td>
                                        <td>{{ $mark->applicant->contact_number }}</td>
                                        <td>{{ $mark->applicant->email }}</td>
                                        <td>{{ $mark->score }}/100</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if($position->topApplicant)
                        <div class="alert alert-success mt-3">
                            <strong>Highest Scoring Applicant:</strong><br>
                            Name: {{ $position->topApplicant->applicant->applicant_names }}<br>
                            Score: {{ $position->topApplicant->score }}/100<br>
                            Contact: {{ $position->topApplicant->applicant->contact_number }}<br>
                            Email: {{ $position->topApplicant->applicant->email }}
                        </div>
                        @endif
                        @endif
                    </div>
                </div>
                @endforeach
                @endif

                <div class="alert alert-info mt-4">
                    <strong>Report Generated:</strong> {{ now()->format('F d, Y H:i:s') }}<br>
                    <strong>Organization:</strong> DAB Enterprise Ltd.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection