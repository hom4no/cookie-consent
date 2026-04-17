# Cookie Consent — WordPress plugin

WordPress plugin pro správu souhlasu s cookies postavený na [CookieConsent v3 od Orest Bidy](https://github.com/orestbida/cookieconsent). Banner s cloud layoutem, admin nastavení (primární barva, stránka zásad, kontaktní e-mail) a shortcode `[cookie_policy]` pro vygenerovanou stránku zásad cookies.

## Obsah

```
wp-cookie-consent.php                  hlavní soubor, enqueue, admin nastavení, shortcode
assets/
├── cookieconsent-config.js            konfigurace banneru (kategorie, překlady)
├── cookieconsent.css                  vendor styly CookieConsent v3
└── style.css                          vlastní úpravy vzhledu
includes/
└── cookie-policy-content.php          HTML šablona stránky zásad
AGENTS.md                              návod pro AI agenty na úpravy per-site
```

## Funkce

- **Banner** s cloud layoutem, pozice bottom center, zjemněný stín
- **Admin nastavení** (*Settings → Cookie Consent*):
  - Stránka se zásadami cookies (dropdown WordPress stránek)
  - Kontaktní e-mail
  - Primární barva (color picker, hover varianta se počítá automaticky)
- **Shortcode `[cookie_policy]`** vykreslí stránku zásad cookies s přehledem používaných služeb
- **Tři kategorie cookies**: necessary (vždy aktivní), analytics, marketing
- **Čeština** jako výchozí jazyk

## Použití

1. Aktivuj plugin v *wp-admin → Plugins*
2. Nastav *Settings → Cookie Consent*:
   - Vyber stránku, na které je shortcode `[cookie_policy]`
   - Nastav kontaktní e-mail
   - Vyber primární barvu tlačítek
3. Vytvoř stránku (např. "Zásady cookies") a vlož do ní shortcode `[cookie_policy]`
4. Přizpůsob obsah pro svůj web — viz [AGENTS.md](AGENTS.md)

## Přizpůsobení per-site

Plugin neobsahuje admin UI pro výběr služeb (GA4, Hotjar, Meta Pixel…). Obsah stránky zásad cookies a `autoClear` cookies se upravuje přímo v kódu. Kompletní referenci s copy-paste bloky pro běžné služby najdeš v [AGENTS.md](AGENTS.md).

Níže jsou **přímo použitelné prompty** pro AI agenta (Claude Code / Cursor / Copilot), který umí editovat soubory v projektu.

### 1) Prompt — připrav zásady a zablokuj skripty

Zkopíruj, doplň údaje o firmě a službách a pošli agentovi:

```
Nastav plugin wp-cookie-consent pro tento web podle AGENTS.md.

Firma:
- Název: {NÁZEV FIRMY}
- Adresa: {ULICE, MĚSTO}
- Web: {https://...}
- E-mail: {info@...}
- Telefon: {+420 ...}

Používané služby (zaškrtni jen ty relevantní):
- [ ] WooCommerce (nezbytné)
- [ ] Microsoft Clarity
- [ ] Google Analytics 4
- [ ] Hotjar
- [ ] Meta / Facebook Pixel
- [ ] Google Ads
- [ ] LinkedIn Insight
- [ ] TikTok Pixel
- [ ] Jiné: {...}

Úkoly:
1. Uprav includes/cookie-policy-content.php — aktualizuj kontakty v sekci 6
   a v sekci 4 nech jen bloky wp-cc-cookie-section odpovídající zaškrtnutým službám.
2. Uprav assets/cookieconsent-config.js — v categories.<kategorie>.autoClear.cookies
   nech jen cookies odpovídající zaškrtnutým službám.
3. Pokud některý skript pluginu / theme loaduje tracking handle přes wp_enqueue_script,
   přidej script_loader_tag filtr dle AGENTS.md sekce „Skripty registrované přes wp_enqueue_script".
4. Na konci shrň, které skripty si musím ručně vložit do theme nebo GTM
   (viz druhý prompt).
```

### 2) Prompt — jak vložit tracking skript

Po prvním kroku (nebo kdykoliv samostatně) použij tento prompt, když potřebuješ přidat tracking skript do theme:

```
Potřebuju vložit tracking skript pro {SLUŽBU, např. "Google Analytics 4 s ID G-XXXXX"}
do tohoto webu tak, aby se nespustil bez souhlasu uživatele.

Napiš mi:
1. Přesný kód skriptu (včetně type="text/plain" a data-category="...")
2. Kam v theme ho vložit (soubor + hook, např. wp_head / functions.php)
3. Jak ověřit v DevTools, že je skript skutečně blokovaný do souhlasu
4. Pokud služba potřebuje víc cookies než je teď v tabulce, navrhni doplnění
   do cookie-policy-content.php i autoClear.cookies.

Řiď se AGENTS.md sekcí „Jak správně blokovat/odblokovat skripty služeb".
```

> **Pozn.:** Oba prompty spoléhají na to, že si agent načte `AGENTS.md` v tomto adresáři.

## Požadavky

- WordPress 6.0+
- PHP 7.4+

## Autor

designee.cz
