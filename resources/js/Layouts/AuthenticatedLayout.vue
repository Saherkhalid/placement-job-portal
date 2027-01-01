<script setup>
import { ref, computed } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';

const page = usePage();
const menuOpen = ref(false);

const user = computed(() => page.props.auth?.user);
const role = computed(() => user.value?.role || 'user');
</script>

<template>
    <div class="min-h-screen bg-slate-50">
        <div v-if="menuOpen"
             class="fixed inset-0 z-40 bg-slate-900/50 md:hidden"
             @click="menuOpen = false"></div>

        <aside :class="[
            'fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-white p-6 transition-transform md:translate-x-0',
            menuOpen ? 'translate-x-0' : '-translate-x-full'
        ]">
            <h1 class="text-xl font-bold mb-10">Placement Portal</h1>

            <nav class="space-y-3">
                <Link href="/dashboard" class="block rounded-lg p-3 hover:bg-slate-700">
                    Dashboard
                </Link>
                <Link href="/profile" class="block rounded-lg p-3 hover:bg-slate-700">
                    My Profile
                </Link>
                <a href="/opportunities" class="block rounded-lg p-3 hover:bg-slate-700">
                    Opportunities
                </a>
            </nav>

            <div class="absolute bottom-6 left-6 right-6 border-t border-slate-700 pt-4">
                <p class="font-semibold">{{ user?.name }}</p>
                <span class="text-xs uppercase text-slate-300">{{ role }}</span>
<button
    @click="router.post('/logout')"
    class="mt-4 block text-sm text-red-300 hover:text-red-100"
>
    Logout
</button>
            </div>
        </aside>

        <div class="md:ml-64">
            <header class="flex items-center justify-between bg-white border-b px-5 py-4">
                <button @click="menuOpen = !menuOpen"
                        class="block md:hidden rounded-lg border border-slate-300 bg-white px-3 py-2 text-xl text-slate-900"
                        aria-label="Toggle navigation"
                        :aria-expanded="menuOpen">
                    ☰
                </button>
                <h2 class="font-semibold text-slate-800">Dashboard</h2>
                <span class="rounded-full bg-indigo-100 text-indigo-700 px-3 py-1 text-xs font-semibold">
                    {{ role }}
                </span>
<button
    @click="router.post('/logout')"
    class="mt-4 block text-sm text-red-300 hover:text-red-100"
>
    Logout
</button>
            </header>

            <main class="p-4 sm:p-6 lg:p-8">
                <div v-if="page.props.flash?.success"
                     role="status"
                     class="mb-5 rounded-lg bg-green-100 p-4 text-green-800">
                    {{ page.props.flash.success }}
                </div>

                <div v-if="page.props.flash?.error"
                     role="alert"
                     class="mb-5 rounded-lg bg-red-100 p-4 text-red-800">
                    {{ page.props.flash.error }}
                </div>

                <slot />
            </main>
        </div>
    </div>
</template>
