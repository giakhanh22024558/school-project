<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ExerciseController extends Controller
{
    private function getQuizzes()
    {
        return [
            'php-basics' => [
                'title' => 'PHP Basics',
                'description' => 'Fundamental syntax and operators.',
                'questions' => [
                    [
                        'id' => 1,
                        'question' => 'What is the output of the following PHP code?',
                        'code' => '<?php $x = 5; $y = 2; echo $x ** $y; ?>',
                        'answer' => '25 (because 5^2 = 25)',
                    ],
                    [
                        'id' => 2,
                        'question' => 'Explain the difference between == and === in PHP.',
                        'answer' => '== checks values only, === checks both value and type.',
                    ],
                ],
            ],
            'php-functions' => [
                'title' => 'PHP Functions',
                'description' => 'Working with built-in functions.',
                'questions' => [
                    [
                        'id' => 1,
                        'question' => 'Which PHP function is used to count elements in an array?',
                        'options' => ['size()', 'count()', 'length()', 'elements()'],
                        'correct' => 1,
                    ],
                    [
                        'id' => 2,
                        'question' => 'What will strlen("Hello World") return?',
                        'options' => ['10', '11', '12', 'None of the above'],
                        'correct' => 1,
                    ],
                ],
            ],
            'php-coding' => [
                'title' => 'PHP Coding Basics',
                'description' => 'Write and test a simple PHP function.',
                'questions' => [
                    [
                        'id' => 1,
                        'type' => 'code',
                        'question' => 'Implement function add($a, $b) returning the sum of two numbers.',
                        'starter' => "<?php\nfunction add(\$a, \$b) {\n    // TODO: return the sum of \$a and \$b\n}\n",
                        'tests' => [
                            ['input' => [2, 3], 'expected' => 5],
                            ['input' => [-1, 1], 'expected' => 0],
                            ['input' => [0, 0], 'expected' => 0],
                        ],
                    ],
                ],
            ],
        ];
    }

    public function index()
    {
        $quizzes = $this->getQuizzes();
        return view('exercises.index', compact('quizzes'));
    }

    public function show(string $quiz)
    {
        $quizzes = $this->getQuizzes();
        abort_unless(isset($quizzes[$quiz]), 404);

        $quizData = $quizzes[$quiz];
        $questions = $quizData['questions'];
        $results = [];
        $submittedAnswers = [];

        $isCodeQuiz = collect($questions)->contains(function($q){ return ($q['type'] ?? null) === 'code'; });
        $view = $isCodeQuiz ? 'exercises.quiz_code' : 'exercises.quiz';

        return view($view, [
            'quizSlug' => $quiz,
            'quiz' => $quizData,
            'questions' => $questions,
            'results' => $results,
            'submittedAnswers' => $submittedAnswers,
        ]);
    }

    public function check(Request $request, string $quiz)
    {
        $quizzes = $this->getQuizzes();
        abort_unless(isset($quizzes[$quiz]), 404);

        $quizData = $quizzes[$quiz];
        $questions = $quizData['questions'];

        // Abort if this is a coding quiz (no MC grading here)
        if (collect($questions)->contains(fn($q) => ($q['type'] ?? null) === 'code')) {
            abort(405, 'Coding quiz does not support this endpoint.');
        }

        $submittedAnswers = $request->input('answers', []);
        $results = [];

        foreach ($questions as $q) {
            if (isset($q['options'])) {
                $id = $q['id'];
                if (isset($submittedAnswers[$id])) {
                    $results[$id] = ((int)$submittedAnswers[$id] === (int)$q['correct']);
                }
            }
        }

        return view('exercises.quiz', [
            'quizSlug' => $quiz,
            'quiz' => $quizData,
            'questions' => $questions,
            'results' => $results,
            'submittedAnswers' => $submittedAnswers,
        ]);
    }

    public function run(Request $request, string $quiz)
    {
        $quizzes = $this->getQuizzes();
        abort_unless(isset($quizzes[$quiz]), 404);

        $quizData = $quizzes[$quiz];
        $questionId = (int)$request->input('question_id');
        $code = $request->input('code', '');

        $question = collect($quizData['questions'])->firstWhere('id', $questionId);
        if (!$question || ($question['type'] ?? null) !== 'code') {
            return response()->json(['success' => false, 'error' => 'Invalid coding question.'], 422);
        }

        $tests = $question['tests'];

        // Build harness that executes user function against tests and prints JSON
        $userCode = preg_replace('/^\s*<\?(php)?/i', '', $code);
        $h = [];
        $h[] = "<?php";
        $h[] = $userCode;
        $h[] = "if(!function_exists('add')) { echo json_encode(['error'=>'Function add not defined']); exit; }";
        $h[] = '$__tests = [];';
        foreach ($tests as $t) {
            $a = var_export($t['input'][0], true);
            $b = var_export($t['input'][1], true);
            $expected = var_export($t['expected'], true);
            $h[] = "\$__in = [{$a}, {$b}];";
            $h[] = "\$__expected = {$expected};";
            $h[] = "try { \$__actual = add({$a}, {$b}); \$__pass = (\$__actual === \$__expected); }"
                 . " catch (Throwable \$e) { \$__actual = 'Error: '.\$e->getMessage(); \$__pass = false; }";
            $h[] = "\$__tests[] = ['input'=>\$__in,'expected'=>\$__expected,'actual'=>\$__actual,'pass'=>\$__pass];";
        }
        $h[] = "\$__all = array_reduce(\$__tests, fn(\$c,\$t)=>\$c && \$t['pass'], true);";
        $h[] = "echo json_encode(['tests'=>\$__tests,'all_passed'=>\$__all]);";
        $source = implode("\n", $h);

        $judgeUrl = rtrim(env('JUDGE0_URL', 'https://ce.judge0.com'), '/');
        try {
            $resp = Http::timeout(15)->post(
                $judgeUrl.'/submissions?base64_encoded=false&wait=true',
                [
                    'source_code' => $source,
                    'language_id' => 68, // PHP
                ]
            );
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'error' => 'Judge0 request failed: '.$e->getMessage()
            ], 500);
        }

        if (!$resp->ok()) {
            return response()->json([
                'success' => false,
                'error' => 'Judge0 error: HTTP '.$resp->status()
            ], 500);
        }

        $stdout = $resp->json('stdout');
        $stderr = $resp->json('stderr');
        $compileErr = $resp->json('compile_output');

        if ($compileErr) {
            return response()->json([
                'success' => false,
                'error' => "Compile error:\n".$compileErr
            ]);
        }

        if ($stderr) {
            return response()->json([
                'success' => false,
                'error' => "Runtime error:\n".$stderr
            ]);
        }

        $decoded = json_decode($stdout ?? '', true);
        if (!$decoded) {
            return response()->json([
                'success' => false,
                'error' => 'Could not parse test output.'
            ]);
        }

        return response()->json([
            'success' => true,
            'error' => $decoded['error'] ?? null,
            'tests' => $decoded['tests'] ?? [],
            'all_passed' => $decoded['all_passed'] ?? false,
            'output' => $stdout
        ]);
    }
}
