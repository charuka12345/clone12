<script setup lang="ts">
const categories = [
  { name: 'Sarees', slug: 'sarees' },
  { name: 'Batik Collection', slug: 'batik' },
  { name: 'Boutique Fashion', slug: 'fashion' },
  { name: 'Bridal Wear', slug: 'bridal' },
  { name: 'New Arrivals', slug: 'new' },
  { name: 'Handcrafted', slug: 'handcrafted' },
]
</script>

<template>
  <header class="fixed w-full z-50 bg-white/95 backdrop-blur-md shadow-md py-4">
    <div class="container mx-auto px-4">
      <div class="flex items-center justify-between">
        <NuxtLink to="/" class="font-heading text-2xl font-semibold text-primary-700">
          Saree<span class="text-secondary-500">Lanka</span>
        </NuxtLink>

        <nav class="hidden lg:flex items-center space-x-8">
          <NuxtLink 
            v-for="category in categories" 
            :key="category.slug"
            :to="`/products?category=${category.slug}`"
            class="text-neutral-700 hover:text-primary-600 font-medium transition-colors"
          >
            {{ category.name }}
          </NuxtLink>
          <NuxtLink to="/custom-tailoring" class="text-neutral-700 hover:text-primary-600 font-medium transition-colors">
            Custom Tailoring
          </NuxtLink>
        </nav>

        <div class="flex items-center space-x-4">
          <NuxtLink to="/wishlist" class="relative p-2 hover:text-primary-600 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1-1.001a4.5 4.5 0 00-6.364 0z"></path>
            </svg>
          </NuxtLink>

          <NuxtLink to="/cart" class="relative p-2 hover:text-primary-600 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
          </NuxtLink>
        </div>
      </div>
    </div>
  </header>
</template>