<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { useForm } from '@inertiajs/vue3'

const props = defineProps({ movements: Object })
const form = useForm({ product_id: '', type: 'in', quantity: 1, notes: '' })

function submit(){ form.post(route('inventory.store')) }
</script>
<template>
  <AppLayout>
    <div class="grid md:grid-cols-3 gap-6">
      <div class="card bg-base-100 shadow md:col-span-1">
        <div class="card-body">
          <h2 class="card-title">Nuevo movimiento</h2>
          <input v-model="form.product_id" class="input input-bordered" placeholder="ID de producto"/>
          <select v-model="form.type" class="select select-bordered">
            <option value="in">Entrada</option>
            <option value="out">Salida</option>
          </select>
          <input v-model.number="form.quantity" type="number" min="1" class="input input-bordered" placeholder="Cantidad"/>
          <textarea v-model="form.notes" class="textarea textarea-bordered" placeholder="Notas (opcional)"></textarea>
          <button class="btn btn-primary" @click="submit">Registrar</button>
        </div>
      </div>

      <div class="md:col-span-2 overflow-x-auto bg-base-100 rounded-2xl shadow">
        <table class="table">
          <thead><tr><th>Fecha</th><th>Tipo</th><th>Producto</th><th>Cantidad</th><th>Usuario</th><th>Notas</th></tr></thead>
          <tbody>
            <tr v-for="m in movements.data" :key="m.id">
              <td>{{ m.created_at }}</td>
              <td><span :class="m.type==='in'?'badge badge-success':'badge badge-error'">{{ m.type }}</span></td>
              <td>{{ m.product?.name }}</td>
              <td>{{ m.quantity }}</td>
              <td>{{ m.user?.name }}</td>
              <td>{{ m.notes }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AppLayout>
</template>
