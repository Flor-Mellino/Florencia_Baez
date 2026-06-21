<script setup>
import { Link } from '@inertiajs/vue3'
</script>

<template>
  <div class="app-shell">
    <header class="topbar">
      <div class="topbar__brand">
        <span class="topbar__mark">CP</span>
        <div>
          <h1 class="topbar__title">Control de Productos</h1>
          <p class="topbar__subtitle">UNVES · Facultad Politécnica</p>
        </div>
      </div>
      <nav class="topbar__nav">
        <Link :href="route('productos.index')" class="topbar__link">Productos</Link>
        <Link :href="route('categorias.index')" class="topbar__link">Categorías</Link>
      </nav>
    </header>

    <main class="app-content">
      <slot />
    </main>
  </div>
</template>

<style>
:root {
  --ink: #161826;
  --ink-soft: #585c72;
  --paper: #f5f5f8;
  --surface: #ffffff;
  --line: #e3e3ea;
  --accent: #4338ca;
  --accent-soft: #eef0fd;
  --accent-strong: #2d2a8c;
  --success: #1a7f4e;
  --success-bg: #e7f7ef;
  --danger: #b3261e;
  --danger-bg: #fdecea;
  --radius: 10px;
  --font-display: 'Sora', 'Segoe UI', sans-serif;
  --font-body: 'Inter', 'Segoe UI', sans-serif;
  --font-mono: 'JetBrains Mono', 'Courier New', monospace;
}

* { box-sizing: border-box; }

body {
  margin: 0;
  background: var(--paper);
  color: var(--ink);
  font-family: var(--font-body);
}

.app-shell {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.topbar {
  background: var(--surface);
  border-bottom: 1px solid var(--line);
  padding: 14px 28px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  position: sticky;
  top: 0;
  z-index: 10;
}

.topbar__brand {
  display: flex;
  align-items: center;
  gap: 12px;
}

.topbar__mark {
  width: 38px;
  height: 38px;
  border-radius: 9px;
  background: var(--accent);
  color: #fff;
  font-family: var(--font-display);
  font-weight: 700;
  font-size: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  letter-spacing: 0.02em;
}

.topbar__title {
  font-family: var(--font-display);
  font-size: 16px;
  font-weight: 600;
  margin: 0;
  line-height: 1.2;
}

.topbar__subtitle {
  font-size: 12px;
  color: var(--ink-soft);
  margin: 0;
}

.topbar__nav {
  display: flex;
  gap: 6px;
}

.topbar__link {
  font-size: 14px;
  font-weight: 500;
  color: var(--ink-soft);
  text-decoration: none;
  padding: 8px 14px;
  border-radius: 7px;
  transition: background 0.15s, color 0.15s;
}

.topbar__link:hover {
  background: var(--accent-soft);
  color: var(--accent-strong);
}

.app-content {
  flex: 1;
  padding: 32px 28px 56px;
  max-width: 1080px;
  width: 100%;
  margin: 0 auto;
}
</style>
