document.addEventListener('DOMContentLoaded', () => {
    const state = {
        questions: [],
        answers: [],
        currentQuestionIndex: 0,
        timeLeft: 0,
        timerInterval: null,
        kategori: '',
        paket: '',
        view: 'exam' // exam, result, review
    };

    const params = new URLSearchParams(window.location.search);
    state.kategori = params.get('kategori');
    state.paket = params.get('paket');
    state.view = params.get('view') || 'exam';

    if (state.view === 'exam') {
        startExam();
    } else {
        loadPage(state.view);
    }

    function startExam() {
        fetch(`../../api/latihan.php?action=start&kategori=${state.kategori}&paket=${state.paket}`)
            .then(res => res.json())
            .then(data => {
                state.questions = data.questions;
                state.answers = new Array(data.total_questions).fill(null);
                state.timeLeft = data.time_limit;
                renderExamView();
                renderQuestion();
                startTimer();
            });
    }

    function loadPage(view) {
         fetch(`../../api/latihan.php?action=${view}&kategori=${state.kategori}&paket=${state.paket}`)
            .then(res => res.json())
            .then(data => {
                if(view === 'result') renderResultView(data);
                if(view === 'review') renderReviewView(data);
            });
    }

    function renderExamView() {
        const app = document.getElementById('app-container');
        const navItems = state.questions.map((_, i) => `<div id="nav-${i}" onclick="window.goToQuestion(${i})" class="nav-item">${i+1}</div>`).join('');
        app.innerHTML = `
            <div class="grid lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-6">
                     <div class="glass-panel p-8 min-h-[550px]">
                        <span id="q-badge" class="q-badge"></span>
                        <h2 id="question-display" class="text-2xl font-bold my-8"></h2>
                        <div id="option-list" class="space-y-4"></div>
                        <div class="flex gap-4 mt-16">
                            <button onclick="window.move(-1)" class="btn-secondary">Previous</button>
                            <button onclick="window.move(1)" class="btn-primary">Next</button>
                        </div>
                    </div>
                </div>
                <aside class="space-y-6">
                    <div class="timer-panel"><div id="timer"></div></div>
                    <div class="glass-panel p-6">
                        <div class="flex justify-between mb-4"><h4 class="font-bold uppercase">Navigation</h4><span id="status-done"></span></div>
                        <div class="grid grid-cols-5 gap-3">${navItems}</div>
                        <button id="submit-btn" onclick="window.finishExam()" class="btn-finish" disabled>Finish</button>
                    </div>
                </aside>
            </div>
        `;
    }

    function renderQuestion() {
        const q = state.questions[state.currentQuestionIndex];
        document.getElementById('question-display').innerHTML = q.question;
        document.getElementById('q-badge').innerText = `Question ${state.currentQuestionIndex + 1}`;
        
        const optionList = document.getElementById('option-list');
        optionList.innerHTML = '';
        q.options.forEach((opt, idx) => {
            const char = String.fromCharCode(65 + idx);
            const isSelected = state.answers[state.currentQuestionIndex] === char;
            const optDiv = document.createElement('div');
            optDiv.className = `opt-item ${isSelected ? 'selected' : ''}`;
            optDiv.innerHTML = `<div class="opt-char">${char}</div><span>${opt}</span>`;
            optDiv.onclick = () => selectAnswer(char);
            optionList.appendChild(optDiv);
        });

        updateNav();
    }
    
    function selectAnswer(char) {
        state.answers[state.currentQuestionIndex] = char;
        renderQuestion(); // Re-render to show selection
        updateNav();
        checkFinishButton();
    }

    function updateNav() {
        document.querySelectorAll('.nav-item').forEach((el, i) => {
            el.classList.remove('active', 'answered');
            if (state.answers[i] !== null) el.classList.add('answered');
            if (i === state.currentQuestionIndex) el.classList.add('active');
        });
        document.getElementById('status-done').innerText = `${state.answers.filter(a => a).length}/${state.questions.length}`;
    }

    function startTimer() {
        state.timerInterval = setInterval(() => {
            state.timeLeft--;
            const m = Math.floor(state.timeLeft / 60);
            const s = state.timeLeft % 60;
            document.getElementById('timer').innerText = `${m}:${s.toString().padStart(2, '0')}`;
            if (state.timeLeft <= 0) {
                clearInterval(state.timerInterval);
                finishExam();
            }
        }, 1000);
    }

    function checkFinishButton() {
        const doneCount = state.answers.filter(a => a).length;
        const btn = document.getElementById('submit-btn');
        if (doneCount > 0) {
            btn.disabled = false;
            btn.classList.add('enabled');
        }
    }

    window.goToQuestion = (index) => {
        state.currentQuestionIndex = index;
        renderQuestion();
    }

    window.move = (step) => {
        const newIndex = state.currentQuestionIndex + step;
        if (newIndex >= 0 && newIndex < state.questions.length) {
            state.currentQuestionIndex = newIndex;
            renderQuestion();
        }
    }

    window.finishExam = () => {
        if (!confirm('Are you sure you want to finish?')) return;
        clearInterval(state.timerInterval);

        const payload = { answers: state.answers.map((ans, i) => ({ id: state.questions[i].id, answer: ans })) };

        fetch(`../../api/latihan.php?action=submit&kategori=${state.kategori}&paket=${state.paket}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        }).then(() => {
            window.location.href = `?kategori=${state.kategori}&paket=${state.paket}&view=result`;
        });
    }

    function renderResultView(data) {
        document.getElementById('app-container').innerHTML = `
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl font-bold mb-4">Test Complete!</h1>
                <p class="mb-8">Here is your performance summary:</p>
                <div class="grid grid-cols-3 gap-4 mb-8">
                    <div class="stat-card"><div>Correct</div><div class="text-3xl font-bold">${data.correct}</div></div>
                    <div class="stat-card"><div>Incorrect</div><div class="text-3xl font-bold">${data.incorrect}</div></div>
                     <div class="stat-card"><div>Score</div><div class="text-3xl font-bold">${data.score}</div></div>
                </div>
                <a href="?kategori=${state.kategori}&paket=${state.paket}&view=review" class="btn-primary">Review Answers</a>
            </div>
        `;
    }

    function renderReviewView(data) {
        const reviewItems = data.review_data.map(item => {
            const isCorrect = item.jawaban_user === item.kunci_jawaban;
            return `
                <div class="p-6 rounded-lg ${isCorrect ? 'bg-green-100' : 'bg-red-100'}">
                    <p class="font-bold mb-4">${item.soal}</p>
                    <p>Your answer: ${item.jawaban_user} ${isCorrect ? '✅' : `❌ (Correct: ${item.kunci_jawaban})`}</p>
                </div>
            `;
        }).join('');
        document.getElementById('app-container').innerHTML = `
             <div class="max-w-4xl mx-auto">
                 <h1 class="text-3xl font-bold mb-8">Reviewing Your Answers</h1>
                 <div class="space-y-4">${reviewItems}</div>
                 <a href="halaman_akademik.php" class="btn-secondary mt-8">Back to Menu</a>
             </div>
        `;
    }
});
