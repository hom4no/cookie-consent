<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<div id="wp-cookie-consent-document" class="wp-cookie-consent-document cookie-statement">
    <p><i>Tento dokument o používání souborů cookies byl naposledy aktualizován dne <?php echo date('j. n. Y'); ?> a je určen pro návštěvníky z Evropského hospodářského prostoru.</i><br></p>

    <h2>1. Úvodní informace</h2>
    <p>Naše internetové stránky <a href="<?php echo home_url(); ?>"><?php echo home_url(); ?></a> (dále jen „web") využívají soubory cookies a podobné technologie pro zajištění funkčnosti a analýzu návštěvnosti. V textu níže vysvětlujeme, jaké technologie používáme a proč.</p>

    <h2>2. Co jsou to cookies?</h2>
    <p>Cookies jsou malé textové soubory, které webové stránky ukládají do vašeho počítače nebo mobilního zařízení při jejich prohlížení. Díky těmto souborům si web na určitou dobu pamatuje vaše preference a úkony (například obsah košíku, přihlášení, jazyk), takže je nemusíte zadávat znovu.</p>

    <h2>3. Kategorie cookies</h2>
    <p class="subtitle">3.1 Nezbytné (technické) cookies</p>
    <p>Tyto cookies jsou klíčové pro správné fungování webu. Zajišťují základní funkce, jako je navigace na stránce nebo uchování obsahu nákupního košíku. Bez těchto cookies by web nemohl správně fungovat, proto je ukládáme automaticky a není k nim vyžadován váš souhlas.</p>

    <p class="subtitle">3.2 Analytické cookies</p>
    <p>Analytické nástroje nám pomáhají pochopit, jak návštěvníci náš web používají. Zaznamenávají pohyb po stránce, klikání a chování uživatelů. Tyto informace nám slouží k vylepšování obsahu a uživatelské přívětivosti webu. K jejich použití potřebujeme váš souhlas.</p>

    <h2>4. Přehled používaných cookies</h2>
    <div id="cookies-overview">

        <div class="wp-cc-cookie-section">
            <div class="wp-cc-section-header">
                <h4>Technické cookies (WooCommerce)</h4>
                <span class="wp-cc-badge wp-cc-badge-necessary">Nezbytně nutné</span>
            </div>
            <table class="wp-cc-cookie-table">
                <thead>
                    <tr>
                        <th>Název cookie</th>
                        <th>Expirace</th>
                        <th>Popis</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><code>cc_cookie</code></td>
                        <td>1 rok</td>
                        <td>Ukládá souhlas uživatele s používáním cookies.</td>
                    </tr>
                    <tr>
                        <td><code>woocommerce_cart_hash</code></td>
                        <td>Session</td>
                        <td>WooCommerce: Hash košíku pro správu nákupního košíku.</td>
                    </tr>
                    <tr>
                        <td><code>woocommerce_items_in_cart</code></td>
                        <td>Session</td>
                        <td>WooCommerce: Počet položek v košíku.</td>
                    </tr>
                    <tr>
                        <td><code>wp_woocommerce_session_*</code></td>
                        <td>Session</td>
                        <td>WooCommerce: Session cookie pro správu relace a obsahu košíku.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="wp-cc-cookie-section">
            <div class="wp-cc-section-header">
                <h4>Analytické cookies (Microsoft Clarity)</h4>
                <span class="wp-cc-badge wp-cc-badge-analytics">Analytické</span>
            </div>
            <table class="wp-cc-cookie-table">
                <thead>
                    <tr>
                        <th>Název cookie</th>
                        <th>Expirace</th>
                        <th>Popis</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><code>_clck</code></td>
                        <td>1 rok</td>
                        <td>Microsoft Clarity: Ukládá ID uživatele a preference pro záznamy sessions.</td>
                    </tr>
                    <tr>
                        <td><code>_clsk</code></td>
                        <td>1 den</td>
                        <td>Microsoft Clarity: Spojuje více zobrazení stránek do jedné session.</td>
                    </tr>
                    <tr>
                        <td><code>CLID</code></td>
                        <td>1 rok</td>
                        <td>Microsoft Clarity: Identifikuje uživatele při první návštěvě webu.</td>
                    </tr>
                    <tr>
                        <td><code>ANONCHK</code></td>
                        <td>10 min</td>
                        <td>Microsoft Clarity: Ověřuje dostupnost cookies v prohlížeči.</td>
                    </tr>
                    <tr>
                        <td><code>MR</code></td>
                        <td>7 dní</td>
                        <td>Microsoft Clarity: Měření využívání webu pro interní analytiku.</td>
                    </tr>
                    <tr>
                        <td><code>MUID</code></td>
                        <td>1 rok</td>
                        <td>Microsoft: Identifikuje unikátní prohlížeče napříč Microsoft weby.</td>
                    </tr>
                    <tr>
                        <td><code>SM</code></td>
                        <td>Session</td>
                        <td>Microsoft: Synchronizuje MUID cookie napříč Microsoft doménami.</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

    <h2>5. Váš souhlas a nastavení</h2>
    <p>Při první návštěvě našeho webu se vám zobrazí lišta s nastavením cookies. Zde si můžete vybrat, které kategorie povolíte. Nezbytné cookies jsou povoleny vždy.</p>
    <p>Pro nastavení souborů cookies <a href="#" data-cc="show-preferencesModal">klikněte sem.</a></p>

    <h2>6. Kontaktní údaje</h2>
    <p>V případě dotazů nás prosím kontaktujte:</p>
    <?php
    $wp_cc_company_name    = get_option( 'wp_cookie_consent_company_name', '' );
    $wp_cc_company_address = get_option( 'wp_cookie_consent_company_address', '' );
    $wp_cc_company_ico     = get_option( 'wp_cookie_consent_company_ico', '' );
    $wp_cc_company_dic     = get_option( 'wp_cookie_consent_company_dic', '' );
    $wp_cc_company_email   = get_option( 'wp_cookie_consent_contact_email', '' );
    $wp_cc_company_phone   = get_option( 'wp_cookie_consent_company_phone', '' );
    ?>
    <p>
        <?php if ( $wp_cc_company_name ) : ?>
            <strong><?php echo esc_html( $wp_cc_company_name ); ?></strong><br>
        <?php endif; ?>
        <?php if ( $wp_cc_company_address ) : ?>
            <?php echo esc_html( $wp_cc_company_address ); ?><br>
        <?php endif; ?>
        <?php if ( $wp_cc_company_ico ) : ?>
            IČO: <?php echo esc_html( $wp_cc_company_ico ); ?><?php echo $wp_cc_company_dic ? ', DIČ: ' . esc_html( $wp_cc_company_dic ) : ''; ?><br>
        <?php elseif ( $wp_cc_company_dic ) : ?>
            DIČ: <?php echo esc_html( $wp_cc_company_dic ); ?><br>
        <?php endif; ?>
        Web: <a href="<?php echo esc_url( home_url() ); ?>"><?php echo esc_html( home_url() ); ?></a><br>
        <?php if ( $wp_cc_company_email ) : ?>
            E-mail: <a href="mailto:<?php echo esc_attr( $wp_cc_company_email ); ?>"><?php echo esc_html( $wp_cc_company_email ); ?></a><br>
        <?php endif; ?>
        <?php if ( $wp_cc_company_phone ) : ?>
            Telefon: <a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $wp_cc_company_phone ) ); ?>"><?php echo esc_html( $wp_cc_company_phone ); ?></a>
        <?php endif; ?>
    </p>
</div>
