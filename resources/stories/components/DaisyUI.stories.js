// DaisyUI primitives available to new LBSP components.
export default { title: 'Foundations/DaisyUI', tags: ['autodocs'] };

export const Buttons = {
  render: () => `<div class="flex flex-wrap gap-2">
    <button class="btn">Default</button><button class="btn btn-primary">Primary</button>
    <button class="btn btn-secondary">Secondary</button><button class="btn btn-accent">Accent</button>
    <button class="btn btn-outline">Outline</button><button class="btn btn-error">Error</button></div>`,
};

export const Alerts = {
  render: () => `<div class="grid gap-2 max-w-lg">
    <div role="alert" class="alert alert-info"><span>Bagong anunsyo mula sa barangay.</span></div>
    <div role="alert" class="alert alert-success"><span>Matagumpay na naisumite ang request.</span></div>
    <div role="alert" class="alert alert-warning"><span>Malapit nang mag-expire ang permit.</span></div>
    <div role="alert" class="alert alert-error"><span>May error sa form.</span></div></div>`,
};

export const Card = {
  render: () => `<div class="card bg-base-100 w-80 shadow-md">
    <div class="card-body"><h2 class="card-title">Barangay Clearance</h2>
    <p>Mag-request online at kunin sa barangay hall.</p>
    <div class="card-actions justify-end"><button class="btn btn-primary btn-sm">Request</button></div></div></div>`,
};
