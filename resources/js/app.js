require("./bootstrap");
import Echo from "laravel-echo";
import Pusher from "pusher-js";

// import Vue from 'vue';

// import { InertiaApp } from '@inertiajs/inertia-vue';
// import { InertiaForm } from 'laravel-jetstream';
// import PortalVue from 'portal-vue';

// Vue.use(InertiaApp);
// Vue.use(InertiaForm);
// Vue.use(PortalVue);

// const app = document.getElementById('app');

// new Vue({
//     render: (h) =>
//         h(InertiaApp, {
//             props: {
//                 initialPage: JSON.parse(app.dataset.page),
//                 resolveComponent: (name) => require(`./Pages/${name}`).default,
//             },
//         }),
// }).$mount(app);

window.Pusher = Pusher;

// Resolve websocket connection settings from environment with sensible fallbacks
const WS_HOST = process.env.MIX_PUSHER_HOST || window.location.hostname;
const WS_PORT = Number(process.env.MIX_PUSHER_PORT || 6001);
const SCHEME = (process.env.MIX_PUSHER_SCHEME || (window.location.protocol === 'https:' ? 'https' : 'http')).toLowerCase();
const USE_TLS = String(process.env.MIX_PUSHER_APP_USETLS || '').toLowerCase() === 'true' || SCHEME === 'https';

window.Echo = new Echo({
  broadcaster: 'pusher',
  key: process.env.MIX_PUSHER_APP_KEY,
  // cluster is ignored for self-hosted websockets but keeping for compatibility if set
  cluster: process.env.MIX_PUSHER_APP_CLUSTER || undefined,
  wsHost: WS_HOST,
  wsPort: WS_PORT,
  wssPort: WS_PORT,
  forceTLS: USE_TLS,
  encrypted: USE_TLS,
  disableStats: true,
  enabledTransports: ['ws', 'wss']
});
