
import { ROUTE_API } from '@/enums/routeApi';
import { errorMessages } from 'vue/compiler-sfc';
import axios from 'axios';
axios.defaults.withCredentials = true;
axios.defaults.withXSRFToken = true;



const localeModule = {
  namespaced: true,

  state: () => ({
    carrent: localStorage.getItem('locale') || "ru",
    errorMsg: {}

  }),

  getters: {
    getCurrentLocale(state) {
      return state.user
    },
    getErrorMsg(state) {
      return state.errorMsg
    },


  },

  mutations: {

    setUser(state, user) {
      state.user = user
    },
    setErrorMsg(state, data) {
      state.errorMsg = data;
    }
  },






  actions: {

      async logout({ commit }) {
      commit('setLoading', true, { root: true });

      try {
        const resp = await axios.post(ROUTE_API.logout);
        commit('setUser', null);
        localStorage.removeItem("auth");
      } catch (error) {
        console.error('Ошибка загрузки:', error);

      } finally {
      commit('setLoading', false, { root: true });
      }
    },

    async checkUser({ commit }) {
        const authInLocalStorage = localStorage.getItem("auth");
        if (authInLocalStorage) {
          const res = JSON.parse(authInLocalStorage);
          console.log(res)
          commit("setUser", res);
        }
      },
    setUser ({commit}, user) {
      commit('setUser', user)
    },

    async login({ commit }, data) {
      commit('setLoading', true, { root: true });

      try {
        await axios.get(ROUTE_API.csrf);
        const loginResp = await axios.post(ROUTE_API.login, data);
        commit('setUser', loginResp.data.user);
        localStorage.setItem("auth", JSON.stringify(loginResp.data.user));
      } catch (error) {
        console.error('Ошибка загрузки:', error);

      } finally {
      commit('setLoading', false, { root: true });
      }
    },

    async register({ commit },data) {

      commit('setLoading', true, { root: true });

      try {
       await axios.get(ROUTE_API.csrf);
       const registerResp = await axios.post(ROUTE_API.register, data);
       console.log('Успешный логин:', registerResp.data);
       commit('setUser', registerResp.data.user);
       localStorage.setItem("auth", JSON.stringify(registerResp.data.user));
      } catch (error) {
        console.error('Ошибка загрузки:', error);
        // Можно добавить обработку ошибок (например, мутацию setError)
      } finally {
        // Выключаем loading в любом случае (успех или ошибка)
        commit('setLoading', false, { root: true });
      }
    },
  },
};

export default localeModule;
