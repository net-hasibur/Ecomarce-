<script setup>
import { computed, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const menuOpen = ref(false);
const isAdmin = computed(() => page.url.startsWith('/admin'));
const cartCount = computed(() => page.props.cartCount || 0);

const links = computed(() => isAdmin.value
    ? [['Dashboard', '/admin/'], ['Orders', '/admin/orders'], ['Products', '/admin/products'], ['Coupons', '/admin/coupons'], ['View store', '/']]
    : [['Home', '/'], ['Shop', '/shop']]);

const isActive = (href) => {
    const url = page.url.split('?')[0];
    return href === '/' || href === '/admin/' ? url === href : url.startsWith(href);
};

const year = new Date().getFullYear();
</script>

<template>
    <div class="flex min-h-screen flex-col bg-stone-50 text-slate-900">
        <header class="sticky top-0 z-40 border-b border-slate-200/70 bg-white/80 backdrop-blur-lg">
            <nav class="mx-auto grid max-w-6xl grid-cols-[1fr_auto_1fr] items-center gap-4 px-5 py-4">
                <Link href="/" class="group flex items-center gap-2 justify-self-start">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-950 text-white shadow-sm transition group-hover:bg-orange-500">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 3h1.386c.51 0 .955.343 1.087.836l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                    </span>
                    <span class="text-2xl font-black tracking-tight text-slate-950">Ecom<span class="text-orange-500">.</span></span>
                </Link>

                <div class="hidden items-center gap-1 md:flex">
                    <Link v-for="([label, href]) in links" :key="href" :href="href"
                        class="rounded-full px-4 py-2 text-sm font-semibold transition-colors"
                        :class="isActive(href)
                            ? 'bg-orange-50 text-orange-600'
                            : 'text-slate-600 hover:bg-slate-100 hover:text-slate-950'">
                        {{ label }}
                    </Link>
                </div>

                <div class="flex items-center justify-end gap-2">
                    <Link v-if="!isAdmin" href="/cart"
                        class="relative inline-flex items-center gap-2 rounded-full bg-slate-950 px-4 py-2 text-sm font-bold text-white transition hover:bg-slate-800">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 3h1.386c.51 0 .955.343 1.087.836l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                        <span class="hidden sm:inline">Bag</span>
                        <span v-if="cartCount"
                            class="flex h-5 min-w-5 items-center justify-center rounded-full bg-orange-500 px-1.5 text-xs">
                            {{ cartCount }}
                        </span>
                    </Link>

                    <button @click="menuOpen = !menuOpen"
                        class="rounded-lg border border-slate-200 p-2 text-slate-700 md:hidden"
                        :aria-expanded="menuOpen" aria-label="Toggle menu">
                        <svg v-if="!menuOpen" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                        <svg v-else class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </nav>

            <div v-if="menuOpen" class="border-t border-slate-100 bg-white px-5 py-3 md:hidden">
                <Link v-for="([label, href]) in links" :key="href" :href="href" @click="menuOpen = false"
                    class="block rounded-lg px-3 py-3 font-semibold transition-colors"
                    :class="isActive(href)
                        ? 'bg-orange-50 text-orange-600'
                        : 'text-slate-700 hover:bg-orange-50 hover:text-orange-600'">
                    {{ label }}
                </Link>
            </div>
        </header>

        <div class="mx-auto w-full max-w-6xl px-5">
            <p v-if="page.props.flash?.success"
                class="mt-4 flex items-center gap-2 rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
                {{ page.props.flash.success }}
            </p>
            <p v-if="page.props.flash?.error"
                class="mt-4 flex items-center gap-2 rounded-xl border border-rose-100 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                </svg>
                {{ page.props.flash.error }}
            </p>
        </div>

        <main class="flex-1">
            <slot />
        </main>

        <footer v-if="!isAdmin" class="mt-20 border-t border-slate-200 bg-white">
            <div class="mx-auto grid max-w-6xl gap-8 px-5 py-12 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <Link href="/" class="flex items-center gap-2">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-950 text-white">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 3h1.386c.51 0 .955.343 1.087.836l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                            </svg>
                        </span>
                        <span class="text-xl font-black tracking-tight">Ecom<span class="text-orange-500">.</span></span>
                    </Link>
                    <p class="mt-3 max-w-xs text-sm text-slate-500">Thoughtfully designed everyday essentials, built to last and made to be used.</p>
                </div>
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-widest text-slate-400">Shop</h4>
                    <ul class="mt-4 space-y-2 text-sm text-slate-600">
                        <li><Link href="/shop" class="hover:text-orange-600">All products</Link></li>
                        <li><Link href="/cart" class="hover:text-orange-600">Your bag</Link></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-widest text-slate-400">Support</h4>
                    <ul class="mt-4 space-y-2 text-sm text-slate-600">
                        <li><span class="cursor-default">Shipping &amp; returns</span></li>
                        <li><span class="cursor-default">Contact us</span></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-widest text-slate-400">Stay in touch</h4>
                    <p class="mt-4 text-sm text-slate-500">New arrivals and offers, straight to your inbox.</p>
                    <div class="mt-3 flex gap-2">
                        <input type="email" placeholder="Email address"
                            class="min-w-0 flex-1 rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-100">
                        <button class="rounded-lg bg-slate-950 px-4 py-2 text-sm font-bold text-white hover:bg-slate-800">Join</button>
                    </div>
                </div>
            </div>
            <div class="border-t border-slate-100 py-5">
                <p class="mx-auto max-w-6xl px-5 text-xs text-slate-400">© {{ year }} Ecom. All rights reserved.</p>
            </div>
        </footer>
    </div>
</template>
