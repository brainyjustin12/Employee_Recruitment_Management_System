@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </div>
            <div class="card-body">
                @if(auth()->user()->isAdmin())
                <h5>Welcome, Admin {{ auth()->user()->name }}!</h5>
                <p>You have access to all administrative functions.</p>

                <div class="card mt-4">
                    <div class="card-header">
                        Applicants ({{ $totalApplicants }})
                    </div>
                    <div class="card-body p-0">
                        @if($applicants->isEmpty())
                        <div class="p-3">No applicants found yet.</div>
                        @else
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Position</th>
                                        <th>Email</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($applicants as $applicant)
                                    <tr>
                                        <td>{{ $applicant->applicant_names }}</td>
                                        <td>{{ optional($applicant->jobPosition)->position_name ?? 'N/A' }}</td>
                                        <td>{{ $applicant->email }}</td>
                                        <td>
                                            @if($applicant->marks->isEmpty())
                                            Pending
                                            @else
                                            {{ $applicant->marks->first()->score }}/100
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @endif
                    </div>
                </div>
                @else
                <h5>Welcome, {{ auth()->user()->name }}!</h5>
                <p>You are logged in as an Applicant. You can submit job applications and track your applications below.</p>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card text-white bg-primary mb-3">
                            <div class="card-body text-center">
                                <h5 class="card-title">Submit Application</h5>
                                <p class="card-text">Apply to a job position added by the admin.</p>
                                <a href="{{ route('applicants.create') }}" class="btn btn-light">Apply Now</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card text-white bg-success mb-3">
                            <div class="card-body text-center">
                                <h5 class="card-title">My Applications</h5>
                                <p class="card-text">View your submitted applications and current status.</p>
                                <a href="{{ route('applicants.index') }}" class="btn btn-light">View Applications</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection