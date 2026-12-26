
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
            const resp = await http.get(ROUTE_API.page);
            commit('setPages', resp.data.data);
            localStorage.setItem("pages", JSON.stringify(resp.data.data));
            let page = resp.data.data.find((elem)=>elem.id==1);
            console.log(page);
            commit("setCurrent", page);
            localStorage.setItem("currentPage", JSON.stringify(page)); 
        } catch (error) {
            console.error('Ошибка загрузки:', error);

        } finally {
          
        commit('setLoading', false, { root: true });
        }
    },

    setCurrentPage({commit,state}, title) {
        let current = state.pages.find((elem)=>elem.title==title);
        commit("setCurrent", current);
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
