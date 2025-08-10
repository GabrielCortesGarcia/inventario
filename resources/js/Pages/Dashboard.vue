<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { onMounted, ref } from 'vue'
import { Chart, LineElement, PointElement, LineController, CategoryScale, LinearScale, Legend, Tooltip } from 'chart.js'
Chart.register(LineElement, PointElement, LineController, CategoryScale, LinearScale, Legend, Tooltip)

const props = defineProps({ cards: Object, topProducts: Array, chart: Object })
const canvas = ref(null)

onMounted(()=>{
  const ctx = canvas.value.getContext('2d')
  new Chart(ctx, {
    type: 'line',
    data: {
      labels: props.chart.labels,
      datasets: [
        { label: 'Entradas', data: props.chart.in },
        { label: 'Salidas', data: props.chart.out },
      ]
    },
    options: { responsive: true, maintainAspectRatio: false }
  })
})
</script>
<template>
  <AppLayout>
    <div class="grid md:grid-cols-4 gap-4">
      <div class="stat bg-base-100 shadow rounded-2xl">
        <div class="stat-title">Productos</div>
        <div class="stat-value">{{ props.cards.totalProducts }}</div>
      </div>
      <div class="stat bg-base-100 shadow rounded-2xl">
        <div class="stat-title">Bajo stock</div>
        <div class="stat-value">{{ props.cards.lowStock }}</div>
      </div>
      <div class="stat bg-base-100 shadow rounded-2xl">
        <div class="stat-title">Entradas (30d)</div>
        <div class="stat-value">{{ props.cards.in30 }}</div>
      </div>
      <div class="stat bg-base-100 shadow rounded-2xl">
        <div class="stat-title">Salidas (30d)</div>
        <div class="stat-value">{{ props.cards.out30 }}</div>
      </div>
    </div>

    <div class="grid md:grid-cols-3 gap-6 mt-6">
      <div class="md:col-span-2 h-80 card bg-base-100 shadow">
        <div class="card-body">
          <h2 class="card-title">Movimientos (14 días)</h2>
          <canvas ref="canvas" class="w-full h-full"></canvas>
        </div>
      </div>
      <div class="card bg-base-100 shadow">
        <div class="card-body">
          <h2 class="card-title">Top 5 más vendidos</h2>
          <ul class="space-y-2">
            <li v-for="t in topProducts" :key="t.name" class="flex justify-between">
              <span>{{ t.name }}</span>
              <span class="badge badge-primary">{{ t.sold }}</span>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
