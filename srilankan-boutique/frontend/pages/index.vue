<script setup lang="ts">
import { useHead } from '#app'

useHead({
  title: 'Home',
  meta: [
    { property: 'og:title', content: 'SareeLanka - Premium Sri Lankan Sarees' },
    { property: 'og:description', content: 'Handcrafted sarees and boutique fashion' }
  ]
})
</script>

<template>
  <div>
    <section class="relative h-screen flex items-center justify-center bg-gradient-to-r from-pink-100 to-teal-100">
      <div class="container mx-auto px-4 text-center">
        <h1 class="font-heading text-5xl md:text-7xl font-bold mb-6">
          Timeless Sri Lankan <span class="text-primary-600">Elegance</span>
        </h1>
        <NuxtLink to="/products" class="btn-primary text-lg px-8 py-4">Shop Collection</NuxtLink>
      </div>
    </section>
  </div>
</template>