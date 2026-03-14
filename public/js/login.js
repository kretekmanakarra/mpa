document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('login-form');
    const messageDiv = document.getElementById('message-container');

    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(loginForm);
            const data = Object.fromEntries(formData.entries());

            const submitButton = loginForm.querySelector('button[type="submit"]');
            const originalButtonText = submitButton.innerHTML;
            submitButton.disabled = true;
            submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Autentikasi...';

            try {
                const response = await fetch('../../api/login.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (response.ok) {
                    showMessage('Login berhasil! Mengarahkan ke dashboard...', 'success');
                    window.location.href = result.redirect_url;
                } else {
                    let errorMessage = result.error || 'Terjadi kesalahan tidak diketahui.';
                    showMessage(errorMessage, 'danger');
                     if(result.action === 'redirect') {
                        setTimeout(() => window.location.href = result.url, 2000);
                    }
                }

            } catch (error) {
                showMessage('Tidak dapat terhubung ke server. Periksa koneksi Anda.', 'danger');
            }
            finally {
                submitButton.disabled = false;
                submitButton.innerHTML = originalButtonText;
            }
        });
    }

    function showMessage(message, type) {
        messageDiv.innerHTML = `<div class="alert alert-${type} py-2 small border-0 text-center rounded-3 mb-4">${message}</div>`;
    }
});
