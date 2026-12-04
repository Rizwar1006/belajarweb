const productCards = [
  { name: 'Sarden Saus Cabai', image: 'img/sarden-saus-cabai.jpeg' },
  { name: 'Sarden Saus Tomat', image: 'img/sarden-saus-tomat.jpeg' },
  { name: 'Sarden SIP', image: 'img/sarden-sip.jpeg' },
  { name: 'Sarden Larutan Garam', image: 'img/sarden-sip-larutan-garam.jpeg' }
];

const partners = [
  { name: 'Mitra Pendidikan 1', year: '2022' },
  { name: 'Mitra Industri 1', year: '2023' },
  { name: 'Mitra Pemerintah 1', year: '2024' },
  { name: 'Mitra UMKM 1', year: '2024' }
];

function showView() {
  const rawHash = window.location.hash || '#home';
  const hash = rawHash.split('?')[0];
  const viewId = hash.slice(1) || 'home';
  const target = document.getElementById(viewId);
  const hero = document.getElementById('hero');

  document.querySelectorAll('.view').forEach((view) => {
    view.hidden = view !== target;
  });

  if (!target) {
    document.getElementById('home').hidden = false;
  }

  document.querySelectorAll('nav [data-v]').forEach((link) => {
    link.classList.toggle('on', link.dataset.v === viewId);
  });

  hero?.classList.toggle('in', viewId !== 'home');
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function renderProducts() {
  const container = document.getElementById('cards');
  if (!container) return;

  container.innerHTML = productCards.map((product, index) => `
    <article class="card pc">
      <img src="${product.image}" alt="${product.name}">
      <div class="tr">
        <div><h3>${product.name}</h3><p>Produk olahan hasil perikanan TEFA Canning.</p></div>
        <div><button type="button" data-product="${index}" aria-label="Lihat ${product.name}">→</button></div>
      </div>
    </article>
  `).join('');
}

function renderPartners(year = 'Semua', sort = 'asc') {
  const container = document.getElementById('mitra');
  if (!container) return;

  const filtered = partners
    .filter((partner) => year === 'Semua' || partner.year === year)
    .sort((a, b) => sort === 'asc'
      ? a.name.localeCompare(b.name)
      : b.name.localeCompare(a.name));

  container.innerHTML = filtered.length
    ? filtered.map((partner) => `
      <article class="card">
        <span class="tg">${partner.year}</span>
        <h3 style="margin-top:10px;font-size:16px">${partner.name}</h3>
      </article>
    `).join('')
    : '<p class="empty-state">Belum ada mitra untuk tahun ini.</p>';
}

function setupPartners() {
  let activeYear = 'Semua';
  document.querySelectorAll('[data-year]').forEach((button) => {
    button.addEventListener('click', () => {
      activeYear = button.dataset.year;
      document.querySelectorAll('[data-year]').forEach((item) => item.classList.remove('on'));
      button.classList.add('on');
      renderPartners(activeYear, document.getElementById('sort-mitra')?.value || 'asc');
    });
  });

  document.getElementById('sort-mitra')?.addEventListener('change', (event) => {
    renderPartners(activeYear, event.target.value);
  });
  renderPartners();
}

function setupCalendar() {
  const title = document.getElementById('calendar-title');
  const days = document.getElementById('calendar-days');
  if (!title || !days) return;

  let cursor = new Date();
  cursor = new Date(cursor.getFullYear(), cursor.getMonth(), 1);
  let selectedDate = null;

  function formatDate(date) {
    return new Intl.DateTimeFormat('id-ID', {
      weekday: 'long',
      day: 'numeric',
      month: 'long',
      year: 'numeric'
    }).format(date);
  }

  function renderCalendar() {
    title.textContent = new Intl.DateTimeFormat('id-ID', {
      month: 'long',
      year: 'numeric'
    }).format(cursor);

    days.innerHTML = '';
    const year = cursor.getFullYear();
    const month = cursor.getMonth();
    const firstDay = new Date(year, month, 1).getDay();
    const totalDays = new Date(year, month + 1, 0).getDate();
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    for (let i = 0; i < firstDay; i += 1) {
      days.insertAdjacentHTML('beforeend', '<span aria-hidden="true"></span>');
    }

    for (let day = 1; day <= totalDays; day += 1) {
      const date = new Date(year, month, day);
      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'calendar-day';
      button.textContent = day;
      button.disabled = date < today;

      if (selectedDate && date.getTime() === selectedDate.getTime()) {
        button.classList.add('selected');
      }

      button.addEventListener('click', () => {
        selectedDate = date;
        document.getElementById('selected-date-label').textContent = formatDate(date);
        document.getElementById('selected-date-status').textContent =
          'Tanggal pilihan Anda. Ketersediaan akan dikonfirmasi pengelola.';

        const dateValue = [
          date.getFullYear(),
          String(date.getMonth() + 1).padStart(2, '0'),
          String(date.getDate()).padStart(2, '0')
        ].join('-');
        document.getElementById('edu-form-link').href =
          `#formulir-permintaan?topik=edu-wisata&tanggal=${dateValue}`;
        renderCalendar();
      });
      days.appendChild(button);
    }
  }

  document.getElementById('calendar-prev')?.addEventListener('click', () => {
    cursor = new Date(cursor.getFullYear(), cursor.getMonth() - 1, 1);
    const now = new Date();
    if (cursor < new Date(now.getFullYear(), now.getMonth(), 1)) {
      cursor = new Date(now.getFullYear(), now.getMonth(), 1);
    }
    renderCalendar();
  });

  document.getElementById('calendar-next')?.addEventListener('click', () => {
    cursor = new Date(cursor.getFullYear(), cursor.getMonth() + 1, 1);
    renderCalendar();
  });

  renderCalendar();
}

function setupForm() {
  const form = document.getElementById('request-form');
  if (!form) return;

  const topic = document.getElementById('request-topic');
  const topicSections = {
    'edu-wisata': document.getElementById('edu-fields'),
    'kemitraan-produk': document.getElementById('partnership-fields'),
    lainnya: document.getElementById('other-fields')
  };

  function applyTopic(value) {
    topic.value = value;
    Object.entries(topicSections).forEach(([key, section]) => {
      if (!section) return;
      section.hidden = key !== value;
      section.querySelectorAll('[data-topic-required]').forEach((field) => {
        field.required = key === value;
      });
    });
  }

  const hashParts = window.location.hash.split('?');
  const params = new URLSearchParams(hashParts[1] || '');
  applyTopic(params.get('topik') || topic.value);

  const visitDate = document.getElementById('visit-date');
  if (visitDate && params.get('tanggal')) {
    visitDate.value = params.get('tanggal');
  }

  topic.addEventListener('change', () => applyTopic(topic.value));

  window.addEventListener('hashchange', () => {
    const parts = window.location.hash.split('?');
    const params = new URLSearchParams(parts[1] || '');
    applyTopic(params.get('topik') || 'lainnya');
    if (params.get('tanggal') && visitDate) {
      visitDate.value = params.get('tanggal');
    }
  });

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    alert('Permohonan berhasil disiapkan. Pengelola akan menghubungi Anda untuk konfirmasi.');
    form.reset();
  });
}

window.addEventListener('hashchange', showView);
window.addEventListener('load', () => {
  renderProducts();
  setupPartners();
  setupCalendar();
  setupForm();
  showView();
});