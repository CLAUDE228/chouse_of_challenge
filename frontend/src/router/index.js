import { createRouter, createWebHistory } from 'vue-router'
import Home from '../pages/Home.vue'
import VotePage from '../pages/VotePage.vue'
import Competition from '../pages/Competition.vue'

const routes = [
  { path: '/', component: Home },
  { path: '/vote/:id', component: VotePage },
  { path: '/competition', component: Competition }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router
