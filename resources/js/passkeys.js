/**
 * RepuestoFijo – Passkeys / WebAuthn
 * Vanilla JS, sin frameworks. Compatible con:
 *  - Windows Hello (laptop con lector de huella)
 *  - Android / iOS biometría
 *  - QR cross-device (PC de escritorio → celular)
 */

import { Passkeys } from '@laravel/passkeys';

/* ─── CSRF helper ─────────────────────────────────────────────────── */
function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
}

Passkeys.configure({
    fetch: {
        credentials: 'same-origin',
        headers: {
            'X-CSRF-TOKEN': getCsrfToken(),
            'Accept': 'application/json',
        },
    },
});

/* ─── LOGIN ──────────────────────────────────────────────────────── */
const loginBtn  = document.getElementById('passkey-login-btn');
const loginErr  = document.getElementById('passkey-login-error');
const loginLoad = document.getElementById('passkey-login-loading');

if (loginBtn) {
    // Comprobar soporte del navegador
    if (!Passkeys.isSupported()) {
        loginBtn.style.display = 'none';
    }

    loginBtn.addEventListener('click', async () => {
        if (loginErr)  loginErr.textContent = '';
        if (loginLoad) loginLoad.style.display = 'flex';
        loginBtn.disabled = true;

        try {
            const response = await Passkeys.verify({ remember: false });
            if (response?.redirect) {
                window.location.href = response.redirect;
            }
        } catch (err) {
            const msg = humanizeError(err);
            if (loginErr) loginErr.textContent = msg;
        } finally {
            if (loginLoad) loginLoad.style.display = 'none';
            loginBtn.disabled = false;
        }
    });

    // Autofill: si el navegador soporta, ofrece passkeys al escribir el email
    if (Passkeys.isAutofillSupported?.()) {
        Passkeys.autofill({
            remember: false,
            onSuccess: (response) => {
                if (response?.redirect) window.location.href = response.redirect;
            },
        }).catch(() => {/* silencioso */});
    }
}

/* ─── REGISTER (Perfil Admin) ─────────────────────────────────────── */
const registerBtn  = document.getElementById('passkey-register-btn');
const registerErr  = document.getElementById('passkey-register-error');
const registerLoad = document.getElementById('passkey-register-loading');
const passkeysList = document.getElementById('passkeys-list');

if (registerBtn) {
    if (!Passkeys.isSupported()) {
        registerBtn.disabled = true;
        registerBtn.title = 'Tu navegador no soporta Passkeys';
    }

    registerBtn.addEventListener('click', async () => {
        if (registerErr)  registerErr.textContent = '';
        if (registerLoad) registerLoad.style.display = 'flex';
        registerBtn.disabled = true;

        const deviceName = document.getElementById('passkey-name')?.value?.trim()
            || buildDeviceName();

        try {
            await Passkeys.register({ name: deviceName });
            // Recargar la lista de passkeys
            await refreshPasskeysList();
            if (document.getElementById('passkey-name')) {
                document.getElementById('passkey-name').value = '';
            }
        } catch (err) {
            const msg = humanizeError(err);
            if (registerErr) registerErr.textContent = msg;
        } finally {
            if (registerLoad) registerLoad.style.display = 'none';
            registerBtn.disabled = false;
        }
    });
}

/* ─── DELETE passkey ─────────────────────────────────────────────── */
document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-passkey-delete]');
    if (!btn) return;

    if (!confirm('¿Eliminar esta llave de acceso?')) return;

    const id  = btn.dataset.passkeyDelete;
    const row = btn.closest('[data-passkey-row]');

    try {
        const res = await fetch(`/user/passkeys/${id}`, {
            method:  'DELETE',
            headers: {
                'X-CSRF-TOKEN': getCsrfToken(),
                'Accept':       'application/json',
            },
            credentials: 'same-origin',
        });

        if (!res.ok) throw new Error('Error al eliminar');

        row?.remove();

        // Si ya no quedan passkeys, mostrar el mensaje vacío
        if (passkeysList && passkeysList.querySelectorAll('[data-passkey-row]').length === 0) {
            passkeysList.innerHTML = emptyPasskeysHtml();
        }
    } catch {
        alert('No se pudo eliminar la llave. Intenta de nuevo.');
    }
});

/* ─── Helpers ─────────────────────────────────────────────────────── */
function buildDeviceName() {
    const ua = navigator.userAgent;
    if (/android/i.test(ua)) return 'Android';
    if (/iphone|ipad/i.test(ua)) return 'iPhone / iPad';
    if (/macintosh|mac os/i.test(ua)) return 'Mac';
    if (/windows/i.test(ua)) return 'Windows';
    return 'Mi dispositivo';
}

function humanizeError(err) {
    const name = err?.name ?? '';
    const msg  = (err?.message ?? '').toLowerCase();

    if (name === 'NotAllowedError' || msg.includes('cancel'))
        return 'Operación cancelada. Vuelve a intentarlo cuando quieras.';
    if (name === 'SecurityError' || msg.includes('origin'))
        return 'Error de seguridad: el dominio no está permitido.';
    if (msg.includes('no credentials') || msg.includes('not found'))
        return 'No se encontró ninguna llave registrada en este dispositivo.';
    if (msg.includes('already') || msg.includes('exist'))
        return 'Este dispositivo ya tiene una llave registrada.';

    return err?.message ?? 'Ocurrió un error inesperado. Intenta de nuevo.';
}

async function refreshPasskeysList() {
    if (!passkeysList) return;

    const res = await fetch('/user/passkeys', {
        headers: {
            'Accept':       'application/json',
            'X-CSRF-TOKEN': getCsrfToken(),
        },
        credentials: 'same-origin',
    });

    if (!res.ok) return;

    const data = await res.json();

    if (!data || data.length === 0) {
        passkeysList.innerHTML = emptyPasskeysHtml();
        return;
    }

    passkeysList.innerHTML = data.map(pk => passkeyRowHtml(pk)).join('');
}

function passkeyRowHtml(pk) {
    const icon  = deviceIcon(pk.name);
    const date  = pk.last_used_at
        ? new Date(pk.last_used_at).toLocaleDateString('es-PE', { day:'2-digit', month:'short', year:'numeric' })
        : 'Nunca usada';

    return `<div class="passkey-row d-flex align-items-center justify-content-between gap-3 py-3 border-bottom border-light border-opacity-10" data-passkey-row>
        <div class="d-flex align-items-center gap-3">
            <div class="passkey-icon"><i class="${icon}"></i></div>
            <div>
                <div class="fw-semibold text-white" style="font-size:0.9rem;">${escHtml(pk.name)}</div>
                <div class="text-white opacity-50" style="font-size:0.75rem;">Último uso: ${date}</div>
            </div>
        </div>
        <button class="passkey-delete-btn" data-passkey-delete="${pk.id}" title="Eliminar llave">
            <i class="fas fa-trash-alt"></i>
        </button>
    </div>`;
}

function emptyPasskeysHtml() {
    return `<div class="text-center py-4 text-white opacity-50" style="font-size:0.85rem;">
        <i class="fas fa-key mb-2 d-block" style="font-size:1.5rem;"></i>
        Aún no tienes llaves registradas.
    </div>`;
}

function deviceIcon(name) {
    const n = (name ?? '').toLowerCase();
    if (n.includes('android'))      return 'fab fa-android';
    if (n.includes('iphone') || n.includes('ipad')) return 'fab fa-apple';
    if (n.includes('mac'))          return 'fab fa-apple';
    if (n.includes('windows'))      return 'fab fa-windows';
    return 'fas fa-key';
}

function escHtml(str) {
    return String(str)
        .replace(/&/g,'&amp;').replace(/</g,'&lt;')
        .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

