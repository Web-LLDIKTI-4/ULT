/**
 * Lonceng notifikasi. Realtime lewat Reverb, dengan polling sebagai cadangan.
 * Notifikasi baru dikenali dari ID, bukan jam browser, agar suara tidak berulang.
 */
document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('notification-bell');
    if (!root) return;

    const POLLING_MS = 10000; // saat Reverb terputus
    const CADANGAN_MS = 120000; // saat Reverb tersambung, untuk berjaga bila queue worker mati
    const userId = root.dataset.userId;
    const KEY = `notifikasi-terakhir-berbunyi:${userId}`;

    const list = document.getElementById('notification-list');
    const badge = document.getElementById('notifCount');
    const badgeValue = document.getElementById('notifCountValue');

    let timer = null;
    let realtime = false;
    let lastId = Number(localStorage.getItem(KEY) ?? root.dataset.lastId);
    if (localStorage.getItem(KEY) === null) localStorage.setItem(KEY, lastId);

    async function request(url, method = 'GET') {
        const response = await fetch(url, {
            method,
            keepalive: method !== 'GET', // tetap terkirim walau halaman berpindah
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
        });
        if (!response.ok) throw new Error(`HTTP ${response.status}`);
        return response.json();
    }

    /** True hanya untuk tab pertama yang menangani ID ini */
    function claimAlert(id) {
        const claim = () => {
            if (id <= Number(localStorage.getItem(KEY))) return false;
            localStorage.setItem(KEY, id);
            return true;
        };
        return navigator.locks ? navigator.locks.request(KEY, claim) : claim();
    }

    function setBadge(count) {
        badgeValue.textContent = count;
        badge.style.display = count > 0 ? 'flex' : 'none';
    }

    function createItem(notification) {
        const item = document.createElement('a');
        item.href = notification.route;
        item.className = `notification-item d-flex flex-column${notification.is_read ? '' : ' unread'}`;
        item.dataset.id = notification.id;

        // textContent, agar isi notifikasi tidak dijalankan sebagai HTML
        [
            ['notification-title', notification.title],
            ['notification-message', notification.message],
            ['notification-time ms-auto', dayjs(notification.created_at).fromNow()],
        ].forEach(([className, text]) => {
            const el = document.createElement('div');
            el.className = className;
            el.textContent = text;
            item.append(el);
        });

        item.addEventListener('click', () => {
            request(`/notifications/${notification.id}/read`, 'PATCH').catch(console.error);
        });
        return item;
    }

    async function loadList() {
        const { data } = await request('/notifications');
        list.replaceChildren(...data.map(createItem));
        if (!data.length) {
            list.innerHTML = '<div class="text-center text-muted p-3">Tidak Ada Notifikasi.</div>';
        }
    }

    function showBrowserNotification({ id, title, message }) {
        if ('Notification' in window && Notification.permission === 'granted') {
            new Notification(title, { body: message, icon: '/favicon.ico', tag: `notifikasi-${id}` });
        }
    }

    async function checkNew() {
        const { data, last_id, unread_count } = await request(`/notifications/check-new?after_id=${lastId}`);
        lastId = Math.max(lastId, last_id);
        setBadge(unread_count);
        if (!data.length) return;

        await loadList();

        const latest = data.find((notification) => !notification.is_read);
        if (latest && (await claimAlert(latest.id))) {
            new Audio('/sounds/notifications.wav').play().catch(() => {});
            showBrowserNotification(latest);
        }
    }

    function run() {
        clearTimeout(timer);
        return checkNew()
            .catch((error) => console.error('Gagal memeriksa notifikasi:', error))
            .finally(() => {
                clearTimeout(timer);
                timer = setTimeout(run, realtime ? CADANGAN_MS : POLLING_MS);
            });
    }

    function setRealtime(status) {
        if (realtime === status) return;
        realtime = status;
        run(); // ambil yang terlewat dan sesuaikan jeda polling
    }

    function connectRealtime() {
        if (!window.Echo) return;

        // Cukup sekali: Echo menyambung ulang sendiri, listener ganda membuat suara berulang
        window.Echo.private(`user.${userId}`)
            .listen('.notification.new', run)
            .subscribed(() => setRealtime(true))
            .error(() => setRealtime(false));

        window.Echo.connector.pusher.connection.bind('state_change', ({ current }) => {
            if (current !== 'connected') setRealtime(false);
        });
    }

    function action(id, url, method) {
        document.getElementById(id).addEventListener('click', () => {
            request(url, method).then(() => Promise.all([loadList(), run()])).catch(console.error);
        });
    }

    action('mark-all-read', '/notifications/read-all', 'PATCH');
    action('delete-all-read', '/notifications/read-delete', 'DELETE');

    // Izin notifikasi browser hanya boleh diminta setelah ada klik
    document.getElementById('notificationDropdown').addEventListener('click', () => {
        if ('Notification' in window && Notification.permission === 'default') Notification.requestPermission();
    });

    window.addEventListener('online', run);

    loadList().catch(console.error);
    run();
    connectRealtime();
});
