<script setup>
import '@/assets/admin.css';
import { RouterLink, RouterView } from 'vue-router'
import AdminSitebare from '@/components/AdminSitebare.vue';
import AdminTopbar from '@/components/AdminTopbar.vue';


</script>

<template>


  <div class="layout">

 
    <AdminSitebare/>
    <div class="main-wrapper">
      <AdminTopbar/>
      <slot/>
    </div>
 

</div>
</template>

<style scoped>

.layout {
  display: flex;
  outline: 2px solid red;

}

.main-wrapper {
  display: flex;
  flex-direction: column;
  width: 80%;

}


</style>
