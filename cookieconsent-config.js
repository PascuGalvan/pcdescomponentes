import 'https://cdn.jsdelivr.net/gh/orestbida/cookieconsent@3.1.0/dist/cookieconsent.umd.js';

CookieConsent.run({
    guiOptions: {
        consentModal: {
            layout: "box",
            position: "bottom left",
            equalWeightButtons: true,
            flipButtons: false
        },
        preferencesModal: {
            layout: "bar wide",
            position: "left",
            equalWeightButtons: true,
            flipButtons: false
        }
    },
    categories: {
        necessary: {
            readOnly: true
        },
        functionality: {},
        analytics: {},
        marketing: {}
    },
    language: {
        default: "es",
        autoDetect: "browser",
        translations: {
            es: {
                consentModal: {
                    title: "Esta página web usa cookies",
                    description: "Las cookies en este sitio web se utilizan para adaptar el contenido y los anuncios a tus intereses, habilitar funciones de redes sociales y evaluar el tráfico. Asimismo, compartimos datos sobre tu actividad en el sitio con nuestros socios de redes sociales, publicidad y análisis web, quienes pueden combinar esta información con otros datos que ya posean o que hayan obtenido a través de tu uso de sus servicios.",
                    acceptAllBtn: "Aceptar todo",
                    acceptNecessaryBtn: "Rechazar todo",
                    showPreferencesBtn: "Gestionar preferencias",
                    footer: "<a href=\"#link\">Política de privacidad</a>\n<a href=\"#link\">Términos y condiciones</a>"
                },
                preferencesModal: {
                    title: "Preferencias de Consentimiento",
                    acceptAllBtn: "Aceptar todo",
                    acceptNecessaryBtn: "Rechazar todo",
                    savePreferencesBtn: "Guardar preferencias",
                    closeIconLabel: "Cerrar modal",
                    serviceCounterLabel: "Servicios",
                    sections: [
                        {
                            title: "Uso de Cookies",
                            description: "Las cookies en este sitio web se utilizan para adaptar el contenido y los anuncios a tus intereses, habilitar funciones de redes sociales y evaluar el tráfico. Asimismo, compartimos datos sobre tu actividad en el sitio con nuestros socios de redes sociales, publicidad y análisis web, quienes pueden combinar esta información con otros datos que ya posean o que hayan obtenido a través de tu uso de sus servicios."
                        },
                        {
                            title: "Cookies Estrictamente Necesarias <span class=\"pm__badge\">Siempre Habilitado</span>",
                            description: "Son imprescindibles para que el sitio funcione correctamente, permitiendo la navegación y el acceso a áreas seguras.",
                            linkedCategory: "necessary"
                        },
                        {
                            title: "Cookies de Funcionalidad",
                            description: "Mejoran tu experiencia recordando tus preferencias (idioma, región, ajustes personalizados).",
                            linkedCategory: "functionality"
                        },
                        {
                            title: "Cookies Analíticas",
                            description: "Recogen datos sobre cómo interactúas con el sitio para ayudarnos a optimizar su rendimiento y contenido.",
                            linkedCategory: "analytics"
                        },
                        {
                            title: "Cookies Publicitarias",
                            description: "Permiten mostrar anuncios relevantes según tus intereses y medir la efectividad de nuestras campañas.",
                            linkedCategory: "marketing"
                        },
                        {
                            title: "Más información",
                            description: "Para cualquier consulta relacionada con nuestra política de cookies y tus opciones, por favor <a class=\"cc__link\" href=\"#pcdescomponentes.com\">contáctanos.</a>."
                        }
                    ]
                }
            }
        }
    }
});