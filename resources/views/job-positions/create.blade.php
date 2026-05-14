@extends('layouts.app')

@section('title', 'Create Job Position')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-plus"></i> Add New Job Position
            </div>
            <div class="card-body">
                <form method="POST" action="/job-positions">
                    @csrf

                    <div class="mb-3">
                        <label for="position_name" class="form-label">Position Name *</label>
                        <input type="text" class="form-control @error('position_name') is-invalid @enderror" id="position_name" name="position_name" value="{{ old('position_name') }}" required>
                        @error('position_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="department" class="form-label">Department *</label>
                        <input type="text" class="form-control @error('department') is-invalid @enderror" id="department" name="department" value="{{ old('department') }}" required>
                        @error('department') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="required_qualification" class="form-label">Required Qualification *</label>
                        <input type="text" class="form-control @error('required_qualification') is-invalid @enderror" id="required_qualification" name="required_qualification" value="{{ old('required_qualification') }}" required>
                        @error('required_qualification') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description *</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="/job-positions" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Add Position
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection