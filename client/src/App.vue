<script setup>
import { computed, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useStore } from 'vuex'
import FrontLayouts from "@/layouts/FrontLayouts.vue";

const store = useStore()
const route = useRoute()
const router = useRouter()

const user = computed(() => store.getters['auth/getUser'])
const pages = computed(() => store.getters['page/getPages'])
const allLocales = computed(() => store.getters['locale/getLocales']);
const isFetchCurrentLocales = computed(() => store.getters['locale/getIsFetchCurrentLocales']);
//if (!user.value) {
  //store.dispatch('auth/checkUser')
//}

if (!isFetchCurrentLocales.value) {
  store.dispatch('locale/fetchCurrentLocales')
}

if(!allLocales.value.lengths) {

  console.log(111);
  store.dispatch('locale/fetchAllLocales')
}

if(!pages.value) {
  store.dispatch('page/fetchPages')
}

const currentLayout = computed(() => route.meta.layout ?? FrontLayouts)

watch(user, (val) => {
  if (!val && route.meta.requiresAuth) {
    router.replace({ name: 'home', query: { redirect: route.path } })
  }
})
</script>

<template>
  <component :is="currentLayout">
    <RouterView />
  </component>
</template>

<style scoped>

</style>
