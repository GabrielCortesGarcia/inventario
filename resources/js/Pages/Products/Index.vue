<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Link, useForm, router } from '@inertiajs/vue3'

const props = defineProps({ products: Object, categories: Array, suppliers: Array, filters: Object })
const form = useForm({ q: props.filters.q || '', category_id: props.filters.category_id || '', stock: props.filters.stock || '' })

function search(){ router.get(route('products.index'), form.data(), { preserveState: true, preserveScroll: true }) }
</script>
<template>
  <AppLayout>
    <div class="flex flex-wrap gap-2 items-end mb-4">
      <input v-model="form.q" @keyup.enter="search" class="input input-bordered" placeholder="Buscar nombre o SKU"/>
      <select v-model="form.category_id" class="select select-bordered">
        <option value="">Todas las categorías</option>
        <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
      </select>
      <select v-model="form.stock" class="select select-bordered">
        <option value="">Stock: cualquiera</option>
        <option value="low">Bajo stock</option>
        <option value="zero">Sin stock</option>
      </select>
      <button class="btn btn-primary" @click="search">Filtrar</button>
      <Link class="btn btn-accent ml-auto" :href="route('products.create')">Nuevo</Link>
      <a class="btn" :href="route('reports.products.xlsx')">Excel</a>
      <a class="btn" :href="route('reports.products.pdf')">PDF</a>
    </div>

    <div class="overflow-x-auto bg-base-100 rounded-2xl shadow">
      <table class="table">
        <thead>
          <tr>
            <th>Nombre</th><th>SKU</th><th>Categoría</th><th>Proveedor</th><th>Precio</th><th>Stock</th><th></th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="p in products.data" :key="p.id">
            <td>{{ p.name }}</td>
            <td>{{ p.sku }}</td>
            <td>{{ p.category?.name }}</td>
            <td>{{ p.supplier?.name }}</td>
            <td>{{ p.price }}</td>
            <td :class="{'text-error': p.stock < p.min_stock}">{{ p.stock }}</td>
            <td class="text-right">
              <Link class="btn btn-sm" :href="route('products.edit', p.id)">Editar</Link>
              <Link as="button" method="delete" :href="route('products.destroy', p.id)" class="btn btn-sm btn-error ml-2">Borrar</Link>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="join mt-4">
      <Link v-for="link in products.links" :key="link.url" :href="link.url || ''" preserve-state preserve-scroll
            class="join-item btn" :class="{ 'btn-active': link.active, 'btn-disabled': !link.url }" v-html="link.label" />
    </div>
  </AppLayout>
</template>
