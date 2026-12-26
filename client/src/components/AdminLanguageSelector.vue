
<script setup>
import { computed, ref } from 'vue'
import { useStore } from 'vuex'
import IconEngFlag from './icons/IconEngFlag.vue';
import IconRuFlag from './icons/IconRuFlag.vue';


const store = useStore()
const currentLocale = computed(() => store.getters['locale/getCurrentLocale']);
const locale = ref(currentLocale.value);
const allLocales = computed(() => store.getters['locale/getLocales']);
console.log(allLocales.value);
    const getFlagForLocale = (locale) => {
        if (locale == 'ru') {
            return IconRuFlag;
        }
        return IconEngFlag;
    }
    let setLocale = () => {
        console.log(locale.value)
        store.dispatch('locale/setCurrentLocale', {locale: locale.value});
    }

</script>

<template>
    <div class="ml-4">
        <select v-model="locale" @change="setLocale">
            <template v-for="(v, i) in allLocales" :key="i">
            <option :value="i" >{{ i }}</option>

            </template>
        </select>
    </div>
</template>
