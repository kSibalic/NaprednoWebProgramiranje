<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { Moon, Sun } from 'lucide-vue-next';

const isDark = ref(false);

onMounted(() => {
    isDark.value = document.documentElement.classList.contains('dark');
    if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        isDark.value = true;
        document.documentElement.classList.add('dark');
    } else {
        isDark.value = false;
        document.documentElement.classList.remove('dark');
    }
});

function toggleTheme() {
    isDark.value = !isDark.value;
    if (isDark.value) {
        document.documentElement.classList.add('dark');
        localStorage.theme = 'dark';
    } else {
        document.documentElement.classList.remove('dark');
        localStorage.theme = 'light';
    }
}
</script>

<template>
    <div 
        class="group flex w-full cursor-pointer items-center justify-between rounded-lg px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800"
        @click="toggleTheme"
    >
        <div class="flex items-center gap-2">
            <div class="flex h-8 w-8 items-center justify-center rounded-md border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <Sun v-if="!isDark" class="h-4 w-4 text-orange-400" />
                <Moon v-else class="h-4 w-4 text-indigo-400" />
            </div>
            <span>Dark Mode</span>
        </div>

        <!-- Custom Switch UI -->
        <div 
            class="relative h-6 w-11 rounded-full text-center transition-colors duration-300 ease-in-out"
            :class="isDark ? 'bg-indigo-600' : 'bg-gray-200'"
        >
            <div 
                class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white shadow-sm transition-transform duration-300 ease-in-out"
                :class="isDark ? 'translate-x-5' : 'translate-x-0'"
            ></div>
        </div>
    </div>
</template>
