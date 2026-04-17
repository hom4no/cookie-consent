import 'https://cdn.jsdelivr.net/gh/orestbida/cookieconsent@3.1.0/dist/cookieconsent.umd.js';

const wpSettings = window.wpCookieConsentSettings || {};
const policyUrl = wpSettings.policyUrl || '/zasady-cookies-eu/';
const contactEmail = wpSettings.contactEmail || 'info@example.com';

CookieConsent.run({
    guiOptions: {
        consentModal: {
            layout: "cloud",
            position: "bottom center",
            equalWeightButtons: false,
            flipButtons: false
        },
        preferencesModal: {
            layout: "box",
            position: "right",
            equalWeightButtons: false,
            flipButtons: false
        }
    },
    
    categories: {
        necessary: {
            enabled: true,
            readOnly: true
        },
        functionality: {},
        analytics: {
            autoClear: {
                cookies: [
                    { name: "_clck" },
                    { name: "_clsk" },
                    { name: "CLID" },
                    { name: "ANONCHK" },
                    { name: "MR" },
                    { name: "MUID" },
                    { name: "SM" }
                ]
            }
        },
        marketing: {}
    },
    
    language: {
        default: "cs",
        translations: {
            cs: {
                consentModal: {
                    title: "Tento web používá cookies",
                    description: "Používáme soubory cookies, abychom zajistili správné fungování webu, analyzovali návštěvnost a zlepšovali vaši uživatelskou zkušenost.",
                    acceptAllBtn: "Přijmout vše",
                    showPreferencesBtn: "Podrobné nastavení",
                },
                preferencesModal: {
                    title: "Nastavení cookies",
                    acceptAllBtn: "Přijmout vše",
                    acceptNecessaryBtn: "Odmítnout vše",
                    savePreferencesBtn: "Uložit nastavení",
                    closeIconLabel: "Zavřít",
                    serviceCounterLabel: "Služba|Služby",
                    sections: [
                        {
                            title: "Používání cookies",
                            description: `Tyto webové stránky používají soubory cookie k zajištění správné funkce webu a pro analýzu návštěvnosti. Další informace o používání souborů cookies naleznete v našich <a href="${policyUrl}">Zásadách cookies.</a>`
                        },
                        {
                            title: "Nezbytně nutné cookies <span class=\"pm__badge\">Vždy povoleno</span>",
                            description: "Tyto soubory cookie jsou nezbytné pro fungování našich webových stránek (správa košíku, session, ochrana webu) a nelze je vypnout. Zajišťují základní funkce, jako je navigace na stránce, přístup k zabezpečeným sekcím nebo uchování obsahu nákupního košíku.",
                            linkedCategory: "necessary"
                        },
                        {
                            title: "Analytické cookies",
                            description: "Pomáhají nám pochopit, jak návštěvníci interagují s webem, abychom ho mohli vylepšovat. Shromažďují anonymní data o návštěvnosti, zdrojích návštěv a chování uživatelů. Tyto informace nám slouží k vylepšování obsahu a uživatelské přívětivosti webu.",
                            linkedCategory: "analytics"
                        },
                        {
                            title: "Marketingové cookies",
                            description: "Používají se ke sledování návštěvníků napříč webovými stránkami pro zobrazení relevantních reklam. Cílem je zobrazovat reklamy, které jsou pro jednotlivé uživatele relevantní a zajímavé, a tím hodnotnější pro vydavatele a inzerenty třetích stran. Slouží také k měření účinnosti našich reklamních kampaní.",
                            linkedCategory: "marketing"
                        },
                        {
                            title: "Více informací",
                            description: `Máte-li jakékoli dotazy týkající se našich zásad používání souborů cookie, <a class="cc__link" href="mailto:${contactEmail}">kontaktujte nás</a>.`
                        }
                    ]
                }
            }
        }
    }
});