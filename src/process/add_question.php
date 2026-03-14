<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pilihan</title>
    <style>
        .answer-list {
            list-style-type: none; /* Hapus bullet */
            padding: 0;
        }
        .answer-item {
            cursor: pointer;
            padding: 10px;
            background-color: #f1f1f1;
            margin: 5px 0;
            text-align: center;
            border: 1px solid #ccc;
        }
        .answer-item:hover {
            background-color: #ddd; /* Efek hover */
        }
    </style>
</head>
<body>

<h1>Daftar Pilihan</h1>
<!-- Form untuk menambah atau mengedit pilihan -->
<input type="text" id="input-answer" placeholder="Masukkan jawaban" />
<button id="add-answer">Tambah</button>
<button id="edit-answer" style="display: none;">Edit</button>

<!-- Daftar pilihan -->
<ul class="answer-list" id="answer-list"></ul>

<script>
    let selectedAnswerIndex = null; // Menyimpan indeks jawaban yang dipilih

    // Fungsi untuk menambah jawaban
    function addAnswer() {
        const input = document.getElementById('input-answer');
        const answerText = input.value.trim();
        if (answerText) {
            const list = document.getElementById('answer-list');
            const listItem = document.createElement('li');
            listItem.className = 'answer-item';
            listItem.textContent = answerText;

            // Menambahkan event listener untuk edit
            listItem.addEventListener('click', function() {
                selectedAnswerIndex = Array.from(list.children).indexOf(listItem);
                input.value = answerText; // Isi input dengan jawaban yang dipilih
                document.getElementById('edit-answer').style.display = 'inline'; // Tampilkan tombol edit
            });

            list.appendChild(listItem);
            input.value = ''; // Kosongkan input setelah menambah
        }
    }

    // Fungsi untuk mengedit jawaban yang dipilih
    function editAnswer() {
        const input = document.getElementById('input-answer');
        const answerText = input.value.trim();
        if (answerText && selectedAnswerIndex !== null) {
            const list = document.getElementById('answer-list');
            list.children[selectedAnswerIndex].textContent = answerText; // Ganti teks jawaban
            input.value = ''; // Kosongkan input
            document.getElementById('edit-answer').style.display = 'none'; // Sembunyikan tombol edit
            selectedAnswerIndex = null; // Reset indeks
        }
    }

    document.getElementById('add-answer').addEventListener('click', addAnswer);
    document.getElementById('edit-answer').addEventListener('click', editAnswer);
</script>

</body>
</html>
