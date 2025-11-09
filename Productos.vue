<template>
  <div class="productos-container">
    <h1>Listado de productos</h1>
    <hr class="linea-roja" />

    <p v-if="loading"> Cargando productos...</p>
    <p v-if="error" class="error">{{ error }}</p>

    <div v-if="!loading && !error && productos.length" class="productos-list">
      <div v-for="producto in productos" :key="producto.id_producto" class="producto-card">
        <img v-if="producto.imagen" :src="producto.imagen" alt="Imagen producto" class="product-image"/>
        <div class="producto-info">
          <p><strong>Código:</strong> {{ producto.codigo }}</p>
          <p><strong>Producto:</strong> {{ producto.articulo }}</p>
          <p><strong>Precio:</strong> ${{ producto.precio }}</p>
        </div>
      </div>
    </div>

    <p v-if="!loading && !error && productos.length === 0">No hay productos disponibles.</p>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'


const productos = ref([])
const loading = ref(true)
const error = ref(null)

async function cargarProductos() {
  loading.value = true
  error.value = null
  try {
    const { data } = await axios.get('http://localhost/EMPRENDIMIENTO/listado.php')
    productos.value = data.success ? data.productos || [] : []
    if (!data.success) error.value = data.error
  } catch (err) {
    console.error(err)
    error.value = 'Error al conectar con el servidor.'
  } finally {
    loading.value = false
  }
}



onMounted(cargarProductos)
</script>

