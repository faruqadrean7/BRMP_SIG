import { createApp } from 'vue';
import HalamanUtama from './components/HalamanUtama.vue';
import HalamanVarietas from './components/HalamanVarietas.vue';
import DeteksiHama from './components/DeteksiHama.vue';
import axios from 'axios';
import VueAxios from 'vue-axios';
import 'leaflet/dist/leaflet.css';

const app = createApp({});
app.use(VueAxios, axios);
app.component('halaman-utama', HalamanUtama);
app.component('halaman-varietas', HalamanVarietas);
app.component('deteksi-hama', DeteksiHama);
app.mount('#app');