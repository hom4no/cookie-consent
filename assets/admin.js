(function () {
    const button = document.getElementById('wp-cookie-consent-ares-lookup');
    if (!button) return;

    const icoInput = document.getElementById('wp-cookie-consent-ico');
    const dicInput = document.getElementById('wp-cookie-consent-company-dic');
    const nameInput = document.getElementById('wp-cookie-consent-company-name');
    const addressInput = document.getElementById('wp-cookie-consent-company-address');
    const status = document.getElementById('wp-cookie-consent-ares-status');
    const cfg = window.wpCookieConsentAdmin || {};
    const i18n = cfg.i18n || {};

    function setStatus(text, color) {
        if (!status) return;
        status.textContent = text;
        status.style.color = color || '';
    }

    button.addEventListener('click', async function () {
        const ico = (icoInput.value || '').replace(/\D/g, '');
        if (!ico) {
            setStatus(i18n.emptyIco || 'Zadej IČO.', '#b32d2e');
            icoInput.focus();
            return;
        }

        button.disabled = true;
        setStatus(i18n.loading || 'Načítám…', '#555');

        try {
            const body = new URLSearchParams();
            body.set('action', 'wp_cookie_consent_ares_lookup');
            body.set('nonce', cfg.nonce || '');
            body.set('ico', ico);

            const res = await fetch(cfg.ajaxUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: body.toString(),
            });
            const data = await res.json();

            if (!data || !data.success) {
                const msg = (data && data.data && data.data.message) || i18n.error || 'Chyba.';
                setStatus(msg, '#b32d2e');
                return;
            }

            if (data.data.name && nameInput) nameInput.value = data.data.name;
            if (data.data.address && addressInput) addressInput.value = data.data.address;
            if (dicInput) dicInput.value = data.data.dic || '';
            setStatus(i18n.success || 'Načteno.', '#2e7d32');
        } catch (e) {
            setStatus(i18n.error || 'Chyba.', '#b32d2e');
        } finally {
            button.disabled = false;
        }
    });
})();
