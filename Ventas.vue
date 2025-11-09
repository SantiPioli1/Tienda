<template>
  <div>
    <h1>Nueva Venta</h1>

    <form @submit.prevent="finalizar">
      <label for="producto">Producto</label>
      <select v-model="producto.articulo" id="producto" required>
        <option value="">Elige un producto</option>
        <option 
          v-for="productoItem in productos" 
          :key="productoItem.id" 
          :value="productoItem.id">
          {{ productoItem.articulo }} - ${{ productoItem.precio }}
        </option>
      </select><br>

      <label for="cantidad">Cantidad</label>
      <input type="number" v-model.number="producto.cantidad" id="cantidad" min="1" required><br>

      <label for="medio_pago">Medio de pago</label>
      <input type="text" v-model="producto.medio_pago" id="medio_pago" required><br><br>

      <input type="submit" value="Finalizar venta">
    </form>

    <p v-if="mensaje">{{ mensaje }}</p>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

// Datos de la venta
const producto = ref({
  articulo: "",   // id del producto
  cantidad: 1,    // cantidad por defecto 1
  medio_pago: ""  // medio de pago
});

const mensaje = ref("");    // Mensaje de respuesta
const productos = ref([]);  // Lista de productos disponibles

// Función para cargar productos
async function cargarProductos() {
  try {
    const resp = await axios.get('http://localhost/EMPRENDIMIENTO/ventas.php');
    if (resp.data?.success) {
      productos.value = resp.data.productos;
    } else {
      mensaje.value = "Error al cargar productos: " + (resp.data?.error || "desconocido");
      setTimeout(() => mensaje.value = "", 3000);
    }
  } catch (error) {
    mensaje.value = "Error al cargar productos: " + error.message;
    setTimeout(() => mensaje.value = "", 3000);
  }
}

// Función para finalizar venta
async function finalizar() {
  if (!producto.value.articulo || !producto.value.cantidad || !producto.value.medio_pago) {
    mensaje.value = "Por favor completa todos los campos";
    setTimeout(() => mensaje.value = "", 3000);
    return;
  }

  try {
    const resp = await axios.post('http://localhost/EMPRENDIMIENTO/ventas.php', {
      articulo: producto.value.articulo,
      cantidad: producto.value.cantidad,
      medio_pago: producto.value.medio_pago
    });

    if (resp.data?.success) {
      mensaje.value = "Venta registrada correctamente. Total: $" + resp.data.data.total;
      // Limpiar formulario
      producto.value = { articulo: "", cantidad: 1, medio_pago: "" };
      setTimeout(() => mensaje.value = "", 3000);
    } else {
      mensaje.value = "Error al guardar: " + (resp.data?.error || "desconocido");
      setTimeout(() => mensaje.value = "", 3000);
    }
  } catch (error) {
    mensaje.value = "Error al enviar los datos al servidor: " + error.message;
    setTimeout(() => mensaje.value = "", 3000);
  }
}

// Cargar productos al montar el componente
onMounted(() => {
  cargarProductos();
});
</script>
