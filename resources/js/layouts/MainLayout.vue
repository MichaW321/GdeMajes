<script setup>
import { Link, router, usePage } from '@inertiajs/vue3'
import { computed, onMounted, onUnmounted, ref } from 'vue'
import '../../css/main-layout.css'

defineProps({
    street:String,
})

const page = usePage()
const path = computed(() => page.url.split('?')[0])

const links = [
    { href: '/', label: 'Dostupne lokacije', short: 'Dostupne lokacije', icon: 'M3 11l9-8 9 8M5 10v10h14V10M10 20v-6h4v6' },
    { href: '/mapa', label: 'Mapa lokacija', short: 'Mapa', icon: 'M9 4L3 6v14l6-2 6 2 6-2V4l-6 2-6-2zm0 0v14m6-12v14' },
    { href: '/slucajna', label: 'Slučajna lokacija', short: 'Izvuci me', icon: 'M12 3l8 4.500v9L12 21l-8-4.500v-9L12 3zm-8 4.500l8 4.500 8-4.500M12 12v9' },
]

const time = ref('')
let timer

const tick = () => {
    time.value = new Date().toLocaleTimeString('sr-RS', {
        hour: '2-digit',
        minute: '2-digit',
        timeZone: 'Europe/Belgrade',
    })
}

//time
onMounted(() => {
    tick()
    timer = setInterval(tick, 1000)    
})
onUnmounted(() => clearInterval(timer))

//location

let watchId
let last=null;
let lastSent=0;

const distance = (a, b) => {
    const dLat = (a.lat - b.lat) * 111320
    const dLng = (a.lng - b.lng) * 111320 * Math.cos(a.lat * Math.PI / 180)
    return Math.hypot(dLat, dLng)
}

onMounted(() => {
    watchId = navigator.geolocation?.watchPosition(({ coords }) => {
        const newCoords = { lat: coords.latitude, lng: coords.longitude }

        if (coords.accuracy > 500) return
        if (Date.now() - lastSent < 30000) return
        if (last && distance(last, newCoords) < 100) return

        last = newCoords
        lastSent = Date.now()

        router.post('/location', newCoords, {
            preserveState: true,
            preserveScroll: true,
        })
    }, console.warn, { enableHighAccuracy: true })
})

onUnmounted(() => navigator.geolocation?.clearWatch(watchId))

</script>

<template>
    <div class="layout">
        <header class="header">
            <div class="container header-inner">
                <Link href="/" class="logo">
                    <span class="logo-name">gdemajes.rs ⚡</span>
                    <span class="logo-tagline">Šta radi u Nišu upravo sad</span>
                </Link>

                <nav class="nav">
                    <Link
                        v-for="link in links"
                        :key="link.href"
                        :href="link.href"
                        :aria-current="path === link.href ? 'page' : undefined"
                        class="nav-link"
                        :class="{ 'is-active': path === link.href }"
                    >
                        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path :d="link.icon" />
                        </svg>
                        <span class="label-short">{{ link.short }}</span>
                        <span class="label-full">{{ link.label }}</span>
                    </Link>
                </nav>

                <div class="status">
                    <span class="live-badge">
                        <span class="live-dot"></span>
                        UŽIVO · {{ page.props.street ?? 'NIŠ' }} · {{ time }}
                    </span>
                    <span class="location">📍 Niš, Centar</span>
                </div>
            </div>
        </header>

        <main class="container content">
            <slot />
        </main>

        <footer class="footer">
            <div class="container footer-inner">
                <p><strong>gdemajes.rs ⚡</strong> Šta radi u Nišu upravo sad</p>
                <p>© {{ new Date().getFullYear() }} gdemajes.rs</p>
            </div>
        </footer>
    </div>
</template>