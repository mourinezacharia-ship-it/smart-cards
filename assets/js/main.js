// assets/js/main.js

// Template selection in card creation
document.addEventListener('DOMContentLoaded', () => {

  // Template picker
  document.querySelectorAll('.template-card').forEach(card => {
    card.addEventListener('click', () => {
      document.querySelectorAll('.template-card').forEach(c => c.classList.remove('selected'));
      card.classList.add('selected');
      const tid = card.dataset.id;
      const thtml = card.dataset.html;
      document.getElementById('template_id').value = tid;
      updatePreview();
    });
  });

  // Live preview updater
  ['title','message','event_date','event_time','venue','custom_color'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.addEventListener('input', updatePreview);
  });

  function updatePreview() {
    const previewBox = document.getElementById('card-preview');
    if (!previewBox) return;
    const selected = document.querySelector('.template-card.selected');
    if (!selected) { previewBox.innerHTML = '<p class="text-muted text-center pt-4">Chagua template kwanza 👆</p>'; return; }
    let html = decodeURIComponent(selected.dataset.html);
    const vals = {
      '{{title}}': document.getElementById('title')?.value || 'Kichwa cha Kadi',
      '{{message}}': (document.getElementById('message')?.value || 'Ujumbe wako utaonekana hapa...').replace(/\n/g,'<br>'),
      '{{event_date}}': formatDate(document.getElementById('event_date')?.value),
      '{{event_time}}': formatTime(document.getElementById('event_time')?.value),
      '{{venue}}': document.getElementById('venue')?.value || '',
      '{{bg_color}}': selected.dataset.bg || '#ffffff',
      '{{accent}}': selected.dataset.accent || '#gold',
      '{{font}}': selected.dataset.font || 'Georgia',
    };
    const custom = document.getElementById('custom_color')?.value;
    if (custom) vals['{{bg_color}}'] = custom;
    for (const [k,v] of Object.entries(vals)) html = html.split(k).join(v);
    previewBox.innerHTML = html;
  }

  function formatDate(d) {
    if (!d) return '';
    const dt = new Date(d);
    return dt.toLocaleDateString('sw-TZ', { day:'2-digit', month:'long', year:'numeric' });
  }
  function formatTime(t) {
    if (!t) return '';
    const [h,m] = t.split(':');
    const hr = parseInt(h); const ampm = hr >= 12 ? 'PM' : 'AM';
    return `${hr % 12 || 12}:${m} ${ampm}`;
  }

  // Guest dynamic rows
  let guestCount = 1;
  const addGuestBtn = document.getElementById('addGuestBtn');
  if (addGuestBtn) {
    addGuestBtn.addEventListener('click', () => {
      const container = document.getElementById('guestsContainer');
      const row = document.createElement('div');
      row.className = 'row g-2 mb-2 guest-row-wrap';
      row.innerHTML = `
        <div class="col-md-4"><input class="form-control" name="guests[${guestCount}][name]" placeholder="Jina la Mwalimu" required></div>
        <div class="col-md-4"><input class="form-control" type="email" name="guests[${guestCount}][email]" placeholder="Barua pepe" required></div>
        <div class="col-md-3"><input class="form-control" name="guests[${guestCount}][phone]" placeholder="Nambari ya simu"></div>
        <div class="col-md-1"><button type="button" class="btn btn-sm btn-danger w-100 remove-guest"><i class="fas fa-trash"></i></button></div>
      `;
      container.appendChild(row);
      row.querySelector('.remove-guest').addEventListener('click', () => row.remove());
      guestCount++;
    });
  }

  // Category filter on templates page
  document.querySelectorAll('.cat-filter').forEach(btn => {
    btn.addEventListener('click', () => {
      const cat = btn.dataset.cat;
      document.querySelectorAll('.cat-filter').forEach(b => b.classList.remove('active','btn-gold'));
      btn.classList.add('active','btn-gold');
      document.querySelectorAll('.template-item').forEach(item => {
        if (cat === 'all' || item.dataset.cat === cat) item.style.display = '';
        else item.style.display = 'none';
      });
    });
  });

  // Confirm dialogs
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => {
      if (!confirm(el.dataset.confirm)) e.preventDefault();
    });
  });

  // Print card
  const printBtn = document.getElementById('printCard');
  if (printBtn) {
    printBtn.addEventListener('click', () => {
      const content = document.getElementById('card-preview-full').innerHTML;
      const w = window.open('','','width=900,height=700');
      w.document.write(`<html><head><title>Print Card</title><style>body{margin:0;display:flex;justify-content:center;padding:40px;background:#f0f0f0;}</style></head><body>${content}</body></html>`);
      w.document.close(); w.print();
    });
  }
});
