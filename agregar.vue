<template>
  <div class="product-manager-container">

    <section id="contact" class="form-section">

      <h1>Agregar producto</h1>

      <form class="product-form" @submit.prevent="agregar">

        <label>Codigo producto</label>
        <input type="text" v-model="producto.codigo" /><br />

        <label>Producto</label>
        <input type="text" v-model="producto.articulo" /><br />

        <label>Precio</label>
        <input type="number" v-model="producto.precio" /><br />

        <label>Cantidad</label>
        <input type="number" v-model="producto.cantidad" /><br />
        <input type="submit" value="Cargar" />
      </form>

      <p v-if="mensaje">{{ mensaje }}</p>
    </section>
  </div>
</template>

<script setup>
import { ref } from "vue";
import axios from "axios";

// Producto inicial
const producto = ref({
  codigo: "",
  articulo: "",
  precio: "",
  cantidad: "",
  imagen: ""
});

const mensaje = ref("");
const productos = ref([]);


// Enviar producto
async function agregar() {
  // Validar campos obligatorios
  if (
    !producto.value.codigo ||
    !producto.value.articulo ||
    !producto.value.precio ||
    !producto.value.cantidad
  ) {
    mensaje.value = "Por favor, completa los campos obligatorios.";
    setTimeout(() => (mensaje.value = ""), 3000);
    return;
  }

  try {
    // Enviar datos al backend
    const respuesta = await axios.post(
      "http://localhost/EMPRENDIMIENTO/agregar.php",
      {
        codigo: producto.value.codigo,
        articulo: producto.value.articulo,
        precio: producto.value.precio,
        cantidad: producto.value.cantidad
      },
      {
        headers: { "Content-Type": "application/json" }
      }
    );

    // Procesar respuesta del backend
    if (respuesta.data && respuesta.data.success) {
      productos.value.push({ ...producto.value });

      mensaje.value = "Datos agregados correctamente";

      // Limpiar campos
      producto.value = {
        codigo: "",
        articulo: "",
        precio: "",
        cantidad: ""
      };

      setTimeout(() => (mensaje.value = ""), 3000);
    } else {
      // Ajuste clave: nunca mostrar undefined
      mensaje.value = "Error al guardar: " + (respuesta?.data?.error || "desconocido");
      setTimeout(() => (mensaje.value = ""), 3000);
    }
  } catch (error) {
    console.error("Error en la solicitud:", error);
    mensaje.value =
      "⚠️ Error al enviar los datos al servidor. Asegúrate de que el backend esté funcionando.";
    setTimeout(() => (mensaje.value = ""), 3000);
  }
}

</script>


