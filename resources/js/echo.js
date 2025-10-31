// Setup Laravel Echo
import Echo from "laravel-echo";
import Pusher from "pusher-js";

window.Pusher = Pusher;

// Initialize Echo
const echo = new Echo({
    broadcaster: "reverb",
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: import.meta.env.VITE_REVERB_HOST,
    wsPort: import.meta.env.VITE_REVERB_PORT ?? 80,
    wssPort: import.meta.env.VITE_REVERB_PORT ?? 443,
    forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? "https") === "https",
    enabledTransports: ["ws", "wss"],
    // TAMBAHKAN INI untuk override path default
    cluster: '',
    encrypted: true,
    disableStats: true,
    // Ini yang penting
    authEndpoint: '/broadcasting/auth',
});

// Make sure it's available globally
window.Echo = echo;

// Debug log
// console.log("Echo initialized:", window.Echo);
