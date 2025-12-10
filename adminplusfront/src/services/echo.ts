import Echo from "laravel-echo";
import Pusher from "pusher-js";

// @ts-ignore
window.Pusher = Pusher;

// Configuration pour Pusher Cloud
const API_URL = import.meta.env.VITE_API_URL || "http://localhost:8000";

// 🔍 DÉBOGAGE : Afficher la configuration au démarrage
console.log("📡 ===== CONFIGURATION ECHO PUSHER =====");
console.log("API_URL:", API_URL);
console.log("authEndpoint:", `${API_URL}/broadcasting/auth`);
console.log("PUSHER_KEY:", import.meta.env.VITE_PUSHER_APP_KEY);
console.log("PUSHER_CLUSTER:", import.meta.env.VITE_PUSHER_APP_CLUSTER);
console.log("Token présent:", !!localStorage.getItem("token"));
console.log("=====================================");

const echo = new Echo({
  broadcaster: "pusher",
  key: import.meta.env.VITE_PUSHER_APP_KEY,
  cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,

  // ✅ Configuration pour Pusher Cloud (service externe)
  forceTLS: true,
  encrypted: true,

  // ✅ URL d'authentification Laravel
  authEndpoint: `${API_URL}/broadcasting/auth`,

  // ✅ Headers d'authentification
  auth: {
    headers: {
      // Fonction getter pour avoir le token le plus récent
      get Authorization() {
        const token = localStorage.getItem("token");
        if (!token) {
          console.warn(
            "⚠️ Aucun token trouvé pour l'authentification broadcasting"
          );
        }
        return `Bearer ${token}`;
      },
      Accept: "application/json",
    },
  },

  // Options de débogage (à retirer en production)
  enabledTransports: ["ws", "wss"],
  disableStats: true,
});

// 🔍 Événements de débogage Pusher
if (echo.connector?.pusher) {
  const pusher = echo.connector.pusher;

  pusher.connection.bind("connecting", () => {
    console.log("🔄 Pusher: Connexion en cours...");
  });

  pusher.connection.bind("connected", () => {
    console.log("✅ Pusher: Connecté avec succès!");
    console.log("📡 Socket ID:", pusher.connection.socket_id);
  });

  pusher.connection.bind("unavailable", () => {
    console.error("❌ Pusher: Service indisponible");
  });

  pusher.connection.bind("failed", () => {
    console.error("❌ Pusher: Échec de connexion");
  });

  pusher.connection.bind("disconnected", () => {
    console.warn("⚠️ Pusher: Déconnecté");
  });

  pusher.connection.bind("error", (err: any) => {
    console.error("❌ Pusher: Erreur de connexion", err);
  });

  pusher.connection.bind("state_change", (states: any) => {
    console.log(`🔄 Pusher: ${states.previous} → ${states.current}`);
  });
}

// Export pour utilisation dans l'app
export default echo;
