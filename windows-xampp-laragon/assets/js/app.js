document.querySelectorAll('.js-confirm-delete').forEach((el) => {
    el.addEventListener('click', (event) => {
        const ok = window.confirm('Yakin ingin menghapus data ini?');
        if (!ok) {
            event.preventDefault();
        }
    });
});

document.querySelectorAll('.js-confirm-return').forEach((el) => {
    el.addEventListener('click', (event) => {
        const ok = window.confirm('Konfirmasi: buku pada transaksi ini sudah dikembalikan?');
        if (!ok) {
            event.preventDefault();
        }
    });
});

const statusSelect = document.querySelector('#status');
const returnDateInput = document.querySelector('#tanggal_kembali');

if (statusSelect && returnDateInput) {
    const toggleReturnField = () => {
        if (statusSelect.value === 'kembali') {
            returnDateInput.setAttribute('required', 'required');
        } else {
            returnDateInput.removeAttribute('required');
        }
    };

    statusSelect.addEventListener('change', toggleReturnField);
    toggleReturnField();
}
