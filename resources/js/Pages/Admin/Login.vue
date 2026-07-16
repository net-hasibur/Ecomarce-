<script
    setup>    import { useForm } from '@inertiajs/vue3'; const form = useForm({ email: 'admin@luma.test', password: 'password', remember: true }); const login = () => form.post('/admin/login')</script>
<template>
    <main class="grid min-h-screen place-items-center bg-slate-950 p-5">
        <form @submit.prevent="login" class="w-full max-w-md rounded-3xl bg-white p-8 shadow-2xl">
            <p class="text-sm font-black uppercase tracking-[.2em] text-orange-500">Luma back office</p>
            <h1 class="mt-3 text-3xl font-black">Welcome back.</h1>
            <p class="mt-2 text-sm text-slate-500">Use the seeded administrator account to manage your shop.</p>
            <div class="mt-7 grid gap-4"><input v-model="form.email" class="rounded-xl border p-3" type="email"
                    placeholder="Email"><input v-model="form.password" class="rounded-xl border p-3" type="password"
                    placeholder="Password"><label class="text-sm"><input v-model="form.remember" type="checkbox"> Keep
                    me signed in</label>
                <p v-if="form.errors.email" class="text-sm text-rose-600">{{ form.errors.email }}</p><button
                    class="rounded-xl bg-orange-500 p-3 font-bold">Sign in securely</button>
            </div>
        </form>
    </main>
</template>
