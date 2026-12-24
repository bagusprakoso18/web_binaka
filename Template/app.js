/* =========================================================
   SCRIPT UTAMA — DASHBOARD CUACA & MARITIM STAMET BINAKA
   File: static/app.js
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
  { datetime: '2026-12-16T00:00:00Z', local_datetime: '2026-12-16 07:00:00', t: 24, hu: 99, ws: 1.7, wd: 'SW', tp: 0.1, weather_desc: 'Berawan', image: 'https://api-apps.bmkg.go.id/storage/icon/cuaca/berawan-am.svg' },
  { datetime: '2026-12-16T06:00:00Z', local_datetime: '2026-12-16 13:00:00', t: 29, hu: 79, ws: 7.3, wd: 'SW', tp: 0.6, weather_desc: 'Berawan', image: 'https://api-apps.bmkg.go.id/storage/icon/cuaca/berawan-am.svg' },
  { datetime: '2026-12-16T12:00:00Z', local_datetime: '2026-12-16 19:00:00', t: 25, hu: 97, ws: 5.2, wd: 'E', tp: 1.3, weather_desc: 'Hujan Ringan', image: 'https://api-apps.bmkg.go.id/storage/icon/cuaca/hujan ringan-pm.svg' },
  { datetime: '2026-12-16T18:00:00Z', local_datetime: '2026-12-17 01:00:00', t: 24, hu: 98, ws: 4.0, wd: 'E', tp: 0.8, weather_desc: 'Berawan', image: 'https://api-apps.bmkg.go.id/storage/icon/cuaca/berawan-pm.svg' }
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

  // Hitung koordinat (x, y) pada elips busur SVG: pusat (130, 75), radius rx=90, ry=65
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

  // Gunakan label lokal pilihan dropdown tanpa menampilkan kode maupun nama kelurahan API
  document.getElementById('card1Subtitle').textContent = regionInfo.label;
  document.getElementById('todayLocation').textContent = regionInfo.label;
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

    // Cari indeks slot waktu yang paling dekat dengan jam saat ini
    const nowTimestamp = Date.now();
    let nearestIdx = 0;
    let minDiff = Infinity;

    semuaJam.forEach((item, idx) => {
      const itemTime = new Date(item.datetime).getTime();
      const diff = Math.abs(itemTime - nowTimestamp);
      if (diff < minDiff) {
        minDiff = diff;
        nearestIdx = idx;
      }
    });

    // Mulai tampilan 4 slot dari 1 slot sebelumnya (jika tersedia) agar posisi aktif terlihat di tengah
    const startIdx = Math.max(0, Math.min(nearestIdx - 1, semuaJam.length - 4));
    currentSlots = semuaJam.slice(startIdx, startIdx + 4);
    if (currentSlots.length < 4) currentSlots = semuaJam.slice(0, 4);

    const terkini = semuaJam[nearestIdx] || currentSlots[0];
    renderCurrentWeatherCard(terkini);
    renderTrendChart('temp');

    // Render Kartu Prakiraan Hari Ini + Ilustrasi Dinamis
    const todayInfo = (daftarHari[0] && daftarHari[0].length > 0) ? terkini : currentSlots[0];
    document.getElementById('todayTemp').textContent = `${todayInfo.t}°C`;
    document.getElementById('todayDesc').textContent = todayInfo.weather_desc;

    const tglHariIni = new Date().toLocaleDateString('id-ID', {
      timeZone: 'Asia/Jakarta',
      weekday: 'long',
      day: 'numeric',
      month: 'short',
      year: 'numeric'
    });
    document.getElementById('todayDateText').textContent = tglHariIni;
    renderTodayIllustration(todayInfo.weather_desc);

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

    document.getElementById('todayTemp').textContent = `${fallbackWeatherSlots[0].t}°C`;
    document.getElementById('todayDesc').textContent = fallbackWeatherSlots[0].weather_desc;
    renderTodayIllustration(fallbackWeatherSlots[0].weather_desc);
  }
}

function renderCurrentWeatherCard(item) {
  document.getElementById('currentTemp').textContent = `${item.t}°C`;
  document.getElementById('rightPanelTemp').textContent = `${item.t}°C`;
  document.getElementById('currentCondition').textContent = item.weather_desc;
  document.getElementById('currentHumidity').textContent = `${item.hu}%`;

  const curahHujan = (item.tp !== null && item.tp !== undefined) ? `${item.tp} mm` : '0 mm';
  document.getElementById('currentRainfall').textContent = curahHujan;

  // Konversi ws (km/jam) ke Knot (1 knot = 1.852 km/jam)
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

// Ilustrasi Dinamis Kartu Prakiraan Hari Ini (dari folder static/images/)
function renderTodayIllustration(weatherDesc) {
  const container = document.getElementById('todayIllustration');
  const card = document.getElementById('todayCard');
  if (!container) return;

  const desc = (weatherDesc || '').toLowerCase();
  let imgFile = 'berawan.png';
  let cardGradient = 'from-[#DDF3E6] to-[#CBEAD9] border-emerald-200/70';

  if (desc.includes('petir') || desc.includes('guntur')) {
    imgFile = 'badai.png';
    cardGradient = 'from-[#E2E8F0] to-[#CBD5E1] border-slate-300/80';
  } else if (desc.includes('hujan')) {
    imgFile = 'hujan.png';
    cardGradient = 'from-[#DCEEFB] to-[#C3E2F7] border-sky-200/80';
  } else if (desc.includes('cerah berawan')) {
    imgFile = 'berawan.png';
    cardGradient = 'from-[#FEF3C7] to-[#DDF3E6] border-amber-200/70';
  } else if (desc.includes('cerah')) {
    imgFile = 'cerah.png';
    cardGradient = 'from-[#FEF3C7] to-[#FDE68A] border-amber-300/70';
  } else if (desc.includes('kabut') || desc.includes('kabur') || desc.includes('asap')) {
    imgFile = 'kabut.png';
    cardGradient = 'from-[#E2E8F0] to-[#F1F5F9] border-slate-300/70';
  }

  container.innerHTML = `
    <img
      src="static/img/${imgFile}"
      alt="${weatherDesc || 'Ilustrasi Cuaca'}"
     />
    <!-- Lapisan gradasi transparan di sisi kiri agar tulisan tetap mudah dibaca -->
    <div class="absolute inset-0 bg-gradient-to-r from-white/80 via-white/35 to-transparent"></div>
  `;

  if (card) {
    card.className = `lg:col-span-5 relative overflow-hidden rounded-[24px] p-6 bg-gradient-to-br ${cardGradient} border flex flex-col justify-between transition-all duration-300`;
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
// 3. GRAFIK TREN HARIAN INTERAKTIF (KURVA, TITIK & HIGHLIGHT)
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

  // 2. Hitung posisi koordinat (x, y) pada kanvas SVG (viewBox 400x100)
  const xCoords = [35, 145, 255, 365];
  const minVal = Math.min(...values);
  const maxVal = Math.max(...values);
  const range = maxVal - minVal;

  const points = values.map((v, idx) => {
    const ratio = range === 0 ? 0.25 : (v - minVal) / range;
    const y = 78 - ratio * 56;
    return { x: xCoords[idx], y: Number(y.toFixed(1)) };
  });

  // 3. Perbarui posisi keempat titik <circle id="pt0..pt3">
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

  // 4. Bangun kurva Bezier halus melewati tepat di tengah setiap titik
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