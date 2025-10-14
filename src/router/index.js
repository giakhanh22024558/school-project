import { createRouter, createWebHistory } from 'vue-router'
import Dashboard from '../components/admin/Dashboard.vue'
import Exercises from '../components/admin/Exercises.vue'
import Students from '../components/admin/Students.vue'
import Setting from '../components/admin/Setting.vue'
import ExerciseEditor from '../components/admin/ExerciseEditor.vue'

const routes = [
  { path: '/', redirect: '/dashboard' },
  { path: '/dashboard', name: 'Dashboard', component: Dashboard },
  { path: '/exercises', name: 'Exercises', component: Exercises },
  { path: '/exercises/new', name: 'ExerciseNew', component: ExerciseEditor },
  { path: '/students', name: 'Students', component: Students },
  { path: '/setting', name: 'Setting', component: Setting },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

export default router
