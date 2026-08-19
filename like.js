document.addEventListener("DOMContentLoaded", () => {
    const likeButtons = document.querySelectorAll('.like-btn');
    likeButtons.forEach(btn => {
        btn.addEventListener('click', async (e) => {
            e.preventDefault();

            const resourceId = btn.getAttribute('data-id');
            const countDisplay = btn.querySelector('.like-count');
            if (btn.classList.contains('loading')) return;
            btn.classList.add('loading');

            try {
                const response  = await fetch('/ajax-like', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: `id=${resourceId}`
                });

                if (!response.ok) throw new Error('Ошибка сервера');

                const result = await response.json();
                if (result.success) {
                    countDisplay.textContent = result.count;

                    if (result.status === 'liked') {
                        btn.classList.add('active');
                    } else {
                        btn.classList.remove('active');
                    }
                } else {
                    console.error('Ошибка сервера:', result.message);
                }
            } catch (error) {
                console.error('AJAX Error:', error);
                alert('Ошибка обработки лайка');
            } finally {
                btn.classList.remove('loading');
            }
        })
    })
})