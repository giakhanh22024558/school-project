<script setup>
import { ref, computed } from 'vue'

const props = defineProps({
  id: { type: String, default: 'aiModal' },
  loading: { type: Boolean, default: false },
  error: { type: String, default: '' },
})
const emit = defineEmits(['confirm'])

const topic = ref('')
const level = ref('average') // average | intermediate | high
const numMcq = ref(0)
const numText = ref(0)
const localError = ref('')

const closeBtn = ref(null)
function close() {
  // Trigger the Bootstrap data-dismiss behavior safely
  closeBtn.value?.click()
}
defineExpose({ close })

const errorMsg = computed(() => props.error || localError.value)

function onConfirm() {
  localError.value = ''
  if (!topic.value.trim()) {
    localError.value = 'Topic is required.'
    return
  }
  if ((Number(numMcq.value) || 0) <= 0 && (Number(numText.value) || 0) <= 0) {
    localError.value = 'Please request at least 1 question.'
    return
  }
  emit('confirm', {
    topic: topic.value,
    level: level.value,
    numMcq: Number(numMcq.value) || 0,
    numText: Number(numText.value) || 0,
  })
}
</script>

<template>
  <div class="modal fade" :id="id" tabindex="-1" :aria-labelledby="`${id}Label`" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" :id="`${id}Label`">Generate with AI</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" ref="closeBtn"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Topic (Chủ đề) <span class="text-danger">*</span></label>
            <input v-model="topic" type="text" class="form-control" placeholder="e.g. Algebra: Linear Equations" :disabled="loading" />
          </div>
          <div class="mb-3">
            <label class="form-label">Level (Trình độ)</label>
            <select v-model="level" class="form-select" :disabled="loading">
              <option value="average">Average</option>
              <option value="intermediate">Intermediate</option>
              <option value="high">High</option>
            </select>
          </div>
          <div class="row g-3">
            <div class="col-12 col-md-6">
              <label class="form-label">Number of MCQ (Số câu trắc nghiệm)</label>
              <input v-model.number="numMcq" type="number" min="0" class="form-control" placeholder="0" :disabled="loading" />
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label">Number of text-based (Số câu tự luận)</label>
              <input v-model.number="numText" type="number" min="0" class="form-control" placeholder="0" :disabled="loading" />
            </div>
          </div>
          <div v-if="errorMsg" class="alert alert-danger mt-3">{{ errorMsg }}</div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" :disabled="loading">Cancel</button>
          <button type="button" class="btn btn-primary" @click="onConfirm" :disabled="loading">
            <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
            Generate
          </button>
        </div>
      </div>
    </div>
  </div>
  
</template>
