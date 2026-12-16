import { next } from "vue";
import { useStore } from "vuex";

export function routeMiddleware(router) {
    router.beforeEach((to, from) => {
        const store = useStore();
        const isAuth = store.getters['auth/getUser'];

        if(to.meta.requiresAuth && !isAuth) {
            return {name: 'auth', query: { redirect: to.path}}
        }
    })
}


