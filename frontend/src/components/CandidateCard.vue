<template>
  <div
    class="rounded-xl p-4 text-white shadow-xl h-full flex flex-col items-center justify-between"
    :class="bgColor"
  >
    <!-- classement -->
    <div class="text-sm font-bold bg-black px-2 py-1 rounded self-start">
      #{{ rank }}
    </div>

    <!-- photo -->
    <div class="relative">
      <img
        :src="candidate.photo"
        class="w-28 h-28 rounded-full object-cover border-4 border-white my-3 shadow-lg"
      />
      <div v-if="rank <= 3" class="absolute -top-1 -right-1 text-2xl">
        {{ rank === 1 ? '🥇' : rank === 2 ? '🥈' : '🥉' }}
      </div>
    </div>

    <!-- nom -->
    <h2 class="text-lg font-bold text-center leading-tight">
      {{ candidate.name }}
    </h2>

    <!-- votes -->
    <div class="mt-2 bg-black/20 px-3 py-1 rounded-full text-xs font-medium">
      🗳️ {{ candidate.votes || 0 }} votes
    </div>

    <!-- bouton -->
    <button
      class="mt-4 bg-white text-black font-bold py-2 px-6 rounded-full hover:bg-gray-100 transition-colors uppercase text-[10px] tracking-wider"
    >
      Voter Maintenant
    </button>
  </div>
</template>

<script>
export default {
  props: ['candidate', 'rank'],
  computed: {
    bgColor() {
      const colors = [
        'bg-gradient-to-br from-red-500 to-pink-600',
        'bg-gradient-to-br from-blue-500 to-indigo-600',
        'bg-gradient-to-br from-green-500 to-emerald-600',
        'bg-gradient-to-br from-purple-500 to-violet-600',
        'bg-gradient-to-br from-yellow-500 to-orange-600',
      ]
      return colors[(this.rank - 1) % colors.length]
    },
  },
}
</script>
