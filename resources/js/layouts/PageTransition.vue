<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

// Inertia pages render <Head /> plus their layout, i.e. a fragment root.
// Vue's <Transition> needs a single element, so we provide one here.
// Keying on the component name transitions page-to-page navigation while
// leaving partial reloads (catalog filters, the animal dialog) untouched.
const page = usePage();
const transitionKey = computed(() => page.component);
</script>

<template>
    <Transition
        mode="out-in"
        enter-active-class="page-enter-active"
        enter-from-class="page-enter-from"
        leave-active-class="page-leave-active"
        leave-to-class="page-leave-to"
    >
        <div :key="transitionKey" class="page-transition-root">
            <slot />
        </div>
    </Transition>
</template>
