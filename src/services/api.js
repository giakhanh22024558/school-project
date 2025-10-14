// Placeholder API service. Swap with real HTTP calls later.

export async function createExercise(payload) {
  // Simulate network delay
  await new Promise((resolve) => setTimeout(resolve, 400))
  // Log for debugging; replace with fetch/axios later
  console.log('Mock createExercise payload:', payload)
  // Return a mock created object (backend will assign real IDs later)
  return { id: Date.now(), ...payload }
}

export async function generateQuestions({ topic, level, numMcq, numText }) {
  const BASE_URL = 'http://localhost:5000' // Adjust if your Flask server runs elsewhere
  const res = await fetch(`${BASE_URL}/api/generate-questions`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ topic, level, numMcq, numText })
  })
  if (!res.ok) {
    const msg = await safeReadText(res)
    throw new Error(`Generate failed (${res.status}): ${msg}`)
  }
  const data = await res.json()
  // Backend shape: { mcq: [{ question, options: ["A",...], answer }], essay: [{ question }] }
  const out = []
  if (Array.isArray(data.essay)) {
    for (const q of data.essay) {
      out.push({ type: 'text', prompt: q?.question || '', answer: q?.answer || '' })
    }
  }
  if (Array.isArray(data.mcq)) {
    for (const q of data.mcq) {
      const correctText = q?.answer
      const opts = (q?.options || []).map((text, i) => ({
        id: i + 1,
        text,
        correct: correctText ? text === correctText : i === 0
      }))
      out.push({ type: 'mcq', prompt: q?.question || '', options: opts })
    }
  }
  return { questions: out }
}

async function safeReadText(res) {
  try { return await res.text() } catch { return '' }
}
