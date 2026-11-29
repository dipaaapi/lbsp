// Mirrors input-label, text-input, select-input and input-error .blade.php
const label = (text) => `<label for="field" class="block font-medium text-sm text-gray-700">${text}</label>`;
const input = (value, disabled, type) =>
  `<input id="field" type="${type}" value="${value}" ${
    disabled ? 'disabled' : ''
  } class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-xs mt-1 block w-full">`;
const errors = (msgs) =>
  msgs.length ? `<ul class="text-sm text-red-600 space-y-1 mt-2">${msgs.map((m) => `<li>${m}</li>`).join('')}</ul>` : '';

export default {
  title: 'Components/Form field',
  tags: ['autodocs'],
  render: ({ label: text, value, type, disabled, error }) =>
    `<div class="max-w-sm">${label(text)}${input(value, disabled, type)}${errors(error ? [error] : [])}</div>`,
  argTypes: { type: { control: 'select', options: ['text', 'email', 'password'] } },
  args: { label: 'Email', value: '', type: 'email', disabled: false, error: '' },
};

export const Default = {};
export const WithError = { args: { value: 'juan@', error: 'The email field must be a valid email address.' } };
export const Disabled = { args: { value: 'juan@example.gov.ph', disabled: true } };

export const Select = {
  render: () => `<div class="max-w-sm">${label('Barangay')}
    <select id="field" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-xs bg-white text-gray-900 w-full transition duration-150 ease-in-out mt-1">
      <option>Poblacion</option><option>San Isidro</option><option>Santa Cruz</option>
    </select></div>`,
};
