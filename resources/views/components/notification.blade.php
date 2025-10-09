<div class="dropdown">
    <div class="position-relative" type="button" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
        <i class="ti ti-bell" style="font-size: 20pt;"></i>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger shadow-sm" id="notifCount" style="{{ auth()->user()->notifications->where('is_read', false)->count() > 0 ? '' : 'display: none;' }}; min-width: 10px; min-height: 10px; font-size: .8rem; display: flex; align-items: center; justify-content: center;">
            <span id="notifCountValue"></span>
        </span>
    </div>
    <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 p-0" aria-labelledby="notificationDropdown" style="width: 400px; overflow: auto; border-radius: 12px;">
        <div class="notification-container bg-white rounded-3">
            <div class="notification-header d-flex justify-content-between align-items-center px-3 py-2 border-bottom bg-light rounded-top-3">
                <button  class="btn btn-sm btn-danger text-white" id="delete-all-read">
                    <i class="ti ti-trash"></i> Hapus yang telah dibaca
                </button>
                <button  class="btn btn-sm btn-primary text-white" id="mark-all-read">
                    <i class="ti ti-checks"></i> Tandai semua sebagai dibaca
                </button>
            </div>
            <div class="d-flex flex-column gap-2 px-2 py-2" id="notification-list" style="max-height: 300px; overflow-y: auto;">
                <!-- Notifications akan dimuat di sini -->
            </div>
        </div>
    </div>
</div>

<style>
.notification-item {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 12px 14px 10px 14px;
    margin-bottom: 6px;
    box-shadow: 0 1px 2px rgba(0,0,0,0.03);
    transition: background 0.2s, box-shadow 0.2s;
    border-left: 4px solid #0d6efd00;
    cursor: pointer;
}
.notification-item.unread {
    background: #e9f3ff;
    /* border-left: 4px solid #0d6efd; */
}
.notification-item:hover {
    background: #e2e6ea;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
}
.notification-title {
    font-weight: 600;
    color: #212529;
    font-size: 1rem;
}
.notification-message {
    color: #495057;
    font-size: 0.97rem;
    margin-top: 2px;
}
.notification-time {
    color: #6c757d;
    font-size: 0.85rem;
    text-align: right;
    margin-top: 4px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    loadNotifications();

    const userId = '{{ auth()->id() }}' || null;
    let notificationMethod = 'reverb'; // reverb atau polling
    let pollingInterval = null;
    let lastNotificationCheck = new Date().getTime();
    let echoConnectionTimeout = null;
    let isEchoConnected = false;
    let hasPlayedSoundForLatestNotifications = false; // Flag untuk sound
    
    if (!userId) {
        console.warn('User ID not found');
        return;
    }

    function initializeEcho() {
        return new Promise((resolve, reject) => {
            if (typeof window.Echo !== 'undefined' && window.Echo) {
                const channelName = `user.${userId}`;
                
                // Set timeout untuk koneksi Echo
                echoConnectionTimeout = setTimeout(() => {
                    isEchoConnected = false;
                    reject(new Error('Echo connection timeout'));
                }, 5000); // 5 detik timeout
                
                try {
                    const channel = window.Echo.channel(channelName);
                    
                    channel
                        .listen('.notification.new', (e) => {
                            // Update list secara realtime
                            addNotificationToList(e);
                            updateUnreadCount();
                            updateBadgeCount();
                            
                            // Show browser notification
                            showBrowserNotification(e.title, e.message);
                        })
                        .subscribed(() => {
                            clearTimeout(echoConnectionTimeout);
                            isEchoConnected = true;
                            notificationMethod = 'reverb';
                            resolve(true);
                        })
                        .error((error) => {
                            clearTimeout(echoConnectionTimeout);
                            isEchoConnected = false;
                            reject(error);
                        });
                        
                } catch (error) {
                    clearTimeout(echoConnectionTimeout);
                    reject(error);
                }
            } else {
                reject(new Error('Echo not available'));
            }
        });
    }

    function startPolling() {
        notificationMethod = 'polling';
        
        // Clear existing polling jika ada
        if (pollingInterval) {
            clearInterval(pollingInterval);
        }
        
        // Polling setiap 30 detik
        pollingInterval = setInterval(() => {
            checkForNewNotifications();
        }, 30000);
        
        // Check immediately saat pertama kali
        checkForNewNotifications();
    }

    function checkForNewNotifications() {
        fetch(`/notifications/check-new?timestamp=${lastNotificationCheck}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data && data.data && data.data.length > 0) {
                // Check apakah ada notifikasi yang belum dibaca (is_read: false)
                const unreadNotifications = data.data.filter(notification => !notification.is_read);
                
                // Play sound hanya jika ada notifikasi yang belum dibaca dan belum pernah play sound
                if (unreadNotifications.length > 0 && !hasPlayedSoundForLatestNotifications) {
                    playNotificationSound();
                    hasPlayedSoundForLatestNotifications = true;
                    
                    // Reset flag setelah 5 detik untuk notifikasi batch berikutnya
                    setTimeout(() => {
                        hasPlayedSoundForLatestNotifications = false;
                    }, 5000);
                }
                
                data.data.forEach(notification => {
                    addNotificationToList(notification, false); // false = jangan play sound
                    showBrowserNotification(notification.title, notification.message);
                });
                
                updateUnreadCount();
                updateBadgeCount();
            }
            
            // Update timestamp untuk polling berikutnya
            lastNotificationCheck = new Date().getTime();
        })
        .catch(error => {
            console.error('Polling error:', error);
        });
    }

    // Initialize notification system dengan fallback
    function initializeNotificationSystem() {
        initializeEcho()
            .then(() => {
                // Jika berhasil connect ke Reverb, stop polling jika ada
                if (pollingInterval) {
                    clearInterval(pollingInterval);
                    pollingInterval = null;
                }
            })
            .catch((error) => {
                startPolling();
            });
    }

    // Start the notification system
    initializeNotificationSystem();

    // Reconnection logic untuk Reverb
    function attemptReconnection() {
        if (notificationMethod === 'polling' && !isEchoConnected) {
            console.log('� Attempting to reconnect to Reverb...');
            
            initializeEcho()
                .then(() => {
                    console.log('✅ Reconnected to Reverb successfully');
                    notificationMethod = 'reverb';
                    // Stop polling karena Reverb sudah aktif
                    if (pollingInterval) {
                        clearInterval(pollingInterval);
                        pollingInterval = null;
                    }
                })
                .catch(() => {
                    console.log('❌ Reconnection failed, continuing with polling');
                });
        }
    }

    // Coba reconnect setiap 2 menit jika menggunakan polling
    setInterval(attemptReconnection, 120000);

    // Monitor koneksi internet untuk switch back ke Reverb
    window.addEventListener('online', () => {
        setTimeout(attemptReconnection, 2000);
    });

    window.addEventListener('offline', () => {
        if (pollingInterval) {
            clearInterval(pollingInterval);
            pollingInterval = null;
        }
    });

    // Event listeners
    document.getElementById('mark-all-read')?.addEventListener('click', function() {
        fetch('/notifications/read-all', {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(() => {
            loadNotifications();
        })
        .catch(error => {
            console.error('Gagal menandai semua sebagai dibaca:', error);
        });
    });

    document.getElementById('delete-all-read')?.addEventListener('click', function() {
        fetch('/notifications/read-delete', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(() => {
            loadNotifications();
        })
        .catch(error => {
            console.error('Gagal menghapus notifikasi yang sudah dibaca:', error);
        });
    });
});

function addNotificationToList(notification, playSound = true) {
    // Play notification sound hanya jika diminta
    if (playSound) {
        playNotificationSound();
    }

    const container = document.getElementById('notification-list');
    if (!container) return;
    // Remove "Tidak Ada Notifikasi." message if present
    const emptyMsg = container.querySelector('.text-center.text-muted');
    if (emptyMsg) emptyMsg.remove();

    // Prevent duplicate notifications
    const existingNotif = container.querySelector(`[data-id="${notification.id}"]`);
    if (existingNotif) return;

    const notifElement = document.createElement('div');
    notifElement.className = `notification-item${!notification.is_read ? ' unread' : ''}`;
    notifElement.setAttribute('data-id', notification.id);
    notifElement.innerHTML = `
        <a href="${notification.route}" class="d-flex flex-column">
            <div class="notification-title">${notification.title}</div>
            <div class="notification-message">${notification.message}</div>
            <div class="notification-time ms-auto">${dayjs(notification.created_at).fromNow()}</div>
        </a>
    `;
    notifElement.addEventListener('click', function() {
        markAsRead(notification.id);
    });
    container.prepend(notifElement);
}

// Tambahkan fungsi untuk memutar suara notifikasi
function playNotificationSound() {
    const audio = new Audio('/sounds/notifications.wav');
    audio.play().catch(() => {});
}

function loadNotifications() {
    fetch('/notifications', {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data && data.data) {
            renderNotifications(data.data);
            updateUnreadCount();
            updateBadgeCount();
        }
    })
    .catch(error => {
        console.error('Gagal memuat notifikasi:', error);
    });
}

function renderNotifications(notifications) {
    const container = document.getElementById('notification-list');
    if (!container) return;
    container.innerHTML = '';
    if (!notifications || notifications.length === 0) {
        container.innerHTML = '<div class="text-center text-muted p-3">Tidak Ada Notifikasi.</div>';
        return;
    }
    notifications.forEach(notification => {
        const notifElement = document.createElement('div');
        notifElement.className = `notification-item${!notification.is_read ? ' unread' : ''}`;
        notifElement.setAttribute('data-id', notification.id);
        notifElement.innerHTML = `
            <a href="${notification.route}" class="d-flex flex-column">
                <div class="notification-title">${notification.title}</div>
                <div class="notification-message">${notification.message}</div>
                <div class="notification-time ms-auto">${dayjs(notification.created_at).fromNow()}</div>
            </a>
        `;
        notifElement.addEventListener('click', function() {
            markAsRead(notification.id);
        });
        container.appendChild(notifElement);
    });
}

function markAsRead(notificationId) {
    fetch(`/notifications/${notificationId}/read`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(() => {
        loadNotifications();
    })
    .catch(error => {
        console.error('Error marking as read:', error);
    });
}

function updateUnreadCount() {
    const unreadCount = document.querySelectorAll('.notification-item.unread').length;
    const unreadCountElement = document.getElementById('unread-count');
    if (unreadCountElement) {
        unreadCountElement.textContent = unreadCount;
    }
}

function updateBadgeCount() {
    const unreadCount = document.querySelectorAll('.notification-item.unread').length;
    const badgeElement = document.getElementById('notifCountValue');
    const badgeContainer = document.getElementById('notifCount');
    
    if (badgeElement) {
        badgeElement.textContent = unreadCount;
    }
    
    if (badgeContainer) {
        badgeContainer.style.display = unreadCount > 0 ? 'inline' : 'none';
    }
}

function showBrowserNotification(title, message) {
    if ('Notification' in window) {
        if (Notification.permission === 'granted') {
            new Notification(title, {
                body: message,
                icon: '/favicon.ico'
            });
        } else if (Notification.permission !== 'denied') {
            Notification.requestPermission().then(permission => {
                if (permission === 'granted') {
                    new Notification(title, {
                        body: message,
                        icon: '/favicon.ico'
                    });
                }
            });
        }
    }
}
</script>
