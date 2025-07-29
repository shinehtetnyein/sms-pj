<template>
    <Transition
        @before-enter="beforeEnter"
        @enter="enter"
        @before-leave="beforeLeave"
        @leave="leave"
    >
        <slot />
    </Transition>
</template>

<script setup>
function beforeEnter(el) {
    el.style.height = '0';
    el.style.opacity = '0';
    el.style.overflow = 'hidden';
}

function enter(el, done) {
    const height = el.scrollHeight;
    el.style.transition = 'height 0.3s ease, opacity 0.3s ease';
    requestAnimationFrame(() => {
        el.style.height = height + 'px';
        el.style.opacity = '1';
    });

    el.addEventListener('transitionend', () => {
        el.style.height = 'auto'; // Reset so it can grow naturally again
        el.style.overflow = 'visible';
        done();
    }, { once: true });
}

function beforeLeave(el) {
    el.style.height = el.scrollHeight + 'px';
    el.style.opacity = '1';
    el.style.overflow = 'hidden';
}

function leave(el, done) {
    // Force reflow to make the transition work
    void el.offsetHeight;

    el.style.transition = 'height 0.3s ease, opacity 0.3s ease';
    el.style.height = '0';
    el.style.opacity = '0';

    el.addEventListener('transitionend', done, { once: true });
}
</script>

<style scoped>
/* Optional: fallback styles for content inside */
</style>
