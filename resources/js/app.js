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

window.Echo = new Echo({
  broadcaster: "pusher",
  key: process.env.MIX_PUSHER_APP_KEY,
  wsHost: window.location.hostname, // or your LAN IP
  wsPort: 6001,
  forceTLS: false,
  disableStats: true
});
