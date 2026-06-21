<script setup>
import { ref, watch } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import LoadingBar from '@/Components/LoadingBar.vue'
import FlashMessage from '@/Components/FlashMessage.vue'
import ProductoFormModal from '@/Components/ProductoFormModal.vue'
import { iconoCategoria } from '@/utils/iconos'

const props = defineProps({
  productos: { type: Array, required: true },
  categorias: { type: Array, required: true },
  filtros: { type: Object, default: () => ({}) },
})

const page = usePage()

// ---- Estado de carga (barra de progreso) ----
const cargando = ref(false)

// ---- Filtro combinado (nombre + categoría) + fechas ----
const buscar = ref(props.filtros.buscar || '')
const fechaDesde = ref(props.filtros.fecha_desde || '')
const fechaHasta = ref(props.filtros.fecha_hasta || '')

let debounceId = null

function aplicarFiltros() {
  cargando.value = true
  router.get(route('productos.index'), {
    buscar: buscar.value || undefined,
    fecha_desde: fechaDesde.value || undefined,
    fecha_hasta: fechaHasta.value || undefined,
  }, {
    preserveState: true,
    preserveScroll: true,
    replace: true,
    onFinish: () => { cargando.value = false },
  })
}

// Búsqueda con debounce para no disparar una request por cada letra.
watch(buscar, () => {
  clearTimeout(debounceId)
  debounceId = setTimeout(aplicarFiltros, 350)
})

watch([fechaDesde, fechaHasta], () => {
  aplicarFiltros()
})

function limpiarFiltros() {
  buscar.value = ''
  fechaDesde.value = ''
  fechaHasta.value = ''
  aplicarFiltros()
}

// ---- Modal de creación / edición ----
const modalVisible = ref(false)
const productoEnEdicion = ref(null)

function abrirCrear() {
  productoEnEdicion.value = null
  modalVisible.value = true
}

function abrirEditar(producto) {
  productoEnEdicion.value = producto
  modalVisible.value = true
}

function cerrarModal() {
  modalVisible.value = false
}

// ---- Eliminar producto ----
const productoAEliminar = ref(null)

function confirmarEliminar(producto) {
  productoAEliminar.value = producto
}

function eliminarProducto() {
  if (!productoAEliminar.value) return
  cargando.value = true
  router.delete(route('productos.destroy', productoAEliminar.value.id), {
    onFinish: () => { cargando.value = false },
  })
  productoAEliminar.value = null
}

function formatearGuaranies(valor) {
  return new Intl.NumberFormat('es-PY').format(valor)
}

function formatearFecha(fechaISO) {
  return new Date(fechaISO).toLocaleDateString('es-PY', { day: '2-digit', month: '2-digit', year: 'numeric' })
}
</script>

<template>
  <AppLayout>
    <LoadingBar :active="cargando" />

    <FlashMessage :success="page.props.flash?.success" :error="page.props.flash?.error" />

    <div class="page-head">
      <div>
        <p class="eyebrow">Inventario</p>
        <h1>Productos</h1>
      </div>
      <button type="button" class="btn btn--primary" @click="abrirCrear">+ Nuevo producto</button>
    </div>

    <div class="filters">
      <div class="filters__search">
        <span class="filters__search-icon">🔎</span>
        <input
          v-model="buscar"
          type="text"
          placeholder="Buscar por nombre de producto o categoría…"
        />
      </div>

      <div class="filters__dates">
        <label>
          Desde
          <input v-model="fechaDesde" type="date" />
        </label>
        <label>
          Hasta
          <input v-model="fechaHasta" type="date" />
        </label>
        <button type="button" class="btn btn--ghost" @click="limpiarFiltros">Limpiar</button>
      </div>
    </div>

    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>Producto</th>
            <th>Categoría</th>
            <th>Precio</th>
            <th>Fecha de carga</th>
            <th class="th-actions">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="productos.length === 0">
            <td colspan="5" class="empty-state">
              No hay productos que coincidan con la búsqueda.
            </td>
          </tr>
          <tr v-for="producto in productos" :key="producto.id">
            <td class="cell-strong">{{ producto.nombre_producto }}</td>
            <td>
              <span class="cat-pill">
                <span class="cat-pill__icon">{{ iconoCategoria(producto.categoria?.nombre_categoria) }}</span>
                {{ producto.categoria?.nombre_categoria ?? 'Sin categoría' }}
              </span>
            </td>
            <td class="cell-mono">Gs. {{ formatearGuaranies(producto.precio) }}</td>
            <td class="cell-muted">{{ formatearFecha(producto.created_at) }}</td>
            <td class="th-actions">
              <button type="button" class="icon-btn" title="Editar" @click="abrirEditar(producto)">✎</button>
              <button type="button" class="icon-btn icon-btn--danger" title="Eliminar" @click="confirmarEliminar(producto)">🗑</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <ProductoFormModal
      :visible="modalVisible"
      :categorias="categorias"
      :producto="productoEnEdicion"
      @close="cerrarModal"
    />

    <!-- Confirmación de eliminación -->
    <Transition name="modal">
      <div v-if="productoAEliminar" class="modal-overlay" @click.self="productoAEliminar = null">
        <div class="confirm-card">
          <h3>Eliminar producto</h3>
          <p>¿Confirmás que querés eliminar <strong>{{ productoAEliminar.nombre_producto }}</strong>? Esta acción no se puede deshacer.</p>
          <footer>
            <button type="button" class="btn btn--ghost" @click="productoAEliminar = null">Cancelar</button>
            <button type="button" class="btn btn--danger" @click="eliminarProducto">Eliminar</button>
          </footer>
        </div>
      </div>
    </Transition>
  </AppLayout>
</template>

<style scoped>
.page-head {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  margin-bottom: 22px;
}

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

.filters {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  background: var(--surface, #fff);
  border: 1px solid var(--line, #e3e3ea);
  border-radius: 12px;
  padding: 14px 16px;
  margin-bottom: 18px;
  flex-wrap: wrap;
}

.filters__search {
  flex: 1;
  min-width: 240px;
  position: relative;
  display: flex;
  align-items: center;
}

.filters__search-icon {
  position: absolute;
  left: 12px;
  font-size: 14px;
  opacity: 0.6;
}

.filters__search input {
  width: 100%;
  padding: 9px 12px 9px 34px;
  border: 1px solid var(--line, #e3e3ea);
  border-radius: 8px;
  font-size: 14px;
  font-family: var(--font-body, sans-serif);
}

.filters__search input:focus {
  outline: none;
  border-color: var(--accent, #4338ca);
  box-shadow: 0 0 0 3px var(--accent-soft, #eef0fd);
}

.filters__dates {
  display: flex;
  align-items: end;
  gap: 12px;
}

.filters__dates label {
  display: flex;
  flex-direction: column;
  gap: 4px;
  font-size: 12px;
  color: var(--ink-soft, #585c72);
  font-weight: 600;
}

.filters__dates input {
  padding: 7px 10px;
  border: 1px solid var(--line, #e3e3ea);
  border-radius: 8px;
  font-size: 13px;
  font-family: var(--font-body, sans-serif);
}

.table-wrap {
  background: var(--surface, #fff);
  border: 1px solid var(--line, #e3e3ea);
  border-radius: 12px;
  overflow: hidden;
}

.table {
  width: 100%;
  border-collapse: collapse;
}

.table thead th {
  text-align: left;
  font-size: 12px;
  text-transform: uppercase;
  letter-spacing: 0.04em;
  color: var(--ink-soft, #585c72);
  background: var(--paper, #f5f5f8);
  padding: 12px 16px;
  border-bottom: 1px solid var(--line, #e3e3ea);
}

.table tbody td {
  padding: 13px 16px;
  border-bottom: 1px solid var(--line, #e3e3ea);
  font-size: 14px;
}

.table tbody tr:last-child td {
  border-bottom: none;
}

.cell-strong {
  font-weight: 600;
}

.cell-mono {
  font-family: var(--font-mono, monospace);
  font-size: 13.5px;
}

.cell-muted {
  color: var(--ink-soft, #585c72);
  font-size: 13px;
}

.cat-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: var(--accent-soft, #eef0fd);
  color: var(--accent-strong, #2d2a8c);
  border-radius: 999px;
  padding: 4px 10px 4px 6px;
  font-size: 12.5px;
  font-weight: 600;
}

.cat-pill__icon {
  font-size: 13px;
}

.th-actions {
  text-align: right;
  white-space: nowrap;
}

.icon-btn {
  background: none;
  border: 1px solid var(--line, #e3e3ea);
  border-radius: 7px;
  width: 32px;
  height: 32px;
  cursor: pointer;
  font-size: 14px;
  margin-left: 6px;
}

.icon-btn:hover {
  background: var(--paper, #f5f5f8);
}

.icon-btn--danger:hover {
  background: var(--danger-bg, #fdecea);
  border-color: #f3c8c4;
}

.empty-state {
  text-align: center;
  padding: 40px 16px;
  color: var(--ink-soft, #585c72);
  font-size: 14px;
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

.btn--ghost {
  background: transparent;
  color: var(--ink-soft, #585c72);
  border-color: var(--line, #e3e3ea);
}

.btn--ghost:hover {
  background: var(--paper, #f5f5f8);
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
  box-shadow: 0 24px 48px -12px rgba(22, 24, 38, 0.35);
}

.confirm-card h3 {
  margin: 0 0 8px;
  font-family: var(--font-display, sans-serif);
}

.confirm-card p {
  margin: 0 0 18px;
  font-size: 14px;
  color: var(--ink-soft, #585c72);
}

.confirm-card footer {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
}

.modal-enter-active, .modal-leave-active {
  transition: opacity 0.15s ease;
}
.modal-enter-from, .modal-leave-to {
  opacity: 0;
}
</style>
