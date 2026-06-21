<script setup>
import { computed, ref, watch } from 'vue'

const props = defineProps({
  success: { type: String, default: null },
  error: { type: String, default: null },
})

const visible = ref(false)

const message = computed(() => props.success || props.error)
const type = computed(() => (props.error ? 'error' : 'success'))

watch(message, (val) => {
  if (val) {
    visible.value = true
    setTimeout(() => { visible.value = false }, 4000)
  }
}, { immediate: true })
</script>

<template>
  <Transition name="slide">
    <div v-if="visible && message" :class="['flash', `flash--${type}`]" role="alert">
      <span class="flash__icon">{{ type === 'error' ? '⚠' : '✓' }}</span>
      <span class="flash__text">{{ message }}</span>
      <button class="flash__close" type="button" @click="visible = false" aria-label="Cerrar mensaje">×</button>
    </div>
  </Transition>
</template>

<style scoped>
.flash {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 12px 16px;
  border-radius: var(--radius, 10px);
  margin-bottom: 18px;
  font-size: 14px;
  font-weight: 500;
}

.flash--success {
  background: var(--success-bg, #e7f7ef);
  color: var(--success, #1a7f4e);
  border: 1px solid #bfe8d2;
}

.flash--error {
  background: var(--danger-bg, #fdecea);
  color: var(--danger, #b3261e);
  border: 1px solid #f3c8c4;
}

.flash__icon {
  font-size: 14px;
  flex-shrink: 0;
}

.flash__text {
  flex: 1;
}

.flash__close {
  background: none;
  border: none;
  font-size: 18px;
  line-height: 1;
  cursor: pointer;
  color: inherit;
  opacity: 0.6;
  padding: 0 2px;
}

.flash__close:hover {
  opacity: 1;
}

.slide-enter-active, .slide-leave-active {
  transition: all 0.2s ease;
}
.slide-enter-from {
  opacity: 0;
  transform: translateY(-6px);
}
.slide-leave-to {
  opacity: 0;
}
</style>
