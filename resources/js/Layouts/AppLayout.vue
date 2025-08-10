<script setup>
import { Link } from '@inertiajs/vue3'
</script>
<template>
  <div class="min-h-screen bg-base-200">
    <div class="navbar bg-base-100 shadow">
      <div class="container mx-auto px-4">
        <div class="flex-1"><Link href="/dashboard" class="btn btn-ghost text-xl">Inventario</Link></div>
        <div class="flex gap-2">
          <Link class="btn btn-ghost" href="/products">Productos</Link>
          <Link class="btn btn-ghost" href="/categories">Categorías</Link>
          <Link class="btn btn-ghost" href="/suppliers">Proveedores</Link>
          <Link class="btn btn-ghost" href="/inventory">Inventario</Link>
        </div>
      </div>
    </div>
    <div class="container mx-auto p-6">
      <slot />
    </div>
  </div>
</template>
