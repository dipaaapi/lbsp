// Mirrors resources/views/components/{primary,secondary,danger}-button.blade.php
const base =
  'inline-flex items-center px-4 py-2 rounded-md font-semibold text-xs uppercase tracking-widest focus:outline-hidden focus:ring-2 focus:ring-offset-2 transition ease-in-out duration-150';
const variants = {
  primary:
    'bg-gray-800 border border-transparent text-white hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:ring-indigo-500',
  secondary:
    'bg-white border border-gray-300 text-gray-700 shadow-xs hover:bg-gray-50 focus:ring-indigo-500 disabled:opacity-25',
  danger: 'bg-red-600 border border-transparent text-white hover:bg-red-500 active:bg-red-700 focus:ring-red-500',
};

export default {
  title: 'Components/Button',
  tags: ['autodocs'],
  render: ({ variant, label, disabled }) =>
    `<button type="${variant === 'secondary' ? 'button' : 'submit'}" class="${base} ${variants[variant]}" ${
      disabled ? 'disabled' : ''
    }>${label}</button>`,
  argTypes: {
    variant: { control: 'inline-radio', options: Object.keys(variants) },
    label: { control: 'text' },
    disabled: { control: 'boolean' },
  },
  args: { variant: 'primary', label: 'Save', disabled: false },
};

export const Primary = {};
export const Secondary = { args: { variant: 'secondary', label: 'Cancel' } };
export const Danger = { args: { variant: 'danger', label: 'Delete account' } };
