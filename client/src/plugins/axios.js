import axios from 'axios'
   import store from '@/store'

const http = axios.create({
    baseURL: '/api',    
    withCredentials: true,
})

http.interceptors.request.use((config) => {
const locale = store.getters['locale/getCurrentLocale'];
config.headers['Accept-Language'] = locale
return config
})

export default http;