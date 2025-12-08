import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

// @ts-ignore
window.Pusher = Pusher;

const echo = new Echo({
  broadcaster: 'pusher',
  key: import.meta.env.VITE_PUSHER_APP_KEY,
  cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
  forceTLS: true,
  encrypted: true,
  authEndpoint: import.meta.env.VITE_API_URL + '/broadcasting/auth',
  auth: {
    headers: {
      // Utiliser une fonction pour récupérer le token à chaque fois
      get Authorization() {
        return `Bearer ${localStorage.getItem('token')}`;
      },
      Accept: 'application/json',
    },
  },
});

export default echo;