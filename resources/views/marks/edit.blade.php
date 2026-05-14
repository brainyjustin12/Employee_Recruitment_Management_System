@extends('layouts.app')

@section('title', 'Edit Mark')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-edit"></i> Edit Mark
            </div>
            <div class="card-body">
                <form method="POST" action="/marks/{{ $mark->id }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="applicant_id" class="form-label">Applicant *</label>
                        <select class="form-select @error('applicant_id') is-invalid @enderror" id="applicant_id" name="applicant_id" required>
                            <option value="">-- Select Applicant --</option>
                            @foreach($applicants as $applicant)
                            <option value="{{ $applicant->id }}" {{ $mark->applicant_id == $applicant->id ? 'selected' : '' }}>
                                {{ $applicant->applicant_names }} - {{ $applicant->national_id }}
                            </option>
                            @endforeach
                        </select>
                        @error('applicant_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="job_position_id" class="form-label">Job Position *</label>
                        <select class="form-select @error('job_position_id') is-invalid @enderror" id="job_position_id" name="job_position_id" required>
                            <option value="">-- Select Job Position --</option>
                            @foreach($jobPositions as $position)
                            <option value="{{ $position->id }}" {{ $mark->job_position_id == $position->id ? 'selected' : '' }}>
                                {{ $position->position_name }} ({{ $position->department }})
                            </option>
                            @endforeach
                        </select>
                        @error('job_position_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="score" class="form-label">Score (0-100) *</label>
                        <input type="number" class="form-control @error('score') is-invalid @enderror" id="score" name="score" min="0" max="100" step="0.01" value="{{ $mark->score }}" required>
                        @error('score') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="/marks" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Mark
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection