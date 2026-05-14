@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0"><i class="fas fa-home"></i> Welcome to ERMS</h3>
            </div>
            <div class="card-body text-center">
                <h2 class="mb-4">Employment Records Management System</h2>
                <p class="lead mb-4">DAB Enterprise Ltd.</p>

                @auth
                    <div class="alert alert-success">
                        <h5>Welcome back, {{ auth()->user()->name }}!</h5>
                        <p>You are logged in as a <strong>{{ auth()->user()->user_role === 'admin' ? 'Administrator' : 'Applicant' }}</strong></p>
                    </div>

                    @if(auth()->user()->isAdmin())
                        <div class="row mt-4">
                            <div class="col-md-3 mb-3">
                                <a href="/job-positions" class="btn btn-primary btn-lg w-100">
                                    <i class="fas fa-briefcase"></i><br>Job Positions
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="/applicants" class="btn btn-success btn-lg w-100">
                                    <i class="fas fa-users"></i><br>Applicants
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="/marks" class="btn btn-info btn-lg w-100">
                                    <i class="fas fa-star"></i><br>Marks
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="/reports" class="btn btn-warning btn-lg w-100">
                                    <i class="fas fa-chart-bar"></i><br>Reports
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <a href="/applicants/create" class="btn btn-primary btn-lg w-100">
                                    <i class="fas fa-file-alt"></i> Submit Application
                                </a>
                            </div>
                        </div>
                    @endif
                @else
                    <p class="mb-4">Please login or register to access the system.</p>
                    <div>
                        <a href="/login" class="btn btn-primary btn-lg me-2">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                        <a href="/register" class="btn btn-success btn-lg">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                    </div>
                @endauth

                <hr class="my-5">

                <div class="row text-start">
                    <div class="col-md-6">
                        <h5 class="mb-3">Features</h5>
                        <ul>
                            <li><strong>Job Position Management:</strong> Create and manage job positions</li>
                            <li><strong>Applicant Registration:</strong> Easy application submission</li>
                            <li><strong>Mark Management:</strong> Track applicant scores</li>
                            <li><strong>Comprehensive Reports:</strong> View all job positions with applicants and scores</li>
                            <li><strong>Secure Authentication:</strong> Strong passwords with encryption</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5 class="mb-3">About the System</h5>
                        <p>The ERMS (Employment Records Management System) is designed to streamline the recruitment process for DAB Enterprise Ltd. It provides:</p>
                        <ul>
                            <li>Admin panel for managing all data</li>
                            <li>Applicant portal for job applications</li>
                            <li>Real-time reporting and analytics</li>
                            <li>User-friendly interface</li>
                            <li>Complete audit trail</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
