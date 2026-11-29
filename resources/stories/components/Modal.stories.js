// Mirrors resources/views/components/modal.blade.php (Alpine.js, open-modal / close-modal events)
const widths = { sm: 'sm:max-w-sm', md: 'sm:max-w-md', lg: 'sm:max-w-lg', xl: 'sm:max-w-xl', '2xl': 'sm:max-w-2xl' };

export default {
  title: 'Components/Modal',
  tags: ['autodocs'],
  render: ({ maxWidth }) => `
<button class="inline-flex items-center px-4 py-2 bg-red-600 rounded-md font-semibold text-xs text-white uppercase tracking-widest"
        x-data @click="$dispatch('open-modal', 'demo')">Open modal</button>
<div x-data="{ show: false }"
     x-on:open-modal.window="$event.detail == 'demo' ? show = true : null"
     x-on:close-modal.window="$event.detail == 'demo' ? show = false : null"
     x-on:keydown.escape.window="show = false"
     x-show="show" style="display:none" class="fixed inset-0 overflow-y-auto px-4 py-6 sm:px-0 z-50">
  <div x-show="show" x-transition.opacity class="fixed inset-0" @click="show = false">
    <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
  </div>
  <div x-show="show" x-transition class="mb-6 bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:w-full ${widths[maxWidth]} sm:mx-auto">
    <div class="p-6">
      <h2 class="text-lg font-medium text-gray-900">Are you sure?</h2>
      <p class="mt-1 text-sm text-gray-600">This action cannot be undone.</p>
      <div class="mt-6 flex justify-end">
        <button class="px-4 py-2 bg-white border border-gray-300 rounded-md text-xs font-semibold uppercase" @click="$dispatch('close-modal', 'demo')">Cancel</button>
      </div>
    </div>
  </div>
</div>`,
  argTypes: { maxWidth: { control: 'select', options: Object.keys(widths) } },
  args: { maxWidth: '2xl' },
};

export const Default = {};
