import { mountCadViewer } from 'cad-blueprint/viewer';

export default function cadViewerComponent({ state = null, options = {} }) {
    // Вне объекта Alpine: реактивный прокси ломает и замедляет работу с документом.
    let viewer = null;
    let drawn = null;

    const key = (data) => (typeof data === 'string' ? data : JSON.stringify(data ?? null));

    return {
        message: null,
        init() {
            if (!options.statePath) {
                this.draw(state);
                return;
            }
            const read = () => this.$wire.get(options.statePath);
            this.draw(read());
            this.$watch(read, (next) => this.draw(next));
        },
        draw(data) {
            const next = key(data);
            if (next === drawn) return;
            drawn = next;
            if (!data || data.length === 0) {
                this.clear(options.messages?.empty);
                return;
            }
            try {
                // Livewire отдаёт прокси, документу нужен обычный объект
                const source = typeof data === 'string' ? data : JSON.parse(next);
                if (viewer) viewer.setDocument(source, { keepView: true });
                else this.mount(source);
                this.message = null;
            } catch (error) {
                console.error('[filament-cad-blueprint]', error);
                this.clear(options.messages?.error);
            }
        },
        mount(source) {
            viewer = mountCadViewer(this.$refs.canvas, source, {
                toolbar: options.toolbar ?? true,
                background: options.background ?? 'transparent',
                paper: options.paper ?? '#ffffff',
                fitMargin: options.fitMargin ?? 16,
            });
            viewer.on((e) => {
                if (e.type === 'select' && e.id && this.$wire) {
                    this.$wire.dispatch('cad-object-selected', { id: e.id, layer: e.layer, point: e.point });
                }
            });
        },
        clear(message = null) {
            viewer?.destroy();
            viewer = null;
            this.$refs.canvas?.replaceChildren();
            this.message = message;
        },
        destroy() {
            viewer?.destroy();
            viewer = null;
        },
    };
}

if (typeof window !== 'undefined') {
    window.cadViewerComponent = cadViewerComponent;
}
