import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

function createEcho(app) {
    if (window.Echo) return window.Echo;

    const key = app.dataset.pusherKey;
    if (app.dataset.realtime !== '1' || !key) return null;

    try {
        window.Echo = new Echo({
            broadcaster: 'pusher',
            key: key,
            cluster: app.dataset.pusherCluster || 'mt1',
            forceTLS: true,
        });
    } catch (e) {
        return null;
    }

    return window.Echo;
}

function bindConnectionState(echo, onChange) {
    if (!onChange) return;

    const pusher = echo.connector && echo.connector.pusher;
    if (!pusher || !pusher.connection) return;

    pusher.connection.bind('state_change', function (states) {
        if (states.current === 'connected') onChange(true);
        if (states.current === 'failed' || states.current === 'unavailable') onChange(false);
    });
    if (pusher.connection.state === 'connected') onChange(true);
}

function bootRoom() {
    const room = window.__chatRoom;
    if (!room || !room.app) return;

    const app = room.app;
    const echo = createEcho(app);
    if (!echo) {
        if (room.setRealtime) room.setRealtime(false);
        return;
    }

    echo.private('conversation.' + app.dataset.conversationId)
        .listen('.message.sent', function (payload) {
            if (room.onMessage) room.onMessage(payload);
        });

    bindConnectionState(echo, room.setRealtime);
}

function bootList() {
    const list = document.getElementById('chat-list');
    if (!list) return;

    const echo = createEcho(list);
    if (!echo) return;

    const items = document.getElementById('chat-list-items');
    const refreshUrl = list.dataset.refreshUrl;
    let timer = null;

    function refresh() {
        fetch(refreshUrl, { headers: { 'Accept': 'application/json' } })
            .then(function (res) { return res.ok ? res.json() : null; })
            .then(function (data) {
                if (!data) return;
                if (items && data.rows) items.innerHTML = data.rows;
                updateBadges(data.unread);
            })
            .catch(function () {});
    }

    function schedule() {
        clearTimeout(timer);
        timer = setTimeout(refresh, 600);
    }

    echo.private(list.dataset.channel)
        .listen('.message.sent', schedule);
}

function updateBadges(unread) {
    if (typeof unread !== 'number') return;

    document.querySelectorAll('[data-chat-unread]').forEach(function (el) {
        if (unread > 0) {
            el.textContent = unread > 99 ? '99+' : String(unread);
            el.style.display = '';
        } else {
            el.style.display = 'none';
        }
    });
}

function boot() {
    bootRoom();
    bootList();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
