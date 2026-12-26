import axios from 'axios'
   import store from '@/store'

const http = axios.create({
    baseURL: '/api',
    withCredentials: true,
})

http.interceptors.request.use((config) => {
config.headers['Accept-Language'] = store.getters['locale/getCurrentLocale']
return config
})

export default http;
