<script setup lang="ts">
import HelloWorld from './components/HelloWorld.vue'
import TheWelcome from './components/TheWelcome.vue'
</script>

<template>
  <div class="wrapper">
    <router-view />
  </div>
</template>

<script setup>
</script>

<style>
.wrapper {
  padding: 20px;
  max-width: 1100px;
  margin: auto;
}
</style>

