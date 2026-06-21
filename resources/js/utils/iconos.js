/**
 * Devuelve un emoji representativo según el nombre de la categoría.
 * Si no coincide con ningún patrón conocido, devuelve un ícono genérico.
 */
const MAPA_ICONOS = [
  { patron: /electr[oó]nic/i, icono: '💻' },
  { patron: /aliment|comida|bebida/i, icono: '🍽️' },
  { patron: /ropa|calzado|indumentaria|moda/i, icono: '👕' },
  { patron: /hogar|mueble|decoraci[oó]n/i, icono: '🛋️' },
  { patron: /papeler[ií]a|oficina|libro/i, icono: '🖊️' },
  { patron: /juguete|infantil/i, icono: '🧸' },
  { patron: /herramient|ferreter/i, icono: '🛠️' },
  { patron: /deporte/i, icono: '⚽' },
  { patron: /salud|farmac|belleza/i, icono: '💊' },
  { patron: /mascota|veterinari/i, icono: '🐾' },
]

export function iconoCategoria(nombreCategoria) {
  if (!nombreCategoria) return '🏷️'
  const match = MAPA_ICONOS.find((m) => m.patron.test(nombreCategoria))
  return match ? match.icono : '🏷️'
}
