// Refresh otomatis untuk halaman daftar antrian setiap 10 detik.
if (window.location.pathname.includes('daftar-antrian.php')) {
  setInterval(() => window.location.reload(), 10000);
}
