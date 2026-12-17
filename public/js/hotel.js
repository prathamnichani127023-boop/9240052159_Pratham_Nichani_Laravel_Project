(function () {
  const root = document.documentElement;

  // Theme toggle (persists in localStorage)
  const tbtn = document.getElementById('themeBtn');
  const paint = () => tbtn && (tbtn.textContent = root.getAttribute('data-bs-theme') === 'dark' ? '☀️' : '🌙');
  paint();
  tbtn && tbtn.addEventListener('click', () => {
    const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-bs-theme', next);
    try { localStorage.setItem('theme', next); } catch (e) {}
    paint();
  });

  // Mobile sidebar
  const sb = document.getElementById('sidebar');
  document.getElementById('menuBtn')?.addEventListener('click', e => { e.stopPropagation(); sb.classList.toggle('open'); });
  document.addEventListener('click', e => { if (sb && !sb.contains(e.target)) sb.classList.remove('open'); });

  // Auto-dismiss success alerts
  setTimeout(() => document.querySelectorAll('.alert-success').forEach(a => bootstrap.Alert.getOrCreateInstance(a).close()), 5000);

  // Admin "Add Booking": pre-fill guest details from the selected customer
  const cust = document.querySelector('[data-customer-select]');
  if (cust) {
    cust.addEventListener('change', () => {
      const o = cust.selectedOptions[0], f = cust.form;
      if (!o || !o.value) return;
      f.querySelector('[name=guest_name]').value = o.dataset.name || '';
      f.querySelector('[name=contact]').value = o.dataset.phone || '';
    });
  }

  // Live booking calculator
  const form = document.querySelector('[data-booking-form]');
  if (form) {
    const room = form.querySelector('[name=room_id]'), inn = form.querySelector('[name=check_in]'),
          out = form.querySelector('[name=check_out]'), guests = form.querySelector('[name=guests]'),
          n = document.getElementById('sumNights'), t = document.getElementById('sumTotal'), e = document.getElementById('sumErr');
    const inr = v => '₹' + v.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const calc = () => {
      const o = room.selectedOptions[0], price = +(o?.dataset.price || 0), cap = +(o?.dataset.cap || 0);
      const days = inn.value && out.value ? Math.round((new Date(out.value) - new Date(inn.value)) / 864e5) : 0;
      n.textContent = days > 0 ? days : '—';
      t.textContent = days > 0 && price ? inr(days * price) : '—';
      let msg = '';
      if (inn.value && out.value && days <= 0) msg = 'Check-out must be after check-in.';
      else if (cap && +guests.value > cap) msg = `This room allows maximum ${cap} guests.`;
      e.textContent = msg; e.hidden = !msg;
      if (cap) guests.max = cap;
      if (inn.value) out.min = inn.value;
    };
    ['change', 'input'].forEach(ev => form.addEventListener(ev, calc));
    if (!inn.value) inn.min = new Date().toISOString().slice(0, 10);
    calc();
  }
})();
