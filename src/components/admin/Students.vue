<script setup>
import { ref, computed } from 'vue'

const students = ref([
  { id: 101, name: 'Alice Johnson', email: 'alice@example.com', enrolled: '2025-01-10' },
  { id: 102, name: 'Bob Smith', email: 'bob@example.com', enrolled: '2025-03-22' },
  { id: 103, name: 'Charlie Brown', email: 'charlie@example.com', enrolled: '2025-06-05' },
])

const query = ref('')

const filtered = computed(() => {
  const q = query.value.toLowerCase().trim()
  if (!q) return students.value
  return students.value.filter(s => s.name.toLowerCase().includes(q) || s.email.toLowerCase().includes(q))
})
</script>

<template>
  <div>
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="h4 mb-0">Students</h2>
      <button class="btn btn-primary">Invite Student</button>
    </div>

    <div class="input-group mb-3">
      <span class="input-group-text" id="search-addon">Search</span>
      <input type="text" class="form-control" placeholder="Name or email" v-model="query" aria-describedby="search-addon" />
    </div>

    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th scope="col">ID</th>
            <th scope="col">Name</th>
            <th scope="col">Email</th>
            <th scope="col">Enrolled</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="s in filtered" :key="s.id">
            <td>{{ s.id }}</td>
            <td>{{ s.name }}</td>
            <td><a :href="`mailto:${s.email}`">{{ s.email }}</a></td>
            <td>{{ s.enrolled }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
