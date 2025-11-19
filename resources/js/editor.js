import grapesjs from 'grapesjs';
import presetWebpage from 'grapesjs-preset-webpage';

import 'grapesjs/dist/css/grapes.min.css';

window.gjsInstances = window.gjsInstances || {};

window.initGrapesJS = (id) => {
    const container = document.getElementById(id);
    const textarea = document.getElementById(id + '-textarea');

    if (!container || !textarea) return;
    if (window.gjsInstances[id]) return;

    const editor = grapesjs.init({
        container: `#${id}`,
        storageManager: false,
        fromElement: true,

        plugins: [presetWebpage],
        pluginsOpts: {
            [presetWebpage]: {}
        }
    });

    editor.setComponents(textarea.value || '');

    editor.on('change', () => {
        const html = editor.getHtml();
        const css = editor.getCss();

        textarea.value = html + `<style>${css}</style>`;
        textarea.dispatchEvent(new Event('input', { bubbles: true }));
        textarea.dispatchEvent(new Event('change', { bubbles: true }));
    });

    window.gjsInstances[id] = editor;
};
