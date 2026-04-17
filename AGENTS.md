# AI Instructions — `wp-cookie-consent`

Tento plugin integruje [CookieConsent v3 od Orest Bidy](https://github.com/orestbida/cookieconsent) do WordPressu a poskytuje shortcode `[cookie_policy]` pro vykreslení stránky se zásadami cookies.

Použij tento návod, když máš **upravit obsah zásad cookies pro konkrétní web** (přidat/odebrat služby, aktualizovat kontakty). Obecné UI úpravy (barvy, texty banneru, layout) se typicky řeší v admin nastavení — viz sekci „Admin nastavení".

---

## Architektura — 3 místa, kde žije obsah

| Soubor | Co obsahuje | Kdy upravit |
|---|---|---|
| `includes/cookie-policy-content.php` | HTML šablona stránky zásad (výstup shortcode `[cookie_policy]`). Sekce úvod, co jsou cookies, kategorie, tabulky cookies, kontakty. | Nové/jiné služby, jiná firma |
| `assets/cookieconsent-config.js` | JS config pro CookieConsent banner — kategorie, `autoClear.cookies`, překlady textů modálů | Nové/jiné služby (aby se cookies skutečně mazaly při odvolání souhlasu) |
| `assets/style.css` | Vzhled banneru i stránky zásad | Změny mimo to, co je v admin options |
| `wp-cookie-consent.php` | Enqueue, shortcode registrace, admin settings page (primární barva, stránka zásad, e-mail) | Nové nastavení, nové shortcody |

**Důležité:** Sekce v šabloně (`cookie-policy-content.php`) a cookies v `autoClear.cookies` (`cookieconsent-config.js`) musí být v **synchronním stavu**. Pokud přidáš službu do šablony, musíš přidat její cookies i do JS configu, jinak se při odvolání souhlasu nesmažou.

---

## Checklist: nasazení na nový web

1. **Kontakt firmy** → *wp-admin → Settings → Cookie Consent → Kontaktní údaje firmy*. Kód šablony nemodifikovat.
2. **Použité služby** → projdi s uživatelem, jaké analytické/marketingové nástroje web skutečně používá (GA4, Hotjar, Clarity, Meta Pixel…). Pro každou:
   - Vlož sekci `<div class="wp-cc-cookie-section">…</div>` do `includes/cookie-policy-content.php` (sekce 4, `<div id="cookies-overview">`)
   - Vlož cookies do `categories.<kategorie>.autoClear.cookies` v `assets/cookieconsent-config.js`
3. **Admin nastavení** → *Settings → Cookie Consent*:
   - Stránka se zásadami cookies (dropdown)
   - Kontaktní e-mail
   - Primární barva (color picker)
4. **Ověření**:
   - Stránka s `[cookie_policy]` zobrazuje správnou firmu a jen relevantní cookies
   - Banner (`studio site status` → otevřít site) se zobrazí a vyjmenované kategorie odpovídají šabloně
   - `studio wp shortcode` / návštěva stránky ověří render

---

## Katalog služeb

Pro každou službu níže je **blok do PHP šablony** (zkopírovat do `<div id="cookies-overview">` v `cookie-policy-content.php`) a **JS snippet** (přidat do `categories.<kategorie>.autoClear.cookies` v `cookieconsent-config.js`).

### Google Analytics 4 (analytické)

**PHP blok:**
```html
<div class="wp-cc-cookie-section">
    <div class="wp-cc-section-header">
        <h4>Analytické cookies (Google Analytics 4)</h4>
        <span class="wp-cc-badge wp-cc-badge-analytics">Analytické</span>
    </div>
    <table class="wp-cc-cookie-table">
        <thead>
            <tr><th>Název cookie</th><th>Expirace</th><th>Popis</th></tr>
        </thead>
        <tbody>
            <tr><td><code>_ga</code></td><td>2 roky</td><td>Google Analytics: Rozlišuje unikátní uživatele.</td></tr>
            <tr><td><code>_ga_*</code></td><td>2 roky</td><td>Google Analytics: Udržuje stav session.</td></tr>
            <tr><td><code>_gid</code></td><td>24 hodin</td><td>Google Analytics: Rozlišuje uživatele (krátkodobě).</td></tr>
        </tbody>
    </table>
</div>
```

**JS:** v `categories.analytics.autoClear.cookies` přidat:
```js
{ name: /^_ga/ },
{ name: "_gid" }
```

### Hotjar (analytické)

**PHP blok:**
```html
<div class="wp-cc-cookie-section">
    <div class="wp-cc-section-header">
        <h4>Analytické cookies (Hotjar)</h4>
        <span class="wp-cc-badge wp-cc-badge-analytics">Analytické</span>
    </div>
    <table class="wp-cc-cookie-table">
        <thead>
            <tr><th>Název cookie</th><th>Expirace</th><th>Popis</th></tr>
        </thead>
        <tbody>
            <tr><td><code>_hjSessionUser_*</code></td><td>1 rok</td><td>Hotjar: ID uživatele napříč sessions.</td></tr>
            <tr><td><code>_hjSession_*</code></td><td>30 min</td><td>Hotjar: Data aktuální session.</td></tr>
            <tr><td><code>_hjAbsoluteSessionInProgress</code></td><td>30 min</td><td>Hotjar: Detekce první stránky session.</td></tr>
            <tr><td><code>_hjIncludedInSessionSample_*</code></td><td>2 min</td><td>Hotjar: Zda je uživatel ve vzorku.</td></tr>
        </tbody>
    </table>
</div>
```

**JS:**
```js
{ name: /^_hj/ }
```

### Microsoft Clarity (analytické)

Už je v šabloně. JS už má odpovídající `autoClear`.

### Meta / Facebook Pixel (marketingové)

**PHP blok:**
```html
<div class="wp-cc-cookie-section">
    <div class="wp-cc-section-header">
        <h4>Marketingové cookies (Meta Pixel)</h4>
        <span class="wp-cc-badge wp-cc-badge-marketing">Marketingové</span>
    </div>
    <table class="wp-cc-cookie-table">
        <thead>
            <tr><th>Název cookie</th><th>Expirace</th><th>Popis</th></tr>
        </thead>
        <tbody>
            <tr><td><code>_fbp</code></td><td>90 dní</td><td>Meta: Identifikuje prohlížeč pro reklamní účely.</td></tr>
            <tr><td><code>fr</code></td><td>90 dní</td><td>Meta: Slouží k zobrazování reklam a měření jejich účinnosti.</td></tr>
        </tbody>
    </table>
</div>
```

**JS:** v `categories.marketing.autoClear.cookies`:
```js
{ name: "_fbp" },
{ name: "fr" }
```

### Google Ads (marketingové)

**PHP blok:**
```html
<div class="wp-cc-cookie-section">
    <div class="wp-cc-section-header">
        <h4>Marketingové cookies (Google Ads)</h4>
        <span class="wp-cc-badge wp-cc-badge-marketing">Marketingové</span>
    </div>
    <table class="wp-cc-cookie-table">
        <thead>
            <tr><th>Název cookie</th><th>Expirace</th><th>Popis</th></tr>
        </thead>
        <tbody>
            <tr><td><code>_gcl_au</code></td><td>90 dní</td><td>Google Ads: Konverze a remarketing.</td></tr>
            <tr><td><code>NID</code></td><td>6 měsíců</td><td>Google: Preference a reklama.</td></tr>
            <tr><td><code>IDE</code></td><td>13 měsíců</td><td>DoubleClick: Měření a cílení reklam.</td></tr>
        </tbody>
    </table>
</div>
```

**JS:**
```js
{ name: "_gcl_au" },
{ name: "NID" },
{ name: "IDE" }
```

### LinkedIn Insight (marketingové)

**PHP blok:**
```html
<div class="wp-cc-cookie-section">
    <div class="wp-cc-section-header">
        <h4>Marketingové cookies (LinkedIn Insight)</h4>
        <span class="wp-cc-badge wp-cc-badge-marketing">Marketingové</span>
    </div>
    <table class="wp-cc-cookie-table">
        <thead>
            <tr><th>Název cookie</th><th>Expirace</th><th>Popis</th></tr>
        </thead>
        <tbody>
            <tr><td><code>li_sugr</code></td><td>90 dní</td><td>LinkedIn: Identifikace návštěvníka.</td></tr>
            <tr><td><code>bcookie</code></td><td>1 rok</td><td>LinkedIn: Identifikátor prohlížeče.</td></tr>
            <tr><td><code>lidc</code></td><td>1 den</td><td>LinkedIn: Směrování datacentra.</td></tr>
            <tr><td><code>UserMatchHistory</code></td><td>30 dní</td><td>LinkedIn: Synchronizace reklamních ID.</td></tr>
        </tbody>
    </table>
</div>
```

**JS:**
```js
{ name: "li_sugr" },
{ name: "bcookie" },
{ name: "lidc" },
{ name: "UserMatchHistory" }
```

### TikTok Pixel (marketingové)

**PHP blok:**
```html
<div class="wp-cc-cookie-section">
    <div class="wp-cc-section-header">
        <h4>Marketingové cookies (TikTok Pixel)</h4>
        <span class="wp-cc-badge wp-cc-badge-marketing">Marketingové</span>
    </div>
    <table class="wp-cc-cookie-table">
        <thead>
            <tr><th>Název cookie</th><th>Expirace</th><th>Popis</th></tr>
        </thead>
        <tbody>
            <tr><td><code>_ttp</code></td><td>13 měsíců</td><td>TikTok: Měření konverzí a cílení reklam.</td></tr>
        </tbody>
    </table>
</div>
```

**JS:**
```js
{ name: "_ttp" }
```

### WooCommerce (nezbytné)

Už je v šabloně. Pokud web **nepoužívá** WooCommerce, sekci odstraň.

### WordPress core — komentáře / přihlášení (nezbytné)

Přidej **jen** pro weby, kde reálně přihlášení / komentáře existují (ne třeba pro one-pager).

```html
<div class="wp-cc-cookie-section">
    <div class="wp-cc-section-header">
        <h4>Technické cookies (WordPress)</h4>
        <span class="wp-cc-badge wp-cc-badge-necessary">Nezbytně nutné</span>
    </div>
    <table class="wp-cc-cookie-table">
        <thead>
            <tr><th>Název cookie</th><th>Expirace</th><th>Popis</th></tr>
        </thead>
        <tbody>
            <tr><td><code>wordpress_logged_in_*</code></td><td>Session / 14 dní</td><td>WordPress: Ověření přihlášeného uživatele.</td></tr>
            <tr><td><code>comment_author_*</code></td><td>1 rok</td><td>WordPress: Předvyplnění údajů v komentářích.</td></tr>
        </tbody>
    </table>
</div>
```

Nezbytné cookies se nemažou přes `autoClear` — není třeba upravovat JS.

---

## Jak správně blokovat/odblokovat skripty služeb

Přidání cookie do tabulky a do `autoClear` **nestačí** — musíš ještě zajistit, aby se samotný tracking skript (GA4, Pixel, Hotjar…) **nespustil dřív, než uživatel dá souhlas**. CookieConsent v3 na to má jednoduchý mechanismus: skripty označené `type="text/plain"` a `data-category="X"` prohlížeč nespustí, dokud knihovna nepotvrdí souhlas pro danou kategorii. Pak je přepíše na `type="text/javascript"` a spustí.

### Vzor — inline skript (např. GA4 snippet v šabloně)

**Špatně** (spustí se vždy):
```html
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-XXXXX');
</script>
```

**Správně** (spustí se až po souhlasu s `analytics`):
```html
<script type="text/plain" data-category="analytics">
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-XXXXX');
</script>
```

### Vzor — externí skript

```html
<script type="text/plain" data-category="analytics"
        src="https://www.googletagmanager.com/gtag/js?id=G-XXXXX"></script>
```

### Mapování služeb na kategorie

| Služba | `data-category` |
|---|---|
| Google Analytics 4, Google Tag Manager (pokud jen analytics) | `analytics` |
| Hotjar, Microsoft Clarity | `analytics` |
| Meta Pixel, Google Ads, LinkedIn Insight, TikTok Pixel | `marketing` |
| Chat/widget s remember-me funkcí | `functionality` |

Když používáš GTM a zároveň přes něj loaduješ marketingové tagy, bezpečnější je GTM blokovat jako `marketing` nebo řídit consent přes built-in Consent Mode.

### Skripty registrované přes `wp_enqueue_script` (pluginy, WooCommerce addon-y)

WordPress sám nedovolí změnit `type`, takže je třeba zahákovat `script_loader_tag` a daný `handle` přepsat na `text/plain` s `data-category`. Když ho potřebuješ, přidej do `wp-cookie-consent.php`:

```php
function wp_cookie_consent_block_enqueued_scripts( $tag, $handle, $src ) {
    $marketing_handles = array(
        // např. 'wfco-utm-tracking-js'
    );

    $analytics_handles = array(
        // např. 'my-ga4-handle'
    );

    if ( in_array( $handle, $marketing_handles, true ) ) {
        $tag = str_replace( '<script ', '<script type="text/plain" data-category="marketing" ', $tag );
    }

    if ( in_array( $handle, $analytics_handles, true ) ) {
        $tag = str_replace( '<script ', '<script type="text/plain" data-category="analytics" ', $tag );
    }

    return $tag;
}
add_filter( 'script_loader_tag', 'wp_cookie_consent_block_enqueued_scripts', 10, 3 );
```

Jak zjistit handle: `studio wp eval 'global $wp_scripts; print_r( array_keys( $wp_scripts->registered ) );'`, nebo View Source a hledat `id="xxx-js"`.

### Co **nedělat**

- Nepřidávej tracking skript do `functions.php` theme bez `type="text/plain"` — spustí se bez ohledu na souhlas.
- Nepoužívej `wp_head` inline print bez blokování — stejný problém.
- Pokud skript načítá plugin, který neznáš, nejprve zjisti handle a zablokuj přes `script_loader_tag`, místo obcházení přes `remove_action`.

### Ověření, že skript je opravdu zablokovaný

1. Otevřít web v incognito (žádný souhlas)
2. DevTools → Network → filtr `google-analytics` / `hotjar` / `clarity` / `facebook` — nesmí tam být žádný request
3. V banneru kliknout „Přijmout vše"
4. Stejný filtr — teď se requesty objeví

---

## Admin nastavení (co lze řešit bez editace kódu)

Tyto hodnoty se nastavují v *wp-admin → Settings → Cookie Consent* a **není třeba upravovat kód**:

| Nastavení | Option key | Kde se projeví |
|---|---|---|
| Stránka se zásadami cookies | `wp_cookie_consent_policy_page_id` | Odkaz v sekci „Používání cookies" v preferences modalu |
| Kontaktní e-mail | `wp_cookie_consent_contact_email` | Preferences modal + kontakty na stránce zásad |
| Název společnosti | `wp_cookie_consent_company_name` | Kontakty na stránce zásad |
| Adresa | `wp_cookie_consent_company_address` | Kontakty na stránce zásad |
| IČO | `wp_cookie_consent_company_ico` | Kontakty na stránce zásad (+ tlačítko „Načíst z ARES") |
| DIČ | `wp_cookie_consent_company_dic` | Kontakty na stránce zásad (vyplní se z ARES) |
| Telefon | `wp_cookie_consent_company_phone` | Kontakty na stránce zásad |
| Primární barva | `wp_cookie_consent_primary_color` | CSS var `--cc-btn-primary-bg` + hover |

Pokud uživatel chce změnit jednu z těchto hodnot, **navigaj ho do admin UI, nenaupravuj přímo kód**.

---

## Konvence (pro konzistentní úpravy)

- **Každá služba = jedna `wp-cc-cookie-section`** v šabloně (ne slučovat víc služeb do jedné tabulky).
- **Badge třídy**: `wp-cc-badge-necessary`, `wp-cc-badge-analytics`, `wp-cc-badge-marketing`.
- **Datum aktualizace** na řádku 2 šablony se generuje `date('j. n. Y')` — **neměnit na statické**, aktualizuje se samo.
- **Domény**: `home_url()` v PHP a `window.location.origin` v JS. **Nehardcode-uj** konkrétní domény.
- **Cookies v `autoClear`** musí odpovídat názvům v tabulkách v šabloně — jinak se při odvolání souhlasu nesmažou. Když přidáš řádek do tabulky, **přidej i do JS**.
- **Překlady textů banneru** (title, description, buttons) jsou v `cookieconsent-config.js` pod `language.translations.cs` — jazyk projektu je čeština.
- Shortcode: `[cookie_policy]`.

---

## Časté požadavky — rychlé mapování

| Uživatel chce… | Uprav |
|---|---|
| Přidat GA4 / Hotjar / Meta Pixel | Katalog výše — PHP blok + JS snippet |
| Změnit firmu / kontakt | Admin → Cookie Consent → Kontaktní údaje firmy (ne kód) |
| Změnit primární barvu | Admin → Cookie Consent (ne kód) |
| Změnit stránku, na kterou míří „Zásady cookies" | Admin → Cookie Consent (ne kód) |
| Změnit texty banneru (title, tlačítka) | `cookieconsent-config.js` → `language.translations.cs` |
| Změnit layout banneru (cloud/box/bar, pozice) | `cookieconsent-config.js` → `guiOptions` |
| Upravit vzhled stránky zásad (typografie, barvy sekcí) | `assets/style.css` |
