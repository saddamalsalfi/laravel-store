/**
 * We'll load the axios HTTP library which allows us to easily issue requests
 * to our Laravel back-end. This library automatically handles sending the
 * CSRF token as a header based on the value of the "XSRF" token cookie.
 */
import axios from "axios";
window.axios = axios;
window.axios.defaults.headers.common["X-Requested-With"] = "XMLHttpRequest";

window.axios.interceptors.request.use((config) => {
    const requestUrl = String(config?.url ?? "");

    const isApiRequest = /(^\/?api\/)|(^https?:\/\/[^/]+\/api\/)/i.test(requestUrl);

    if (! isApiRequest) {
        return config;
    }

    const currentLocale = document.documentElement?.getAttribute("lang")
        || document.querySelector('meta[http-equiv="content-language"]')?.getAttribute("content");

    if (! currentLocale) {
        return config;
    }

    if (/[?&]locale=/.test(requestUrl)) {
        return config;
    }

    if (config.params instanceof URLSearchParams) {
        if (! config.params.has("locale")) {
            config.params.set("locale", currentLocale);
        }

        return config;
    }

    config.params = config.params ?? {};

    if (! Object.prototype.hasOwnProperty.call(config.params, "locale")) {
        config.params.locale = currentLocale;
    }

    return config;
});

export default {
    install(app) {
        app.config.globalProperties.$axios = axios;
    },
};
