<template>
  <div class="min-h-screen bg-[#050505] text-white p-4 md:p-10 font-sans selection:bg-premium-gold selection:text-black">
    
    <!-- Header Premium -->
    <header class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center mb-12 gap-6">
      <div class="space-y-1">
        <h1 class="text-4xl md:text-5xl font-black tracking-tighter uppercase italic bg-gradient-to-br from-white to-white/40 bg-clip-text text-transparent">
          Compétition <span class="text-premium-gold">Evolution</span>
        </h1>
        <p class="text-[10px] uppercase tracking-[0.3em] font-bold text-premium-gold/60">Suivi quotidien des éliminations</p>
      </div>
      
      <router-link to="/" class="group flex items-center gap-3 bg-white/5 hover:bg-premium-gold/10 px-8 py-4 rounded-2xl border border-white/10 hover:border-premium-gold/30 transition-all duration-500 backdrop-blur-xl">
        <span class="text-xs font-black uppercase tracking-widest group-hover:-translate-x-1 transition-transform">← Accueil</span>
      </router-link>
    </header>

    <div class="max-w-7xl mx-auto">
      
      <!-- Grille de Compétition (Race Grid) -->
      <div class="bg-white/5 border border-white/10 rounded-[2.5rem] overflow-hidden backdrop-blur-2xl shadow-2xl">
        
        <div class="overflow-x-auto">
          <table class="w-full border-collapse">
            <thead>
              <tr class="border-b border-white/10">
                <th class="p-8 text-left text-[10px] uppercase tracking-widest font-black text-slate-500 w-64 bg-black/20">Candidats</th>
                <th v-for="(day, idx) in days" :key="idx" class="p-8 text-center text-[10px] uppercase tracking-widest font-black text-premium-gold bg-black/10 border-l border-white/5">
                  Jour {{ idx + 1 }}
                  <div class="text-[8px] opacity-40 mt-1 font-normal">{{ day }}</div>
                </th>
              </tr>
            </thead>
            
            <tbody>
              <tr v-for="c in candidates" :key="c.id" class="border-b border-white/5 group hover:bg-white/[0.02] transition-colors">
                <!-- Nom Candidat -->
                <td class="p-6 bg-black/20">
                  <div class="flex items-center gap-4">
                    <div class="relative">
                      <img :src="c.photo || 'https://via.placeholder.com/150'" 
                           class="w-12 h-12 rounded-2xl object-cover border border-white/10 group-hover:border-premium-gold/50 transition-all duration-500"
                           :class="{'grayscale opacity-30': c.is_eliminated}" />
                      <div v-if="c.is_eliminated" class="absolute inset-0 flex items-center justify-center">
                        <div class="w-full h-px bg-red-600 rotate-45"></div>
                      </div>
                    </div>
                    <div>
                      <h3 class="font-black text-sm uppercase tracking-tighter" :class="{'line-through text-slate-500': c.is_eliminated}">
                        {{ c.name }}
                      </h3>
                      <p class="text-[9px] font-bold text-premium-gold/60 uppercase">{{ c.total_votes }} votes</p>
                    </div>
                  </div>
                </td>

                <!-- Progression par Jours -->
                <td v-for="(day, idx) in days" :key="idx" class="p-4 border-l border-white/5 relative h-24">
                  <div class="flex items-center justify-center h-full">
                    
                    <!-- Cas 1: Candidat éliminé CE JOUR LA -->
                    <div v-if="c.is_eliminated && isEliminatedOn(c, day)" class="flex flex-col items-center gap-1 animate-pulse">
                      <div class="w-10 h-10 rounded-full bg-red-950/50 border border-red-500 flex items-center justify-center relative overflow-hidden mb-1">
                         <img :src="c.photo" class="w-full h-full object-cover grayscale opacity-40" />
                         <div class="absolute inset-0 bg-red-600/20 flex items-center justify-center text-[10px] font-black">X</div>
                      </div>
                      <span class="text-[9px] font-black text-white uppercase tracking-tighter truncate max-w-[80px]">{{ c.name }}</span>
                      <span class="text-[8px] font-bold text-red-500 uppercase tracking-widest">Éliminé</span>
                    </div>

                    <!-- Cas 2: Candidat est encore en compétition ce jour là -->
                    <div v-else-if="!c.is_eliminated || isStillInOn(c, day)" 
                         class="flex flex-col items-center gap-1 transform hover:scale-110 transition-all duration-500 cursor-help"
                         :title="'En compétition - ' + c.name">
                      <div class="w-10 h-10 rounded-full bg-premium-gold/10 border border-premium-gold/50 p-0.5 glow-gold shadow-lg shadow-premium-gold/5">
                        <img :src="c.photo" class="w-full h-full rounded-full object-cover" />
                      </div>
                      <span class="text-[9px] font-black text-white uppercase tracking-tighter truncate max-w-[80px]">{{ c.name }}</span>
                      <span class="text-[8px] font-bold text-premium-gold uppercase tracking-widest">{{ c.total_votes }} pts</span>
                    </div>

                    <!-- Cas 3: Déjà éliminé (case vide ou floue) -->
                    <div v-else class="opacity-5">
                       <div class="w-8 h-8 rounded-full border border-white/20 border-dashed"></div>
                    </div>

                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Légende -->
      <footer class="mt-8 flex justify-center gap-10">
        <div class="flex items-center gap-2">
          <div class="w-3 h-3 rounded-full bg-premium-gold glow-gold"></div>
          <span class="text-[10px] uppercase font-bold tracking-widest text-slate-400">En Compétition</span>
        </div>
        <div class="flex items-center gap-2">
          <div class="w-3 h-3 rounded-full bg-red-600"></div>
          <span class="text-[10px] uppercase font-bold tracking-widest text-slate-400">Jour d'Élimination</span>
        </div>
      </footer>

    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../services/api'

const candidates = ref([])
const days = ref([])

// Logic pour déterminer les états
const isEliminatedOn = (candidate, dateStr) => {
  if (!candidate.is_eliminated || !candidate.eliminated_at) return false
  const elimDate = new Date(candidate.eliminated_at).toISOString().split('T')[0]
  return elimDate === dateStr
}

const isStillInOn = (candidate, dateStr) => {
  if (!candidate.is_eliminated) return true
  const currentDate = new Date(dateStr)
  const elimDate = new Date(candidate.eliminated_at)
  // Il est encore dedans SI le jour actuel est strictement AVANT le jour d'élimination
  return currentDate.getTime() < new Date(elimDate.setHours(0,0,0,0)).getTime()
}

onMounted(async () => {
  try {
    // 1. Récupérer les 7 derniers jours (format YYYY-MM-DD)
    const last7Days = []
    for (let i = 6; i >= 0; i--) {
      const d = new Date()
      d.setDate(d.getDate() - i)
      last7Days.push(d.toISOString().split('T')[0])
    }
    days.value = last7Days

    // 2. Récupérer tous les candidats avec leurs états
    const res = await api.get('/candidates')
    // TRIER PAR POINTS DESCENDANT
    candidates.value = res.data.sort((a, b) => b.total_votes - a.total_votes)
  } catch (err) {
    console.error("Erreur chargement grille:", err)
  }
})
</script>

<style scoped>
.text-premium-gold { color: #D4AF37; }
.bg-premium-gold { background-color: #D4AF37; }
.border-premium-gold { border-color: #D4AF37; }
.glow-gold {
  box-shadow: 0 0 15px rgba(212, 175, 55, 0.2);
}
</style>
