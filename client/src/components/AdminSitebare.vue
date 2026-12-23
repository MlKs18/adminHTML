<script setup>
import { RouterLink, RouterView } from 'vue-router'
import  {PRIVATE_ROUTS_VALUE, PUBLIC_ROUTS_VALUE} from '@/enums'
import { useStore } from 'vuex';
import { computed } from 'vue';

const store = useStore();
const user = computed(() => store.getters['auth/getUser']);
const menu = [
{
  id: 1,
  title: "Дашборд",
  path: PRIVATE_ROUTS_VALUE.users,
},
  {
  id: 2,
  title: "Пользователи",
  path: PRIVATE_ROUTS_VALUE.users,
},
{
  id: 3,
  title: "Категории",
  path: PRIVATE_ROUTS_VALUE.categories,
},
{
  id: 4,
  title: "Rbac",
  path: PRIVATE_ROUTS_VALUE.categories,
},
{
  id: 5,
  title: "Pages",
  path: PRIVATE_ROUTS_VALUE.adminPage,
},
]

</script>

<template>

    <aside class="sidebar" id="sidebar">
    <div class="sidebar__logo">
     <RouterLink class="logo" :to="PUBLIC_ROUTS_VALUE.home">Shop<span>.</span>Ru</RouterLink>
    </div>
   
    <nav class="sidebar__nav">
      <template v-for="item in menu" :key="item.id" >
        <RouterLink :to="item.path" class="sidebar__link"> 
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 7a4 4 0 100 8 4 4 0 000-8zM23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
          {{item.title}}

        </RouterLink>
      </template>

    </nav>

    <div class="sidebar__footer">
      <div class="avatar">АИ</div>
      <div>
        <div class="sidebar__user-name">{{ user.name }}</div>
        <div class="sidebar__user-role">{{ user.role.name }}</div>
      </div>
    </div>
  </aside>



</template>

<style>

.logo {
  font-size: 22px;
  font-weight: 700;
  letter-spacing: -0.02em;
}

.logo span {
  color:  #2563eb;
}

 .sidebar {
    background: var(--sidebar-bg);
    color: #cbd5e1;
    display: flex;
    flex-direction: column;
    position: sticky;
    top: 0;
    height: 100vh;
    overflow-y: auto;
    width: 20%;
  }

  .sidebar__logo {
    padding: 20px 24px;
    font-size: 18px;
    font-weight: 700;
    color: #fff;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .sidebar__logo-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: var(--primary);
  }

  .sidebar__nav {
    padding: 16px 12px;
    flex: 1;
  }

  .sidebar__section {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #64748b;
    padding: 16px 12px 8px;
    font-weight: 600;
  }

  .sidebar__link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 12px;
    color: #cbd5e1;
    text-decoration: none;
    border-radius: 8px;
    font-size: 14px;
    transition: background .15s, color .15s;
    margin-bottom: 2px;
  }

  .sidebar__link:hover {
    background: var(--sidebar-hover);
    color: #fff;
  }

  .sidebar__link--active {
    background: var(--sidebar-active);
    color: #fff;
    font-weight: 500;
  }

  .sidebar__link svg {
    width: 18px;
    height: 18px;
    flex-shrink: 0;
  }

  .sidebar__badge {
    margin-left: auto;
    background: var(--danger);
    color: #fff;
    font-size: 11px;
    padding: 2px 7px;
    border-radius: 10px;
    font-weight: 600;
  }

  .sidebar__footer {
    padding: 16px;
    border-top: 1px solid rgba(255,255,255,0.08);
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: 600;
    flex-shrink: 0;
  }


  .sidebar__user-name { color: #fff; font-size: 13px; font-weight: 500; }
  .sidebar__user-role { color: #94a3b8; font-size: 12px; }


</style>