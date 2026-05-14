@extends('layouts.app')

@section('title', 'Submit Application')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                Submit Job Application
            </div>
            <div class="card-body">
                <form method="POST" action="/applicants">
                    @csrf

                    <div class="mb-3">
                        <label for="applicant_names" class="form-label">Full Name *</label>
                        <input type="text" class="form-control @error('applicant_names') is-invalid @enderror" id="applicant_names" name="applicant_names" value="{{ old('applicant_names') }}" required>
                        @error('applicant_names') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="national_id" class="form-label">National ID *</label>
                        <input type="text" class="form-control @error('national_id') is-invalid @enderror" id="national_id" name="national_id" value="{{ old('national_id') }}" required>
                        @error('national_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address *</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="contact_number" class="form-label">Contact Number *</label>
                        <input type="text" class="form-control @error('contact_number') is-invalid @enderror" id="contact_number" name="contact_number" value="{{ old('contact_number') }}" required>
                        @error('contact_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="job_position_id" class="form-label">Job Position *</label>
                        @if($positions->isEmpty())
                        <div class="alert alert-warning">
                            No job positions have been added yet. Please ask the admin to add a position first.
                        </div>
                        @else
                        <select class="form-select @error('job_position_id') is-invalid @enderror" id="job_position_id" name="job_position_id" required>
                            <option value="">-- Select Position --</option>
                            @foreach($positions as $position)
                            <option value="{{ $position->id }}" {{ old('job_position_id') == $position->id ? 'selected' : '' }}>
                                {{ $position->position_name }} - {{ $position->department }}
                            </option>
                            @endforeach
                        </select>
                        @error('job_position_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="application_date" class="form-label">Application Date *</label>
                        <input type="date" class="form-control @error('application_date') is-invalid @enderror" id="application_date" name="application_date" value="{{ old('application_date', date('Y-m-d')) }}" required>
                        @error('application_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="/applicants" class="btn btn-secondary">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary" {{ $positions->isEmpty() ? 'disabled' : '' }}>
                            Submit Application
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection