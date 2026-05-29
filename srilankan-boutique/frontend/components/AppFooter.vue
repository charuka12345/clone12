<script setup lang="ts">
import { ref } from 'vue'

const email = ref('')
const isSubmitting = ref(false)
const submitMessage = ref<{ type: 'success' | 'error', text: string } | null>(null)
const config = useRuntimeConfig()

const submitNewsletter = async (event: Event) => {
  event.preventDefault()
  
  if (!email.value) {
    submitMessage.value = { type: 'error', text: 'Please enter your email' }
    return
  }

  isSubmitting.value = true
  submitMessage.value = null

  try {
    // In a real app, you would call an API endpoint
    // await $fetch(`${config.public.apiBase}/newsletter/subscribe`, {
    //   method: 'POST',
    //   body: { email: email.value }
    // })
    
    // For now, just show success
    submitMessage.value = { type: 'success', text: 'Thank you for subscribing!' }
    email.value = ''
    
    // Clear message after 3 seconds
    setTimeout(() => {
      submitMessage.value = null
    }, 3000)
  } catch (error) {
    submitMessage.value = { 
      type: 'error', 
      text: 'Failed to subscribe. Please try again.' 
    }
  } finally {
    isSubmitting.value = false
  }
}
</script>

<template>
  <footer class="bg-neutral-900 text-white py-16">
    <div class="container mx-auto px-4">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <div>
          <h3 class="font-heading text-2xl font-semibold mb-4">Saree<span class="text-primary-600">Lanka</span></h3>
          <p class="text-neutral-400 mb-4">Premium Sri Lankan sarees & boutique fashion. Handcrafted with tradition.</p>
        </div>

        <div>
          <h4 class="font-heading text-lg font-semibold mb-4">Collections</h4>
          <ul class="space-y-2">
            <li><NuxtLink to="/products?category=sarees" class="text-neutral-400 hover:text-white">Sarees</NuxtLink></li>
            <li><NuxtLink to="/products?category=batik" class="text-neutral-400 hover:text-white">Batik</NuxtLink></li>
            <li><NuxtLink to="/products?category=bridal" class="text-neutral-400 hover:text-white">Bridal</NuxtLink></li>
          </ul>
        </div>

        <div>
          <h4 class="font-heading text-lg font-semibold mb-4">Customer Care</h4>
          <ul class="space-y-2">
            <li><NuxtLink to="/about" class="text-neutral-400 hover:text-white">About Us</NuxtLink></li>
            <li><NuxtLink to="/contact" class="text-neutral-400 hover:text-white">Contact</NuxtLink></li>
          </ul>
        </div>

        <div>
          <h4 class="font-heading text-lg font-semibold mb-4">Newsletter</h4>
          <p class="text-neutral-400 mb-4">Subscribe for exclusive offers.</p>
          <form @submit="submitNewsletter" class="flex flex-col sm:flex-row gap-2">
            <input 
              v-model="email"
              type="email" 
              placeholder="Your email" 
              class="flex-1 px-4 py-2 rounded-full bg-neutral-800 text-white placeholder-neutral-500"
              :disabled="isSubmitting"
            >
            <button 
              type="submit"
              :disabled="isSubmitting"
              class="btn-primary disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {{ isSubmitting ? 'Subscribing...' : 'Subscribe' }}
            </button>
          </form>
          <div v-if="submitMessage" :class="[
            'mt-2 text-sm',
            submitMessage.type === 'success' ? 'text-green-400' : 'text-red-400'
          ]">
            {{ submitMessage.text }}
          </div>
        </div>
      </div>
    </div>
  </footer>
</template>