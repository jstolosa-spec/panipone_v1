/* PanipOne client-side enhancements. Plain ES modules — no build step. */
(function () {
    'use strict';

    var PANIPONE = window.PANIPONE || { base: '', csrf: '', role: 'guest' };
    var base = PANIPONE.base || '';

    function url(path) {
        if (path.charAt(0) !== '/') { path = '/' + path; }
        return base + path;
    }

    function escapeHtml(value) {
        return String(value == null ? '' : value).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[c];
        });
    }

    /* ---------------- Modal ---------------- */
    document.querySelectorAll('[data-modal-open]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id = btn.getAttribute('data-modal-open');
            var modal = document.getElementById(id);
            if (modal) { modal.hidden = false; }
        });
    });
    document.querySelectorAll('[data-modal-close]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var modal = btn.closest('.modal');
            if (modal) { modal.hidden = true; }
        });
    });
    document.querySelectorAll('.modal').forEach(function (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) { modal.hidden = true; }
        });
    });

    /* ---------------- Attendance demo buttons ---------------- */
    document.querySelectorAll('[data-attendance]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var type = btn.getAttribute('data-attendance');
            btn.disabled = true;
            fetch(url('/attendance'), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': PANIPONE.csrf
                },
                body: JSON.stringify({ type: type })
            })
                .then(function (r) { return r.json(); })
                .then(function () { refreshAttendanceLogs(); })
                .catch(function () { /* swallow */ })
                .finally(function () { btn.disabled = false; });
        });
    });

    function refreshAttendanceLogs() {
        var table = document.getElementById('attendance-log-table');
        if (!table) return;
        fetch(url('/api/attendance/logs'), { credentials: 'same-origin' })
            .then(function (r) { return r.ok ? r.json() : []; })
            .then(function (logs) {
                var tbody = table.querySelector('tbody');
                if (!tbody) return;
                if (!logs.length) {
                    tbody.innerHTML = '<tr><td colspan="4" class="muted">No attendance recorded yet.</td></tr>';
                    return;
                }
                tbody.innerHTML = logs.map(function (l) {
                    var time = new Date(l.timestamp.replace(' ', 'T')).toLocaleString();
                    var typeClass = l.type === 'IN' ? 'badge-resolved' : 'badge-amber';
                    return '<tr>' +
                        '<td>' + escapeHtml(l.personnel_name || l.personnel_id) + '</td>' +
                        '<td><span class="badge ' + typeClass + '">' + escapeHtml(l.type) + '</span></td>' +
                        '<td>' + escapeHtml(time) + '</td>' +
                        '<td>' + escapeHtml(l.verification_method) + '</td>' +
                        '</tr>';
                }).join('');
            });
    }

    /* ---------------- Chatbot ---------------- */
    var toggle = document.getElementById('chatbot-toggle');
    var panel  = document.getElementById('chatbot');
    var closeBtn = document.getElementById('chatbot-close');
    var form  = document.getElementById('chatbot-form');
    var input = document.getElementById('chatbot-input');
    var log   = document.getElementById('chatbot-log');

    if (toggle && panel) {
        toggle.addEventListener('click', function () { panel.hidden = !panel.hidden; });
    }
    if (closeBtn) {
        closeBtn.addEventListener('click', function () { panel.hidden = true; });
    }
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var message = (input.value || '').trim();
            if (!message) return;
            appendMessage('user', message);
            input.value = '';
            input.disabled = true;
            var context = ['admin','captain','secretary','tanod','kagawad'].indexOf(PANIPONE.role) !== -1
                ? 'official' : 'resident';

            fetch(url('/api/ai/chat'), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': PANIPONE.csrf
                },
                credentials: 'same-origin',
                body: JSON.stringify({ message: message, context: context })
            })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    appendMessage('bot', data.text || data.error || 'No response.');
                })
                .catch(function () {
                    appendMessage('bot', "I'm having trouble reaching the assistant right now.");
                })
                .finally(function () {
                    input.disabled = false;
                    input.focus();
                });
        });
    }

    function appendMessage(role, text) {
        if (!log) return;
        var div = document.createElement('div');
        div.className = 'msg msg-' + role;
        div.textContent = text;
        log.appendChild(div);
        log.scrollTop = log.scrollHeight;
    }
})();
