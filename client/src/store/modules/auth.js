
import { ROUTE_API } from '@/enums/routeApi';
import { errorMessages } from 'vue/compiler-sfc';
import axios from 'axios';
axios.defaults.withCredentials = true;
axios.defaults.withXSRFToken = true;



const authModule = {
  namespaced: true,

  state: () => ({
    user: null,
    errorMsg: {}

  }),

  getters: {
    getUser(state) {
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
    // можно добавить другие мутации
  },

  actions: {
    parseJson(toParse) {
        return JSON.parse(toParse);
      },

    async checkUser({ commit }) {
        const authInLocalStorage = localStorage.getItem("auth");
        if (authInLocalStorage) {
          const res = await this.dispatch("parseJson", authInLocalStorage);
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
      // Включаем глобальный loading через корневую мутацию
      commit('setLoading', true, { root: true });

      try {
       await axios.get(ROUTE_API.csrf);
       const registerResp = await axios.post(ROUTE_API.register, data);
       console.log('Успешный логин:', registerResp.data);               
        const userResp = await axios.get('/api/userTest');
        console.log('Данные юзера:', userResp.data);
      } catch (error) {
        console.error('Ошибка загрузки:', error);
        // Можно добавить обработку ошибок (например, мутацию setError)
      } finally {
        // Выключаем loading в любом случае (успех или ошибка)
        commit('setLoading', false, { root: true });
      }
    },
    async editUser({ commit }, {id, dataForm}) {
      commit('setLoading', true, { root: true });

      try {
        // Имитация запроса к API
        const response = await fetch(`${ROUTE_API.users}/${id}`, {
          
          method: 'PUT',
          headers: { 'Content-Type': 'application/json'},
          body:JSON.stringify(dataForm) 
        });
        const payload = await response.json().catch(() => null);

        if (!response.ok) {
          if (response.status === 422 && payload?.errors) {
            commit("setErrorMsg", payload.errors);
          }
          console.log(payload.errors);
        }
        const data = await response.json();
        console.log(data.data);
        commit('setItem', data.data);
      } catch (error) {
        console.error('Ошибка загрузки:', error);
        // Можно добавить обработку ошибок (например, мутацию setError)
      } finally {
        // Выключаем loading в любом случае (успех или ошибка)
        commit('setLoading', false, { root: true });
      }
    },

    async deleteItem({state, commit }, id) {

      commit('setLoading', true, { root: true });

      try {
        // Имитация запроса к API
        const response = await fetch(`${ROUTE_API.users}/${id}`, {
          method: 'DELETE',
          headers: { 'Content-Type': 'application/json' },
        });
        const items = state.items.filter(item => item.id !== id);
        commit('setItems', items);
      } catch (error) {
        console.error('Ошибка загрузки:', error);
      } finally {
        commit('setLoading', false, { root: true });
      }
    },
  },
};

export default authModule;
