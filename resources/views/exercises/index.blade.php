@extends('layouts.app')

@section('title', 'Quizzes')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Available Exercises</h2>
        <a href="{{ route('exercises.create') }}" class="btn btn-primary">Create Exercises</a>
    </div>

    <div class="row">
        @forelse($exercises as $exercise)
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $exercise->title }}</h5>
                        <p class="card-text small text-muted mb-2">{{ $exercise->description }}</p>
                        <p class="mb-3">
                            <span class="badge bg-primary">
                                {{ $exercise->questions()->count() }} Questions
                            </span>
                        </p>

                        <div class="mt-auto">
                            <a href="" class="btn btn-outline-primary w-100 mb-2">
                                Start Quiz
                            </a>

                            {{-- Action Buttons --}}
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('exercises.edit', $exercise->id) }}" class="btn btn-warning flex-fill btn-sm me-1">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                                <form action="{{ route('exercises.destroy', $exercise->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this exercise?')" class="flex-fill">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm w-100">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    No exercises available yet.
                </div>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $exercises->links() }}
    </div>
</div>
@endsection
