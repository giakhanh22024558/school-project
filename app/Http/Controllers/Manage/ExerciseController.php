<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\QuestionChoice;
use Illuminate\Support\Facades\DB;

class ExerciseController extends Controller
{
    public function index()
    {
        $exercises = Exercise::orderByDesc('id')->paginate(15);
        return view('exercises.index', compact('exercises'));
    }

    public function create()
    {
        // Reuse the existing Blade form at resources/views/exercises/create.blade.php
        return view('exercises.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'required|in:Draft,Published',
            'description' => 'nullable|string',
            'difficulty' => 'nullable|string',
            'questions' => 'nullable|array',
            'questions.*.type' => 'required|string|in:text,mcq,match',
            'questions.*.prompt' => 'required|string',
            'questions.*.answer' => 'nullable|string',
            'questions.*.options' => 'nullable|array',
            'questions.*.options.*.text' => 'required_with:questions.*.options|string',
            'questions.*.correct_option' => 'nullable|integer',
            'questions.*.pairs' => 'nullable|array', // for match type
            'questions.*.pairs.*.left' => 'required_with:questions.*.pairs|string',
            'questions.*.pairs.*.right' => 'required_with:questions.*.pairs|string',
        ]);

        // dd($request->all());

        DB::transaction(function () use ($validated) {
            $exercise = Exercise::create([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'difficulty' => $validated['difficulty'] ?? null,
                'status' => $validated['status'],
            ]);

            if (!empty($validated['questions'])) {
                foreach ($validated['questions'] as $index => $q) {
                    $question = $exercise->questions()->create([
                        'type' => $q['type'],
                        'question_text' => $q['prompt'],
                        'order_index' => $index,
                        'metadata' => $q['type'] === 'text'
                            ? ['expected_answer' => $q['answer'] ?? null]
                            : null,
                    ]);

                    // 🟩 Multiple Choice
                    if ($q['type'] === 'mcq' && !empty($q['options'])) {
                        foreach ($q['options'] as $optIndex => $opt) {
                            $question->choices()->create([
                                'choice_text' => $opt['text'],
                                'is_correct' => isset($q['correct_option']) && $q['correct_option'] == $optIndex,
                                'order_index' => $optIndex,
                            ]);
                        }
                    }
                }
            }
        });

        return redirect()
            ->route('exercises.index')
            ->with('status', 'Exercise "' . $validated['title'] . '" created successfully.');
    }

    public function edit($id)
    {
        $exercise = Exercise::with('questions.choices')->findOrFail($id);
        // dd($exercise);
        return view('exercises.create', compact('exercise'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'required|in:Draft,Published',
            'description' => 'nullable|string',
            'difficulty' => 'nullable|string',
            'questions' => 'nullable|array',
            'questions.*.type' => 'required|string|in:text,mcq,match',
            'questions.*.prompt' => 'required|string',
            'questions.*.answer' => 'nullable|string',
            'questions.*.options' => 'nullable|array',
            'questions.*.options.*.text' => 'required_with:questions.*.options|string',
            'questions.*.correct_option' => 'nullable|integer',
            'questions.*.pairs' => 'nullable|array',
            'questions.*.pairs.*.left' => 'required_with:questions.*.pairs|string',
            'questions.*.pairs.*.right' => 'required_with:questions.*.pairs|string',
        ]);

        DB::transaction(function () use ($validated, $id) {
            $exercise = Exercise::findOrFail($id);

            // dd($validated);

            // 🧭 Update exercise info
            $exercise->update([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'difficulty' => $validated['difficulty'] ?? null,
                'status' => $validated['status'],
            ]);

            // 🧹 Clear old questions + choices to avoid stale data
            foreach ($exercise->questions as $oldQuestion) {
                $oldQuestion->choices()->delete();
            }
            $exercise->questions()->delete();

            // 🧩 Recreate new questions and choices
            if (!empty($validated['questions'])) {
                foreach ($validated['questions'] as $index => $q) {
                    $question = $exercise->questions()->create([
                        'type' => $q['type'],
                        'question_text' => $q['prompt'],
                        'order_index' => $index,
                        'metadata' => $q['type'] === 'text'
                            ? ['expected_answer' => $q['answer'] ?? null]
                            : null,
                    ]);

                    // 🟩 Multiple Choice
                    if ($q['type'] === 'mcq' && !empty($q['options'])) {
                        foreach ($q['options'] as $optIndex => $opt) {
                            $question->choices()->create([
                                'choice_text' => $opt['text'],
                                'is_correct' => isset($q['correct_option']) && $q['correct_option'] == $optIndex,
                                'order_index' => $optIndex,
                            ]);
                        }
                    }
                }
            }
        });

        return redirect()
            ->route('exercises.index')
            ->with('status', 'Exercise "' . $request->input('title') . '" updated successfully.');
    }

    public function destroy($id)
    {
        $exercise = Exercise::findOrFail($id);
        $exercise->delete();

        return redirect()->route('exercises.index')
            ->with('status', 'Exercise deleted successfully.');
    }
}
