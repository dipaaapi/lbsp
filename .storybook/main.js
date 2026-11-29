/** @type { import('@storybook/html-vite').StorybookConfig } */
const config = {
  stories: ['../resources/stories/**/*.mdx', '../resources/stories/**/*.stories.@(js|ts)'],
  addons: ['@storybook/addon-docs', '@storybook/addon-a11y'],
  framework: {
    name: '@storybook/html-vite',
    // Own Vite config so the laravel-vite-plugin from the root config is not loaded.
    options: { builder: { viteConfigPath: '.storybook/vite.config.js' } },
  },
  staticDirs: ['../public'],
};
export default config;
