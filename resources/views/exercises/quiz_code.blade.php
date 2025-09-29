@extends('layouts.app')
@section('title', $quiz['title'])
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">{{ $quiz['title'] }}</h2>
        <a href="{{ route('exercises.index') }}" class="btn btn-link">&larr; Back to Quizzes</a>
    </div>
    <p class="text-muted">{{ $quiz['description'] }}</p>

    @foreach($questions as $question)
        <div class="card mb-3">
            <div class="card-body">
                <h5>Q{{ $question['id'] }}. {{ $question['question'] }}</h5>

                @if(($question['type'] ?? null) === 'code')
                    <div class="mb-2">
                        <label class="form-label small text-muted">Your Code:</label>
                        <div class="border rounded" style="height:320px;" data-monaco-container data-question-id="{{ $question['id'] }}"></div>
                        <textarea class="form-control font-monospace d-none" data-code-textarea data-question-id="{{ $question['id'] }}">{{ $question['starter'] }}</textarea>
                    </div>
                    <button type="button"
                            class="btn btn-sm btn-primary"
                            data-run-code
                            data-question-id="{{ $question['id'] }}"
                            data-run-url="{{ route('exercises.run', ['quiz' => $quizSlug]) }}">
                        Run Code
                    </button>
                    <div class="mt-3" id="result-q{{ $question['id'] }}" style="display:none;">
                        <div class="card border">
                            <div class="card-header py-2">
                                <strong>Result</strong>
                            </div>
                            <div class="card-body p-2">
                                <pre class="small mb-2" data-output></pre>
                                <table class="table table-sm table-bordered mb-0 align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Input</th>
                                            <th>Expected</th>
                                            <th>Actual</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody data-tests></tbody>
                                </table>
                                <div class="mt-2" data-summary></div>
                                <div class="text-danger small mt-2" data-error style="display:none;"></div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endforeach
</div>

<!-- Monaco Loader (no integrity to avoid mismatch issues) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.45.0/min/vs/loader.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
if (typeof require === 'undefined') {
    document.write('<script src="https://cdn.jsdelivr.net/npm/monaco-editor@0.45.0/min/vs/loader.min.js"><\/script>');
}
</script>
<script>
window.monacoEditors = {};
function initMonaco(){
    document.querySelectorAll('[data-monaco-container]').forEach(div => {
        const qid = div.getAttribute('data-question-id');
        const hiddenTa = document.querySelector('[data-code-textarea][data-question-id="'+qid+'"]');
        const editor = monaco.editor.create(div, {
            value: hiddenTa.value,
            language: 'php',
            theme: 'vs-dark',
            automaticLayout: true,
            minimap: { enabled: false },
            fontSize: 14
        });
        window.monacoEditors[qid] = editor;
    });
}
if (typeof require !== 'undefined') {
    require.config({ paths: { 'vs': 'https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.45.0/min/vs' }});
    require(['vs/editor/editor.main'], initMonaco);
}

document.querySelectorAll('[data-run-code]').forEach(btn => {
    btn.addEventListener('click', async () => {
        const qid = btn.getAttribute('data-question-id');
        const url = btn.getAttribute('data-run-url');
        const editor = window.monacoEditors[qid];
        const code = editor ? editor.getValue() : (document.querySelector('[data-code-textarea][data-question-id="'+qid+'"]')?.value || '');
        const resultBox = document.getElementById('result-q'+qid);
        const outputEl = resultBox.querySelector('[data-output]') || createResultScaffold(resultBox).output;
        const testsBody = resultBox.querySelector('[data-tests]');
        const summaryEl = resultBox.querySelector('[data-summary]');
        const errorEl = resultBox.querySelector('[data-error]');

        resultBox.style.display = 'block';
        outputEl.textContent = 'Running on Judge0...';
        testsBody.innerHTML = '';
        summaryEl.textContent = '';
        errorEl.style.display = 'none';
        errorEl.textContent = '';

        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    question_id: qid,
                    code: code
                })
            });
            const data = await res.json();
            if (!data.success) {
                outputEl.textContent = '(failed)';
                errorEl.style.display = 'block';
                errorEl.textContent = data.error || 'Unknown error';
                return;
            }
            outputEl.textContent = data.output || '(no raw output)';
            if (Array.isArray(data.tests)) {
                let passCount = 0;
                data.tests.forEach(t => {
                    if (t.pass) passCount++;
                    const tr = document.createElement('tr');
                    tr.innerHTML = `<td>${t.input.join(', ')}</td>
                                    <td>${t.expected}</td>
                                    <td>${t.actual}</td>
                                    <td>${t.pass ? '<span class="badge bg-success">Pass</span>' : '<span class="badge bg-danger">Fail</span>'}</td>`;
                    testsBody.appendChild(tr);
                });
                summaryEl.innerHTML = `<strong>${passCount}/${data.tests.length} tests passed.</strong>` +
                    (data.all_passed ? ' <span class="text-success">All tests passed!</span>' : '');
            }
        } catch (e) {
            outputEl.textContent = '';
            errorEl.style.display = 'block';
            errorEl.textContent = 'Request failed: ' + e.message;
        }
    });
});

function createResultScaffold(box){
    box.innerHTML = `<div class="card border">
        <div class="card-header py-2"><strong>Result</strong></div>
        <div class="card-body p-2">
            <pre class="small mb-2" data-output></pre>
            <table class="table table-sm table-bordered mb-0 align-middle">
                <thead class="table-light">
                    <tr><th>Input</th><th>Expected</th><th>Actual</th><th>Status</th></tr>
                </thead>
                <tbody data-tests></tbody>
            </table>
            <div class="mt-2" data-summary></div>
            <div class="text-danger small mt-2" data-error style="display:none;"></div>
        </div>
    </div>`;
    return { output: box.querySelector('[data-output]') };
}
</script>
@endsection
