<script setup>
import { ref } from 'vue'

defineProps({
  msg: String,
})

const count = ref(0)
</script>

<template>
  <div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h3 mb-0">{{ msg }}</h1>
      <div>
        <button class="btn btn-primary me-2" @click="count++">Primary (count: {{ count }})</button>
        <button class="btn btn-outline-secondary" @click="count = 0">Reset</button>
      </div>
    </div>

    <div class="row">
      <div class="col-md-8">
        <div class="card mb-3">
          <div class="card-body">
            <p class="card-text">This project is integrated with Bootstrap 5. Use Bootstrap classes freely in your components.</p>
            <p class="card-text"><small class="text-muted">Edit <code>components/HelloWorld.vue</code> to test HMR.</small></p>
          </div>
        </div>

        <div class="alert alert-info" role="alert">
          Click the <strong>Primary</strong> button to increment the counter. The UI uses Bootstrap styles imported in <code>main.js</code>.
        </div>
      </div>

      <div class="col-md-4">
        <div class="list-group">
          <a href="#" class="list-group-item list-group-item-action active">Quick Links</a>
          <a href="https://vite.dev" target="_blank" class="list-group-item list-group-item-action">Vite</a>
          <a href="https://vuejs.org/" target="_blank" class="list-group-item list-group-item-action">Vue</a>
          <a href="#" class="list-group-item list-group-item-action">Documentation</a>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.read-the-docs {
  color: #888;
}
</style>
