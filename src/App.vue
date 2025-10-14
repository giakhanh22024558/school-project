<script setup>
import { useRoute } from 'vue-router'

const route = useRoute()
const tabs = [
  { name: 'Dashboard', to: '/dashboard' },
  { name: 'Exercises', to: '/exercises' },
  { name: 'Students', to: '/students' },
  { name: 'Setting', to: '/setting' },
]
</script>

<template>
  <div class="d-flex flex-column min-vh-100">
    <!-- Header -->
    <header class="navbar navbar-dark bg-dark shadow-sm sticky-top">
      <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">LMS Admin</span>
        <div class="d-flex align-items-center gap-2">
          <button class="btn btn-sm btn-outline-light">Help</button>
          <div class="dropdown">
            <button class="btn btn-sm btn-outline-light dropdown-toggle" data-bs-toggle="dropdown">Admin</button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="#">Profile</a></li>
              <li><a class="dropdown-item" href="#">Logout</a></li>
            </ul>
          </div>
        </div>
      </div>
    </header>

    <!-- Body -->
    <div class="container-fluid flex-grow-1">
      <div class="row">
        <!-- Sidebar -->
        <nav class="col-12 col-md-3 col-lg-2 bg-light border-end p-0 sidebar">
          <ul class="nav nav-pills flex-md-column flex-row mb-auto p-2 gap-2 gap-md-0">
            <li v-for="t in tabs" :key="t.to" class="nav-item">
              <RouterLink
                class="nav-link w-100 text-start"
                active-class="active"
                :to="t.to"
              >
                {{ t.name }}
              </RouterLink>
            </li>
          </ul>
        </nav>

        <!-- Content -->
        <main class="col-12 col-md-9 col-lg-10 p-3">
          <RouterView />
        </main>
      </div>
    </div>

    <!-- Footer -->
    <footer class="bg-light border-top py-2 text-center small text-muted">
      <div class="container-fluid">© 2025 LMS Admin</div>
    </footer>
  </div>
</template>

<style scoped>
.sidebar {
  min-height: calc(100vh - 56px - 40px); /* header (56) + footer (40) */
}
</style>
