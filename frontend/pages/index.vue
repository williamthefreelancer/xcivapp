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
    circuit?: {
      title: string
      lede?: string
      cards: Array<{
        title: string
        body?: string
        url?: string
        image?: string
        cta?: string
      }>
    }
    membership?: {
      title: string
      lede?: string
      initiation?: { label: string; amount: string; meta?: string }
      plans?: Array<{ name: string; price: string; cadence?: string; term?: string; benefits?: string[] }>
      cta?: { label?: string; url?: string }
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

const circuitImages = {
  parties: '/images/events/city-club-private-party.webp',
  trips: '/images/events/eight-hundred-journeys-event.webp',
  vendor: '/images/events/township-adventures-event.webp',
} as const

const fallbackSociety = {
  title: 'Society as a Service',
  lede: 'Private tribe for firms that already host.',
  points: [
    'Sovereignty over spectacle.',
    'Theme parties with matched rooms.',
    'Road trips and vendor access you already know.',
  ],
}

const fallbackCircuit = {
  title: 'The circuit',
  lede: 'What membership unlocks.',
  cards: [
    {
      title: 'Theme parties',
      body: 'Host with rooms that already match.',
      url: '/#pricing',
      image: circuitImages.parties,
      cta: 'See membership',
    },
    {
      title: 'Road trips',
      body: 'City to city. Coach, not chaos.',
      url: '/#pricing',
      image: circuitImages.trips,
      cta: 'See membership',
    },
    {
      title: 'Exhibit & vendor',
      body: 'Sell to interest you already know.',
      url: '/#pricing',
      image: circuitImages.vendor,
      cta: 'See membership',
    },
  ],
}

function withCircuitImages(
  cards: Array<{ title: string; body?: string; url?: string; image?: string; cta?: string }>,
) {
  return cards.map((card, i) => {
    const byOrder = [circuitImages.parties, circuitImages.trips, circuitImages.vendor][i]
    const title = (card.title || '').toLowerCase()
    const byTitle = title.includes('party') || title.includes('theme')
      ? circuitImages.parties
      : title.includes('road') || title.includes('trip')
        ? circuitImages.trips
        : title.includes('vendor') || title.includes('exhibit')
          ? circuitImages.vendor
          : byOrder
    return { ...card, image: byTitle || card.image }
  })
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

const fallbackMembership = {
  title: 'Membership',
  lede: 'Initiation filters. Dues keep the residency awake.',
  initiation: {
    label: 'Initiation fee',
    amount: '$75,000.00',
    meta: 'Required. No exceptions.',
  },
  plans: [
    {
      name: 'Back Creek Plan',
      price: '$1,000.00',
      cadence: '/mo',
      term: 'for 12 months',
      benefits: ['North Carolina only — Back Creek credentials.'],
    },
    {
      name: 'Regions NE Plan',
      price: '$2,899.00',
      cadence: '/mo',
      term: 'for 12 months',
      benefits: ['MA North Shore & NH — Wyoma Square only.'],
    },
    {
      name: 'City to City',
      price: '$3,649.00',
      cadence: '/mo',
      term: 'for 12 months',
      benefits: ['Back Creek → North Shore — coach + credentials.'],
    },
  ],
  cta: { label: 'Apply for consideration', url: '/apply' },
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
const circuit = computed(() => {
  const source = content.value?.circuit || fallbackCircuit
  return {
    ...source,
    cards: withCircuitImages(source.cards?.length ? source.cards : fallbackCircuit.cards),
  }
})
const audienceFor = computed(() => content.value?.audience?.for || fallbackAudience.for)
const audienceNotFor = computed(() => content.value?.audience?.not_for || fallbackAudience.not_for)
const membership = computed(() => content.value?.membership || fallbackMembership)
const newsletter = computed(() => content.value?.newsletter || fallbackNewsletter)
const closing = computed(() => content.value?.closing || fallbackClosing)

useSeoMeta({
  title: 'SUPER NINETY FOUR',
  description:
    hero.value?.lede
    || 'Inside the company circuit only. Highly probable, often affluent principals.',
})

const route = useRoute()
const sectionIds = ['society', 'fit', 'circuit', 'pricing', 'newsletter'] as const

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
      :image="hero?.image || circuitImages.parties"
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

    <HomeHelpOverlay
      section-id="circuit"
      :title="circuit.title"
      :lede="circuit.lede"
      :cards="circuit.cards"
      cta-fallback="See membership"
    />

    <HomePricing
      :title="membership.title"
      :lede="membership.lede"
      :initiation="membership.initiation"
      :plans="membership.plans || []"
      :cta-label="membership.cta?.label || 'Apply for consideration'"
      :cta-to="membership.cta?.url || '/apply'"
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
