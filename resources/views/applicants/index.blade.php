@extends('layouts.app')

@section('title', 'Applicants')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>Applicants</div>
                @if(auth()->user()->isApplicant())
                <a href="/applicants/create" class="btn btn-sm btn-primary">Apply Now</a>
                @endif
            </div>
            <div class="card-body">
                @if($applicants->isEmpty())
                <div class="alert alert-info">
                    No applicants found.
                </div>
                @if(auth()->user()->isApplicant())
                <div class="mt-3">
                    <a href="/applicants/create" class="btn btn-primary">Submit application</a>
                </div>
                @endif
                @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Applied Position</th>
                                <th>Email</th>
                                <th>Contact Number</th>
                                <th>Application Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($applicants as $applicant)
                            <tr>
                                <td>{{ $applicant->applicant_names }}</td>
                                <td>{{ optional($applicant->jobPosition)->position_name ?? 'N/A' }}</td>
                                <td>{{ $applicant->email }}</td>
                                <td>{{ $applicant->contact_number }}</td>
                                <td>{{ $applicant->application_date->format('M d, Y') }}</td>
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
                @if(method_exists($applicants, 'links'))
                <div class="d-flex justify-content-center">
                    {{ $applicants->links() }}
                </div>
                @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection