
import { ROUTE_API } from '@/enums/routeApi';
import { errorMessages } from 'vue/compiler-sfc';
import axios from 'axios';
import { P } from 'vue-router/dist/index-D7ja2BKs.js';
axios.defaults.withCredentials = true;
axios.defaults.withXSRFToken = true;



const localeModule = {
  namespaced: true,

  state: () => ({
    carrent: localStorage.getItem('locale') || "ru",
    errorMsg: {},
    locales: JSON.parse(localStorage.getItem('locales') || []),

  }),

  getters: {
    getCurrentLocale(state) {
      return state.current;
    },
    getErrorMsg(state) {
      return state.errorMsg
    },
    getLocales(state) {
      return state.locales
    },


  },

  mutations: {

    setCurrentLocale(state, current) {
      state.current = current;
    },
    setErrorMsg(state, data) {
      state.errorMsg = data;
    },
    setLocales(state, locales) {
      state.locales = locales; 
    }
  },






  actions: {


      async fetchAllLocales({ commit }) {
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

    async fetchCurrentLocales({ commit }) {
        const authInLocalStorage = localStorage.getItem("auth");
        if (authInLocalStorage) {
          const res = JSON.parse(authInLocalStorage);
          console.log(res)
          commit("setUser", res);
        }
      },
    async setCurrentLocale ({commit}, user) {
      commit('setUser', user)
    },

    
  },
};

export default localeModule;
