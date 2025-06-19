<template>
    <Transition name="fade-slide">
        <slot />
    </Transition>
</template>
<style>
    .fade-slide-enter-active, .fade-slide-leave-active {
        transition: max-height 0.4s ease, opacity 0.4s ease, transform 0.4s ease;
        overflow: hidden;
    }

    .fade-slide-enter-from {
        max-height: 0;
        opacity: 0;
        transform: translateY(-10px);
    }

    .fade-slide-enter-to {
        max-height: 500px; /* or whatever max height your menu reaches */
        opacity: 1;
        transform: translateY(0);
    }

    .fade-slide-leave-from {
        max-height: 500px;
        opacity: 1;
        transform: translateY(0);
    }

    .fade-slide-leave-to {
        max-height: 0;
        opacity: 0;
        transform: translateY(-10px);
    }
</style>
