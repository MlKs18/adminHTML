<script setup>
import {RouterView, useRoute} from 'vue-router'
import {computed} from "vue";
import FrontLayouts from "@/layouts/FrontLayouts.vue";
import { useStore } from 'vuex';

const store = useStore();


const user = computed(() => store.getters['auth/getUser']);

if(!user.value) {
    store.dispatch('auth/checkUser');
}
const route = useRoute()
const currentLayout = computed(() => route.meta.layout ?? FrontLayouts);

</script>

<template>
  <component :is="currentLayout">
    <RouterView />
  </component>
</template>

<style scoped>

</style>
