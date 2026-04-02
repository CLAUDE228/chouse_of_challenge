<template>
  <div class="min-h-screen bg-neutral-900 flex flex-col items-center justify-center p-6 text-white">
    <div class="max-w-md w-full">
      <router-link to="/" class="inline-flex items-center gap-2 text-slate-400 hover:text-white mb-8 transition-colors">
        ← Retour au classement
      </router-link>
      
      <div v-if="candidate" class="bg-white/5 border border-white/10 rounded-3xl p-8 backdrop-blur-xl">
        <VoteForm :candidate="candidate" @close="$router.push('/')" @voted="handleVoted" />
      </div>
      
      <div v-else class="text-center animate-pulse">
        Chargement des détails du candidat...
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { useRoute } from 'vue-router'
import VoteForm from '../components/VoteForm.vue'
import api from '../services/api'

const route = useRoute()
const candidate = ref(null)

onMounted(async () => {
  try {
    const res = await api.get(`/candidates/${route.params.id}`)
    candidate.value = res.data
  } catch (err) {
    console.error("Erreur candidat:", err)
  }
})

const handleVoted = () => {
  // Optionnel: petit délai avant redirection
  setTimeout(() => {
    window.location.href = '/'
  }, 1500)
}
</script>
