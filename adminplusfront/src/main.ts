import { createApp } from "vue";
import App from "./App.vue";
import router from "./router";
import "./style.css";
import { createPinia } from "pinia";
import { useAuthStore } from "./stores/auth";
import { useNotificationStore } from "./stores/notifications";

// ✅ IMPORTANT: Importer Echo pour l'initialiser
import echo from "./services/echo";

const pinia = createPinia();
const app = createApp(App);

app.use(pinia);
app.use(router);

// ✅ Restaurer l'utilisateur et démarrer les notifications
const authStore = useAuthStore();
authStore.restoreUser();

// ✅ Démarrer l'écoute des notifications après restauration de l'utilisateur
if (authStore.isAuthenticated) {
  const notificationStore = useNotificationStore();
  notificationStore.listenToNotifications();
}

app.mount("#app");