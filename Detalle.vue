<template>
  <div class="title-container">
    <h1>Detalle de ventas</h1>
  </div>

  <table v-if="!loading">
    <thead>
      <tr>
        <th>Codigo</th>
        <th>Fecha de venta</th>
        <th>Producto</th>
        <th>Precio</th>
        <th>Cantidad</th>
        <th>Medio de pago</th>
        <th>Total de venta</th>
      </tr>
    </thead>
    <tbody>
      <tr v-for="i in pedidos" :key="i.id_venta">
        <td>{{ i.id_venta }}</td>
        <td>{{ i.fecha_venta }}</td>
        <td>{{ i.articulo }}</td>
        <td>${{ i.precio_unitario }}</td>
        <td>{{ i.cantidad }}</td>
        <td>{{ i.medio_pago }}</td>
        <td>${{ i.total_venta }}</td>
      </tr>
    </tbody>
  </table>

  <p v-if="loading">Cargando detalles...</p>
  <p v-if="error">{{ error }}</p>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const pedidos = ref([]);
const loading = ref(true);
const error = ref(null);

onMounted(async () => {
  try {
    const respuesta = await axios.get('http://localhost/EMPRENDIMIENTO/detalle.php');

    if (respuesta.data.success) {
      pedidos.value = respuesta.data.pedidos;
    } else {
      error.value = "Error al cargar los detalles: " + (respuesta.data.error || "desconocido");
    }
  } catch (err) {
    error.value = "Error al conectar con el servidor.";
    console.error("Error al obtener listado:", err);
  } finally {
    loading.value = false;
  }
});
</script>


