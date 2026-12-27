
<script setup>
import { computed, ref } from 'vue'
import { useStore } from 'vuex'
import IconEngFlag from './icons/IconEngFlag.vue';
import IconRuFlag from './icons/IconRuFlag.vue';


const store = useStore()
const currentLocale = computed(() => store.getters['locale/getCurrentLocale']);

const allLocales = computed(() => store.getters['locale/getLocales']);
console.log(allLocales.value);
    const getFlagForLocale = (locale) => {
        if (locale == 'ru') {
            return IconRuFlag;
        }
        return IconEngFlag;
    }
    let setLocale = (locale) => {
        console.log(locale.value)
        store.dispatch('locale/setCurrentLocale', {locale: locale});
    }

</script>

<template>
    <div class="main-wrapper-lang">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon" style="width: 1em;height: 1em;vertical-align: middle;fill: #000000;overflow: hidden;" version="1.1" viewBox="0 0 1024 1024"><path d="M900.309333 337.024a36.266667 36.266667 0 0 0-51.285333 0L512 674.048 174.976 337.024a36.266667 36.266667 0 0 0-51.285333 51.285333l362.666666 362.666667a36.266667 36.266667 0 0 0 51.285334 0l362.666666-362.666667a36.266667 36.266667 0 0 0 0-51.285333z" fill="#000000" /></svg>
        <ul class="loc-list active">
          <template v-for="(v, i) in allLocales" :key="i">
            <li class="loc-item" :class="currentLocale==i?'active':''">
              <component :is="getFlagForLocale(i)" />
            </li>
          </template>
        </ul>
      <ul class="loc-list-open">
        <template v-for="(v, i) in allLocales" :key="i">
          <li class="loc-item" @click.prevent="setLocale(i)">
            <component :is="getFlagForLocale(i)" />
          </li>
        </template>
      </ul>
    </div>
</template>
<style scoped lang="scss">
.main-wrapper-lang {
  position: relative;
  border-radius: 10px;
  border: 2px solid #cccccc;
  display: flex;
  align-items: center;
  padding: 5px 5px;
  cursor: pointer;
  .icon {
    margin-right: 10px;
  }
  .loc-list {
    list-style: none;
    height: 20px;


    .loc-item {
      display: none;
      height: 20px;
      &.active {
        display: block;
      }
    }
  }
  .loc-list-open {
    list-style: none;
    position: absolute;
    left: 20px;
    top: 0;
    display: none;
    background-color: #cceeff;

    .loc-item {
      height: 30px;
      svg {
        width: 35px;
        height: 30px;
      }
      &:hover {
        outline: 2px solid #64748b;
        border-radius: 5px;
      }
    }

    &.active {
      display: block;
    }
  }
  &:hover {
    .loc-list-open {
      display: block;
    }
  }
}
</style>
