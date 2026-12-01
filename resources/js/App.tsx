import "@/echo"; // Initialize Laravel Echo for real-time
import { ThemeProvider } from "@/hooks/use-theme";
import { canAttemptPreloadRecovery, dispatchAppUpdateAvailable, hasActiveUserWork, PRELOAD_RECOVERY_STORAGE_KEY } from "@/lib/app-update";
import { resolveInertiaPage, type InertiaPageModule, type InertiaPageModules } from "@/lib/inertia-page-resolver";
import { createInertiaApp, router } from "@inertiajs/react";
import { createRoot, hydrateRoot } from "react-dom/client";
import "./bootstrap"; // Initialize Axios

declare global {
    interface Window {
        appName?: string;
    }
}

// Existing users can keep their saved views and recover drafts after upgrading.
for (const storageName of ["localStorage", "sessionStorage"] as const) {
    try {
        const storage = window[storageName];
        for (const oldKey of Object.keys(storage)) {
            if (!/^koakademy[.:_]/.test(oldKey)) continue;
            const newKey = oldKey.replace(/^koakademy/, "bduhub");
            const value = storage.getItem(oldKey);
            if (value !== null && storage.getItem(newKey) === null) {
                storage.setItem(newKey, value);
            }
            storage.removeItem(oldKey);
        }
    } catch {
        // Browsers can disable storage or reject writes when the quota is full.
    }
}

window.addEventListener("vite:preloadError", (event) => {
    event.preventDefault();

    if (hasActiveUserWork()) {
        dispatchAppUpdateAvailable({ source: "preload-error" });
        return;
    }

    const now = Date.now();
    let lastAttempt: number | null = null;

    try {
        const stored = window.sessionStorage.getItem(PRELOAD_RECOVERY_STORAGE_KEY);
        lastAttempt = stored ? Number(stored) : null;
    } catch {
        lastAttempt = null;
    }

    if (canAttemptPreloadRecovery(now, lastAttempt)) {
        try {
            window.sessionStorage.setItem(PRELOAD_RECOVERY_STORAGE_KEY, String(now));
        } catch {
            // Continue with single recovery reload even when storage is unavailable.
        }

        window.location.reload();
        return;
    }

    dispatchAppUpdateAvailable({ source: "preload-error" });
});

const appPages: InertiaPageModules = import.meta.glob<InertiaPageModule>("./pages/**/*.tsx");
const modulePages: InertiaPageModules = {
    ...import.meta.glob<InertiaPageModule>("../../Modules/**/resources/assets/js/Pages/**/*.tsx"),
    ...import.meta.glob<InertiaPageModule>("../../vendor/*/*/resources/assets/js/Pages/**/*.tsx"),
};

createInertiaApp({
    id: "app",
    title: (title) => {
        // Use dynamic appName from shared props, fallback to VITE_APP_NAME
        const envAppName = import.meta.env.VITE_APP_NAME;
        const appName = window.appName || envAppName || "BDUHub";
        return title ? `${title} - ${appName}` : appName;
    },
    resolve: (name) => resolveInertiaPage(name, appPages, modulePages),
    setup({ el, App, props }) {
        router.on("navigate", ({ detail }) => {
            const branding = detail.page.props.branding as { currency?: string } | undefined;
            const meta = document.querySelector<HTMLMetaElement>('meta[name="currency"]');
            if (meta && branding?.currency) meta.content = branding.currency;
        });
        router.on("start", () => document.documentElement.classList.add("is-navigating"));
        router.on("finish", () => document.documentElement.classList.remove("is-navigating"));

        const inertiaApp = (
            <ThemeProvider defaultTheme="system" storageKey="ui-theme" colorStorageKey="ui-color-theme">
                <App {...props} />
            </ThemeProvider>
        );

        if (el.hasChildNodes()) {
            hydrateRoot(el, inertiaApp);
            return;
        }

        createRoot(el).render(inertiaApp);
    },
    progress: {
        color: "#4B5563",
    },
}).then();
