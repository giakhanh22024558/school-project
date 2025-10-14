@extends('layouts.app')
@section('title', 'Create Exercise')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="h4 mb-0">
    {{ isset($exercise) ? 'Edit Exercise' : 'New Exercise' }}
  </h2>
  <div class="d-flex gap-2">
    <button type="button" id="btn-generate-ai" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#generateAIModal">
      Generate with AI
    </button>
    <a href="{{ route('exercises.index') }}" class="btn btn-outline-secondary">Cancel</a>
    <button form="exercise-form" type="submit" class="btn btn-primary">
      {{ isset($exercise) ? 'Update' : 'Save' }}
    </button>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="generateAIModal" tabindex="-1" aria-labelledby="generateAIModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="generateAIModalLabel">Generate Questions with AI</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <form id="generateAIForm">
          <div class="mb-3">
            <label for="topic" class="form-label">Topic</label>
            <input type="text" id="topic" name="topic" class="form-control" placeholder="e.g. Python basics" required>
          </div>

          <div class="mb-3">
            <label for="level" class="form-label">Level</label>
            <select id="level" name="level" class="form-select">
              <option>Beginner</option>
              <option>Intermediate</option>
              <option>Advanced</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="numMcq" class="form-label">Number of MCQ Questions</label>
            <input type="number" id="numMcq" name="numMcq" class="form-control" value="2" min="0">
          </div>

          <div class="mb-3">
            <label for="numText" class="form-label">Number of Text Questions</label>
            <input type="number" id="numText" name="numText" class="form-control" value="1" min="0">
          </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" id="btnConfirmGenerateAI" class="btn btn-success">Generate</button>
      </div>
    </div>
  </div>
</div>

<form id="exercise-form"
      method="POST"
      action="{{ isset($exercise) ? route('exercises.update', $exercise->id) : route('exercises.store') }}">
  @csrf
  @if(isset($exercise))
    @method('PUT')
  @endif

  <div class="row g-3 mb-3">
    <div class="col-12 col-md-8">
      <label class="form-label">Exercise Title</label>
      <input name="title" type="text" class="form-control"
             placeholder="Enter exercise title"
             value="{{ old('title', $exercise->title ?? '') }}" required>
    </div>
    <div class="col-12 col-md-4">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option value="Draft" {{ old('status', $exercise->status ?? '') === 'Draft' ? 'selected' : '' }}>Draft</option>
        <option value="Published" {{ old('status', $exercise->status ?? '') === 'Published' ? 'selected' : '' }}>Published</option>
      </select>
    </div>
  </div>

  <div class="d-flex gap-2 mb-3">
    <button class="btn btn-sm btn-outline-primary" type="button" id="add-text-btn">Add Text Question</button>
    <button class="btn btn-sm btn-outline-success" type="button" id="add-mcq-btn">Add Multiple Choice</button>
  </div>

  <div id="no-questions" class="alert alert-info" 
       style="{{ isset($exercise) && $exercise->questions->count() ? 'display:none' : '' }}">
       No questions yet. Add one to get started.
  </div>

  <div id="questions" class="vstack gap-3">
    @if(isset($exercise))
      @foreach($exercise->questions as $qIndex => $question)
        <div class="card question" data-type="{{ $question->type }}" data-index="{{ $qIndex }}">
          <div class="card-header d-flex justify-content-between align-items-center">
            <div>
              <span class="badge bg-{{ $question->type === 'mcq' ? 'info text-dark' : 'secondary' }}">
                {{ strtoupper($question->type) }}
              </span>
              <span class="ms-2 question-label">Question {{ $loop->iteration }}</span>
            </div>
            <button type="button" class="btn btn-sm btn-outline-danger btn-remove-question">Remove</button>
          </div>

          <div class="card-body">
            <input type="hidden" name="questions[{{ $qIndex }}][type]" value="{{ $question->type }}">
            <div class="mb-3">
              <label class="form-label">Prompt</label>
              <textarea name="questions[{{ $qIndex }}][prompt]" rows="3" class="form-control" required>{{ $question->question_text }}</textarea>
            </div>

            @if($question->type === 'text')
              <div>
                <label class="form-label">Expected Answer (optional)</label>
                <textarea name="questions[{{ $qIndex }}][answer]" rows="3" class="form-control">{{ $question->metadata['expected_answer'] ?? '' }}</textarea>
              </div>
            @elseif($question->type === 'mcq')
              <label class="form-label">Options</label>
              <div class="vstack gap-2 options">
                @foreach($question->choices as $optIndex => $choice)
                  <div class="input-group option">
                    <div class="input-group-text">
                      <input class="form-check-input mt-0 opt-correct"
                             type="radio"
                             name="questions[{{ $qIndex }}][correct_option]"
                             value="{{ $optIndex }}"
                             {{ $choice->is_correct ? 'checked' : '' }}>
                    </div>
                    <input name="questions[{{ $qIndex }}][options][{{ $optIndex }}][text]"
                           type="text"
                           class="form-control"
                           value="{{ $choice->choice_text }}"
                           required>
                    <button class="btn btn-outline-danger btn-remove-option" type="button">Remove</button>
                  </div>
                @endforeach
              </div>
              <div class="mt-2">
                <button type="button" class="btn btn-sm btn-outline-primary btn-add-option">Add option</button>
              </div>
            @endif
          </div>
        </div>
      @endforeach
    @endif
  </div>
</form>

<template id="tpl-question-text">
  <div class="card question" data-type="text">
    <div class="card-header d-flex justify-content-between align-items-center">
      <div>
        <span class="badge bg-secondary">TEXT</span>
        <span class="ms-2 question-label">Question</span>
      </div>
      <button type="button" class="btn btn-sm btn-outline-danger btn-remove-question">Remove</button>
    </div>
    <div class="card-body">
      <input type="hidden" name="__TYPE__" value="text">
      <div class="mb-3">
        <label class="form-label">Prompt</label>
        <textarea name="__PROMPT__" rows="3" class="form-control" placeholder="Write the question..." required></textarea>
      </div>
      <div>
        <label class="form-label">Expected Answer (optional)</label>
        <textarea name="__ANSWER__" rows="3" class="form-control" placeholder="Suggested answer (for teachers)"></textarea>
      </div>
    </div>
  </div>
</template>

<template id="tpl-question-mcq">
  <div class="card question" data-type="mcq">
    <div class="card-header d-flex justify-content-between align-items-center">
      <div>
        <span class="badge bg-info text-dark">MCQ</span>
        <span class="ms-2 question-label">Question</span>
      </div>
      <button type="button" class="btn btn-sm btn-outline-danger btn-remove-question">Remove</button>
    </div>
    <div class="card-body">
      <input type="hidden" name="__TYPE__" value="mcq">
      <div class="mb-3">
        <label class="form-label">Prompt</label>
        <textarea name="__PROMPT__" rows="3" class="form-control" placeholder="Write the question..." required></textarea>
      </div>

      <label class="form-label">Options</label>
      <div class="vstack gap-2 options"></div>
      <div class="mt-2">
        <button type="button" class="btn btn-sm btn-outline-primary btn-add-option">Add option</button>
      </div>
    </div>
  </div>
</template>

<template id="tpl-option">
  <div class="input-group option">
    <div class="input-group-text">
      <input class="form-check-input mt-0 opt-correct" type="radio" name="__CORRECT_GROUP__" value="__OPT_INDEX__">
    </div>
    <input name="__OPT_TEXT__" type="text" class="form-control" placeholder="Option text" required>
    <button class="btn btn-outline-danger btn-remove-option" type="button">Remove</button>
  </div>
</template>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    const questionsContainer = document.getElementById("questions");
    const noQuestions = document.getElementById("no-questions");

    const tplText = document.getElementById("tpl-question-text");
    const tplMcq = document.getElementById("tpl-question-mcq");
    const tplOption = document.getElementById("tpl-option");

    const addTextBtn = document.getElementById("add-text-btn");
    const addMcqBtn = document.getElementById("add-mcq-btn");

    // 🧠 Generate with AI
    const btnConfirmGenerateAI = document.getElementById("btnConfirmGenerateAI");
    const form = document.getElementById("generateAIForm");
    const modal = document.getElementById("generateAIModal");
    // const bsModal = bootstrap.Modal.getOrCreateInstance(modal);

    // 🧮 Count how many questions already exist in edit mode
    let questionCount = document.querySelectorAll("#questions .question").length;

    // 🟢 Add Text Question
    addTextBtn.addEventListener("click", () => {
      const clone = tplText.content.cloneNode(true);
      setupQuestion(clone, "text");
    });

    // 🔵 Add Multiple Choice Question
    addMcqBtn.addEventListener("click", () => {
      const clone = tplMcq.content.cloneNode(true);
      setupQuestion(clone, "mcq");
    });

    // 🧩 Generic question setup
    function setupQuestion(fragment, type) {
      noQuestions.style.display = "none";
      const questionIndex = questionCount++;
      const card = fragment.querySelector(".question");
      const qLabel = fragment.querySelector(".question-label");

      qLabel.textContent = `Question ${questionIndex + 1}`;
      card.dataset.index = questionIndex;

      // 🔧 Update input names
      card.querySelectorAll("input, textarea").forEach((el) => {
        if (el.name === "__TYPE__")
          el.name = `questions[${questionIndex}][type]`;
        else if (el.name === "__PROMPT__")
          el.name = `questions[${questionIndex}][prompt]`;
        else if (el.name === "__ANSWER__")
          el.name = `questions[${questionIndex}][answer]`;
      });

      // 🗑 Remove question
      card.querySelector(".btn-remove-question").addEventListener("click", () => {
        card.remove();
        if (!questionsContainer.children.length)
          noQuestions.style.display = "";
      });

      // ⚙️ If MCQ: handle option creation
      if (type === "mcq") {
        const optionsContainer = card.querySelector(".options");
        const addOptBtn = card.querySelector(".btn-add-option");
        let optCount = 0;

        addOptBtn.addEventListener("click", () => {
          const optClone = tplOption.content.cloneNode(true);
          const optIndex = optCount++;
          const optGroup = `questions[${questionIndex}][correct_option]`;
          const textName = `questions[${questionIndex}][options][${optIndex}][text]`;

          const optEl = optClone.querySelector(".option");
          const radio = optClone.querySelector(".opt-correct");
          const textInput = optClone.querySelector("input[type='text']");
          const removeBtn = optClone.querySelector(".btn-remove-option");

          radio.name = optGroup;
          radio.value = optIndex;
          textInput.name = textName;

          removeBtn.addEventListener("click", () => {
            optEl.remove();
          });

          optionsContainer.appendChild(optClone);
        });
      }

      questionsContainer.appendChild(fragment);

    }

    btnConfirmGenerateAI.addEventListener("click", async () => {
        console.log("call");
        const topic = form.topic.value.trim();
        const level = form.level.value;
        const numMcq = parseInt(form.numMcq.value) || 0;
        const numText = parseInt(form.numText.value) || 0;

        if (!topic) {
          alert("Please enter a topic.");
          return;
        }

        btnConfirmGenerateAI.disabled = true;
        btnConfirmGenerateAI.textContent = "Generating...";

        try {
          const res = await fetch("http://127.0.0.1:5000/api/generate-questions", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ topic, level, numMcq, numText }),
          });

          const data = await res.json();
          if (data.error) {
            alert("Error: " + data.error);
            return;
          }

          // Hide modal
          // bsModal.hide();

          // Clear existing questions
          questionsContainer.innerHTML = "";
          noQuestions.style.display = "none";
          questionCount = 0;

          // Generate MCQs
          (data.mcq || []).forEach((q) => {
            const clone = tplMcq.content.cloneNode(true);
            const idx = questionCount++;
            const card = clone.querySelector(".question");
            const qLabel = clone.querySelector(".question-label");
            qLabel.textContent = `Question ${idx + 1}`;
            card.dataset.index = idx;

            const promptEl = clone.querySelector("textarea[name='__PROMPT__']");
            const typeEl = clone.querySelector("input[name='__TYPE__']");
            typeEl.name = `questions[${idx}][type]`;
            typeEl.value = "mcq";
            promptEl.name = `questions[${idx}][prompt]`;
            promptEl.value = q.question;

            const optionsContainer = clone.querySelector(".options");
            let optCount = 0;

            (q.options || []).forEach((opt) => {
              const optClone = tplOption.content.cloneNode(true);
              const optEl = optClone.querySelector(".option");
              const radio = optClone.querySelector(".opt-correct");
              const textInput = optClone.querySelector("input[type='text']");
              const removeBtn = optClone.querySelector(".btn-remove-option");

              radio.name = `questions[${idx}][correct_option]`;
              radio.value = optCount;
              textInput.name = `questions[${idx}][options][${optCount}][text]`;
              textInput.value = opt;

              if (q.answer && q.answer.trim() === opt.trim()) {
                radio.checked = true;
              }

              removeBtn.addEventListener("click", () => optEl.remove());
              optionsContainer.appendChild(optClone);
              optCount++;
            });

            questionsContainer.appendChild(clone);
          });

          // Generate Text Questions
          (data.essay || []).forEach((q) => {
            const clone = tplText.content.cloneNode(true);
            const idx = questionCount++;
            const card = clone.querySelector(".question");
            const qLabel = clone.querySelector(".question-label");
            qLabel.textContent = `Question ${idx + 1}`;
            card.dataset.index = idx;

            const promptEl = clone.querySelector("textarea[name='__PROMPT__']");
            const typeEl = clone.querySelector("input[name='__TYPE__']");
            typeEl.name = `questions[${idx}][type]`;
            typeEl.value = "text";
            promptEl.name = `questions[${idx}][prompt]`;
            promptEl.value = q.question;

            questionsContainer.appendChild(clone);
          });

          alert("✅ AI-generated questions added successfully!");
        } catch (err) {
          console.error(err);
          alert("Failed to connect to AI API.");
        } finally {
          btnConfirmGenerateAI.disabled = false;
          btnConfirmGenerateAI.textContent = "Generate";
        }
      });

  });
</script>
@endsection