<script setup lang="ts">
const { api } = useWpApi()

type HomePayload = {
  brand?: {
    name?: string
    hero?: {
      title?: string
      titleLead?: string
      titleFocus?: string
      lede?: string
      showBrand?: boolean
      image?: string
      cta?: { label?: string; path?: string }
      secondary?: { label?: string; path?: string }
    }
  }
  content?: {
    society?: {
      title: string
      lede?: string
      points?: string[]
    }
    audience?: {
      for?: { title: string; cards: Array<{ title: string; body: string }> }
      not_for?: { title: string; cards: Array<{ title: string; body: string }> }
    }
    newsletter?: {
      title?: string
      lede?: string
      youtubeUrl?: string
      benefits?: string[]
    }
    closing?: {
      title?: string
      lede?: string
      cta?: { label?: string; url?: string }
    }
  }
}

const { data } = await useAsyncData('home', () => api<HomePayload>('snf/v1/content/home'))

const hero = computed(() => data.value?.brand?.hero)
const content = computed(() => data.value?.content)
const brandName = computed(() => data.value?.brand?.name || 'SUPER NINETY FOUR')

const heroImage = '/images/events/home-hero.webp'

const fallbackSociety = {
  title: 'Society as a Service',
  lede: 'Private tribe for firms that already host.',
  points: [
    'Sovereignty over spectacle.',
    'Theme parties with matched rooms.',
    'Road trips and vendor access you already know.',
  ],
}

const fallbackAudience = {
  for: {
    title: 'Who this is for',
    cards: [
      { title: 'Club & event operators', body: 'You already run the rooms.' },
      { title: 'Hospitality companies', body: 'You already hold the keys.' },
      { title: 'Multi-family offices', body: 'You already move the estates.' },
    ],
  },
  not_for: {
    title: 'Who this is not for',
    cards: [
      { title: 'Browsers', body: 'No tours.' },
      { title: 'Almost affluent', body: 'Probable isn’t enough.' },
      { title: 'Loud rooms', body: 'Leaks stay outside.' },
      { title: 'Badge hunters', body: 'Status without spend stays out.' },
      { title: 'Spectacle seekers', body: 'Alignment, not a scene.' },
    ],
  },
}

const fallbackNewsletter = {
  title: 'The Zircoria Cryon Waiting List',
  lede: 'Circuit drops only.',
  youtubeUrl: 'https://www.youtube.com/@williamslist',
  benefits: [
    'Private invitations',
    'New films as they land',
    'Live links via SureContact',
  ],
}

const fallbackClosing = {
  title: 'Clear the bar — or don’t',
  lede: 'Apply if you’re already probable.',
  cta: { label: 'Apply for consideration', url: '/apply' },
}

const society = computed(() => content.value?.society || fallbackSociety)
const audienceFor = computed(() => content.value?.audience?.for || fallbackAudience.for)
const audienceNotFor = computed(() => content.value?.audience?.not_for || fallbackAudience.not_for)
const newsletter = computed(() => content.value?.newsletter || fallbackNewsletter)
const closing = computed(() => content.value?.closing || fallbackClosing)

useSeoMeta({
  title: 'SUPER NINETY FOUR',
  description:
    hero.value?.lede
    || 'Inside the company circuit only. Highly probable, often affluent principals.',
})

const route = useRoute()
const sectionIds = ['society', 'fit', 'newsletter'] as const

function scrollToSection(id: string) {
  if (!import.meta.client) return
  const el = document.getElementById(id)
  if (el) {
    el.scrollIntoView({ behavior: 'smooth', block: 'start' })
  }
}

onMounted(() => {
  const fromQuery = typeof route.query.s === 'string' ? route.query.s : ''
  const fromError = route.query.snf_newsletter === 'error' ? 'newsletter' : ''
  const fromHash = route.hash?.replace(/^#/, '') || ''
  const target = sectionIds.includes(fromQuery as typeof sectionIds[number])
    ? fromQuery
    : sectionIds.includes(fromError as typeof sectionIds[number])
      ? fromError
      : sectionIds.includes(fromHash as typeof sectionIds[number])
        ? fromHash
        : ''
  if (target) {
    nextTick(() => scrollToSection(target))
  }
})
</script>

<template>
  <div>
    <div id="top" class="snf-home-top-anchor" aria-hidden="true" />
    <SiteHero
      :brand="brandName"
      :show-brand="hero?.showBrand !== false"
      :title="hero?.title || 'For highly probable, often affluent principals'"
      :title-lead="hero?.titleLead || 'For highly probable,'"
      :title-focus="hero?.titleFocus || 'often affluent principals'"
      :lede="hero?.lede || 'Inside the company circuit only.'"
      :image="hero?.image || heroImage"
      :primary-label="hero?.cta?.label || 'Apply'"
      :primary-to="hero?.cta?.path || '/apply'"
      :secondary-label="hero?.secondary?.label || 'Confirm fit'"
      :secondary-to="hero?.secondary?.path || '/#fit'"
    />

    <HomeSociety
      :title="society.title"
      :lede="society.lede"
      :points="society.points"
    />

    <HomeAudience
      :for-title="audienceFor.title"
      :for-cards="audienceFor.cards"
      :not-for-title="audienceNotFor.title"
      :not-for-cards="audienceNotFor.cards"
    />

    <HomeNewsletter
      :title="newsletter.title"
      :lede="newsletter.lede"
      :youtube-url="newsletter.youtubeUrl"
      :benefits="newsletter.benefits"
    />

    <section id="apply-again" class="snf-section snf-frame snf-home-reveal">
      <div class="snf-home-closing">
        <h2 class="snf-home-section__title">{{ closing.title }}</h2>
        <p class="snf-home-section__lede">
          {{ closing.lede }}
        </p>
        <div class="snf-home-closing__actions">
          <UiButton :to="closing.cta?.url || '/apply'">
            {{ closing.cta?.label || 'Apply for consideration' }}
          </UiButton>
          <UiButton to="/#top" variant="outline" @click.prevent="scrollToSection('top')">
            Back to top
          </UiButton>
        </div>
      </div>
    </section>
  </div>
</template>
