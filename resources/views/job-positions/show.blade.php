@extends('layouts.app')

@section('title', 'Job Position Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-briefcase"></i> {{ $jobPosition->position_name }}</span>
                <a href="/job-positions" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Position Name</h6>
                        <p>{{ $jobPosition->position_name }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Department</h6>
                        <p>{{ $jobPosition->department }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <h6 class="text-muted">Required Qualification</h6>
                        <p>{{ $jobPosition->required_qualification }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <h6 class="text-muted">Description</h6>
                        <p>{{ $jobPosition->description }}</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <h6 class="text-muted">Number of Applications</h6>
                        <p>{{ $jobPosition->marks->count() }}</p>
                    </div>
                </div>

                @if($jobPosition->marks->count() > 0)
                <hr>
                <h5>Recent Applications</h5>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Applicant Name</th>
                                <th>Score</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($jobPosition->marks->sortByDesc('score')->take(5) as $mark)
                            <tr>
                                <td>{{ $mark->applicant->applicant_names }}</td>
                                <td>{{ $mark->score }}/100</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection