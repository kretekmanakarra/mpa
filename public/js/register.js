document.addEventListener('DOMContentLoaded', () => {
    const registerForm = document.getElementById('register-form');
    const messageDiv = document.getElementById('message-container');

    if (registerForm) {
        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(registerForm);
            const data = Object.fromEntries(formData.entries());

            const submitButton = registerForm.querySelector('button[type="submit"]');
            submitButton.disabled = true;
            submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...';

            try {
                const response = await fetch('../api/register.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (response.ok) {
                    showMessage(result.success, 'success');
                    setTimeout(() => {
                        window.location.href = 'login.php?status=registered';
                    }, 2000);
                } else {
                    showMessage(result.error || 'An unknown error occurred.', 'danger');
                }

            } catch (error) {
                showMessage('Could not connect to the server. Please try again later.', 'danger');
            }
            finally {
                submitButton.disabled = false;
                submitButton.innerHTML = 'Register';
            }
        });
    }

    function showMessage(message, type) {
        messageDiv.innerHTML = `<div class="alert alert-${type}">${message}</div>`;
    }
});
