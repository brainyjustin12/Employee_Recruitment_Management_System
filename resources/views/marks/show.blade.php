@extends('layouts.app')

@section('title', 'Mark Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-star"></i> Mark Details</span>
                <a href="/marks" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-12">
                        <h6 class="text-muted">Applicant Name</h6>
                        <p>{{ $mark->applicant->applicant_names }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Applicant Email</h6>
                        <p>{{ $mark->applicant->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Contact Number</h6>
                        <p>{{ $mark->applicant->contact_number }}</p>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <h6 class="text-muted">Job Position</h6>
                        <p>{{ $mark->jobPosition->position_name }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Department</h6>
                        <p>{{ $mark->jobPosition->department }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Required Qualification</h6>
                        <p>{{ $mark->jobPosition->required_qualification }}</p>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <h6 class="text-muted">Score</h6>
                        <p><strong>{{ $mark->score }}/100</strong></p>
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="/marks/{{ $mark->id }}/edit" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form method="POST" action="/marks/{{ $mark->id }}" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection