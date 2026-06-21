<script setup>
import { computed, watch } from 'vue'
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
  visible: { type: Boolean, default: false },
  categorias: { type: Array, required: true },
  producto: { type: Object, default: null }, // null = modo "crear"
})

const emit = defineEmits(['close'])

const esEdicion = computed(() => props.producto !== null)

const form = useForm({
  nombre_producto: '',
  precio: '',
  id_categoria: '',
})

// Cada vez que se abre el modal, precargamos los datos si es edición,
// o limpiamos el formulario si es creación.
watch(() => props.visible, (abierto) => {
  if (!abierto) return
  form.clearErrors()
  if (props.producto) {
    form.nombre_producto = props.producto.nombre_producto
    form.precio = props.producto.precio
    form.id_categoria = props.producto.id_categoria
  } else {
    form.reset()
  }
})

function cerrar() {
  form.clearErrors()
  emit('close')
}

function guardar() {
  if (esEdicion.value) {
    form.put(route('productos.update', props.producto.id), {
      onSuccess: () => cerrar(),
    })
  } else {
    form.post(route('productos.store'), {
      onSuccess: () => cerrar(),
    })
  }
}
</script>

<template>
  <Transition name="modal">
    <div v-if="visible" class="modal-overlay" @click.self="cerrar">
      <div class="modal-card" role="dialog" aria-modal="true">
        <header class="modal-card__head">
          <h2>{{ esEdicion ? 'Editar producto' : 'Nuevo producto' }}</h2>
          <button type="button" class="modal-card__close" @click="cerrar" aria-label="Cerrar">×</button>
        </header>

        <form class="modal-form" @submit.prevent="guardar">
          <div class="field">
            <label for="nombre_producto">Nombre del producto <span class="req">*</span></label>
            <input
              id="nombre_producto"
              v-model="form.nombre_producto"
              type="text"
              placeholder="Ej: Mouse inalámbrico"
              :class="{ 'has-error': form.errors.nombre_producto }"
            />
            <p v-if="form.errors.nombre_producto" class="error-text">{{ form.errors.nombre_producto }}</p>
          </div>

          <div class="field">
            <label for="precio">Precio (Gs.) <span class="req">*</span></label>
            <input
              id="precio"
              v-model="form.precio"
              type="number"
              min="0"
              step="0.01"
              placeholder="Ej: 150000"
              :class="{ 'has-error': form.errors.precio }"
            />
            <p v-if="form.errors.precio" class="error-text">{{ form.errors.precio }}</p>
          </div>

          <div class="field">
            <label for="id_categoria">Categoría <span class="req">*</span></label>
            <select
              id="id_categoria"
              v-model="form.id_categoria"
              :class="{ 'has-error': form.errors.id_categoria }"
            >
              <option value="" disabled>Seleccione una categoría</option>
              <option v-for="cat in categorias" :key="cat.id" :value="cat.id">
                {{ cat.nombre_categoria }}
              </option>
            </select>
            <p v-if="form.errors.id_categoria" class="error-text">{{ form.errors.id_categoria }}</p>
          </div>

          <footer class="modal-form__actions">
            <button type="button" class="btn btn--ghost" @click="cerrar">Cancelar</button>
            <button type="submit" class="btn btn--primary" :disabled="form.processing">
              {{ form.processing ? 'Guardando…' : (esEdicion ? 'Guardar cambios' : 'Registrar producto') }}
            </button>
          </footer>
        </form>
      </div>
    </div>
  </Transition>
</template>

<style scoped>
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

.modal-card {
  background: var(--surface, #fff);
  border-radius: 14px;
  width: 100%;
  max-width: 420px;
  box-shadow: 0 24px 48px -12px rgba(22, 24, 38, 0.35);
}

.modal-card__head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 20px 22px 0;
}

.modal-card__head h2 {
  font-family: var(--font-display, sans-serif);
  font-size: 17px;
  margin: 0;
}

.modal-card__close {
  background: none;
  border: none;
  font-size: 22px;
  line-height: 1;
  cursor: pointer;
  color: var(--ink-soft, #585c72);
}

.modal-form {
  padding: 18px 22px 22px;
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.field {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.field label {
  font-size: 13px;
  font-weight: 600;
  color: var(--ink, #161826);
}

.req {
  color: var(--danger, #b3261e);
}

.field input,
.field select {
  font-family: var(--font-body, sans-serif);
  font-size: 14px;
  padding: 9px 12px;
  border: 1px solid var(--line, #e3e3ea);
  border-radius: 8px;
  background: #fff;
  color: var(--ink, #161826);
}

.field select:invalid {
  color: var(--ink-soft, #585c72);
}

.field input:focus,
.field select:focus {
  outline: none;
  border-color: var(--accent, #4338ca);
  box-shadow: 0 0 0 3px var(--accent-soft, #eef0fd);
}

.has-error {
  border-color: var(--danger, #b3261e) !important;
}

.error-text {
  margin: 0;
  font-size: 12.5px;
  color: var(--danger, #b3261e);
}

.modal-form__actions {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  margin-top: 4px;
}

.btn {
  font-size: 14px;
  font-weight: 600;
  padding: 9px 16px;
  border-radius: 8px;
  cursor: pointer;
  border: 1px solid transparent;
  font-family: var(--font-body, sans-serif);
}

.btn--primary {
  background: var(--accent, #4338ca);
  color: #fff;
}

.btn--primary:hover {
  background: var(--accent-strong, #2d2a8c);
}

.btn--primary:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.btn--ghost {
  background: transparent;
  color: var(--ink-soft, #585c72);
  border-color: var(--line, #e3e3ea);
}

.btn--ghost:hover {
  background: var(--paper, #f5f5f8);
}

.modal-enter-active, .modal-leave-active {
  transition: opacity 0.15s ease;
}
.modal-enter-from, .modal-leave-to {
  opacity: 0;
}
</style>
