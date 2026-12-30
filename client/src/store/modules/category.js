import { ROUTE_API } from '@/enums/routeApi';
import http from '@/plugins/axios';

const categoryModule = {
  namespaced: true,

  state: () => ({
    categories: [],
    item: null,
    errorMsg: {},


  }),

  getters: {
     getItem(state) {
      return state.item;
    },
    getErrorMsg(state) {
      return state.errorMsg
    },
    getCategories(state) {
      return state.categories
    }
  },

  mutations: {
    setItem(state, item) {
      state.item = item;
    },
    setErrorMsg(state, data) {
    state.errorMsg = data;
    },
    setCategories(state,data) {
      state.categories = data;
    }

    // можно добавить другие мутации
  },

  actions: {


     async deleteItem({state, commit }, id) {

      commit('setLoading', true, { root: true });

      try {
        // Имитация запроса к API
        const response = await fetch(`${ROUTE_API.category}/${id}`, {
          method: 'DELETE',
          headers: { 'Content-Type': 'application/json' },
        });
        const items = state.items.filter(item => item.id !== id);
        commit('setCategories', items);
      } catch (error) {
        console.error('Ошибка загрузки:', error);
      } finally {
        commit('setLoading', false, { root: true });
      }
    },

    async changeImg({state, commit }, data) {
        console.log(data)
      commit('setLoading', true, { root: true });

      try {
          const fd = new FormData()
          if (data.image instanceof File) {
              fd.append('image', data.image, data.image.name)
          }
        const response = await http.post(`${ROUTE_API.category}/change-img/${data.id}`, fd);
        commit('setItem', response.data.data);
      } catch (error) {
        console.error('Ошибка загрузки:', error);
      } finally {
        commit('setLoading', false, { root: true });
      }
    },

    // Асинхронное получение категорий
    async fetchCategories({ commit }) {
      commit('setLoading', true, { root: true });

      try {
      const response = await http.get(ROUTE_API.category);

      commit('setCategories', response.data.data);
      //console.log(response.data);
      } catch (error) {
        console.error('Ошибка загрузки:', error);

      } finally {
      commit('setLoading', false, { root: true });
      }
    },

    async fetchCategory({ commit },id) {
      // Включаем глобальный loading через корневую мутацию
      commit('setLoading', true, { root: true });

      try {
        // Имитация запроса к API
        const response = await http.get(ROUTE_API.category+"/"+id);
        console.log(response.data);
        commit('setItem', response.data.data);
      } catch (error) {
        console.error('Ошибка загрузки:', error);
        // Можно добавить обработку ошибок (например, мутацию setError)
      } finally {
        // Выключаем loading в любом случае (успех или ошибка)
        commit('setLoading', false, { root: true });
      }
    },


    async createCategory({ commit }, newCategory) {
      commit('setLoading', true, { root: true });
      try {
        const response = await http.post(ROUTE_API.category, newCategory);
           commit('setItem', response.data.data);
      } finally {
        commit('setLoading', false, { root: true });
      }
    },
    async editCategory({ commit }, { id, dataForm }) {
    commit('setLoading', true, { root: true });

    try {
        const response = await fetch(`${ROUTE_API.category}/${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(dataForm)
        });

        const payload = await response.json().catch(() => null);

        if (!response.ok) {
            if (response.status === 422 && payload?.errors) {
                commit('setErrorMsg', payload.errors);
            }

            console.log(payload?.errors ?? payload);

            return;
        }

        console.log(payload?.data);

        commit('setItem', payload.data);

    } catch (error) {
        console.error('Ошибка загрузки:', error);

    } finally {
        commit('setLoading', false, { root: true });
    }
},
  },
};

export default categoryModule;
