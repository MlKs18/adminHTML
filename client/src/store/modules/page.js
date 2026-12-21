
import { ROUTE_API } from '@/enums/routeApi';
import { errorMessages } from 'vue/compiler-sfc';
import http from '@/plugins/axios';



const pageModule = {
  namespaced: true,

  state: () => ({
    pages: JSON.parse(localStorage.getItem('pages') || null),

    current: JSON.parse(localStorage.getItem('currentPage') || null),
    errorMsg: {}

  }),

  getters: {
    getPages(state) {
      return state.pages
    },
    getCurrent(state) {
      return state.current
    },
    getErrorMsg(state) {
      return state.errorMsg
    },

  },

  mutations: {

    setPages(state, pages) {
      state.pages = pages
    },
    setCurrent(state, page) {
      state.current = page
    },
    setErrorMsg(state, data) {
      state.errorMsg = data;
    }
  },

  actions: {
      
      async fetchPages({ commit }) {
      commit('setLoading', true, { root: true });

        try {
            const resp = await http.post(ROUTE_API.page);
            commit('setPages', resp.data);
            localStorage.setItem("pages", JSON.stringify(resp.data));
            let page = resp.data.find((elem)=>elem.id==1);
            commit("setCurrent", page);
            localStorage.setItem("currentPage", JSON.stringify(page)); 
        } catch (error) {
            console.error('Ошибка загрузки:', error);

        } finally {
        commit('setLoading', false, { root: true });
        }
    },

    async setCurrentPage({ commit }, name) {
        let page = resp.data.find((elem)=>elem.title==name);
        commit("setCurrent", page);
        localStorage.setItem("currentPage", JSON.stringify(page)); 
      },
  },
};

export default pageModule;
