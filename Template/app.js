/* =========================================================
   SCRIPT UTAMA — DASHBOARD CUACA & MARITIM STAMET BINAKA
========================================================= */

// Inisialisasi ikon Lucide
lucide.createIcons();

// State Global & Konfigurasi API
let currentSlots = [];
let currentAdm4 = '12.78.04.2012';
const MARITIME_API_URL = 'https://dataweb.bmkg.go.id/maritim/fisp/multi-api/perairan/P.B.03.json';

// Daftar wilayah Kepulauan Nias (label tampilan bersih + koordinat SunCalc)
const niasRegions = {
  '12.78.04.2012': { label: 'Kota Gunungsitoli - Binaka', lat: 1.2833, lon: 97.6167 },
  '12.04.06.2028': { label: 'Kab. Nias - Gido', lat: 1.1333, lon: 97.6000 },
  '12.14.32.2003': { label: 'Kab. Nias Selatan - Teluk Dalam', lat: 0.5667, lon: 97.8167 },
  '12.24.01.2012': { label: 'Kab. Nias Utara - Lotu', lat: 1.4333, lon: 97.3500 },
  '12.25.02.2021': { label: 'Kab. Nias Barat - Sirombu', lat: 1.0333, lon: 97.4500 }
};

// Data cadangan apabila API terblokir CORS saat pengujian lokal
const fallbackWeatherSlots = [
  { local_datetime: '2026-12-16 07:00:00', t: 24, hu: 99, ws: 1.7, wd: 'SW', tp: 0.1, weather_desc: 'Berawan', image: 'https://api-apps.bmkg.go.id/storage/icon/cuaca/berawan-am.svg' },
  { local_datetime: '2026-12-16 13:00:00', t: 29, hu: 79, ws: 7.3, wd: 'SW', tp: 0.6, weather_desc: 'Berawan', image: 'https://api-apps.bmkg.go.id/storage/icon/cuaca/berawan-am.svg' },
  { local_datetime: '2026-12-16 19:00:00', t: 25, hu: 97, ws: 5.2, wd: 'E', tp: 1.3, weather_desc: 'Hujan Ringan', image: 'https://api-apps.bmkg.go.id/storage/icon/cuaca/hujan ringan-pm.svg' },
  { local_datetime: '2026-12-17 01:00:00', t: 24, hu: 98, ws: 4.0, wd: 'E', tp: 0.8, weather_desc: 'Berawan', image: 'https://api-apps.bmkg.go.id/storage/icon/cuaca/berawan-pm.svg' }
];

// =========================================================
// 0. PERHITUNGAN MATAHARI TERBIT & TERBENAM (SUNCALC.JS)
// =========================================================
function formatWIB(dateObj) {
  return dateObj.toLocaleTimeString('id-ID', {
    timeZone: 'Asia/Jakarta',
    hour: '2-digit',
    minute: '2-digit',
    hour12: false
  }).replace(':', '.') + ' WIB';
}

function updateSunCalc(lat, lon) {
  if (typeof SunCalc === 'undefined') return;
  const now = new Date();
  const times = SunCalc.getTimes(now, lat, lon);

  const sunrise = times.sunrise;
  const sunset = times.sunset;

  document.getElementById('sunriseTime').textContent = formatWIB(sunrise);
  document.getElementById('sunsetTime').textContent = formatWIB(sunset);

  const totalDayMs = sunset.getTime() - sunrise.getTime();
  const elapsedMs = now.getTime() - sunrise.getTime();
  let progress = elapsedMs / totalDayMs;

  const statusBadge = document.getElementById('sunStatusText');
  if (progress < 0) {
    progress = 0;
    statusBadge.textContent = 'Dini Hari';
    statusBadge.className = 'text-[10px] font-semibold px-2 py-0.5 rounded-full bg-slate-200 text-slate-700';
  } else if (progress > 1) {
    progress = 1;
    statusBadge.textContent = 'Malam Hari';
    statusBadge.className = 'text-[10px] font-semibold px-2 py-0.5 rounded-full bg-bmkg-slate text-white';
  } else {
    statusBadge.textContent = 'Siang Hari';
    statusBadge.className = 'text-[10px] font-semibold px-2 py-0.5 rounded-full bg-amber-100 text-amber-700';
  }

  const angle = Math.PI * (1 - progress);
  const sunX = 130 + 90 * Math.cos(angle);
  const sunY = 75 - 65 * Math.sin(angle);

  document.getElementById('sunDot').setAttribute('cx', sunX.toFixed(1));
  document.getElementById('sunDot').setAttribute('cy', sunY.toFixed(1));
  document.getElementById('sunHalo').setAttribute('cx', sunX.toFixed(1));
  document.getElementById('sunHalo').setAttribute('cy', sunY.toFixed(1));

  const arcPath = `M 40 75 A 90 65 0 0 1 ${sunX.toFixed(1)} ${sunY.toFixed(1)}`;
  document.getElementById('sunArcActive').setAttribute('d', arcPath);
}

// =========================================================
// 1. FUNGSI AMBIL DATA CUACA PUBLIK BMKG (JSON data[0].cuaca)
// =========================================================
async function fetchPublicWeather(adm4Code) {
  currentAdm4 = adm4Code;
  const regionInfo = niasRegions[adm4Code] || { label: 'Kota Gunungsitoli - Binaka', lat: 1.2833, lon: 97.6167 };

  // Gunakan label lokal pilihan dropdown tanpa kode maupun nama kelurahan API
  document.getElementById('card1Subtitle').textContent = regionInfo.label;
  document.getElementById('tomorrowLocation').textContent = regionInfo.label;
  updateSunCalc(regionInfo.lat, regionInfo.lon);

  const apiUrl = `https://api.bmkg.go.id/publik/prakiraan-cuaca?adm4=${adm4Code}`;

  try {
    const res = await fetch(apiUrl);
    if (!res.ok) throw new Error('Gagal mengakses API Cuaca BMKG');
    const json = await res.json();

    const badge = document.getElementById('apiStatusBadge');
    badge.className = 'text-xs font-semibold uppercase tracking-wider text-bmkg-green bg-bmkg-greenLight px-2.5 py-0.5 rounded-full flex items-center gap-1.5';
    badge.innerHTML = `<span class="w-1.5 h-1.5 rounded-full bg-bmkg-green animate-ping"></span> Live API BMKG`;

    const lok = json.lokasi;
    if (lok && lok.lat && lok.lon) {
      updateSunCalc(parseFloat(lok.lat), parseFloat(lok.lon));
    }

    const daftarHari = json.data[0].cuaca;
    const semuaJam = daftarHari.flat();

    // Cari slot waktu paling mendekati jam sekarang
    const nowTimestamp = Date.now();
    let activeIndex = semuaJam.findIndex(item => new Date(item.datetime).getTime() >= nowTimestamp);
    if (activeIndex === -1) activeIndex = 0;

    currentSlots = semuaJam.slice(activeIndex);
    if (currentSlots.length < 4) currentSlots = semuaJam;

    const terkini = currentSlots[0];
    renderCurrentWeatherCard(terkini);
    renderTrendChart('temp');

    // Render Kartu Prakiraan Besok (daftarHari[1])
    if (daftarHari[1] && daftarHari[1].length > 0) {
      const besokSiang = daftarHari[1][Math.min(3, daftarHari[1].length - 1)];
      document.getElementById('tomorrowTemp').textContent = `${besokSiang.t}°C`;
      document.getElementById('tomorrowDesc').textContent = besokSiang.weather_desc;
      document.getElementById('tomorrowDateText').textContent = besokSiang.local_datetime.split(' ')[0];
    }

    renderDailyList(daftarHari);
    document.getElementById('lastUpdateText').textContent = `• Prakiraan: ${terkini.local_datetime} WIB`;

  } catch (err) {
    console.warn('Menggunakan data cadangan karena kendala jaringan/CORS:', err);
    const badge = document.getElementById('apiStatusBadge');
    badge.className = 'text-xs font-semibold uppercase tracking-wider text-amber-700 bg-amber-100 px-2.5 py-0.5 rounded-full';
    badge.textContent = 'Mode Cadangan';

    currentSlots = fallbackWeatherSlots;
    renderCurrentWeatherCard(fallbackWeatherSlots[0]);
    renderTrendChart('temp');
    document.getElementById('tomorrowTemp').textContent = '26°C';
    document.getElementById('tomorrowDesc').textContent = 'Hujan Ringan';
  }
}

function renderCurrentWeatherCard(item) {
  document.getElementById('currentTemp').textContent = `${item.t}°C`;
  document.getElementById('rightPanelTemp').textContent = `${item.t}°C`;
  document.getElementById('currentCondition').textContent = item.weather_desc;
  document.getElementById('currentHumidity').textContent = `${item.hu}%`;

  const curahHujan = (item.tp !== null && item.tp !== undefined) ? `${item.tp} mm` : '0 mm';
  document.getElementById('currentRainfall').textContent = curahHujan;

  const windKt = Math.round((item.ws || 0) / 1.852);
  document.getElementById('currentSurfaceWind').textContent = `${windKt} kt (${item.wd || '-'})`;

  const jamSaja = item.local_datetime ? item.local_datetime.split(' ')[1].slice(0, 5) + ' WIB' : 'Terkini';
  document.getElementById('currentWeatherTime').textContent = jamSaja;

  const iconImg = document.getElementById('bmkgWeatherIcon');
  const fallbackSvg = document.getElementById('fallbackWeatherSvg');
  if (item.image) {
    iconImg.src = item.image.replace(/ /g, '%20');
    iconImg.classList.remove('hidden');
    fallbackSvg.classList.add('hidden');
  } else {
    iconImg.classList.add('hidden');
    fallbackSvg.classList.remove('hidden');
  }
}

function renderDailyList(daftarHari) {
  const container = document.getElementById('dailyForecastList');
  container.innerHTML = '';

  daftarHari.forEach((hariSlots, index) => {
    if (!hariSlots || hariSlots.length === 0) return;
    const temps = hariSlots.map(s => Number(s.t));
    const minT = Math.min(...temps);
    const maxT = Math.max(...temps);
    const midSlot = hariSlots[Math.floor(hariSlots.length / 2)];
    const tgl = midSlot.local_datetime.split(' ')[0];

    const row = document.createElement('div');
    row.className = 'flex items-center justify-between p-3 rounded-2xl bg-bmkg-canvas/80 hover:bg-bmkg-blueLight/50 transition-colors';
    row.innerHTML = `
      <div class="flex items-center gap-3 min-w-0">
        <div class="w-9 h-9 rounded-xl bg-white flex items-center justify-center shrink-0 shadow-xs overflow-hidden p-1">
          ${midSlot.image
        ? `<img src="${midSlot.image.replace(/ /g, '%20')}" alt="cuaca" class="w-7 h-7 object-contain" />`
        : `<i data-lucide="cloud-sun" class="w-5 h-5 text-bmkg-blue"></i>`}
        </div>
        <div class="truncate">
          <span class="block text-xs font-bold text-bmkg-slate">${index === 0 ? 'Hari Ini' : tgl}</span>
          <span class="block text-[11px] text-slate-500 truncate">${midSlot.weather_desc}</span>
        </div>
      </div>
      <span class="text-xs font-extrabold text-bmkg-blue shrink-0 ml-2">${minT}° / ${maxT}°</span>
    `;
    container.appendChild(row);
  });
  lucide.createIcons();
}

// =========================================================
// 2. FUNGSI AMBIL DATA MARITIM (JSON forecast_day1 & forecast_day2-4)
// =========================================================
async function fetchMaritimeData() {
  try {
    const res = await fetch(MARITIME_API_URL);
    if (!res.ok) throw new Error('Gagal mengakses API Maritim BMKG');
    const json = await res.json();

    const day1 = Array.isArray(json.forecast_day1) ? json.forecast_day1 : [];
    const day2to4 = Array.isArray(json['forecast_day2-4']) ? json['forecast_day2-4'] : [];
    const allMaritimeSlots = [...day1, ...day2to4];

    if (allMaritimeSlots.length === 0) throw new Error('Slot maritim kosong');

    const nowMs = Date.now();
    let currentSlot = allMaritimeSlots.find(s => {
      const isoStr = s.time.replace(' UTC', 'Z').replace(' ', 'T');
      return new Date(isoStr).getTime() >= nowMs;
    }) || allMaritimeSlots[0];

    const cuacaLaut = currentSlot.weather || 'Berawan';
    const windSpeed = currentSlot.wind_speed ?? 3;
    const windGust = currentSlot.wind_gust ?? 11;
    const windFrom = currentSlot.wind_from || 'Timur';
    const waveCat = currentSlot.wave_cat || 'Sedang';
    const waveHeight = currentSlot.wave_height ?? 1.5;
    const currentTo = currentSlot.current_to || 'Tenggara';
    const currentSpeed = currentSlot.current_speed ?? 1.0;

    document.getElementById('maritimeWeatherBadge').textContent = cuacaLaut;
    document.getElementById('maritimeWindSpeed').textContent = `${windSpeed}–${windGust} kt`;
    document.getElementById('maritimeWaveHeight').textContent = `Gelombang ${waveHeight} m`;
    document.getElementById('maritimeWindDir').textContent = `Angin dari ${windFrom} • Arus ke ${currentTo} (${currentSpeed} m/s)`;
    document.getElementById('maritimeWaveCatBadge').textContent = `${waveCat} (${waveHeight} m)`;

    document.getElementById('maritimeWavePill').textContent = waveCat;
    document.getElementById('maritimeBannerSummary').textContent = `Gelombang ${waveHeight} m • Arus ke ${currentTo} (${currentSpeed} m/s)`;

    document.getElementById('modalMaritimeTitle').textContent = `Perairan Timur Kepulauan Nias — Gelombang ${waveCat} (${waveHeight} m)`;
    document.getElementById('modalMaritimeDesc').textContent =
      `Kondisi cuaca perairan ${cuacaLaut.toLowerCase()} dengan angin bertiup dari arah ${windFrom} berkecepatan ${windSpeed} knot (hembusan hingga ${windGust} knot). Tinggi gelombang signifikan ${waveHeight} meter (${waveCat}), serta arus laut bergerak menuju ${currentTo} dengan kecepatan ${currentSpeed} m/s.`;

    if (json.valid_from && json.valid_to) {
      document.getElementById('modalMaritimeValid').textContent = `Berlaku: ${json.valid_from} s/d ${json.valid_to} • ${json.nama_stasiun || 'BMKG Maritim'}`;
    }

    const catLower = waveCat.toLowerCase();
    document.getElementById('waveMarkerLow').classList.add('hidden');
    document.getElementById('waveMarkerMed').classList.add('hidden');
    document.getElementById('waveMarkerHigh').classList.add('hidden');

    if (catLower.includes('rendah') || catLower.includes('tenang')) {
      document.getElementById('waveMarkerLow').classList.remove('hidden');
    } else if (catLower.includes('tinggi') || catLower.includes('sangat')) {
      document.getElementById('waveMarkerHigh').classList.remove('hidden');
    } else {
      document.getElementById('waveMarkerMed').classList.remove('hidden');
    }
  } catch (error) {
    console.warn('Menggunakan data maritim cadangan:', error);
    document.getElementById('maritimeWeatherBadge').textContent = 'Hujan Ringan';
    document.getElementById('maritimeWindSpeed').textContent = '3–11 kt';
    document.getElementById('maritimeWaveHeight').textContent = 'Gelombang 1.4 m';
    document.getElementById('maritimeWindDir').textContent = 'Angin dari Timur • Arus ke Tenggara (0.98 m/s)';
    document.getElementById('maritimeWaveCatBadge').textContent = 'Sedang (1.4 m)';
    document.getElementById('maritimeWavePill').textContent = 'Sedang';
    document.getElementById('maritimeBannerSummary').textContent = 'Gelombang 1.4 m • Arus ke Tenggara (0.98 m/s)';
    document.getElementById('modalMaritimeDesc').textContent = 'Kondisi cuaca perairan hujan ringan dengan angin bertiup dari arah Timur berkecepatan 3–11 knot dan tinggi gelombang 1.4 meter (Sedang).';
  }
}

// =========================================================
// 3. GRAFIK TREN HARIAN INTERAKTIF (KURVA & TITIK DINAMIS)
// =========================================================
function switchChart(type, btn) {
  document.querySelectorAll('.chart-tab').forEach(el => {
    el.classList.remove('active', 'bg-bmkg-blue', 'text-white', 'shadow-sm');
    el.classList.add('text-slate-500');
  });
  btn.classList.add('active', 'bg-bmkg-blue', 'text-white', 'shadow-sm');
  btn.classList.remove('text-slate-500');
  renderTrendChart(type);
}

function renderTrendChart(type) {
  const slots = currentSlots.length >= 4 ? currentSlots.slice(0, 4) : fallbackWeatherSlots;
  const subtitle = document.getElementById('chartSubtitle');
  const curveLine = document.getElementById('curveLine');
  const curveArea = document.getElementById('curveArea');

  // Cari slot mana di antara 4 kotak ini yang paling dekat dengan waktu sekarang
  const nowMs = Date.now();
  let activeSlotIdx = 0;
  let smallestDiff = Infinity;

  slots.forEach((slot, i) => {
    if (slot.datetime) {
      const diff = Math.abs(new Date(slot.datetime).getTime() - nowMs);
      if (diff < smallestDiff) {
        smallestDiff = diff;
        activeSlotIdx = i;
      }
    }
  });

  // 1. Isi nilai teks & terapkan highlight pada kotak slot terdekat
  let values = [];
  let strokeColor = '#005596';

  slots.forEach((slot, i) => {
    const jam = slot.local_datetime ? slot.local_datetime.split(' ')[1].slice(0, 5) : `Slot ${i + 1}`;
    const boxEl = document.getElementById(`slotBox${i}`);
    const valEl = document.getElementById(`val${i}`);
    const timeEl = document.getElementById(`time${i}`);

    timeEl.textContent = i === activeSlotIdx ? `${jam} • Kini` : `${jam} WIB`;

    if (type === 'temp') {
      const val = Number(slot.t ?? 26);
      values.push(val);
      valEl.textContent = `${val}°C`;
      subtitle.textContent = 'Tren Suhu Udara (°C) — Data API BMKG';
      strokeColor = '#005596';
    } else if (type === 'rain') {
      const val = Number(slot.tp ?? 0);
      values.push(val);
      valEl.textContent = `${val} mm`;
      subtitle.textContent = 'Prakiraan Curah Hujan (mm) — Data API BMKG';
      strokeColor = '#009B4C';
    } else if (type === 'wind') {
      const val = Math.round((Number(slot.ws) || 0) / 1.852);
      values.push(val);
      valEl.textContent = `${val} kt`;
      subtitle.textContent = 'Kecepatan Angin Permukaan (Knot) — Data API BMKG';
      strokeColor = '#0284C7';
    }

    // Terapkan kelas highlight pada kotak aktif vs kotak biasa
    if (boxEl) {
      if (i === activeSlotIdx) {
        boxEl.className = 'p-1.5 rounded-xl bg-bmkg-blueLight/80 ring-1 ring-bmkg-blue/30 transition-all';
        valEl.className = 'block text-sm font-extrabold text-bmkg-blue';
        timeEl.className = 'block text-[11px] font-bold text-bmkg-blue';
      } else {
        boxEl.className = 'p-1.5 rounded-xl transition-all';
        valEl.className = 'block text-sm font-extrabold text-bmkg-slate';
        timeEl.className = 'block text-[11px] font-medium text-slate-400';
      }
    }
  });

  // 2. Hitung posisi koordinat (x, y) pada kanvas SVG
  const xCoords = [35, 145, 255, 365];
  const minVal = Math.min(...values);
  const maxVal = Math.max(...values);
  const range = maxVal - minVal;

  const points = values.map((v, idx) => {
    const ratio = range === 0 ? 0.25 : (v - minVal) / range;
    const y = 78 - ratio * 56;
    return { x: xCoords[idx], y: Number(y.toFixed(1)) };
  });

  // 3. Perbarui posisi titik & sorot titik yang sesuai dengan jam saat ini
  points.forEach((pt, idx) => {
    const circle = document.getElementById(`pt${idx}`);
    if (!circle) return;
    circle.setAttribute('cx', pt.x);
    circle.setAttribute('cy', pt.y);

    if (idx === activeSlotIdx) {
      circle.setAttribute('r', '6.5');
      circle.setAttribute('fill', '#009B4C');
      circle.setAttribute('stroke', '#FFFFFF');
    } else {
      circle.setAttribute('r', '4.5');
      circle.setAttribute('fill', '#FFFFFF');
      circle.setAttribute('stroke', strokeColor);
    }
  });

  // 4. Bangun kurva Bezier halus
  let linePath = `M ${points[0].x} ${points[0].y}`;
  for (let i = 0; i < points.length - 1; i++) {
    const midX = (points[i].x + points[i + 1].x) / 2;
    linePath += ` C ${midX} ${points[i].y}, ${midX} ${points[i + 1].y}, ${points[i + 1].x} ${points[i + 1].y}`;
  }

  const areaPath = `${linePath} L ${points[3].x} 95 L ${points[0].x} 95 Z`;
  curveLine.setAttribute('d', linePath);
  curveLine.setAttribute('stroke', strokeColor);
  curveArea.setAttribute('d', areaPath);
}
// =========================================================
// 4. INTERAKSI UI & KONTROL WILAYAH
// =========================================================
function changeRegion(adm4Code) {
  fetchPublicWeather(adm4Code);
}

function filterKecamatan(query) {
  const q = query.toLowerCase().trim();
  const select = document.getElementById('regionSelect');
  if (q.length < 3) return;
  for (const option of select.options) {
    if (option.text.toLowerCase().includes(q)) {
      select.value = option.value;
      changeRegion(option.value);
      break;
    }
  }
}
// =========================================================
// ILUSTRASI DINAMIS KARTU PRAKIRAAN BESOK
// =========================================================
function renderTomorrowIllustration(weatherDesc) {
  const container = document.getElementById('tomorrowIllustration');
  const card = document.getElementById('tomorrowCard');
  if (!container) return;

  const desc = (weatherDesc || '').toLowerCase();
  let svgMarkup = '';
  let cardGradient = 'from-[#DDF3E6] to-[#CBEAD9] border-emerald-200/70';

  if (desc.includes('petir') || desc.includes('guntur')) {
    // 1. Hujan Petir
    cardGradient = 'from-[#E2E8F0] to-[#CBD5E1] border-slate-300/80';
    svgMarkup = `
      <svg class="w-full h-full" viewBox="0 0 120 120" fill="none">
        <path d="M28 72H94C103.941 72 112 63.9411 112 54C112 44.5924 104.785 36.8707 95.574 36.0681C92.405 22.6187 80.333 12.6 65.92 12.6C49.119 12.6 35.5 26.2195 35.5 43.02C35.5 43.72 35.524 44.414 35.57 45.102C26.415 46.34 19.3 54.178 19.3 63.675C19.3 68.273 23.33 72 28 72Z" fill="#0F2537"/>
        <path d="M64 62L48 86H62L55 110L78 80H63L64 62Z" fill="#F59E0B"/>
        <line x1="34" y1="82" x2="29" y2="96" stroke="#005596" stroke-width="2.5" stroke-linecap="round"/>
        <line x1="86" y1="82" x2="81" y2="96" stroke="#005596" stroke-width="2.5" stroke-linecap="round"/>
      </svg>`;
  } else if (desc.includes('hujan')) {
    // 2. Hujan (Ringan / Sedang / Lebat) -> Payung BMKG + Rintik Hujan
    cardGradient = 'from-[#DCEEFB] to-[#C3E2F7] border-sky-200/80';
    svgMarkup = `
      <svg class="w-full h-full" viewBox="0 0 120 120" fill="none">
        <line x1="25" y1="20" x2="20" y2="32" stroke="#005596" stroke-width="2.5" stroke-linecap="round" opacity="0.45"/>
        <line x1="50" y1="15" x2="45" y2="27" stroke="#005596" stroke-width="2.5" stroke-linecap="round" opacity="0.45"/>
        <line x1="90" y1="22" x2="85" y2="34" stroke="#005596" stroke-width="2.5" stroke-linecap="round" opacity="0.45"/>
        <line x1="32" y1="78" x2="27" y2="90" stroke="#009B4C" stroke-width="2.5" stroke-linecap="round" opacity="0.5"/>
        <line x1="96" y1="76" x2="91" y2="88" stroke="#009B4C" stroke-width="2.5" stroke-linecap="round" opacity="0.5"/>
        <path d="M35 65C35 45.67 50.67 30 70 30C89.33 30 105 45.67 105 65H35Z" fill="#005596"/>
        <path d="M70 30V95C70 100.523 65.5228 105 60 105C56 105 53 102 53 98" stroke="#0F2537" stroke-width="3.5" stroke-linecap="round"/>
      </svg>`;
  } else if (desc.includes('cerah berawan')) {
    // 3. Cerah Berawan -> Matahari Kuning + Awan Putih/Biru
    cardGradient = 'from-[#FEF3C7] to-[#DDF3E6] border-amber-200/70';
    svgMarkup = `
      <svg class="w-full h-full" viewBox="0 0 120 120" fill="none">
        <circle cx="78" cy="44" r="20" fill="#FBBF24"/>
        <circle cx="78" cy="44" r="27" fill="#FBBF24" fill-opacity="0.25"/>
        <path d="M26 88H88C97.389 88 105 80.3888 105 71C105 62.115 98.186 54.822 89.486 54.064C86.494 41.362 75.093 31.9 61.48 31.9C45.613 31.9 32.75 44.763 32.75 60.63C32.75 61.291 32.772 61.947 32.816 62.596C24.17 63.766 17.5 71.168 17.5 80.138C17.5 84.48 21.306 88 26 88Z" fill="#FFFFFF"/>
        <path d="M32 94H94" stroke="#005596" stroke-width="3" stroke-linecap="round" opacity="0.25"/>
      </svg>`;
  } else if (desc.includes('cerah')) {
    // 4. Cerah Penuh -> Matahari Bersinar Hangat
    cardGradient = 'from-[#FEF3C7] to-[#FDE68A] border-amber-300/70';
    svgMarkup = `
      <svg class="w-full h-full" viewBox="0 0 120 120" fill="none">
        <circle cx="68" cy="64" r="24" fill="#F59E0B"/>
        <circle cx="68" cy="64" r="34" fill="#FBBF24" fill-opacity="0.3"/>
        <g stroke="#F59E0B" stroke-width="3.5" stroke-linecap="round">
          <line x1="68" y1="20" x2="68" y2="30"/>
          <line x1="68" y1="98" x2="68" y2="108"/>
          <line x1="24" y1="64" x2="34" y2="64"/>
          <line x1="102" y1="64" x2="112" y2="64"/>
          <line x1="37" y1="33" x2="44" y2="40"/>
          <line x1="92" y1="88" x2="99" y2="95"/>
          <line x1="99" y1="33" x2="92" y2="40"/>
          <line x1="44" y1="88" x2="37" y2="95"/>
        </g>
      </svg>`;
  } else if (desc.includes('kabut') || desc.includes('kabur') || desc.includes('asap')) {
    // 5. Kabut / Udara Kabur -> Awan + Garis Kabut Horizontal
    cardGradient = 'from-[#E2E8F0] to-[#F1F5F9] border-slate-300/70';
    svgMarkup = `
      <svg class="w-full h-full" viewBox="0 0 120 120" fill="none">
        <path d="M30 66H88C96.837 66 104 58.8366 104 50C104 41.638 97.587 34.774 89.399 34.06C86.583 22.105 75.852 13.2 63.04 13.2C48.106 13.2 36 25.306 36 40.24C36 40.862 36.021 41.48 36.062 42.091C27.925 43.192 21.6 50.159 21.6 58.6C21.6 62.687 25.182 66 30 66Z" fill="#94A3B8"/>
        <line x1="22" y1="78" x2="98" y2="78" stroke="#005596" stroke-width="3.5" stroke-linecap="round" opacity="0.5"/>
        <line x1="32" y1="90" x2="104" y2="90" stroke="#009B4C" stroke-width="3.5" stroke-linecap="round" opacity="0.5"/>
        <line x1="18" y1="102" x2="86" y2="102" stroke="#64748B" stroke-width="3.5" stroke-linecap="round" opacity="0.4"/>
      </svg>`;
  } else {
    // 6. Default: Berawan / Berawan Tebal -> Awan Bertumpuk Khas BMKG
    cardGradient = 'from-[#DDF3E6] to-[#CBEAD9] border-emerald-200/70';
    svgMarkup = `
      <svg class="w-full h-full" viewBox="0 0 120 120" fill="none">
        <path d="M44 64H96C104.284 64 111 57.2843 111 49C111 41.161 104.988 34.726 97.311 34.057C94.671 22.849 84.611 14.5 72.6 14.5C58.6 14.5 47.25 25.85 47.25 39.85C47.25 40.433 47.27 41.012 47.309 41.585C39.68 42.617 33.8 49.149 33.8 57.063C33.8 60.894 37.158 64 41.675 64H44Z" fill="#005596" opacity="0.85"/>
        <path d="M24 88H86C95.389 88 103 80.3888 103 71C103 62.115 96.186 54.822 87.486 54.064C84.494 41.362 73.093 31.9 59.48 31.9C43.613 31.9 30.75 44.763 30.75 60.63C30.75 61.291 30.772 61.947 30.816 62.596C22.17 63.766 15.5 71.168 15.5 80.138C15.5 84.48 19.306 88 24 88Z" fill="#FFFFFF"/>
      </svg>`;
  }

  container.innerHTML = svgMarkup;
  if (card) {
    card.className = `lg:col-span-5 relative overflow-hidden rounded-[24px] p-6 bg-gradient-to-br ${cardGradient} border flex flex-col justify-between transition-all duration-300`;
  }
}

function refreshAllData() {
  fetchPublicWeather(currentAdm4);
  fetchMaritimeData();
}

function setActiveNav(btn) {
  document.querySelectorAll('.nav-item').forEach(el => el.classList.remove('active'));
  btn.classList.add('active');
}

function openLoginModal() {
  document.getElementById('loginModal').classList.remove('hidden');
}

function closeLoginModal() {
  document.getElementById('loginModal').classList.add('hidden');
}

function toggleAlertModal() {
  document.getElementById('alertModal').classList.toggle('hidden');
}

function handleLogin(e) {
  e.preventDefault();
  alert('Autentikasi berhasil! Mengarahkan ke Portal Operasional Internal (/portal/dashboard)...');
  closeLoginModal();
}

// Inisialisasi saat halaman selesai dimuat
window.addEventListener('DOMContentLoaded', () => {
  const todayStr = new Date().toLocaleDateString('id-ID', {
    timeZone: 'Asia/Jakarta',
    weekday: 'long',
    day: 'numeric',
    month: 'short',
    year: 'numeric'
  });
  document.getElementById('todayDateLabel').textContent = todayStr;

  fetchPublicWeather(currentAdm4);
  fetchMaritimeData();
});