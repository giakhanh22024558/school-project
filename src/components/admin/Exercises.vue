<script setup>
import { ref, computed } from 'vue'
import { RouterLink } from 'vue-router'

const exercises = ref([
  { id: 1, title: 'Algebra Basics', status: 'Published' },
  { id: 2, title: 'Geometry Quiz', status: 'Draft' },
  { id: 3, title: 'Calculus Homework', status: 'Published' },
])

const filter = ref('all')

const filtered = computed(() => {
  if (filter.value === 'all') return exercises.value
  return exercises.value.filter(e => e.status.toLowerCase() === filter.value)
})
</script>

<template>
  <div>
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="h4 mb-0">Exercises</h2>
      <RouterLink class="btn btn-primary" to="/exercises/new">New Exercise</RouterLink>
    </div>

    <div class="d-flex gap-2 mb-3">
      <button class="btn btn-sm" :class="{ 'btn-secondary': filter==='all', 'btn-outline-secondary': filter!=='all' }" @click="filter='all'">All</button>
      <button class="btn btn-sm" :class="{ 'btn-success': filter==='published', 'btn-outline-success': filter!=='published' }" @click="filter='published'">Published</button>
      <button class="btn btn-sm" :class="{ 'btn-warning': filter==='draft', 'btn-outline-warning': filter!=='draft' }" @click="filter='draft'">Draft</button>
    </div>

    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th scope="col">#</th>
            <th scope="col">Title</th>
            <th scope="col">Status</th>
            <th scope="col" class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="e in filtered" :key="e.id">
            <th scope="row">{{ e.id }}</th>
            <td>{{ e.title }}</td>
            <td>
              <span class="badge" :class="e.status === 'Published' ? 'bg-success' : 'bg-warning text-dark'">{{ e.status }}</span>
            </td>
            <td class="text-end">
              <button class="btn btn-sm btn-outline-primary me-2">Edit</button>
              <button class="btn btn-sm btn-outline-danger">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
