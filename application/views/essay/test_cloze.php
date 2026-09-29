<style>
    .test-container {
        max-width: 800px;
        margin: 0 auto;
    }

    .test-card {
        background: var(--panel-bg);
        border: 1px solid var(--panel-border);
        border-radius: var(--card-radius);
        padding: 32px;
        backdrop-filter: blur(10px);
        margin-bottom: 24px;
    }

    .test-stats-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        font-size: 14px;
        color: var(--text-muted);
    }

    .test-stat-item {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .test-stat-item i {
        color: var(--primary);
    }

    .jump-input {
        width: 60px;
        text-align: center;
        background: var(--btn-ghost-bg);
        border: 1px solid var(--btn-ghost-border);
        color: var(--text-color);
        border-radius: 6px;
        padding: 4px;
    }

    .btn-nav {
        background: transparent;
        border: 1px solid var(--btn-ghost-border);
        color: var(--text-color);
        width: 30px;
        height: 30px;
        border-radius: 6px;
        cursor: pointer;
    }

    .btn-nav:hover {
        background: var(--btn-ghost-hover);
    }

    /* Cloze items structure */
    .cloze-instructions {
        background: var(--feedback-bg);
        border: 1px solid var(--panel-border);
        border-radius: 8px;
        padding: 12px 16px;
        font-size: 13px;
        color: var(--text-muted);
        margin-bottom: 24px;
    }

    .cloze-arena {
        display: flex;
        flex-direction: column;
        gap: 24px;
        margin-bottom: 32px;
    }

    .cloze-row {
        background: var(--cloze-row-bg);
        border: 1px solid var(--cloze-row-border);
        border-radius: 10px;
        padding: 18px;
        transition: var(--transition);
    }

    .cloze-row:hover {
        border-color: var(--cloze-row-hover-border);
        background: var(--cloze-row-hover-bg);
    }

    .cloze-en-line {
        font-size: 17px;
        line-height: 2;
        color: var(--title-color);
        margin-bottom: 8px;
        word-wrap: break-word;
    }

    .cloze-vi-line {
        font-size: 14px;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .cloze-vi-line i {
        color: var(--accent);
    }

    /* Input blanks */
    .cloze-blank {
        background: var(--blank-bg);
        border: 1px solid var(--blank-border);
        border-radius: 4px;
        color: var(--blank-text);
        padding: 2px 8px;
        font-size: 16px;
        font-weight: 500;
        text-align: center;
        font-family: var(--font-family);
        transition: var(--transition);
    }

    .cloze-blank:focus {
        outline: none;
        border-color: var(--primary);
        background: var(--btn-ghost-hover);
        box-shadow: 0 0 0 2px var(--primary-glow);
    }

    /* Checked blank states */
    .blank-correct {
        background: rgba(16, 185, 129, 0.15) !important;
        border-color: var(--success) !important;
        color: var(--success) !important;
        font-weight: 700;
    }

    .blank-incorrect {
        background: rgba(244, 63, 94, 0.15) !important;
        border-color: var(--danger) !important;
        color: var(--danger) !important;
        text-decoration: line-through;
    }

    .cloze-correct-hint {
        font-size: 12px;
        color: var(--success);
        font-weight: 600;
        margin-left: 4px;
        animation: fadeIn 0.2s ease-out;
    }

    /* Actions */
    .cloze-actions {
        display: flex;
        justify-content: flex-end;
        gap: 16px;
    }

    .btn-test {
        padding: 12px 24px;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 700;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: var(--transition);
    }

    /* Result screen */
    .result-screen {
        text-align: center;
        display: none;
        animation: fadeIn 0.4s ease-out;
    }

    .result-ring {
        position: relative;
        width: 150px;
        height: 150px;
        margin: 0 auto 28px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .result-ring svg {
        position: absolute;
        top: 0;
        left: 0;
        transform: rotate(-90deg);
        width: 100%;
        height: 100%;
    }

    .result-ring circle {
        fill: none;
        stroke-width: 10;
    }

    .result-ring .ring-bg {
        stroke: var(--panel-border);
    }

    .result-ring .ring-fill {
        stroke: var(--accent);
        stroke-dasharray: 440;
        stroke-dashoffset: 440;
        transition: stroke-dashoffset 1s ease-out;
        stroke-linecap: round;
    }

    .result-score-text {
        font-size: 32px;
        font-weight: 800;
        color: var(--title-color);
    }

    .result-title {
        font-size: 24px;
        font-weight: 800;
        color: var(--title-color);
        margin-bottom: 12px;
    }

    .result-desc {
        color: var(--text-muted);
        font-size: 15px;
        margin-bottom: 32px;
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
    }

    .result-stats-table {
        background: var(--cloze-row-bg);
        border: 1px solid var(--panel-border);
        border-radius: 10px;
        padding: 20px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        max-width: 400px;
        margin: 0 auto 32px;
    }

    .res-stat-col {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .res-stat-label {
        font-size: 12px;
        text-transform: uppercase;
        color: var(--text-muted);
        margin-bottom: 4px;
        letter-spacing: 0.5px;
    }

    .res-stat-val {
        font-size: 20px;
        font-weight: 700;
        color: var(--title-color);
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="test-container">
    <!-- Cloze Active Card -->
    <div class="test-card" id="practice-card">
        <div class="test-stats-row">
            <div class="test-stat-item" id="blank-count-text">
                <i class="fa-solid fa-puzzle-piece"></i> Câu 0/0 — 0 ô trống
            </div>
            <div class="test-stat-item" style="gap: 10px;">
                <button id="btn-prev" class="btn-nav" title="Câu trước"><i class="fa-solid fa-arrow-left"></i></button>
                <input type="number" id="jump-to-sentence" min="1" class="jump-input">
                <button id="btn-jump" class="btn-nav">Go</button>
                <button id="btn-next" class="btn-nav" title="Câu sau"><i class="fa-solid fa-arrow-right"></i></button>
            </div>
            <div class="test-stat-item" id="timer-text">
                <i class="fa-solid fa-clock"></i> 00:00
            </div>
        </div>

        <div class="cloze-instructions">
            <i class="fa-solid fa-circle-question"></i> Đọc bản dịch tiếng Việt bên dưới mỗi câu, sau đó điền từ tiếng
            Anh còn thiếu vào các ô trống tương ứng.
        </div>

        <!-- Arena -->
        <div class="cloze-arena" id="cloze-arena">
            <!-- Dynamically populated in JS -->
        </div>

        <!-- Actions -->
        <div class="cloze-actions">
            <button type="button" class="btn-test btn-show-ans" id="btn-show-ans">
                <i class="fa-solid fa-eye"></i> Hiện đáp án
            </button>
            <button type="button" class="btn-test btn-hide-ans" id="btn-hide-ans" style="display: none;">
                <i class="fa-solid fa-eye-slash"></i> Ẩn đáp án
            </button>
            <button type="button" class="btn-test btn-check" id="btn-submit-cloze"
                style="background: linear-gradient(135deg, var(--accent), #a21caf); box-shadow: 0 4px 14px var(--accent-glow); color: #fff;">
                <i class="fa-solid fa-circle-check"></i> Chốt đáp án
                <button type="button" class="btn-test btn-retry" id="btn-retry-cloze"
                    style="display:none; background: linear-gradient(135deg, var(--accent), #a21caf); box-shadow: 0 4px 14px var(--accent-glow); color: #fff;">Thử
                    lại</button></button>
            <button type="button" class="btn-test btn-check" id="btn-next-cloze"
                style="display:none; background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 4px 14px rgba(16,185,129,0.3); color: #fff;">
                <i class="fa-solid fa-arrow-right"></i> Kế tiếp
            </button>
            <button type="button" class="btn-test btn-check" id="btn-complete"
                style="display:none; background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 4px 14px rgba(16,185,129,0.3); color: #fff;">
                <i class="fa-solid fa-flag-checkered"></i> Hoàn thành
            </button>
        </div>
    </div

    <!-- Result Card -->
    <div class="test-card result-screen" id="result-card">
        <div class="result-ring">
            <svg>
                <circle class="ring-bg" cx="75" cy="75" r="70"></circle>
                <circle class="ring-fill" id="score-ring-fill" cx="75" cy="75" r="70"></circle>
            </svg>
            <div class="result-score-text" id="final-score-percent">0%</div>
        </div>

        <h2 class="result-title" id="result-congrats">Chúc mừng bạn!</h2>
        <p class="result-desc" id="result-comment">Bạn đã hoàn thành bài kiểm tra điền vào chỗ trống.</p>

        <!-- Stats details -->
        <div class="result-stats-table">
            <div class="res-stat-col" style="border-right: 1px solid rgba(255,255,255,0.06);">
                <span class="res-stat-label">Tổng thời gian</span>
                <span class="res-stat-val" id="res-time">0s</span>
            </div>
            <div class="res-stat-col">
                <span class="res-stat-label">Độ chính xác</span>
                <span class="res-stat-val" id="res-accuracy">0%</span>
            </div>
        </div>

        <div style="display: flex; gap: 16px; justify-content: center;">
            <a href="<?php echo base_url('essay/practice/' . $essay['id']); ?>" class="btn-back">
                <i class="fa-solid fa-rotate-right"></i> Luyện tập lại
            </a>
            <button type="button" class="btn-test btn-check" id="btn-save-result"
                style="background: linear-gradient(135deg, var(--accent), #a21caf); box-shadow: none;">
                <i class="fa-solid fa-floppy-disk"></i> Lưu kết quả & Về Dashboard
            </button>
        </div>
    </div>
</div>

<script>
    const linesEn = <?php echo json_encode($lines_en); ?>;
    const linesVi = <?php echo json_encode($lines_vi); ?>;
    const essayId = <?php echo $essay['id']; ?>;
    const saveResultUrl = "<?php echo base_url('essay/save_result'); ?>";
    const touchPracticeUrl = "<?php echo base_url('essay/touch_practice'); ?>";

    function touchPractice(sentenceScore) {
        const formData = new FormData();
        formData.append('essay_id', essayId);
        if (sentenceScore) {
            formData.append('sentence_score', JSON.stringify(sentenceScore));
        }
        fetch(touchPracticeUrl, {
            method: 'POST',
            body: formData
        }).catch(err => console.error('Lỗi touch practice:', err));
    }

    let totalBlanks = 0;
    let secondsElapsed = 0;
    let timerInterval = null;
    let finalScore = 0;
    let currentIndex = 0;
    const totalQuestions = Math.min(linesEn.length, linesVi.length);
    let sentenceScores = [];
    // Flag to prevent multiple submissions for the same sentence
    let clozeSubmitted = false;

    // Elements
    const clozeArena = document.getElementById('cloze-arena');
    const blankCountText = document.getElementById('blank-count-text');
    const timerText = document.getElementById('timer-text');
    const btnSubmitCloze = document.getElementById('btn-submit-cloze');
    const btnRetryCloze = document.getElementById('btn-retry-cloze');
    const btnShowAns = document.getElementById('btn-show-ans');
    const btnHideAns = document.getElementById('btn-hide-ans');
    const btnPrev = document.getElementById('btn-prev');
    const btnNext = document.getElementById('btn-next');
    const btnJump = document.getElementById('btn-jump');
    const jumpInput = document.getElementById('jump-to-sentence');
    const btnComplete = document.getElementById('btn-complete');
    const btnNextCloze = document.getElementById('btn-next-cloze');


    function escapeHTML(str) {
        return str
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function initCloze() {
        if (linesEn.length === 0) {
            alert('Bài văn chưa có nội dung!');
            window.location.href = "<?php echo base_url('essay/practice/' . $essay['id']); ?>";
            return;
        }

        jumpInput.max = totalQuestions;
        loadQuestion(0);
        startTimer();
    }

    function startTimer() {
        timerInterval = setInterval(() => {
            secondsElapsed++;
            const mins = Math.floor(secondsElapsed / 60).toString().padStart(2, '0');
            const secs = (secondsElapsed % 60).toString().padStart(2, '0');
            timerText.innerHTML = `<i class="fa-solid fa-clock"></i> ${mins}:${secs}`;
        }, 1000);
    }

    function stopTimer() {
        clearInterval(timerInterval);
    }

    function loadQuestion(index) {
        if (index < 0 || index >= totalQuestions) {
            return;
        }
        currentIndex = index;
        jumpInput.value = index + 1;
        generateClozeArena();
        btnPrev.disabled = index === 0;
        btnNext.disabled = index === totalQuestions - 1;
        // Ensure the submit button is visible and retry hidden for each new question
        btnSubmitCloze.style.display = 'inline-block';
        btnRetryCloze.style.display = 'none';
        btnNextCloze.style.display = 'none';
        btnComplete.style.display = 'none';
        clozeSubmitted = false;
    }

    function generateClozeArena() {
        let blankId = 0;
        let htmlRows = [];

        const lineEn = linesEn[currentIndex];
        const lineVi = linesVi[currentIndex] || '';

        // Split into tokens (keeping words and spacing/punctuation separate)
        // Regex splits by words, but captures spacing and punctuation as distinct tokens
        const tokens = lineEn.split(/([a-zA-Z0-9\u00C0-\u1EF9]+)/);
        let rowHtml = [];
        let sentenceBlanks = 0;

        for (let j = 0; j < tokens.length; j++) {
            const token = tokens[j];
            const isWord = /^[a-zA-Z0-9\u00C0-\u1EF9]+$/.test(token);

            // Word criteria: length > 2, and 25% probability of blanking out
            if (isWord && token.length > 2 && Math.random() < 0.28) {
                const width = Math.max(token.length * 11 + 10, 50);
                rowHtml.push(`<input type="text" class="cloze-blank" data-answer="${escapeHTML(token)}" style="width: ${width}px" id="blank-${blankId}" autocomplete="off">`);
                blankId++;
                sentenceBlanks++;
            } else {
                rowHtml.push(escapeHTML(token));
            }
        }

        // Fallback: If no blanks in this sentence, blank the longest word
        if (sentenceBlanks === 0) {
            // Find all valid words
            let wordIndices = [];
            for (let j = 0; j < tokens.length; j++) {
                if (/^[a-zA-Z0-9\u00C0-\u1EF9]+$/.test(tokens[j]) && tokens[j].length > 2) {
                    wordIndices.push(j);
                }
            }
            if (wordIndices.length > 0) {
                // Find the index of the longest word
                let longestIdx = wordIndices[0];
                for (let idx of wordIndices) {
                    if (tokens[idx].length > tokens[longestIdx].length) {
                        longestIdx = idx;
                    }
                }
                // Replace longest word with a blank
                const targetWord = tokens[longestIdx];
                const width = Math.max(targetWord.length * 11 + 10, 50);

                // Rebuild rowHtml
                rowHtml = [];
                for (let j = 0; j < tokens.length; j++) {
                    if (j === longestIdx) {
                        rowHtml.push(`<input type="text" class="cloze-blank" data-answer="${escapeHTML(targetWord)}" style="width: ${width}px" id="blank-${blankId}" autocomplete="off">`);
                        blankId++;
                    } else {
                        rowHtml.push(escapeHTML(tokens[j]));
                    }
                }
            }
        }

        htmlRows.push(`
            <div class="cloze-row">
                <div class="cloze-en-line">${rowHtml.join('')}</div>
                <div class="cloze-vi-line"><i class="fa-solid fa-language"></i> ${escapeHTML(lineVi)}</div>
            </div>
        `);

        totalBlanks = blankId;
        blankCountText.innerHTML = `<i class="fa-solid fa-puzzle-piece"></i> Câu ${currentIndex + 1}/${totalQuestions} — ${totalBlanks} ô trống`;
        clozeArena.innerHTML = htmlRows.join('');
    }

    function checkClozeTest() {
        // Prevent re-submission if already submitted for this sentence
        if (clozeSubmitted) {
            return;
        }
        stopTimer();
        let correctCount = 0;

        for (let i = 0; i < totalBlanks; i++) {
            const blankEl = document.getElementById(`blank-${i}`);
            const userAnswer = blankEl.value.trim().toLowerCase();
            const correctAnswer = blankEl.getAttribute('data-answer').trim().toLowerCase();

            // Clear previous styles
            blankEl.classList.remove('blank-correct', 'blank-incorrect');
            blankEl.disabled = true;

            // Remove any old correct hint elements
            const existingHint = blankEl.nextSibling;
            if (existingHint && existingHint.classList && existingHint.classList.contains('cloze-correct-hint')) {
                existingHint.remove();
            }

            if (userAnswer === correctAnswer) {
                blankEl.classList.add('blank-correct');
                correctCount++;
            } else {
                blankEl.classList.add('blank-incorrect');
                // Insert correct answer hint next to it
                const correctWord = blankEl.getAttribute('data-answer');
                blankEl.insertAdjacentHTML('afterend', `<span class="cloze-correct-hint">(${correctWord})</span>`);
            }
        }

        const score = totalBlanks > 0 ? Math.round((correctCount / totalBlanks) * 100) : 100;
        // Update or add score for current sentence
        const existingIdx = sentenceScores.findIndex(s => s.index === currentIndex);
        if (existingIdx >= 0) {
            sentenceScores[existingIdx].score = score;
        } else {
            sentenceScores.push({ index: currentIndex, score: score });
        }
        touchPractice({ index: currentIndex, score: score });
        clozeSubmitted = true;
        // Show retry button, hide submit button
        btnSubmitCloze.style.display = 'none';
        btnRetryCloze.style.display = 'inline-block';

        if (currentIndex === totalQuestions - 1) {
            // Show complete button on the last question
            btnNextCloze.style.display = 'none';
            btnComplete.style.display = 'inline-flex';
        } else {
            // Show next button alongside retry
            btnNextCloze.style.display = 'inline-flex';
        }
    }

    function showAnswer() {
        for (let i = 0; i < totalBlanks; i++) {
            const blankEl = document.getElementById(`blank-${i}`);
            const correctAnswer = blankEl.getAttribute('data-answer');
            blankEl.value = correctAnswer;
            blankEl.classList.add('blank-correct');
            blankEl.disabled = true;
        }
        // Only record score 0 if user hasn't already submitted this sentence
        if (!clozeSubmitted) {
            sentenceScores.push({ index: currentIndex, score: 0 });
            touchPractice({ index: currentIndex, score: 0 });
        }
        // Hide "Hiện đáp án" and "Chốt đáp án" buttons
        btnShowAns.style.display = 'none';
        btnSubmitCloze.style.display = 'none';
        // Show "Thử lại" button
        btnRetryCloze.style.display = 'inline-block';
    }

    function nextQuestion() {
        if (currentIndex < totalQuestions - 1) {
            loadQuestion(currentIndex + 1);
        } else {
            checkClozeTest();
        }
    }

    function prevQuestion() {
        if (currentIndex > 0) {
            loadQuestion(currentIndex - 1);
        }
    }

    function jumpToQuestion() {
        const questionNum = parseInt(jumpInput.value, 10);
        if (!isNaN(questionNum) && questionNum >= 1 && questionNum <= totalQuestions) {
            loadQuestion(questionNum - 1);
        } else {
            alert(`Vui lòng nhập số từ 1 đến ${totalQuestions}`);
        }
    }

    function showFinalResults() {
        const sum = sentenceScores.reduce((acc, s) => acc + s.score, 0);
        finalScore = sentenceScores.length > 0 ? Math.round(sum / sentenceScores.length) : 0;
        document.getElementById('practice-card').style.display = 'none';

        // Elements
        const finalScoreText = document.getElementById('final-score-percent');
        const scoreRingFill = document.getElementById('score-ring-fill');
        const resultCongrats = document.getElementById('result-congrats');
        const resultComment = document.getElementById('result-comment');
        const resTime = document.getElementById('res-time');
        const resAccuracy = document.getElementById('res-accuracy');

        finalScoreText.innerText = `${finalScore}%`;
        resAccuracy.innerText = `${finalScore}%`;

        const mins = Math.floor(secondsElapsed / 60);
        const secs = secondsElapsed % 60;
        resTime.innerText = `${mins > 0 ? mins + 'm ' : ''}${secs}s`;

        if (finalScore >= 80) {
            resultCongrats.innerText = "Tuyệt vời! 🏆";
            resultComment.innerText = `Kỹ năng từ vựng và ngữ cảnh của bạn quá đỉnh.`;
        } else if (finalScore >= 50) {
            resultCongrats.innerText = "Tốt lắm! 🌟";
            resultComment.innerText = `Hãy làm lại để lấp đầy những chỗ còn quên nhé!`;
        } else {
            resultCongrats.innerText = "Cần nỗ lực thêm! 💡";
            resultComment.innerText = `Đừng lo lắng, hãy học lại bài văn này để mở rộng vốn từ!`;
        }

        const offset = 440 - (440 * finalScore) / 100;
        document.getElementById('result-card').style.display = 'block';
        setTimeout(() => {
            scoreRingFill.style.strokeDashoffset = offset;
        }, 100);
    }

    function savePracticeResult() {
        const sum = sentenceScores.reduce((acc, s) => acc + s.score, 0);
        finalScore = sentenceScores.length > 0 ? Math.round(sum / sentenceScores.length) : 0;

        const formData = new FormData();
        formData.append('essay_id', essayId);
        formData.append('mode', 'cloze');
        formData.append('score', finalScore);
        formData.append('duration', secondsElapsed);
        formData.append('sentence_scores', JSON.stringify(sentenceScores));

        fetch(saveResultUrl, {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    window.location.href = "<?php echo base_url(); ?>";
                } else {
                    alert('Có lỗi xảy ra: ' + data.message);
                }
            })
            .catch(err => {
                console.error('Lỗi khi gửi kết quả:', err);
                alert('Không thể kết nối đến máy chủ để lưu kết quả.');
            });
    }

    // Event listeners
    btnSubmitCloze.addEventListener('click', checkClozeTest);
    btnRetryCloze.addEventListener('click', function () {
        // Reset blanks for current sentence
        for (let i = 0; i < totalBlanks; i++) {
            const blankEl = document.getElementById(`blank-${i}`);
            blankEl.value = '';
            blankEl.disabled = false;
            blankEl.classList.remove('blank-correct', 'blank-incorrect');
            const hint = blankEl.nextSibling;
            if (hint && hint.classList && hint.classList.contains('cloze-correct-hint')) {
                hint.remove();
            }
        }
        // Remove recorded score for this sentence if exists
        const idx = sentenceScores.findIndex(s => s.index === currentIndex);
        if (idx !== -1) {
            sentenceScores.splice(idx, 1);
        }
        clozeSubmitted = false;
        btnRetryCloze.style.display = 'none';
        btnNextCloze.style.display = 'none';
        btnSubmitCloze.style.display = 'inline-block';
        btnShowAns.style.display = 'inline-block'; // Make "Hiện đáp án" visible again
    });
    btnShowAns.addEventListener('click', showAnswer);
    btnPrev.addEventListener('click', prevQuestion);
    btnNext.addEventListener('click', nextQuestion);
    btnJump.addEventListener('click', jumpToQuestion);
    document.getElementById('btn-save-result').addEventListener('click', savePracticeResult);
    btnNextCloze.addEventListener('click', nextQuestion);
    btnComplete.addEventListener('click', showFinalResults);

    // Support submit with enter inside inputs
    clozeArena.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && e.target.classList.contains('cloze-blank')) {
            e.preventDefault();
            // Move focus to next blank
            const blanks = Array.from(document.querySelectorAll('.cloze-blank'));
            const currentIdx = blanks.indexOf(e.target);
            if (currentIdx !== -1 && currentIdx < blanks.length - 1) {
                blanks[currentIdx + 1].focus();
            }
        }
    });

    window.addEventListener('DOMContentLoaded', initCloze);
</script>