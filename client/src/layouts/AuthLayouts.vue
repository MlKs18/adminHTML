<script setup>
import { RouterLink } from 'vue-router';
import { PUBLIC_ROUTS_VALUE } from '@/enums';
</script>

<template>


  <div class="layout">

    <div class="auth-header">
      <RouterLink class="logo" :to="PUBLIC_ROUTS_VALUE.home">Shop<span>.</span>Ru</RouterLink>
    </div>
  <slot/>

</div>

</template>

<style scoped>

.layout {
    outline: 2px solid red;
    display: flex;
    justify-content: center;
    flex-direction: column;
}

.logo {
  font-size: 22px;
  font-weight: 700;
  letter-spacing: -0.02em;
}

.logo span {
  color:  #2563eb;
}

</style>
