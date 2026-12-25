<!-- resources/views/forms/sent.blade.php -->
@extends('layout.main')

@section('content')
    <div class="container">
        <h2>Sent Forms</h2>

        <div class="card mt-4">
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Sent</th>
                            <th>Expires</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($submissions as $submission)
                            <tr class="h-10">
                                <td>{{ $submission->patient->name }}</td>
                                <td>{{ $submission->sent_at->format('d-m-Y') }}</td>
                                <td>{{ $submission->expires_at ? $submission->expires_at->format('d-m-Y') : 'N/A' }}</td>
                                <td>
                                    @if ($submission->status == 'pending')
                                        <span class="badge badge-warning">Pending</span>
                                    @elseif($submission->status == 'filled')
                                        <span class="badge badge-success">Completed</span>
                                    @else
                                        <span class="badge badge-danger">Expired</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($submission->status == 'pending')
                                        <form action="{{ route('forms.resend', $submission->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-info"
                                                onclick="return confirm('Resend reminder to patient?')">
                                                <i class="fas fa-repeat"></i> Resend
                                            </button>
                                        </form>
                                    @endif
                                    @if ($submission->status == 'filled' && $submission->visit_id)
                                        <a href="{{ route('visits.show', $submission->visit_id) }}"
                                            class="btn btn-sm btn-success">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{ $submissions->links() }}
            </div>
        </div>
    </div>
@endsection
