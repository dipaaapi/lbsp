// Mirrors resources/views/components/nav-link.blade.php
const active =
  'inline-flex items-center px-1 pt-1 border-b-2 border-indigo-400 text-sm font-medium leading-5 text-gray-900 focus:outline-hidden focus:border-indigo-700 transition duration-150 ease-in-out';
const inactive =
  'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-hidden focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out';

export default {
  title: 'Components/Nav link',
  tags: ['autodocs'],
  render: ({ label, active: isActive }) =>
    `<nav class="flex h-12 gap-6"><a href="#" class="${isActive ? active : inactive}">${label}</a></nav>`,
  args: { label: 'Dashboard', active: false },
};

export const Inactive = {};
export const Active = { args: { active: true } };
