<?php
$role = [auth()->user()->role];
$layout = $role == 'admin' ? 'layout.main' : 'layout.inner';
?>
@extends('layout.main')

@section('content')
    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h3 class="mb-1">
                    <i class="fas fa-bookmark text-success me-2"></i>
                    My Diet Plan Templates
                </h3>
                <p class="text-muted mb-0">Your privately saved diet plans.</p>
            </div>

            <a href="{{ route('dashboard.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($templates->isEmpty())
            <div class="card shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                    <h5>No templates saved yet</h5>
                    <p class="text-muted mb-0">
                        Save a diet plan from its preview page to see it here.
                    </p>
                </div>
            </div>
        @else
            <div class="card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Template Title</th>
                                <th>Type</th>
                                <th>Entry Type</th>
                                <th>Target Calories</th>
                                <th>Total Calories</th>
                                <th>Therapeutic Diet</th>
                                <th>Saved At</th>
                                <th>View</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($templates as $template)
                                <tr>
                                    <td class="fw-semibold">
                                        {{ $template->title }}
                                    </td>

                                    <td>
                                        {{ $template->type }}
                                    </td>

                                    <td>
                                        {{ $template->entry_type }}
                                    </td>

                                    <td>
                                        {{ $template->target_cal ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $template->total_cal ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $template->theraputicDiet?->name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $template->created_at?->format('d/m/Y') }}
                                    </td>
                                    <td> <a href="{{ route('dietPlans.templatePreview', [$visit->id, $template->id]) }}"
                                            class="btn btn-primary btn-sm">
                                            <i class="fas fa-eye me-1"></i></td>
                                    
                                    </a>
                                    <td>
                                        <form action="{{ route('dietPlans.applyTemplate', [$visit->id, $template->id]) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apply this template to the current patient visit?');">
                                            @csrf

                                            <button type="submit" class="btn btn-success btn-sm text-nowrap">
                                                <i class="fas fa-check me-1"></i>
                                                Apply to This Visit
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-3">
                {{ $templates->links() }}
            </div>
        @endif

    </div>
@endsection