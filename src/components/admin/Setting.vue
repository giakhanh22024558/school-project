<script setup>
import { ref } from 'vue'

const orgName = ref('My LMS')
const theme = ref('light')
const notifications = ref(true)
</script>

<template>
  <div>
    <h2 class="h4 mb-3">Setting</h2>
    <form class="row g-3">
      <div class="col-12 col-md-6">
        <label class="form-label">Organization Name</label>
        <input v-model="orgName" type="text" class="form-control" placeholder="Enter name" />
      </div>

      <div class="col-12 col-md-6">
        <label class="form-label">Theme</label>
        <select class="form-select" v-model="theme">
          <option value="light">Light</option>
          <option value="dark">Dark</option>
        </select>
      </div>

      <div class="col-12">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" v-model="notifications" id="notifCheck" />
          <label class="form-check-label" for="notifCheck">
            Enable email notifications
          </label>
        </div>
      </div>

      <div class="col-12">
        <button type="button" class="btn btn-primary">Save Changes</button>
      </div>
    </form>
  </div>
</template>
