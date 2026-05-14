@extends('layouts.app')

@section('title', 'Marks')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-star"></i> Marks</span>
                <a href="/marks/create" class="btn btn-sm btn-success">
                    <i class="fas fa-plus"></i> Add Mark
                </a>
            </div>
            <div class="card-body">
                @if($marks->isEmpty())
                <div class="alert alert-info">
                    No marks recorded yet. <a href="/marks/create">Add a mark now</a>.
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Applicant Name</th>
                                <th>Job Position</th>
                                <th>Score</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($marks as $mark)
                            <tr>
                                <td>{{ $mark->applicant->applicant_names }}</td>
                                <td>{{ $mark->jobPosition->position_name }}</td>
                                <td>{{ $mark->score }}/100</td>
                                <td>
                                    <a href="/marks/{{ $mark->id }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <a href="/marks/{{ $mark->id }}/edit" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form method="POST" action="/marks/{{ $mark->id }}" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center">
                    {{ $marks->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection