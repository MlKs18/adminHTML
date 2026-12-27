
import { ROUTE_API } from '@/enums/routeApi';
import { errorMessages } from 'vue/compiler-sfc';
import http from '@/plugins/axios';



const pageModule = {
  namespaced: true,

  state: () => ({
    pages: JSON.parse(localStorage.getItem('pages') || null),
    currentPageTitle: 'home',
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
    getCurrentPageTitle(state) {
      return state.currentPageTitle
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
    },
    setCurrentPageTitle(state, title){
        state.currentPageTitle = title
    },
  },

  actions: {

      async fetchPages({ commit }) {
         commit('setLoading', true, { root: true });

        try {
            const resp = await http.get(ROUTE_API.page);
            commit('setPages', resp.data.data);
            localStorage.setItem("pages", JSON.stringify(resp.data.data));
        } catch (error) {
            console.error('Ошибка загрузки:', error);

        } finally {

        commit('setLoading', false, { root: true });
        }
    },

      setCurrentPageTitle({commit}, title) {
          commit("setCurrentPageTitle", title);
      },

    async setCurrentPage({commit,state}) {
        commit('setLoading', true, { root: true });
        console.log(state.currentPageTitle)

        try {
            const resp = await http.get(`${ROUTE_API.page}/${state.currentPageTitle}`);
            console.log(resp.data.data)
            commit("setCurrent", resp.data.data);
            localStorage.setItem("currentPage", JSON.stringify(resp.data.data));
        } catch (error) {
            console.error('Ошибка загрузки:', error);

        } finally {

            commit('setLoading', false, { root: true });
        }
    },

    async editPage({ commit }, {id, dataForm}) {
      commit('setLoading', true, { root: true });

      try {
        // Имитация запроса к API
        const response = await http.put(`${ROUTE_API.page}/${id}`, dataForm, {
          headers: { 'Content-Type': 'application/json' },
        });
        commit('setPages', resp.data.data);
            localStorage.setItem("pages", JSON.stringify(resp.data.data));
            let page = response.data.data.find((elem)=>elem.id==id);
            commit("setCurrent", page);
            localStorage.setItem("currentPage", JSON.stringify(page));
            }
      catch (error) {
        console.error('Ошибка загрузки:', error);
        // Можно добавить обработку ошибок (например, мутацию setError)
      } finally {
        // Выключаем loading в любом случае (успех или ошибка)
        commit('setLoading', false, { root: true });
      }
    },


  },
};

export default pageModule;
