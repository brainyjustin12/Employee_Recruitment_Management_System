@extends('layouts.app')

@section('title', 'Job Positions')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-briefcase"></i> Job Positions</span>
                <a href="/job-positions/create" class="btn btn-sm btn-success">
                    <i class="fas fa-plus"></i> Add Position
                </a>
            </div>
            <div class="card-body">
                @if($jobPositions->isEmpty())
                <div class="alert alert-info">
                    No job positions available. <a href="/job-positions/create">Create one now</a>.
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Position Name</th>
                                <th>Department</th>
                                <th>Required Qualification</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($jobPositions as $position)
                            <tr>
                                <td>{{ $position->position_name }}</td>
                                <td>{{ $position->department }}</td>
                                <td>{{ $position->required_qualification }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($position->description, 50) }}</td>
                                <td>
                                    <a href="/job-positions/{{ $position->id }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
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