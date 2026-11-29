// Mirrors resources/views/components/dropdown.blade.php (Alpine.js)
export default {
  title: 'Components/Dropdown',
  tags: ['autodocs'],
  render: ({ align }) => `
<div class="h-48">
  <div class="relative inline-block" x-data="{ open: false }" @click.outside="open = false">
    <div @click="open = ! open">
      <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-gray-500 bg-white hover:text-gray-700">Juan Dela Cruz &#9662;</button>
    </div>
    <div x-show="open" x-transition style="display:none" @click="open = false"
         class="absolute z-50 mt-2 w-48 rounded-md shadow-lg ${align === 'left' ? 'origin-top-left start-0' : 'origin-top-right end-0'}">
      <div class="rounded-md ring-1 ring-black ring-opacity-5 py-1 bg-white">
        <a href="#" class="block w-full px-4 py-2 text-start text-sm leading-5 text-gray-700 hover:bg-gray-100">Profile</a>
        <a href="#" class="block w-full px-4 py-2 text-start text-sm leading-5 text-gray-700 hover:bg-gray-100">Log out</a>
      </div>
    </div>
  </div>
</div>`,
  argTypes: { align: { control: 'inline-radio', options: ['left', 'right'] } },
  args: { align: 'left' },
};

export const Default = {};
