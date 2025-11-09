<script setup>
import { RouterLink, RouterView } from 'vue-router';
</script>

<template>
  <nav class="navbar">
    <div class="nav-links">
      <RouterLink to="/" class="nav-link">Inicio</RouterLink>
      <RouterLink to="/agregar" class="nav-link">Agregar Producto</RouterLink>
      <RouterLink to="/listado" class="nav-link">Listado Productos</RouterLink>
      <RouterLink to="/detalle" class="nav-link">Detalle de venta</RouterLink>
      <RouterLink to="/venta" class="nav-link">Venta</RouterLink>
    </div>
  </nav>

  <RouterView/>
</template>

