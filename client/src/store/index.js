import { createApp } from 'vue'
import { createStore} from 'vuex';
import categoryModule from './modules/category';
import userModule from './modules/user';
import authModule from './modules/auth';
import localeModule from './modules/locale';
import pageModule from './modules/page';

export const store = createStore({
  // Корневое состояние
  state: {
    loading: false,
  },
  getters: {
    isLoading(state) {
      return state.loading;
    },
  },

  // Корневые мутации (глобальный loading)
  mutations: {
    setLoading(state, payload) {
      state.loading = payload;
    },
  },

  // Регистрируем модули
  modules: {
    category: categoryModule,
    users: userModule,
    auth: authModule,
    locale: localeModule,
    page: pageModule,
  },

  
});

export default store;