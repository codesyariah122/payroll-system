// import './bootstrap';

import Alpine from 'alpinejs';
import Swal from 'sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';

window.Alpine = Alpine;
window.Swal = Swal;

window.AppAlerts = {
    success(message, title = 'Berhasil') {
        return Swal.fire({
            icon: 'success',
            title,
            text: message,
            timer: 2600,
            timerProgressBar: true,
            showConfirmButton: false,
            toast: true,
            position: 'top-end',
            background: '#0f172a',
            color: '#e2e8f0',
        });
    },

    warning(message, title = 'Perhatian') {
        return Swal.fire({
            icon: 'warning',
            title,
            text: message,
            confirmButtonText: 'Mengerti',
            confirmButtonColor: '#4f46e5',
            background: '#0f172a',
            color: '#e2e8f0',
        });
    },

    confirm({
        title = 'Konfirmasi tindakan',
        text = 'Tindakan ini tidak dapat dibatalkan.',
        confirmButtonText = 'Ya, lanjutkan',
        cancelButtonText = 'Batal',
        icon = 'warning',
    } = {}) {
        return Swal.fire({
            icon,
            title,
            text,
            showCancelButton: true,
            confirmButtonText,
            cancelButtonText,
            reverseButtons: true,
            focusCancel: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#475569',
            background: '#0f172a',
            color: '#e2e8f0',
        });
    },
};

document.addEventListener('DOMContentLoaded', () => {
    if (window.AppFlash?.message) {
        const type = window.AppFlash.type || 'success';
        const messageMap = {
            'profile-updated': 'Profil berhasil diperbarui.',
            'password-updated': 'Password berhasil diperbarui.',
            'verification-link-sent': 'Link verifikasi baru berhasil dikirim.',
        };

        const message = messageMap[window.AppFlash.message] || window.AppFlash.message;

        if (type === 'success') {
            window.AppAlerts.success(message);
        } else {
            window.AppAlerts.warning(message, 'Informasi');
        }
    }

    document.addEventListener('submit', async (event) => {
        const form = event.target.closest('form[data-confirm]');

        if (!form || form.dataset.confirmed === 'true') {
            return;
        }

        event.preventDefault();

        const result = await window.AppAlerts.confirm({
            title: form.dataset.confirmTitle,
            text: form.dataset.confirmText,
            confirmButtonText: form.dataset.confirmButton || 'Ya, lanjutkan',
            cancelButtonText: form.dataset.confirmCancel || 'Batal',
        });

        if (result.isConfirmed) {
            form.dataset.confirmed = 'true';
            form.submit();
        }
    }, true);

    document.addEventListener('submit', async (event) => {
        const form = event.target.closest('form[data-confirm-danger-period]');

        if (!form || form.dataset.confirmed === 'true') {
            return;
        }

        event.preventDefault();

        const result = await Swal.fire({
            icon: 'warning',
            title: 'Hapus payroll satu periode?',
            html: `
                <p style="margin:0 0 1rem;color:#cbd5e1;font-size:.95rem;line-height:1.5">
                    Data payroll dan PDF pada periode terpilih akan dihapus permanen. Riwayat periode lain tetap aman.
                </p>
                <label for="delete-period-confirmation" style="display:block;margin:0 0 .35rem;text-align:left;color:#e2e8f0;font-size:.875rem;font-weight:600">
                    Ketik <strong>Delete Periode</strong> untuk melanjutkan
                </label>
                <input id="delete-period-confirmation" class="swal2-input" autocomplete="off" placeholder="Delete Periode">
                <label for="delete-period-password" style="display:block;margin:1rem 0 .35rem;text-align:left;color:#e2e8f0;font-size:.875rem;font-weight:600">
                    Password admin saat ini
                </label>
                <input id="delete-period-password" type="password" class="swal2-input" autocomplete="current-password" placeholder="Masukkan password admin">
            `,
            showCancelButton: true,
            confirmButtonText: 'Hapus periode permanen',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            focusCancel: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#475569',
            background: '#0f172a',
            color: '#e2e8f0',
            preConfirm: () => {
                const confirmation = document.getElementById('delete-period-confirmation').value;
                const password = document.getElementById('delete-period-password').value;

                if (confirmation !== 'Delete Periode') {
                    Swal.showValidationMessage('Konfirmasi harus persis: Delete Periode');
                    return false;
                }

                if (!password) {
                    Swal.showValidationMessage('Password admin wajib diisi.');
                    return false;
                }

                return { confirmation, password };
            },
        });

        if (result.isConfirmed) {
            const confirmationField = document.createElement('input');
            confirmationField.type = 'hidden';
            confirmationField.name = 'confirmation';
            confirmationField.value = result.value.confirmation;

            const passwordField = document.createElement('input');
            passwordField.type = 'hidden';
            passwordField.name = 'current_password';
            passwordField.value = result.value.password;

            form.append(confirmationField, passwordField);
            form.dataset.confirmed = 'true';
            form.submit();
        }
    }, true);
});

Alpine.start();
