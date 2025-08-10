<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { useForm, Link } from '@inertiajs/vue3'

const props = defineProps({ product: Object, categories: Array, suppliers: Array })
const form = useForm({
  name: props.product?.name || '',
  sku: props.product?.sku || '',
  category_id: props.product?.category_id || '',
  supplier_id: props.product?.supplier_id || '',
  price: props.product?.price || 0,
  stock: props.product?.stock || 0,
  min_stock: props.product?.min_stock || 0,
})

function submit(){
  if (props.product) form.put(route('products.update', props.product.id))
  else form.post(route('products.store'))
}
</script>
<template>
  <AppLayout>
    <div class="card bg-base-100 shadow max-w-2xl">
      <div class="card-body">
        <h2 class="card-title">{{ props.product ? 'Editar' : 'Nuevo' }} producto</h2>
        <div class="grid md:grid-cols-2 gap-4">
          <input v-model="form.name" class="input input-bordered" placeholder="Nombre"/>
          <input v-model="form.sku" class="input input-bordered" placeholder="SKU"/>
          <select v-model="form.category_id" class="select select-bordered">
            <option disabled value="">Categoría</option>
            <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
          </select>
          <select v-model="form.supplier_id" class="select select-bordered">
            <option value="">(Opcional) Proveedor</option>
            <option v-for="s in suppliers" :key="s.id" :value="s.id">{{ s.name }}</option>
          </select>
          <input v-model.number="form.price" type="number" step="0.01" class="input input-bordered" placeholder="Precio"/>
          <input v-model.number="form.stock" type="number" class="input input-bordered" placeholder="Stock"/>
          <input v-model.number="form.min_stock" type="number" class="input input-bordered" placeholder="Mín. stock"/>
        </div>
        <div class="card-actions justify-end mt-4">
          <Link href="/products" class="btn">Cancelar</Link>
          <button @click="submit" class="btn btn-primary" :disabled="form.processing">Guardar</button>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
