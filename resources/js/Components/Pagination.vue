<script setup>
import { Link } from '@inertiajs/vue3';

    const props = defineProps({
        items: {
            type: Object,
        }
    })
</script>
<template>
    <div class="flex mt-4 mb-4 items-center justify-between" v-if="items.links.length > 1">
        <div class="flex">
            <div v-for="(link, index) in items.links" :key="index">
                <!-- previous -->
                <div v-if="(index == 0) && (link.url == null)"
                    class="mr-1 px-4 py-2 text-sm font-arial bg-panel rounded text-label hover:bg-primary_hover hover:text-btext shadow-sm shadow-primary_hover"
                    v-html="link.label"
                />
                <Link v-else-if="(index == 0) && (link.url != null)"
                    class="mr-1 px-4 py-2 text-sm font-arial bg-panel rounded text-label hover:bg-primary_hover hover:text-btext shadow-sm shadow-primary_hover" :href="link.url"
                    v-html="link.label"
                />
                <!-- pages -->
                <Link v-else-if="(index != items.links.length - 1) && (index !== 0)"
                    :class="link.active
                    ? 'mr-1 px-4 py-2 text-sm font-arial bg-primary rounded text-btext hover:bg-primary_hover shadow-sm shadow-primary_hover'
                    : 'mr-1 px-4 py-2 text-sm font-arial bg-panel rounded text-label hover:text-btext hover:bg-primary_hover shadow-sm shadow-primary_hover'" :href="link.url"
                    v-html="link.label"
                />
                <!-- next -->
                <div v-if="(index == items.links.length - 1) && (link.url == null)"
                    class="mr-1 px-4 py-2 text-sm font-arial bg-panel rounded text-label hover:bg-primary_hover hover:text-btext shadow-sm shadow-primary_hover"
                    v-html="link.label"
                />
                <Link v-else-if="(index == items.links.length - 1) && (link.url != null)"
                    class="mr-1 px-4 py-2 text-sm font-arial bg-panel rounded text-label hover:bg-primary_hover hover:text-btext shadow-sm shadow-primary_hover" :href="link.url"
                    v-html="link.label"
                />
            </div>
        </div>
        <div>
            <span class="text-sm text-primary_hover font-arial font-medium">
                Showing
                <span class="font-semibold text-label">
                    {{ items.current_page }}
                </span>
                to
                <span class="font-semibold text-label">
                    {{ items.links.length - 2 }}
                </span>
                of
                <span class="font-semibold text-label">
                    {{ items.total }}
                </span>
                Entries
            </span>
        </div>
    </div>
</template>
