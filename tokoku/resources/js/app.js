// Konfirmasi hapus/aksi berbahaya tanpa inline handler (agar lolos CSP script-src 'self')
document.addEventListener('submit', (e) => {
    const msg = e.target.dataset.confirm;
    if (msg && !window.confirm(msg)) e.preventDefault();
});

// Pratinjau gambar sebelum upload
document.addEventListener('change', (e) => {
    const input = e.target;
    if (input.type !== 'file' || !input.dataset.preview) return;
    const img = document.getElementById(input.dataset.preview);
    const file = input.files && input.files[0];
    if (img && file) { img.src = URL.createObjectURL(file); img.classList.remove('hidden'); }
});

// Hitung total di form penjualan/PO
const recalc = () => {
    const out = document.getElementById('grand-total');
    if (!out) return;
    let total = 0;
    document.querySelectorAll('[data-price]').forEach((el) => {
        total += (parseInt(el.value || '0', 10) || 0) * parseInt(el.dataset.price, 10);
    });
    out.textContent = 'Rp ' + total.toLocaleString('id-ID');
};
document.addEventListener('input', recalc);
document.addEventListener('DOMContentLoaded', recalc);
