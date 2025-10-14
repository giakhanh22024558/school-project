<script setup>
const stats = [
  { label: 'Total Students', value: 128 },
  { label: 'Active Courses', value: 12 },
  { label: 'Pending Submissions', value: 34 },
]
</script>

<template>
  <div>
    <h2 class="h4 mb-3">Dashboard</h2>
    <div class="row g-3">
      <div
        v-for="(s, i) in stats"
        :key="i"
        class="col-12 col-sm-6 col-lg-4"
      >
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <div>
                <div class="text-muted small">{{ s.label }}</div>
                <div class="display-6">{{ s.value }}</div>
              </div>
              <span class="badge bg-primary align-self-start">Live</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
