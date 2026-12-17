import { next } from "vue";
import { useStore } from "vuex";

export function routeMiddleware(router) {
    router.beforeEach((to, from) => {
        const store = useStore();
        const isAuth = store.getters['auth/getUser'];

        if(to.meta.requiresAuth && !isAuth) {
            return {name: 'auth', query: { redirect: to.path}}
        }

        if(to.meta.isLogin && isAuth) {
            return {name: 'home', query: { redirect: to.path}}
        }
    })
}

// router.beforeEach((to, from, next) => {
//     const store = useStore();
//
//     // Получаем данные из Vuex
//     const isAuthenticated = store.getters['authModule/getIsAuth'];
//     const userRole = store.getters['authModule/getUserRole']; // 'admin', 'user' и т.д.
//
//     // 1. Если маршрут требует авторизации, а юзер не залогинен -> на страницу входа
//     if (to.meta.requiresAuth && !isAuthenticated) {
//         next({ name: 'auth', query: { redirect: to.fullPath } });
//         return;
//     }
//
//     // 2. Если маршрут требует определенных ролей
//     if (to.meta.roles) {
//         // Проверяем, есть ли роль пользователя в списке разрешенных для этого маршрута
//         const hasAccess = to.meta.roles.includes(userRole);
//
//         if (!hasAccess) {
//             // Если роль не подходит -> кидаем на главную или страницу 403 (Forbidden)
//             // Можно использовать next({ name: 'home' }) или next('/403')
//             next({ name: 'home' });
//             return;
//         }
//     }
//
//     // 3. Если всё ок -> пропускаем
//     next();
// });

