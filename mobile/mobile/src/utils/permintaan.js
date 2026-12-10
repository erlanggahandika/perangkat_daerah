export const STATUS_VALID = ['diajukan', 'diverifikasi', 'ditolak', 'disetujui', 'dikerjakan', 'selesai'];

// Warna status mengikuti tampilan web.
export const STATUS_COLOR = {
  diajukan: '#555555',
  diverifikasi: '#8A5300',
  disetujui: '#8A5300',
  dikerjakan: '#8A5300',
  selesai: '#1B6E35',
  ditolak: '#B3231A',
};

export const JENIS_LABEL = {
  aplikasi_baru: 'Aplikasi baru',
  pengembangan_fitur: 'Pengembangan fitur',
  perbaikan_bug: 'Perbaikan bug',
};

const BULAN = [
  'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
  'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
];

export function formatTanggal(tanggal) {
  if (!tanggal) return '-';
  const [y, m, d] = String(tanggal).slice(0, 10).split('-').map(Number);
  if (!y || !m || !d || !BULAN[m - 1]) return String(tanggal);
  return `${String(d).padStart(2, '0')} ${BULAN[m - 1]} ${y}`;
}

// 1234567 -> "1.234.567" (tanpa Intl, supaya aman di Hermes/Android).
export function formatAngka(nilai) {
  return String(Math.round(Number(nilai || 0))).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

export const duaDigit = (n) => String(n).padStart(2, '0');

export function errorMessage(error) {
  const res = error?.response;
  if (!res) return 'Tidak ada koneksi. Periksa jaringan Anda lalu coba lagi.';
  if (res.status === 403) return 'Anda tidak memiliki akses ke data ini.';
  if (res.status === 404) return 'Data tidak ditemukan.';
  const msg = res.data?.message;
  const rincian = Object.values(res.data?.errors || {}).flat().filter(Boolean).join(' ');
  if (rincian) return rincian;
  if (typeof msg === 'string' && msg) return msg;
  return 'Server sedang bermasalah. Coba lagi beberapa saat.';
}

// Ubah nilai apa pun jadi teks yang aman dirender. API kadang mengirim relasi
// sebagai objek, mis. perangkat_daerah: { id, nama }.
export function teks(nilai, fallback = '') {
  if (nilai === null || nilai === undefined || nilai === '') return fallback;
  if (typeof nilai === 'string') return nilai;
  if (typeof nilai === 'number' || typeof nilai === 'boolean') return String(nilai);
  if (Array.isArray(nilai)) return nilai.map((v) => teks(v)).filter(Boolean).join(', ') || fallback;
  if (typeof nilai === 'object') {
    const v = nilai.nama ?? nilai.name ?? nilai.label ?? nilai.judul ?? nilai.title ?? nilai.nama_file;
    return v !== undefined ? teks(v, fallback) : fallback;
  }
  return fallback;
}