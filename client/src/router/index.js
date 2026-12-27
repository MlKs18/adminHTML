import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'
import  DashboardVue  from '../views/admin/DashboardVue.vue'
import AdminLayouts from '@/layouts/AdminLayouts.vue'
import {PRIVATE_ROUTS_VALUE, PUBLIC_ROUTS_VALUE} from '@/enums/index.js'
import AdminUsers from '@/views/admin/users/AdminUsers.vue'
import EditUser from '@/views/admin/users/EditUser.vue'
import CategoryFront from "@/views/CategoryFront.vue";
import CatalogFront from "@/views/CatalogFront.vue";
import ProductItemFront from "@/views/ProductItemFront.vue";
import CurtVue from "@/views/CurtVue.vue";
import IndexVue from '@/views/admin/categories/IndexVue.vue'
import EditVue from '@/views/admin/categories/EditVue.vue'
import AuthLayouts from '@/layouts/AuthLayouts.vue'
import { routeMiddleware } from '@/middleware/roles.js'
import AdminPages from '@/views/admin/pages/AdminPages.vue'
import EditAdminPages from '@/views/admin/pages/EditAdminPages.vue'
import CreateCategory from "@/views/admin/categories/CreateCategory.vue";


const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: PRIVATE_ROUTS_VALUE.dashboard,
      name: 'dasboard',
      component: DashboardVue,
      meta: { layout: AdminLayouts, requiresAuth:true}
    },

    {
      path: PRIVATE_ROUTS_VALUE.users,
      name: 'users',
      component: AdminUsers,
      meta: { layout: AdminLayouts, requiresAuth:true }
    },
    {
      path: PRIVATE_ROUTS_VALUE.categories,
      name: 'adminCategories',
      component: IndexVue,
      meta: { layout: AdminLayouts, requiresAuth:true }
    },

    {
      path: PRIVATE_ROUTS_VALUE.editUsers+"/:id",
      name: 'editUser',
      component: EditUser,
      meta: { layout: AdminLayouts, requiresAuth:true}
    },
    {
      path: PRIVATE_ROUTS_VALUE.categories+"/:id",
      name: 'editAdminCategory',
      component: EditVue,
      meta: { layout: AdminLayouts, requiresAuth:true}
    },
    {
      path: PRIVATE_ROUTS_VALUE.categories+"/create",
      name: 'createAdminCategory',
      component: CreateCategory,
      meta: { layout: AdminLayouts, requiresAuth:true}
    },
    {
      path: PUBLIC_ROUTS_VALUE.home,
      name: 'home',
      component: HomeView,
    },
    {
      path: PUBLIC_ROUTS_VALUE.categories,
      name: 'categories',
      component: CategoryFront,
    },
    {
      path: PUBLIC_ROUTS_VALUE.catalog,
      name: 'catalog',
      component: CatalogFront,
    },
    {
      path: PUBLIC_ROUTS_VALUE.product+"/:id",
      name: 'product',
      component: ProductItemFront
    },
    {
      path: PRIVATE_ROUTS_VALUE.curt,
      name: 'curt',
      component: CurtVue,
      meta: { requiresAuth:true}
    },
    {
      path: PRIVATE_ROUTS_VALUE.adminPage,
      name: 'adminPage',
      component: AdminPages,
      meta: { layout: AdminLayouts, requiresAuth:true}
    },
    {
      path: PRIVATE_ROUTS_VALUE.adminPage+"/:id",
      name: 'adminEditPage',
      component: EditAdminPages,
      meta: { layout: AdminLayouts, requiresAuth:true}
    },


    {
      path: PUBLIC_ROUTS_VALUE.about,
      name: 'about',
      // route level code-splitting
      // this generates a separate chunk (About.[hash].js) for this route
      // which is lazy-loaded when the route is visited.
      component: () => import('../views/AboutView.vue'),
    },

    {
      path: PUBLIC_ROUTS_VALUE.auth,
      name: 'auth',
      component: () => import('../views/auth/IndexVue.vue'),
      meta: { layout: AuthLayouts, isLogin:true}
    },
    {
    path: PUBLIC_ROUTS_VALUE.test,
      name: 'test',
      component: () => import('../views/TestVue.vue'),
    },
    {
      path: '/test1',
      name: 'test1',
      component: () => import('../views/TestVue1.vue'),
    },
    {
      path: '/test2',
      name: 'test2',
      component: () => import('../views/TestVue2.vue'),
    },
  ],
})

routeMiddleware(router);

export default router
