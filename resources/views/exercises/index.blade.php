@extends('layouts.app')

@section('title', 'Quizzes')

@section('content')
<div class="container">
    <h2 class="mb-4">Available Quizzes</h2>

    <div class="row">
        @foreach($quizzes as $slug => $quiz)
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $quiz['title'] }}</h5>
                        <p class="card-text small text-muted mb-2">{{ $quiz['description'] }}</p>
                        <p class="mb-3">
                            <span class="badge bg-primary">{{ count($quiz['questions']) }} Questions</span>
                        </p>
                        <a href="{{ route('exercises.show', ['quiz' => $slug]) }}" class="btn btn-outline-primary mt-auto">
                            Start Quiz
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

