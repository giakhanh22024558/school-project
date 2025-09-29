@extends('layouts.app')

@section('title', $quiz['title'])

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">{{ $quiz['title'] }}</h2>
        <a href="{{ route('exercises.index') }}" class="btn btn-link">&larr; Back to Quizzes</a>
    </div>
    <p class="text-muted">{{ $quiz['description'] }}</p>

    <form method="POST" action="{{ route('exercises.check', ['quiz' => $quizSlug]) }}">
        @csrf
        @foreach($questions as $question)
            <div class="card mb-3">
                <div class="card-body">
                    <h5>Q{{ $question['id'] }}. {{ $question['question'] }}</h5>

                    @if(isset($question['code']) && !isset($question['type']))
                        <pre class="bg-dark text-light p-2 rounded"><code>{{ $question['code'] }}</code></pre>
                    @endif

                    @if(isset($question['options']))
                        @php
                            $selected = $submittedAnswers[$question['id']] ?? null;
                            $isAnswered = array_key_exists($question['id'], $results);
                            $isCorrect = $results[$question['id']] ?? false;
                        @endphp
                        <div class="mt-2">
                            @foreach($question['options'] as $idx => $opt)
                                <div class="form-check">
                                    <input class="form-check-input"
                                           type="radio"
                                           name="answers[{{ $question['id'] }}]"
                                           id="q{{ $question['id'] }}_{{ $idx }}"
                                           value="{{ $idx }}"
                                           {{ (string)$selected === (string)$idx ? 'checked' : '' }}>
                                    <label class="form-check-label" for="q{{ $question['id'] }}_{{ $idx }}">
                                        {{ $opt }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @if($isAnswered)
                            <div class="mt-2 alert {{ $isCorrect ? 'alert-success' : 'alert-danger' }} p-2">
                                {{ $isCorrect ? 'Correct!' : 'Incorrect.' }}
                                @if(!$isCorrect)
                                    <div class="small">
                                        Correct answer: {{ $question['options'][$question['correct']] }}
                                    </div>
                                @endif
                            </div>
                        @endif
                    @else
                        <button class="btn btn-primary btn-sm mt-2" type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#answer{{ $question['id'] }}">
                            Show Answer
                        </button>
                        <div class="collapse mt-2" id="answer{{ $question['id'] }}">
                            <div class="alert alert-success">
                                <strong>Answer:</strong> {{ $question['answer'] }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach

        <div class="mb-4">
            <button type="submit" class="btn btn-success">Submit Answers</button>
        </div>
    </form>
</div>
@endsection
                                        
