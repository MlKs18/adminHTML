<script setup>

import { ref, onMounted, computed, watch } from 'vue';
import { useRouter } from 'vue-router';
import { PRIVATE_ROUTS_VALUE } from '@/enums';
import { useStore } from 'vuex';
import LoadingVue from "@/components/LoadingVue.vue";
import BeautiBtnLink from "@/components/icons/BeautiBtnLink.vue";
const store = useStore();
const router = useRouter();

const goToEdit = (id) => {
  router.push({ name: 'editAdminCategory', params: { id } });
};



onMounted(() => {
  store.dispatch('category/fetchCategories')
});
const categories = computed(() => store.getters['category/getCategories']);
const isLoading = computed(() => store.getters['isLoading']);
console.log(categories.value)
const deleteCategory = (id) => {
    store.dispatch('category/deleteItem', id);
}
//const create = ()

</script>

<template>

<main class="main-content">
    <h1>categories</h1>
<!--  <router-link :to="{name: 'createAdminCategory'}" class="create-btn"> Create</router-link>-->
  <BeautiBtnLink :title="'Create'" :route="{name: 'createAdminCategory'}" />
    <table class="main-table">
        <thead>
            <tr>
                <th>id</th>
                <th>title</th>
                <th>Axtions</th>
            </tr>
        </thead>
        <tbody>
            <template v-if="isLoading">
              <tr>
                <td><LoadingVue/></td>
                <td><LoadingVue/></td>
                <td><LoadingVue/></td>

              </tr>

            </template>
            <template v-else>
              <tr v-for="category in categories" :key="category.id">
                  <td>{{ category.id }}</td>
                  <td>{{ category.title }}</td>
                  <td>
                      <div class="btn-wrapper">
                          <button
                          @click="goToEdit(category.id)"
                          class="edit-btn">edit</button>
                          <button class="delete-btn" @click="deleteCategory(category.id)">delete</button>
                      </div>

                  </td>
              </tr>
            </template>
         </tbody>
    </table>

</main>
</template>

<style scoped lang="scss">
.main-content {
    padding: 20px 30px;

    h1 {
        margin-bottom: 30px;
    }

  .main-table {
    margin-top: 25px;
  }

    .btn-wrapper {
        width: 180px;
        display: flex;
        justify-content: space-between;
        align-items: center;


        button {
            padding: 5px 20px;
            color: white;
            border-color: white;
            border-radius: 5px;
            margin-right: 10px;
            cursor: pointer;

            &.edit-btn {
                background-color: orange;
            }

            &.delete-btn {
                background-color: red;
                margin-right: unset;
            }

            &:hover {
                opacity: 0.5;
            }
        }
    }
}



</style>
