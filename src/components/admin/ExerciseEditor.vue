<!-- Editor UI; backend/API to be hooked later -->
<script setup>
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'
import { createExercise, generateQuestions } from '../../services/api'
import AIGenerateModal from './AIGenerateModal.vue'

const router = useRouter()
const saving = ref(false)

// Exercise-level form
const exercise = reactive({
  title: '',
  status: 'Draft',
  questions: [],
})

let nextQuestionId = 1

function addQuestion(kind = 'text') {
  const q = kind === 'mcq'
    ? {
        id: nextQuestionId++,
        type: 'mcq',
        prompt: '',
        options: [
          { id: 1, text: '', correct: false },
          { id: 2, text: '', correct: false },
        ],
      }
    : {
        id: nextQuestionId++,
        type: 'text',
        prompt: '',
        answer: '',
      }
  exercise.questions.push(q)
}

function removeQuestion(id) {
  exercise.questions = exercise.questions.filter(q => q.id !== id)
}

function addOption(q) {
  if (!q.options) q.options = []
  const nextId = (q.options.at(-1)?.id ?? 0) + 1
  q.options.push({ id: nextId, text: '', correct: false })
}

function removeOption(q, optionId) {
  q.options = q.options.filter(o => o.id !== optionId)
}

function setCorrect(q, optionId) {
  q.options.forEach(o => { o.correct = o.id === optionId })
}

function validate() {
  if (!exercise.title.trim()) return false
  if (exercise.questions.length === 0) return false
  for (const q of exercise.questions) {
    if (!q.prompt || !q.prompt.trim()) return false
    if (q.type === 'mcq') {
      const validOptions = (q.options || []).filter(o => o.text && o.text.trim()).length >= 2
      const hasCorrect = (q.options || []).some(o => o.correct)
      if (!validOptions || !hasCorrect) return false
    }
  }
  return true
}

async function save() {
  if (!validate()) return alert('Please fill exercise title and ensure each question is valid. MCQ needs at least 2 options and one marked correct.')
  saving.value = true
  try {
    const payload = {
      title: exercise.title,
      status: exercise.status,
      questions: exercise.questions.map(q => ({
        id: q.id,
        type: q.type,
        prompt: q.prompt,
        answer: q.type === 'text' ? q.answer : undefined,
        options: q.type === 'mcq' ? q.options.map(o => ({ ...o })) : undefined,
      })),
    }
    await createExercise(payload) // Replace with real API later
    router.push('/exercises')
  } catch (err) {
    console.error(err)
    alert('Failed to save exercise. Please try again.')
  } finally {
    saving.value = false
  }
}

// AI modal integration
const aiLoading = ref(false)
const aiError = ref('')
const aiModalRef = ref(null)

async function onAIGenerateConfirm({ topic, level, numMcq, numText }) {
  aiError.value = ''
  aiLoading.value = true
  try {
    const result = await generateQuestions({ topic, level, numMcq, numText })
    const normalized = (result?.questions || []).map((q) => {
      if (q.type === 'mcq') {
        const opts = (q.options || []).map((o, i) => ({ id: i + 1, text: o.text, correct: !!o.correct }))
        return { id: nextQuestionId++, type: 'mcq', prompt: q.prompt || '', options: opts }
      }
      return { id: nextQuestionId++, type: 'text', prompt: q.prompt || '', answer: q.answer || '' }
    })
    exercise.questions.push(...normalized)
    // Close via child expose
    aiModalRef.value?.close()
  } catch (err) {
    console.error(err)
    aiError.value = 'Failed to generate questions. Please try again.'
  } finally {
    aiLoading.value = false
  }
}
</script>

<template>
  <div>
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="h4 mb-0">New Exercise</h2>
      <div class="d-flex gap-2">
  <button class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#aiModal">Generate with AI</button>
        <button class="btn btn-outline-secondary" @click="$router.back()" :disabled="saving">Cancel</button>
        <button class="btn btn-primary" @click="save" :disabled="saving">
          <span v-if="saving" class="spinner-border spinner-border-sm me-2"></span>
          Save
        </button>
      </div>
    </div>

    <!-- Exercise meta -->
    <div class="row g-3 mb-3">
      <div class="col-12 col-md-8">
        <label class="form-label">Exercise Title</label>
        <input v-model="exercise.title" type="text" class="form-control" placeholder="Enter exercise title" />
      </div>
      <div class="col-12 col-md-4">
        <label class="form-label">Status</label>
        <select v-model="exercise.status" class="form-select">
          <option>Draft</option>
          <option>Published</option>
        </select>
      </div>
    </div>

    <!-- Add question controls -->
    <div class="d-flex gap-2 mb-3">
      <button class="btn btn-sm btn-outline-primary" @click="addQuestion('text')">Add Text Question</button>
      <button class="btn btn-sm btn-outline-success" @click="addQuestion('mcq')">Add Multiple Choice</button>
    </div>

    <!-- Questions list -->
    <div v-if="exercise.questions.length === 0" class="alert alert-info">No questions yet. Add one to get started.</div>
    <div class="vstack gap-3">
      <div v-for="(q, idx) in exercise.questions" :key="q.id" class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <div>
            <span class="badge" :class="q.type === 'mcq' ? 'bg-info text-dark' : 'bg-secondary'">{{ q.type.toUpperCase() }}</span>
            <span class="ms-2">Question {{ idx + 1 }}</span>
          </div>
          <button class="btn btn-sm btn-outline-danger" @click="removeQuestion(q.id)">Remove</button>
        </div>
        <div class="card-body">
          <div class="mb-3">
            <label class="form-label">Prompt</label>
            <textarea v-model="q.prompt" rows="3" class="form-control" placeholder="Write the question..."></textarea>
          </div>

          <!-- Text-based details -->
          <div v-if="q.type === 'text'">
            <label class="form-label">Expected Answer (optional)</label>
            <textarea v-model="q.answer" rows="3" class="form-control" placeholder="Suggested answer (for teachers)"></textarea>
          </div>

          <!-- MCQ details -->
          <div v-else>
            <label class="form-label">Options</label>
            <div class="vstack gap-2">
              <div v-for="o in q.options" :key="o.id" class="input-group">
                <div class="input-group-text">
                  <input class="form-check-input mt-0" type="radio" :name="`correctOpt-${q.id}`" :checked="o.correct" @change="setCorrect(q, o.id)" />
                </div>
                <input v-model="o.text" type="text" class="form-control" placeholder="Option text" />
                <button class="btn btn-outline-danger" type="button" @click="removeOption(q, o.id)">Remove</button>
              </div>
              <div>
                <button class="btn btn-sm btn-outline-primary" type="button" @click="addOption(q)">Add option</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <AIGenerateModal ref="aiModalRef" id="aiModal" :loading="aiLoading" :error="aiError" @confirm="onAIGenerateConfirm" />
</template>
