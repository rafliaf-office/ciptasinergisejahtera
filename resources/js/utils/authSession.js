const AUTH_MARKER_REGEX = /(?:^|;\s*)depo_auth_active=1(?:;|$)/;
const XSRF_COOKIE_REGEX = /(?:^|;\s*)XSRF-TOKEN=([^;]+)/;
const LOGOUT_SYNC_KEY = 'depo_auth_logout_at';

let logoutInProgress = false;

export function isLogoutInProgress() {
    return logoutInProgress;
}

export function isGuestAuthPath(pathname) {
    const raw = String(pathname || '/').split('?')[0].split('#')[0];
    const clean = raw.replace(/\/+$/, '') || '/';
    return (
        clean === '/login' ||
        clean === '/register' ||
        clean === '/forgot-password' ||
        clean.startsWith('/forgot-password/')
    );
}

export function hasAuthSessionCookie() {
    if (typeof document === 'undefined') {
        return true;
    }
    return AUTH_MARKER_REGEX.test(document.cookie || '');
}

export function getXsrfCookieToken() {
    if (typeof document === 'undefined') {
        return '';
    }
    try {
        const match = (document.cookie || '').match(XSRF_COOKIE_REGEX);
        return match ? decodeURIComponent(match[1]) : '';
    } catch (e) {
        return '';
    }
}

export function syncCsrfMetaTag(token) {
    if (typeof document === 'undefined' || !token) {
        return;
    }
    try {
        const meta = document.querySelector('meta[name="csrf-token"]');
        if (meta && meta.getAttribute('content') !== String(token)) {
            meta.setAttribute('content', String(token));
        }
    } catch (e) {}
}

export function clearClientAuthState() {
    try {
        const keysToRemove = [];
        for (let i = 0; i < sessionStorage.length; i++) {
            const key = sessionStorage.key(i);
            if (key && key.startsWith('backlink:')) {
                keysToRemove.push(key);
            }
        }
        keysToRemove.forEach((key) => sessionStorage.removeItem(key));
    } catch (e) {}

    try {
        document.cookie = 'depo_auth_active=; Path=/; Max-Age=0; SameSite=Lax';
    } catch (e) {}

    try {
        localStorage.setItem(LOGOUT_SYNC_KEY, String(Date.now()));
    } catch (e) {}
}

export function forceRedirectToLogin({ hidePage = true } = {}) {
    if (typeof window === 'undefined') {
        return;
    }
    if (hidePage) {
        try {
            document.documentElement.style.visibility = 'hidden';
        } catch (e) {}
    }
    window.location.replace('/login');
}

export async function performLogout(csrfToken) {
    if (logoutInProgress) {
        return;
    }
    logoutInProgress = true;

    const metaToken =
        csrfToken ||
        (typeof document !== 'undefined'
            ? document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            : '');
    const xsrfToken = getXsrfCookieToken();

    const headers = {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    };
    if (metaToken) {
        headers['X-CSRF-TOKEN'] = metaToken;
    }
    if (xsrfToken) {
        headers['X-XSRF-TOKEN'] = xsrfToken;
    }

    const controller = typeof AbortController !== 'undefined' ? new AbortController() : null;
    const timeoutId = controller ? setTimeout(() => controller.abort(), 4000) : null;

    let loggedOutOnServer = false;
    try {
        const res = await fetch('/logout', {
            method: 'POST',
            credentials: 'same-origin',
            cache: 'no-store',
            headers,
            signal: controller?.signal,
        });
        loggedOutOnServer = Boolean(res && res.ok);
    } catch (e) {
        loggedOutOnServer = false;
    } finally {
        if (timeoutId) {
            clearTimeout(timeoutId);
        }
    }

    clearClientAuthState();

    if (loggedOutOnServer) {
        forceRedirectToLogin({ hidePage: false });
        return;
    }

    // Fallback to GET /logout so server always invalidates the session & redirects straight to /login
    if (typeof window !== 'undefined') {
        window.location.replace('/logout');
    }
}

export { LOGOUT_SYNC_KEY };
