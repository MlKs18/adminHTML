
import { ROUTE_API } from '@/enums/routeApi';
import http from '@/plugins/axios';

const mandatoryRequestsWhenChangingLanguage =  async (dispatch)=>{
  await dispatch('page/fetchPages', null, { root: true })
  await dispatch('page/setCurrentPage', null, { root: true })
  await dispatch('category/fetchCategories', null, { root: true })
}
const localeModule = {
  namespaced: true,

  state: () => ({
    current: localStorage.getItem('locale') || "ru",
    errorMsg: {},
    locales: JSON.parse(localStorage.getItem('locales') )|| [],
    isFetchCurrentLocales: false,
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
    getIsFetchCurrentLocales(state) {
      return state.isFetchCurrentLocales
    }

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
    },
    setIsFetchCurrentLocales(state, flag) {
      state.isFetchCurrentLocales = flag;
    }
  },
  actions: {

      async fetchAllLocales({ commit }) {
        commit('setLoading', true, { root: true });

      try {
        const resp = await http.get(ROUTE_API.locale);
        commit("setLocales", resp.data);
        localStorage.setItem("locales", JSON.stringify(resp.data));
      } catch (error) {
        console.error('Ошибка загрузки:', error);
      } finally {
      commit('setLoading', false, { root: true });
      }
    },
    async fetchCurrentLocales({ commit }) {
      commit('setLoading', true, { root: true });
      try {
        const resp = await http.get(ROUTE_API.localeShow);
        console.log(resp.data)
        commit("setCurrentLocale", resp.data);
        commit("setIsFetchCurrentLocales", true);
        localStorage.setItem("locale", resp.data);
      } catch (error) {
        console.error('Ошибка загрузки:', error);

      } finally {
      commit('setLoading', false, { root: true });
      }
      },
    async setCurrentLocale ({commit, dispatch}, locale) {
        console.log(locale)
      commit('setLoading', true, { root: true });
      try {
        const resp = await http.put(ROUTE_API.locale, locale);
        commit("setCurrentLocale", resp.data);
        localStorage.setItem("locale", resp.data);
        mandatoryRequestsWhenChangingLanguage(dispatch);
      } catch (error) {
        console.error('Ошибка загрузки:', error);

      } finally {
      commit('setLoading', false, { root: true });
      }
    },
  },
};

export default localeModule;
