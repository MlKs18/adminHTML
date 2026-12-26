<script setup>
import { useRouter } from 'vue-router';
import { useStore } from 'vuex';
import {computed, watch} from 'vue';
import { PUBLIC_ROUTS_VALUE } from '@/enums';
import AdminLanguageSelector from '../AdminLanguageSelector.vue';

const router = useRouter();
const store = useStore();


const user = computed(() => store.getters['auth/getUser']);

const goToCurt = (id) => {
  router.push({ name: 'curt' });
};

const logout = () => {
   store.dispatch('auth/logout');
}
</script>

<template>
<div class="header__actions">
          <AdminLanguageSelector/>
          <button class="icon-btn" aria-label="Поиск">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="11" cy="11" r="8"/>
              <line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
          </button>

          <button class="icon-btn" aria-label="Избранное">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z"/>
            </svg>
          </button>

          <div class="profile" v-if="user">
            <img :src="'/src/assets/img/no-user.png'" width="20" height="20" class="profile-ava" alt="ava">
            <span>Petrow Leonid</span>
            <button class="btn-logout" @click="logout">Logout</button>
          </div>

          <RouterLink class="linkLogin" v-else :to="PUBLIC_ROUTS_VALUE.auth">Войти</RouterLink>

          <button class="icon-btn" aria-label="Корзина" @click="goToCurt">

            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="9" cy="21" r="1"/>
              <circle cx="20" cy="21" r="1"/>
              <path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/>
            </svg>
            <span class="badge">3</span>
          </button>

          <button class="burger" aria-label="Меню">
            <span></span>
            <span></span>
            <span></span>
          </button>
        </div>

</template>

<style scoped>
.header__actions {
  display: flex;
  align-items: center;
  gap: 16px;
}

.icon-btn {
  position: relative;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  color: var(--color-text);
  transition: background 0.2s ease;
}

.icon-btn:hover {
  background: #f1f3f5;
}

.icon-btn svg {
  width: 20px;
  height: 20px;
}

.badge {
  position: absolute;
  top: 4px;
  right: 4px;
  min-width: 18px;
  height: 18px;
  padding: 0 5px;
  border-radius: 9px;
  background: var(--color-primary);
  color: #fff;
  font-size: 11px;
  font-weight: 600;
  line-height: 18px;
  text-align: center;
}

.burger {
  display: none;
  flex-direction: column;
  gap: 5px;
  width: 24px;
}

.burger span {
  height: 2px;
  background: var(--color-text);
  border-radius: 2px;
}

.profile {
    outline: 2px solid red;
    display: flex;
    position: relative;
  cursor: pointer;
}

.btn-logout {
  display: none;
  position: absolute;
  left: 0;
  top: 22px;
  border-radius: 10px;
  padding: 5px 10px;
  background-color: #1d4ed8;
  color: #cccccc;
  cursor: pointer;
}

.profile:hover .btn-logout {
  display: block;
}



.btn-logout:hover {
  background-color: #3b82f6;
}

.profile-ava {
 border-radius: 50%;
}


.linkLogin {
    background-color: black;
    color: white;
    padding: 10px;
    border-radius: 5px;
}

.linkLogin:hover {
    background-color: white;
    color: black;
}
</style>
