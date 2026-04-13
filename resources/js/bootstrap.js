import axios from 'axios';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.axios = axios;
window.Pusher = Pusher;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

const broadcastDriver = import.meta.env.VITE_BROADCAST_DRIVER;
const pusherKey = import.meta.env.VITE_PUSHER_APP_KEY;

if (broadcastDriver === 'pusher' && pusherKey) {
    window.Echo = new Echo({
        broadcaster: 'pusher',
        key: pusherKey,
        wsHost: import.meta.env.VITE_PUSHER_HOST ?? window.location.hostname,
        wsPort: Number(import.meta.env.VITE_PUSHER_PORT ?? 6001),
        wssPort: Number(import.meta.env.VITE_PUSHER_PORT ?? 6001),
        forceTLS: (import.meta.env.VITE_PUSHER_SCHEME ?? 'https') === 'https',
        enabledTransports: ['ws', 'wss'],
        cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER ?? 'mt1',
    });
}
