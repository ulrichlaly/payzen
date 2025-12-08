import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import api from '../services/api/axios';
import echo from '../services/echo';
import { useAuthStore } from './auth';

export interface Notification {
  id: number;
  type: string;
  titre: string;
  message: string;
  data: any;
  lu: boolean;
  temps_ecoule: string;
  created_at: string;
}

export const useNotificationStore = defineStore('notifications', () => {
  const authStore = useAuthStore();
  
  const notifications = ref<Notification[]>([]);
  const loading = ref(false);
  const showPanel = ref(false);
  const isListening = ref(false);

  const nonLues = computed(() => 
    notifications.value.filter(n => !n.lu)
  );

  const countNonLues = computed(() => nonLues.value.length);

  const loadNotifications = async () => {
    loading.value = true;
    try {
      const response = await api.get('/notifications');
      notifications.value = response.data.notifications.data || [];
    } catch (error) {
      console.error('❌ Erreur chargement notifications:', error);
    } finally {
      loading.value = false;
    }
  };

  const loadNonLues = async () => {
    try {
      const response = await api.get('/notifications/non-lues');
      notifications.value = response.data.notifications || [];
    } catch (error) {
      console.error('❌ Erreur chargement notifications non lues:', error);
    }
  };

  const listenToNotifications = () => {
    // ✅ Éviter les doubles écoutes
    if (isListening.value) {
      console.log('⚠️ Déjà en écoute des notifications');
      return;
    }

    const userId = authStore.user?.id;
    if (!userId) {
      console.error('❌ Pas d\'utilisateur connecté pour les notifications');
      return;
    }

    console.log(`🔌 Connexion au canal privé: user.${userId}`);
    
    // ✅ Vérifier l'état de Pusher
    const pusher = (echo as any).connector?.pusher;
    if (pusher) {
      console.log('📡 État Pusher:', pusher.connection.state);
      
      pusher.connection.bind('connected', () => {
        console.log('✅ Pusher connecté avec succès!');
      });
      
      pusher.connection.bind('error', (err: any) => {
        console.error('❌ Erreur connexion Pusher:', err);
      });
    }

    try {
      // ✅ IMPORTANT: Utiliser .private() pour les canaux privés
      const channel = echo.private(`user.${userId}`);
      
      channel
        .listen('.notification.sent', (data: any) => {
          console.log('📬 ✅ Nouvelle notification reçue:', data);
          
          notifications.value.unshift(data);
          playNotificationSound();
          showBrowserNotification(data);
        })
        .error((error: any) => {
          console.error('❌ Erreur canal notifications:', error);
          isListening.value = false;
        });
      
      // ✅ Ajouter un listener pour le succès de la souscription
      channel.subscription?.bind('pusher:subscription_succeeded', () => {
        console.log('✅ Souscription au canal réussie!');
        isListening.value = true;
      });

      console.log('✅ Écoute des notifications configurée');
    } catch (error) {
      console.error('❌ Erreur lors de la configuration de l\'écoute:', error);
      isListening.value = false;
    }
  };

  const stopListening = () => {
    const userId = authStore.user?.id;
    if (!userId) return;

    console.log(`🔌 Arrêt de l'écoute du canal: user.${userId}`);
    echo.leave(`private-user.${userId}`);
    isListening.value = false;
  };

  const marquerCommeLu = async (notificationId: number) => {
    try {
      await api.post(`/notifications/${notificationId}/marquer-lu`);
      
      const notif = notifications.value.find(n => n.id === notificationId);
      if (notif) {
        notif.lu = true;
      }
    } catch (error) {
      console.error('❌ Erreur marquage notification:', error);
    }
  };

  const marquerToutCommeLu = async () => {
    try {
      await api.post('/notifications/marquer-tout-lu');
      notifications.value.forEach(n => n.lu = true);
    } catch (error) {
      console.error('❌ Erreur marquage toutes notifications:', error);
    }
  };

  const supprimerNotification = async (notificationId: number) => {
    try {
      await api.delete(`/notifications/${notificationId}`);
      notifications.value = notifications.value.filter(n => n.id !== notificationId);
    } catch (error) {
      console.error('❌ Erreur suppression notification:', error);
    }
  };

  const togglePanel = () => {
    showPanel.value = !showPanel.value;
  };

  const playNotificationSound = () => {
    const audio = new Audio('/notification.mp3');
    audio.volume = 0.3;
    audio.play().catch(e => console.log('Son indisponible:', e));
  };

  const showBrowserNotification = (notification: Notification) => {
    if ('Notification' in window && Notification.permission === 'granted') {
      new Notification(notification.titre, {
        body: notification.message,
        icon: '/logo.png',
        tag: `notif-${notification.id}`
      });
    }
  };

  const requestNotificationPermission = async () => {
    if ('Notification' in window && Notification.permission === 'default') {
      await Notification.requestPermission();
    }
  };

  return {
    notifications,
    nonLues,
    countNonLues,
    loading,
    showPanel,
    isListening,
    loadNotifications,
    loadNonLues,
    listenToNotifications,
    stopListening,
    marquerCommeLu,
    marquerToutCommeLu,
    supprimerNotification,
    togglePanel,
    requestNotificationPermission
  };
});