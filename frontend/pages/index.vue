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
    help?: {
      title: string
      lede?: string
      cards: Array<{
        title: string
        meta?: string
        body?: string
        url?: string
        image?: string
        cta?: string
      }>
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

const heroImage = '/images/events/home-hero.webp'

const helpImages = {
  parties: '/images/events/city-club-private-party.webp',
  trips: '/images/events/eight-hundred-journeys-event.webp',
  vendor: '/images/events/township-adventures-event.webp',
} as const

const socialUrl = 'https://xcivsocial.com/'

const fallbackSociety = {
  title: 'Society as a Service',
  lede: 'Private tribe for firms that already host.',
  points: [
    'Sovereignty over spectacle.',
    'Theme parties with matched rooms.',
    'Road trips and vendor access you already know.',
  ],
}

const fallbackHelp = {
  title: 'How Can Super Ninety Four Help You: XCIV Social',
  lede: 'Admission, rooms, and circuit access through XCIV Social.',
  cards: [
    {
      title: 'Theme parties',
      body: 'Host with rooms that already match.',
      url: socialUrl,
      image: helpImages.parties,
      cta: 'Open XCIV Social',
    },
    {
      title: 'Road trips',
      body: 'City to city. Coach, not chaos.',
      url: socialUrl,
      image: helpImages.trips,
      cta: 'Open XCIV Social',
    },
    {
      title: 'Exhibit & vendor',
      body: 'Sell to interest you already know.',
      url: socialUrl,
      image: helpImages.vendor,
      cta: 'Open XCIV Social',
    },
  ],
}

function withHelpImages(
  cards: Array<{ title: string; meta?: string; body?: string; url?: string; image?: string; cta?: string }>,
) {
  return cards.map((card, i) => {
    const byOrder = [helpImages.parties, helpImages.trips, helpImages.vendor][i]
    const title = (card.title || '').toLowerCase()
    const byTitle = title.includes('party') || title.includes('theme')
      ? helpImages.parties
      : title.includes('road') || title.includes('trip')
        ? helpImages.trips
        : title.includes('vendor') || title.includes('exhibit')
          ? helpImages.vendor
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
const help = computed(() => {
  const source = content.value?.help || fallbackHelp
  return {
    ...source,
    cards: withHelpImages(source.cards?.length ? source.cards : fallbackHelp.cards),
  }
})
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
const sectionIds = ['society', 'help', 'fit', 'newsletter'] as const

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
      :show-brand="false"
      :title="hero?.title || 'For highly probable, often affluent principals'"
      :title-lead="hero?.titleLead || 'For highly probable,'"
      :title-focus="hero?.titleFocus || 'often affluent principals'"
      :lede="hero?.lede || 'Inside the company circuit only.'"
      :image="hero?.image || heroImage"
    />

    <HomeSociety
      :title="society.title"
      :lede="society.lede"
      :points="society.points"
    />

    <HomeHelpOverlay
      :title="help.title"
      :lede="help.lede"
      :cards="help.cards"
      cta-fallback="Open XCIV Social"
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
          <UiButton href="https://xcivsocial.com">
            Start your admission
          </UiButton>
        </div>
      </div>
    </section>
  </div>
</template>
