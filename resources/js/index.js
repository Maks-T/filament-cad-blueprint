import { defineCadViewer } from 'cad-blueprint/viewer';

// Своё имя тега: на странице может быть <cad-viewer> другой версии
const TAG = 'filament-cad-viewer';

defineCadViewer(TAG);

const contains = (entities, id) => entities.some((e) => e.id === id || (e.entities && contains(e.entities, id)));
const panelTheme = () => (document.documentElement.classList.contains('dark') ? 'dark' : 'light');

function readPlotStyle(style) {
    if (!style?.ctb) return style ?? null;
    return Uint8Array.from(atob(style.ctb), (c) => c.charCodeAt(0));
}

export default function cadViewerComponent({ state = null, options = {} }) {
    // Вне объекта Alpine: реактивный прокси ломает и замедляет работу с документом.
    let element = null;
    let observer = null;
    let drawn;

    return {
        init() {
            element = document.createElement(TAG);
            // В форме высоту задаёт обёртка
            element.style.cssText = 'height:100%;min-height:0';
            const attributes = {
                toolbar: options.toolbar ?? 'full',
                background: options.background ?? 'transparent',
                paper: options.paper ?? '#ffffff',
                'fit-margin': options.fitMargin ?? 16,
                lang: options.locale ?? 'en',
                theme: options.theme === 'auto' ? panelTheme() : (options.theme ?? 'light'),
            };
            for (const [name, value] of Object.entries(attributes)) element.setAttribute(name, value);
            element.messages = Object.fromEntries(Object.entries(options.messages ?? {}).filter(([, text]) => text));
            try {
                element.plotStyle = readPlotStyle(options.plotStyle);
            } catch (error) {
                // Испорченная таблица печати не повод прятать сам чертёж
                console.error('[filament-cad-blueprint]', error);
            }
            element.addEventListener('cad-select', ({ detail: { id, layer, point } }) => {
                if (id && this.$wire) this.$wire.dispatch('cad-object-selected', { id, layer, point });
            });

            if (options.theme === 'auto') {
                let current = panelTheme();
                observer = new MutationObserver(() => {
                    if (panelTheme() === current) return; // тему чертежа могли переключить вручную
                    current = panelTheme();
                    element.theme = current;
                });
                observer.observe(document.documentElement, { attributeFilter: ['class'] });
            }

            const read = () => (options.statePath ? this.$wire.get(options.statePath) : state);
            this.draw(read());
            this.$refs.canvas.append(element);
            if (options.statePath) this.$watch(read, (next) => this.draw(next));
        },
        draw(data) {
            const next = typeof data === 'string' ? data : JSON.stringify(data ?? null);
            if (next === drawn) return;
            drawn = next;
            // Livewire отдаёт прокси, документу нужен обычный объект
            element.data = typeof data === 'string' ? data : JSON.parse(next);
        },
        /** Событие `cad-zoom-to`: `id` детали и, если чертежей несколько, `viewer` с именем поля. */
        zoomTo({ id, viewer = null }) {
            const view = element?.viewer;
            if (!view || id === null || id === undefined || (viewer !== null && viewer !== options.name)) return;
            const part = String(id);
            const sheets = view.document.sheets;
            const current = sheets.find((s) => s.id === view.sheet);
            const sheet = [current, ...sheets].find((s) => contains(s.entities, part));
            if (!sheet) return;
            if (sheet !== current) view.setSheet(sheet.id);
            if (element.zoomTo(part)) this.$root.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
        },
        destroy() {
            observer?.disconnect();
            element?.remove();
            element = null;
        },
    };
}

if (typeof window !== 'undefined') {
    window.cadViewerComponent = cadViewerComponent;
}
