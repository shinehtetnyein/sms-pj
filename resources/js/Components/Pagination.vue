<script setup>
import { Link } from '@inertiajs/vue3';

    const props = defineProps({
        items: {
            type: Object,
        }
    })
</script>
<template>
    <div
        class="flex flex-col md:flex-row mt-4 items-center justify-between gap-2 md:gap-0"
        v-if="items.links.length > 1"
    >
        <!-- Links -->
        <div class="flex flex-wrap justify-center md:justify-start">
            <div v-for="(link, index) in items.links" :key="index">
                <!-- previous -->
                <div
                    v-if="index === 0 && link.url == null"
                    class="m-1 px-3 py-2 text-sm font-arial bg-panel rounded text-label hover:bg-primary_hover hover:text-lightlabel shadow-sm shadow-primary_hover"
                    v-html="link.label"
                />
                <Link
                    v-else-if="index === 0 && link.url != null"
                    class="m-1 px-3 py-2 text-sm font-arial bg-panel rounded text-label hover:bg-primary_hover hover:text-lightlabel shadow-sm shadow-primary_hover"
                    :href="link.url"
                    v-html="link.label"
                />
                <!-- pages -->
                <Link
                    v-else-if="index !== items.links.length - 1 && index !== 0"
                    :class="link.active
                        ? 'm-1 px-3 py-2 text-sm font-arial bg-primary rounded text-lightlabel hover:bg-primary_hover shadow-sm shadow-primary_hover'
                        : 'm-1 px-3 py-2 text-sm font-arial bg-white rounded text-darklabel hover:text-lightlabel hover:bg-primary_hover shadow-sm shadow-primary_hover'"
                    :href="link.url"
                    v-html="link.label"
                />
                <!-- next -->
                <div
                    v-if="index === items.links.length - 1 && link.url == null"
                    class="m-1 px-3 py-2 text-sm font-arial bg-panel rounded text-label hover:bg-primary_hover hover:text-lightlabel shadow-sm shadow-primary_hover"
                    v-html="link.label"
                />
                <Link
                    v-else-if="index === items.links.length - 1 && link.url != null"
                    class="m-1 px-3 py-2 text-sm font-arial bg-panel rounded text-label hover:bg-primary_hover hover:text-lightlabel shadow-sm shadow-primary_hover"
                    :href="link.url"
                    v-html="link.label"
                />
            </div>
        </div>

        <!-- Info -->
        <div class="text-center md:text-right">
            <span class="text-sm text-darklabel font-arial font-medium">
                Showing
                <span class="font-semibold text-primary">{{ items.current_page }}</span>
                to
                <span class="font-semibold text-primary">{{ items.links.length - 2 }}</span>
                of
                <span class="font-semibold text-primary">{{ items.total }}</span>
                Entries
            </span>
        </div>
    </div>
</template>

