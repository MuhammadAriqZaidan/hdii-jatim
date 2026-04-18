<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    href: {
        type: String,
        required: true,
    },
    active: {
        type: Boolean,
        default: false,
    },
    collapsed: {
        type: Boolean,
        default: false,
    },
    icon: {
        type: Object,
        required: true,
    }
});

const classes = computed(() =>
    props.active
        ? 'bg-blue-50 text-[#2264EB] border-r-4 border-[#2264EB]'
        : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 border-r-4 border-transparent'
);
</script>

<template>
    <Link 
        :href="href" 
        :class="[
            'flex items-center px-4 py-3 text-sm font-medium transition-all duration-200 group',
            classes,
            collapsed ? 'justify-center px-2' : ''
        ]"
    >
        <component 
            :is="icon" 
            :class="[
                'w-6 h-6 shrink-0 transition-colors',
                active ? 'text-[#2264EB]' : 'text-gray-400 group-hover:text-gray-600',
                collapsed ? '' : 'mr-3'
            ]" 
        />
        <span 
            v-if="!collapsed" 
            class="truncate transition-opacity duration-200"
            :class="active ? 'font-bold' : ''"
        >
            <slot />
        </span>
        
        <!-- Tooltip for collapsed state -->
        <div 
            v-if="collapsed" 
            class="absolute left-full ml-2 px-2 py-1 bg-gray-900 text-white text-xs rounded opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity whitespace-nowrap z-[100]"
        >
            <slot />
        </div>
    </Link>
</template>
