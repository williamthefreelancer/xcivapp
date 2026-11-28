<script setup lang="ts">
defineProps<{
  title: string
  lede?: string
  points?: string[]
}>()
</script>

<template>
  <section id="society" class="snf-section snf-frame snf-home-reveal">
    <header class="snf-home-section__header snf-home-section__header--center">
      <h2 class="snf-home-section__title">{{ title }}</h2>
      <p v-if="lede" class="snf-home-section__lede">{{ lede }}</p>
    </header>
    <ul v-if="points?.length" class="snf-home-society__points">
      <li v-for="(point, i) in points" :key="i" class="snf-home-society__point">
        {{ point }}
      </li>
    </ul>
  </section>
</template>
