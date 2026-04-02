<template>
  <div class="w-full">
    <div class="text-center mb-10">
      <div class="relative inline-block mb-4">
        <img :src="candidate.photo" class="w-24 h-24 rounded-full object-cover border-4 border-premium-gold mx-auto" />
      </div>
      <h2 class="text-2xl font-bold tracking-tight">Soutenir <span class="text-premium-gold">{{ candidate.name }}</span></h2>
      <p class="text-slate-400 text-sm mt-2">Votre vote propulse votre favori vers le sommet.</p>
    </div>

    <div class="space-y-6">
      <div>
        <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 mb-2">Nombre de votes (100 F/unité)</label>
        <div class="flex items-center gap-4 bg-white/5 rounded-2xl p-2 border border-white/10">
          <button @click="votes > 1 ? votes-- : null" class="w-12 h-12 rounded-xl bg-white/5 flex items-center justify-center text-xl hover:bg-white/10 transition-all">-</button>
          <input type="number" v-model="votes" min="1" max="50" class="bg-transparent text-center flex-1 text-2xl font-black focus:outline-none" readonly />
          <button @click="votes < 50 ? votes++ : null" class="w-12 h-12 rounded-xl bg-premium-gold text-premium-dark flex items-center justify-center text-xl hover:scale-105 transition-all text-black">+</button>
        </div>
      </div>
      
      <div>
        <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 mb-2">Moyen de paiement</label>
        <div class="grid grid-cols-3 gap-2">
          <div v-for="method in methods" :key="method.id" 
               @click="paymentMethod = method.id"
               :class="['cursor-pointer py-3 rounded-xl border transition-all text-center group', 
                        paymentMethod === method.id ? 'bg-white border-white' : 'bg-white/5 border-white/10 hover:border-white/30']">
            <span :class="['text-[9px] font-black uppercase block transition-colors', paymentMethod === method.id ? 'text-black' : 'text-slate-500 group-hover:text-slate-300']">
              {{ method.name }}
            </span>
          </div>
        </div>
      </div>

      <transition name="scale">
        <div v-if="['momo', 'flooz', 'wave', 'taptapsend', 'tmoney'].includes(paymentMethod)" class="space-y-1">
          <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 mb-2">Numéro de téléphone</label>
          <input type="text" v-model="phone" class="w-full bg-white/5 border border-white/10 rounded-xl p-4 focus:border-white focus:outline-none transition-all text-white font-mono" placeholder="+228 9X XX XX XX" />
        </div>
        
        <div v-else-if="paymentMethod === 'card'" class="space-y-4">
          <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 mb-2">Détails de la Carte</label>
          <input type="text" v-model="cardNumber" class="w-full bg-white/5 border border-white/10 rounded-xl p-4 focus:border-white focus:outline-none" placeholder="XXXX XXXX XXXX XXXX" />
          <div class="grid grid-cols-2 gap-4">
            <input type="text" v-model="cardExpiry" class="bg-white/5 border border-white/10 rounded-xl p-4 focus:border-white focus:outline-none" placeholder="MM / AA" />
            <input type="text" v-model="cardCVV" class="bg-white/5 border border-white/10 rounded-xl p-4 focus:border-white focus:outline-none" placeholder="CVV" />
          </div>
        </div>
      </transition>

      <button @click="submitVote" class="w-full py-4 rounded-2xl font-black uppercase tracking-[0.2em] mt-6 transition-all disabled:opacity-30 flex items-center justify-center gap-2"
              :class="paymentMethod ? 'bg-white text-black shadow-lg shadow-white/5 hover:scale-[1.02]' : 'bg-white/10 text-slate-500 cursor-not-allowed'"
              :disabled="loading || !paymentMethod">
        <span v-if="!loading">Confirmer ({{ votes * 100 }} F)</span>
        <span v-else class="flex items-center gap-2">
          <svg class="animate-spin h-4 w-4" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
          SÉCURISATION...
        </span>
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import api from '../services/api.js'

const props = defineProps(['candidate'])
const emit = defineEmits(['close', 'voted'])

const votes = ref(1)
const paymentMethod = ref('')
const phone = ref('')
const cardNumber = ref('')
const cardExpiry = ref('')
const cardCVV = ref('')
const loading = ref(false)

const methods = [
  { id: 'momo', name: 'MoMo' },
  { id: 'flooz', name: 'Flooz' },
  { id: 'wave', name: 'Wave' },
  { id: 'tmoney', name: 'TMoney' },
  { id: 'card', name: 'Carte' }
]

const submitVote = async () => {
  loading.value = true
  try {
    const payload = {
      candidate_id: props.candidate.id,
      votes: votes.value,
      payment_method: paymentMethod.value,
      phone: phone.value,
      card_number: cardNumber.value,
      card_expiry: cardExpiry.value,
      card_cvv: cardCVV.value
    }

    const res = await api.post('/pay', payload)
    
    // Validation auto pour le MVP
    if(res.data.status === 'pending' && res.data.payment_id) {
       await api.post(`/payment/confirm/${res.data.payment_id}`);
    }

    alert('🏆 FÉLICITATIONS ! Votre vote a été enregistré avec succès.')
    emit('voted')
    emit('close')
  } catch (err) {
    console.error(err)
    alert('❌ Erreur de connexion au serveur de paiement.')
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.scale-enter-active, .scale-leave-active { transition: all 0.3s ease; }
.scale-enter-from, .scale-leave-to { opacity: 0; transform: scale(0.95); }
</style>
