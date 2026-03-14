// Array untuk menyimpan jawaban, indeks 0-119 untuk soal 1-120
let selectedAnswers = new Array(120).fill(null);
let totalTime = 60 * 60; // 60 menit dalam detik
let currentQuestion = 1;
// Label default, tidak lagi digunakan untuk menandai opsi karena urutan akan diacak
const defaultLabels = ['A', 'B', 'C', 'D', 'E'];

function updateSubmitButton() {
    const submitButton = document.getElementById('submit-button');
    if (selectedAnswers.some(answer => answer !== null)) {
        submitButton.style.backgroundColor = 'green';
        submitButton.style.cursor = 'pointer';
        submitButton.disabled = false;
    } else {
        submitButton.style.backgroundColor = 'gray';
        submitButton.style.cursor = 'not-allowed';
        submitButton.disabled = true;
    }
}

// Fungsi untuk mengacak array menggunakan algoritma Fisher-Yates
function shuffleArray(array) {
    for (let i = array.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [array[i], array[j]] = [array[j], array[i]];
    }
    return array;
}

function startCountdown() {
    const countdownElement = document.getElementById('countdown');
    const interval = setInterval(() => {
        let minutes = Math.floor(totalTime / 60);
        let seconds = totalTime % 60;
        countdownElement.textContent = `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
        totalTime--;

        if (totalTime < 0) {
            clearInterval(interval);
            alert('Waktu habis! Jawaban Anda akan dikirim.');
            kirimJawaban(); // Kirim jawaban otomatis jika waktu habis
        }
    }, 1000);
}

function tampilkanSoal(nomor) {
    fetch(`../../api/ambil_soal_psikologi_kepribadian_paket5.php?nomor=${nomor}`)
        .then(response => response.json())
        .then(data => {
            if (!data.error) {
                currentQuestion = nomor;

                // Tampilkan kategori soal
                document.getElementById('kategori-display').textContent = ` ${data.kategori}`;

                // Tampilkan pertanyaan
                document.getElementById('question-display').textContent = data.question;

                const optionsDisplay = document.getElementById('option-display');
                optionsDisplay.innerHTML = '';

                // Buat array objek opsi: { text, value }
                let opsi = data.options.map((option, index) => ({
                    text: option,
                    // Nilai yang tersimpan tetap berdasarkan posisi semula (index+1)
                    value: index + 1
                }));
                // Acak urutan opsi
                opsi = shuffleArray(opsi);

                // Tampilkan opsi yang sudah diacak
                opsi.forEach((opsiObj, index) => {
                    const optionElement = document.createElement('div');
                    optionElement.classList.add('option');
                    // Gunakan label default jika diinginkan, bisa juga dihilangkan
                    optionElement.textContent = `${defaultLabels[index]}. ${opsiObj.text}`;

                    // Tandai opsi jika sebelumnya sudah dipilih untuk soal ini
                    if (selectedAnswers[nomor - 1] === opsiObj.value) {
                        optionElement.style.backgroundColor = 'green';
                        optionElement.style.color = 'white';
                    } else {
                        optionElement.style.backgroundColor = '';
                        optionElement.style.color = '';
                    }

                    optionElement.onclick = () => {
                        // Hapus tanda warna pada semua opsi yang ditampilkan
                        const siblingOptions = optionElement.parentElement.children;
                        for (let i = 0; i < siblingOptions.length; i++) {
                            siblingOptions[i].style.backgroundColor = '';
                            siblingOptions[i].style.color = '';
                        }
                        // Tandai opsi yang diklik
                        optionElement.style.backgroundColor = 'green';
                        optionElement.style.color = 'white';
                        // Simpan jawaban berdasarkan nilai aslinya
                        pilihJawaban(nomor, opsiObj.value);
                    };

                    optionsDisplay.appendChild(optionElement);
                });

                // Atur status tombol navigasi
                document.getElementById('next-button').disabled = (nomor === 120);
                document.getElementById('prev-button').disabled = (nomor === 1);
            } else {
                // Tampilkan pesan error jika soal tidak ditemukan
                document.getElementById('kategori-display').textContent = '';
                document.getElementById('question-display').textContent = 'Soal tidak ditemukan.';
                document.getElementById('option-display').innerHTML = '';
            }
        });
}

function soalSelanjutnya() {
    if (currentQuestion < 120) {
        tampilkanSoal(currentQuestion + 1);
    }
}

function soalSebelumnya() {
    if (currentQuestion > 1) {
        tampilkanSoal(currentQuestion - 1);
    }
}

function pilihJawaban(nomor, jawaban) {
    selectedAnswers[nomor - 1] = jawaban;
    document.getElementById(`btn-${nomor}`).style.backgroundColor = 'green';
    updateSubmitButton();
}

function kirimJawaban() {
    fetch('../../api/submit_tryout_kepribadian.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ answers: selectedAnswers })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            
            window.location.href = data.redirect; // Redirect ke halaman kepribadian
        } else {
            alert('Gagal menyimpan jawaban: ' + data.message);
        }
    })
    .catch(error => console.error('Error:', error));
}

function resetJawaban() {
    selectedAnswers.fill(null);
    for (let i = 1; i <= 120; i++) {
        document.getElementById(`btn-${i}`).style.backgroundColor = '';
    }
    updateSubmitButton();
}

startCountdown();
