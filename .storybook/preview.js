import '../resources/css/app.css';
import Alpine from 'alpinejs';

if (!window.Alpine) {
  window.Alpine = Alpine;
  Alpine.start();
}

/** @type { import('@storybook/html-vite').Preview } */
const preview = {
  parameters: {
    controls: { matchers: { color: /(background|color)$/i } },
    a11y: { test: 'todo' },
  },
  decorators: [
    (story) => {
      const wrap = document.createElement('div');
      wrap.className = 'font-sans p-4';
      const out = story();
      if (typeof out === 'string') wrap.innerHTML = out;
      else wrap.appendChild(out);
      // Alpine's MutationObserver initialises any x-data once this is mounted.
      return wrap;
    },
  ],
};
export default preview;

