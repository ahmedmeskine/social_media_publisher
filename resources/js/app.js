import { createApp } from "vue";
import videos from "./components/videos.vue";
import clients from "./components/clients.vue";
import addClient from "./components/add-client.vue";
import genDpp from "./components/dpp.vue";
import { toast } from "vue3-toastify";
import "vue3-toastify/dist/index.css";

const app = createApp({}); // ← Ne pas mettre de `template` ici
app.config.globalProperties.$toast = Object.assign(toast, {
    success: (msg, opts) => toast(msg, { type: "success", ...opts }),
    error: (msg, opts) => toast(msg, { type: "error", ...opts }),
    info: (msg, opts) => toast(msg, { type: "info", ...opts }),
    warn: (msg, opts) => toast(msg, { type: "warn", ...opts }),
});
app.component("liste-videos", videos);
app.component("liste-clients", clients);
app.component("add-client", addClient);
app.component("gen-dpp", genDpp);
app.mount("#app");
