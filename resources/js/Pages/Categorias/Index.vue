<script setup>
import { ref } from 'vue'
import { router, useForm, usePage } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import LoadingBar from '@/Components/LoadingBar.vue'
import FlashMessage from '@/Components/FlashMessage.vue'
import { iconoCategoria } from '@/utils/iconos'

defineProps({
  categorias: { type: Array, required: true },
})

const page = usePage()
const cargando = ref(false)

const form = useForm({
  nombre_categoria: '',
})

function crear() {
  form.post(route('categorias.store'), {
    onSuccess: () => form.reset(),
  })
}

const categoriaAEliminar = ref(null)

function confirmarEliminar(categoria) {
  categoriaAEliminar.value = categoria
}

function eliminar() {
  if (!categoriaAEliminar.value) return
  cargando.value = true
  router.delete(route('categorias.destroy', categoriaAEliminar.value.id), {
    onFinish: () => { cargando.value = false },
  })
  categoriaAEliminar.value = null
}
</script>

<template>
  <AppLayout>
    <LoadingBar :active="cargando" />
    <FlashMessage :success="page.props.flash?.success" :error="page.props.flash?.error" />

    <div class="page-head">
      <div>
        <p class="eyebrow">Inventario</p>
        <h1>Categorías</h1>
      </div>
    </div>

    <form class="create-row" @submit.prevent="crear">
      <div class="field">
        <input
          v-model="form.nombre_categoria"
          type="text"
          placeholder="Nombre de la nueva categoría"
          :class="{ 'has-error': form.errors.nombre_categoria }"
        />
        <p v-if="form.errors.nombre_categoria" class="error-text">{{ form.errors.nombre_categoria }}</p>
      </div>
      <button type="submit" class="btn btn--primary" :disabled="form.processing">
        {{ form.processing ? 'Guardando…' : '+ Agregar categoría' }}
      </button>
    </form>

    <div class="grid">
      <article v-for="cat in categorias" :key="cat.id" class="cat-card">
        <span class="cat-card__icon">{{ iconoCategoria(cat.nombre_categoria) }}</span>
        <div class="cat-card__body">
          <h3>{{ cat.nombre_categoria }}</h3>
        </div>
        <button type="button" class="icon-btn icon-btn--danger" title="Eliminar" @click="confirmarEliminar(cat)">🗑</button>
      </article>

      <p v-if="categorias.length === 0" class="empty-state">Todavía no hay categorías registradas.</p>
    </div>

    <Transition name="modal">
      <div v-if="categoriaAEliminar" class="modal-overlay" @click.self="categoriaAEliminar = null">
        <div class="confirm-card">
          <h3>Eliminar categoría</h3>
          <p>¿Confirmás que querés eliminar <strong>{{ categoriaAEliminar.nombre_categoria }}</strong>? Si tiene productos asociados, no se podrá eliminar.</p>
          <footer>
            <button type="button" class="btn btn--ghost" @click="categoriaAEliminar = null">Cancelar</button>
            <button type="button" class="btn btn--danger" @click="eliminar">Eliminar</button>
          </footer>
        </div>
      </div>
    </Transition>
  </AppLayout>
</template>

<style scoped>
.page-head { margin-bottom: 22px; }

.eyebrow {
  font-size: 12px;
  font-weight: 600;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: var(--accent, #4338ca);
  margin: 0 0 4px;
}

.page-head h1 {
  font-family: var(--font-display, sans-serif);
  font-size: 26px;
  margin: 0;
}

.create-row {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  margin-bottom: 24px;
}

.field { flex: 1; }

.field input {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid var(--line, #e3e3ea);
  border-radius: 8px;
  font-size: 14px;
  font-family: var(--font-body, sans-serif);
}

.field input:focus {
  outline: none;
  border-color: var(--accent, #4338ca);
  box-shadow: 0 0 0 3px var(--accent-soft, #eef0fd);
}

.has-error { border-color: var(--danger, #b3261e) !important; }

.error-text {
  margin: 6px 0 0;
  font-size: 12.5px;
  color: var(--danger, #b3261e);
}

.grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
  gap: 12px;
}

.cat-card {
  display: flex;
  align-items: center;
  gap: 12px;
  background: var(--surface, #fff);
  border: 1px solid var(--line, #e3e3ea);
  border-radius: 12px;
  padding: 14px;
}

.cat-card__icon {
  font-size: 22px;
}

.cat-card__body { flex: 1; }

.cat-card__body h3 {
  margin: 0;
  font-size: 14px;
  font-weight: 600;
}

.icon-btn {
  background: none;
  border: 1px solid var(--line, #e3e3ea);
  border-radius: 7px;
  width: 32px;
  height: 32px;
  cursor: pointer;
  font-size: 14px;
}

.icon-btn--danger:hover {
  background: var(--danger-bg, #fdecea);
  border-color: #f3c8c4;
}

.empty-state {
  color: var(--ink-soft, #585c72);
  font-size: 14px;
}

.btn {
  font-size: 14px;
  font-weight: 600;
  padding: 10px 16px;
  border-radius: 8px;
  cursor: pointer;
  border: 1px solid transparent;
  font-family: var(--font-body, sans-serif);
  white-space: nowrap;
}

.btn--primary {
  background: var(--accent, #4338ca);
  color: #fff;
}

.btn--primary:hover { background: var(--accent-strong, #2d2a8c); }
.btn--primary:disabled { opacity: 0.6; cursor: not-allowed; }

.btn--ghost {
  background: transparent;
  color: var(--ink-soft, #585c72);
  border-color: var(--line, #e3e3ea);
}

.btn--danger {
  background: var(--danger, #b3261e);
  color: #fff;
}

.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(22, 24, 38, 0.45);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 40;
  padding: 20px;
}

.confirm-card {
  background: var(--surface, #fff);
  border-radius: 14px;
  width: 100%;
  max-width: 380px;
  padding: 22px;
}

.confirm-card h3 { margin: 0 0 8px; font-family: var(--font-display, sans-serif); }
.confirm-card p { margin: 0 0 18px; font-size: 14px; color: var(--ink-soft, #585c72); }
.confirm-card footer { display: flex; justify-content: flex-end; gap: 10px; }

.modal-enter-active, .modal-leave-active { transition: opacity 0.15s ease; }
.modal-enter-from, .modal-leave-to { opacity: 0; }
</style>
