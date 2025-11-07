import './bootstrap';
import '../css/app.scss';

import { createInertiaApp } from '@inertiajs/react';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createRoot } from 'react-dom/client';

import type { ComponentType } from 'react';
import ExampleWidget from './widgets/ExampleWidget';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

const inertiaRoot = document.getElementById('app');

if (inertiaRoot && inertiaRoot.hasAttribute('data-page')) {
    createInertiaApp({
        title: (title) => title ? `${title} - ${appName}` : appName,
        resolve: (name) => resolvePageComponent(`./pages/${name}.tsx`, import.meta.glob('./pages/**/*.tsx')),
        setup({ el, App, props }) {
            const root = createRoot(el);

            root.render(<App {...props} />);
        },
        progress: {
            color: '#4B5563',
        },
    });
}

const widgetRegistry: Record<string, ComponentType<Record<string, unknown>>> = {
    ExampleWidget,
};

const mountBladeWidgets = () => {
    document
        .querySelectorAll<HTMLElement>('[data-react-component]')
        .forEach((element) => {
            if (element.dataset.reactBootstrapped === 'true') {
                return;
            }

            const componentName = element.dataset.reactComponent;

            if (!componentName) {
                return;
            }

            const Component = widgetRegistry[componentName];

            if (!Component) {
                console.warn(`Unknown React widget "${componentName}".`);
                return;
            }

            const propsPayload = element.dataset.reactProps;
            let props: Record<string, unknown> = {};

            if (propsPayload) {
                try {
                    props = JSON.parse(propsPayload);
                } catch (error) {
                    console.error(`Failed to parse props for "${componentName}".`, error);
                }
            }

            const root = createRoot(element);
            root.render(<Component {...props} />);

            element.dataset.reactBootstrapped = 'true';
        });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mountBladeWidgets, { once: true });
} else {
    mountBladeWidgets();
}

document.addEventListener('inertia:finish', mountBladeWidgets);
