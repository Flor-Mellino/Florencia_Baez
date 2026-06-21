<script setup>
defineProps({
  active: { type: Boolean, default: false },
})
</script>

<template>
  <Transition name="fade">
    <div v-if="active" class="loadbar" role="status" aria-live="polite">
      <div class="loadbar__track">
        <div class="loadbar__fill"></div>
      </div>
    </div>
  </Transition>
</template>

<style scoped>
.loadbar {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  z-index: 50;
  height: 3px;
}

.loadbar__track {
  width: 100%;
  height: 100%;
  background: var(--accent-soft, #eef0fd);
  overflow: hidden;
}

.loadbar__fill {
  height: 100%;
  width: 40%;
  background: var(--accent, #4338ca);
  border-radius: 0 4px 4px 0;
  animation: loadbar-slide 1.1s ease-in-out infinite;
}

@keyframes loadbar-slide {
  0% { transform: translateX(-100%); }
  60% { transform: translateX(160%); }
  100% { transform: translateX(160%); }
}

.fade-enter-active, .fade-leave-active {
  transition: opacity 0.15s ease;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}
</style>
