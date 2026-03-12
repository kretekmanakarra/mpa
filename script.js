// JavaScript untuk efek tambahan
document.querySelectorAll('.question-card').forEach(card => {
    card.addEventListener('mouseenter', () => {
        card.style.transform = 'scale(1.05)';
    });
    card.addEventListener('mouseleave', () => {
        card.style.transform = 'scale(1)';
    });
});
document.addEventListener('DOMContentLoaded', function() {
    let currentQuestion = 1;  // Inisialisasi nomor soal saat ini
    const totalQuestions = document.querySelectorAll('.question-box').length;  // Menghitung jumlah total soal
    const nextButton = document.getElementById('next-button');  // Tombol untuk melanjutkan ke soal berikutnya
    const form = document.getElementById('quiz-form');  // Formulir yang digunakan untuk mengumpulkan jawaban

    // Menampilkan soal pertama
    showQuestion(currentQuestion);

    // Menampilkan tombol "Next" setelah pengguna memilih jawaban
    form.addEventListener('change', function() {
        nextButton.classList.remove('hide');
    });
    npm install tailwindcss @tailwindcss/vite
    // Menangani klik tombol "Next"
    nextButton.addEventListener('click', function() {
        currentQuestion++;
        if (currentQuestion <= totalQuestions) {
            showQuestion(currentQuestion);
            nextButton.classList.add('hide');  // Menyembunyikan tombol sampai jawaban dipilih
        } else {
            form.submit();  // Mengirim formulir setelah semua soal dijawab
        }
    });

    // Fungsi untuk menampilkan soal berdasarkan nomor
    function showQuestion(questionNumber) {
        document.querySelectorAll('.question-box').forEach((box, index) => {
            if (index === questionNumber - 1) {
                box.classList.add('show');  // Menampilkan soal saat ini
            } else {
                box.classList.remove('show');  // Menyembunyikan soal lainnya
            }
        });
    }
});
// script.js
let correctAnswer = 'u'; // Jawaban yang benar

function checkAnswer() {
    let userAnswer = document.getElementById('answer').value.toLowerCase();
    let result = document.getElementById('result');
    
    if (userAnswer === correctAnswer) {
        result.textContent = 'Jawaban Benar!';
        result.style.color = 'green';
    } else {
        result.textContent = 'Jawaban Salah. Coba lagi!';
        result.style.color = 'red';
    }
}
