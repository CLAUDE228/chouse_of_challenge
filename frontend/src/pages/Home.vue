<template>
  <div class="min-h-screen bg-black p-6">
    
    <h1 class="text-white text-3xl font-bold mb-6 text-center">
      🏆 Classement des candidats
    </h1>

    <div class="max-w-6xl mx-auto flex justify-center mb-10">
      <router-link to="/competition" class="bg-premium-gold/20 hover:bg-premium-gold/40 text-premium-gold px-8 py-3 rounded-full border border-premium-gold/30 font-black uppercase tracking-widest text-xs transition-all hover:scale-105">
        📈 Voir l'évolution détaillée
      </router-link>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
      
      <div
        v-for="(c, index) in candidates"
        :key="c.id"
        @click="goToVote(c.id)"
        class="cursor-pointer transform hover:scale-105 transition duration-300"
      >
        <CandidateCard :candidate="c" :rank="index + 1" />
      </div>

    </div>

  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import CandidateCard from '../components/CandidateCard.vue'
import api from '../services/api'

export default {
  components: { CandidateCard },
  setup() {
    const candidates = ref([])
    const router = useRouter()

    const goToVote = (id) => {
      router.push(`/vote/${id}`)
    }

    onMounted(async () => {
      try {
        const res = await api.get('/candidates')
        // 🔥 TRI PAR VOTES (IMPORTANT)
        candidates.value = res.data.sort((a, b) => b.votes - a.votes)
      } catch (err) {
        console.error("Erreur chargement candidats:", err)
      }
    })

    return { candidates, goToVote }
  },
}
</script>
