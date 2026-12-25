<!-- resources/views/forms/send.blade.php -->
@extends('layout.main')

@section('content')
@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>

@endif
@if (session('error'))
<div class="alert alert-danger">
    <i class="fas fa-exclamation-triangle"></i>
    {{ session('error') }}
</div>
@endif
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1 class="dark:text-white text-2xl font-bold p-2">Send Health Form to Patient</h1>

            <!-- Stats -->
            <div class="row mt-4">
                <div class="col-6 col-md-3">
                    <div class="card text-white bg-primary font-extrabold">
                        <div class="card-body">
                            <h5>Total Patients</h5>
                            <h2>{{ $stats['total_patients'] }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="card text-white bg-success">
                        <a href="{{ route('forms.sent') }}" class="card-body d-block text-white font-extrabold">
                            <h5>Forms Sent</h5>
                            <h2>{{ $stats['forms_sent'] }}</h2>
                        </a>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="card text-white bg-info font-extrabold">
                        <div class="card-body">
                            <h5>Forms Completed</h5>
                            <h2>{{ $stats['forms_filled'] }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="card text-white bg-warning font-extrabold">
                        <div class="card-body">
                            <h5>Pending</h5>
                            <h2>{{ $stats['pending'] }}</h2>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Send Form -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5>Send New Form</h5>
                </div>
                <div class="card-body">
                    @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('forms.send') }}" method="POST">
                        @csrf

                        <div class="form-group mb-3">
                            <label>Select Patient</label>
                            <select name="patient_id" class="form-control" required>
                                <option value="">Choose a patient...</option>
                                @foreach ($patients as $patient)
                                <option value="{{ $patient->id }}">
                                    {{ $patient->name }}
                                    @if ($patient->email)
                                    ({{ $patient->email }})
                                    @endif
                                </option>
                                @endforeach
                            </select>
                        </div>


                        <div class="form-group mb-3">
                            <label class="d-block">Send via</label>

                            <div class="form-check">
                                <input
                                    type="radio"
                                    name="send_via"
                                    id="send_email"
                                    value="email"
                                    class="form-check-input"
                                    checked>
                                <label class="form-check-label" for="send_email">
                                    Email
                                </label>
                            </div>

                            <div class="form-check">
                                <input
                                    type="radio"
                                    name="send_via"
                                    id="send_whatsapp"
                                    value="whatsapp"
                                    class="form-check-input">
                                <label class="form-check-label" for="send_whatsapp">
                                    WhatsApp
                                </label>
                            </div>

                            <div class="form-check">
                                <input
                                    type="radio"
                                    name="send_via"
                                    id="send_both"
                                    value="both"
                                    class="form-check-input">
                                <label class="form-check-label" for="send_both">
                                    Email and WhatsApp
                                </label>
                            </div>
                        </div>


                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Send Form
                        </button>
                    </form>
                </div>
            </div>

            {{-- <!-- Quick Actions -->
                <div class="mt-4">
                    <h5>Quick Send</h5>
                    <div class="list-group">
                        @foreach ($patients->take(5) as $patient)
                      <div class="list-group-item d-flex justify-content-between">
                                <span>{{ $patient->name }}</span>
            <button type="button" onclick="quickSend({{ $patient->id }})" class="btn btn-sm btn-success">
                Send Form
            </button>
        </div>
        @endforeach
    </div>
</div> --}}
</div>
</div>
</div>

<script>
    // function quickSend(patientId) {
    //     document.querySelector('select[name="patient_id"]').value = patientId;
    //     document.querySelector('form').submit();
    // }
    async function quickSend(patientId) {
        document.querySelector('select[name="patient_id"]').value = patientId;

        try {
            const response = await fetch(`/test-whatsapp/${patientId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content,
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('WhatsApp request failed');
            }
        } catch (error) {
            console.error(error);
            alert('Failed to send WhatsApp message.');
            return;
        }

        document.querySelector('form').submit();
    }
</script>
@endsection