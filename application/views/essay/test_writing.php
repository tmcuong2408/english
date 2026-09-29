<style>
    .test-container {
        /* max-width: 800px; */
        margin: 0 auto;
    }

    .test-card {
        background: var(--panel-bg);
        border: 1px solid var(--panel-border);
        border-radius: var(--card-radius);
        padding: 32px;
        backdrop-filter: blur(10px);
        margin-bottom: 24px;
        position: relative;
    }

    /* Top stats row */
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

    /* Progress bar */
    .progress-bar-container {
        width: 100%;
        height: 6px;
        background: var(--btn-ghost-bg);
        border-radius: 3px;
        overflow: hidden;
        margin-bottom: 32px;
    }

    .progress-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--primary), var(--accent));
        width: 0%;
        transition: width 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Question/Answer Area */
    .vi-prompt-title {
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--primary);
        letter-spacing: 1px;
        margin-bottom: 8px;
    }

    .vi-prompt-text {
        font-size: 20px;
        font-weight: 600;
        color: var(--title-color);
        line-height: 1.5;
        margin-bottom: 24px;
        padding-left: 12px;
        border-left: 4px solid var(--primary);
    }

    .input-label {
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--text-muted);
        letter-spacing: 1px;
        margin-bottom: 8px;
    }

    .auto-expand-textarea {
        width: 100%;
        min-height: 120px;
        /* Chiều cao ban đầu */
        height: auto;
        resize: none;
        /* Tắt góc kéo dãn thủ công */
        overflow-y: hidden;
        /* Bỏ thanh cuộn */
        box-sizing: border-box;
        padding: 12px;
        font-size: 16px;
        line-height: 1.5;
    }

    .answer-textarea {
        width: 100%;
        background: var(--textarea-bg);
        border: 1px solid var(--btn-ghost-border);
        border-radius: 10px;
        padding: 16px;
        color: var(--input-text);
        font-size: 16px;
        font-family: var(--font-family);
        line-height: 1.6;
        resize: vertical;
        min-height: 100px;
        transition: var(--transition);
        margin-bottom: 20px;
    }

    .answer-textarea:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px var(--primary-glow);
    }

    .answer-textarea:disabled {
        opacity: 0.7;
        background: var(--textarea-disabled-bg);
        cursor: not-allowed;
    }

    /* Feedback Area */
    .feedback-area {
        background: var(--feedback-bg);
        border: 1px solid var(--panel-border);
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 24px;
        display: none;
        animation: fadeIn 0.3s ease-out;
    }

    .feedback-title {
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 12px;
        letter-spacing: 0.5px;
    }

    .feedback-diff {
        font-size: 16px;
        line-height: 1.7;
        margin-bottom: 16px;
        color: var(--text-muted);
        background: var(--cloze-row-bg);
        padding: 14px;
        border-radius: 8px;
        border: 1px solid var(--cloze-row-border);
    }

    /* Diff Highlight Classes */
    .correct-word {
        color: var(--success);
        font-weight: 600;
        background: rgba(16, 185, 129, 0.06);
        padding: 2px 4px;
        border-radius: 4px;
    }

    .extra-word {
        color: var(--danger);
        text-decoration: line-through;
        background: rgba(244, 63, 94, 0.06);
        padding: 2px 4px;
        border-radius: 4px;
    }

    .missing-word {
        color: var(--warning);
        border-bottom: 2px dashed var(--warning);
        font-weight: 600;
        background: rgba(234, 179, 8, 0.06);
        padding: 2px 4px;
        border-radius: 4px;
    }

    .feedback-stats {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .feedback-accuracy {
        font-size: 14px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 12px;
    }

    /* Control Actions */
    .test-actions {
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

    .btn-check {
        background: linear-gradient(135deg, var(--primary), var(--primary-hover));
        color: #fff;
        box-shadow: 0 4px 14px var(--primary-glow);
    }

    .btn-check:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px var(--primary-glow);
    }

    .btn-next {
        background: linear-gradient(135deg, var(--accent), #a21caf);
        color: #fff;
        box-shadow: 0 4px 14px var(--accent-glow);
    }

    .btn-next:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px var(--accent-glow);
    }

    .btn-show-ans {
        background: linear-gradient(135deg, var(--warning, #f59e0b), #d97706);
        color: #fff;
        box-shadow: 0 4px 14px rgba(230, 150, 0, 0.3);
    }

    .btn-show-ans:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(230, 150, 0, 0.4);
    }

    .btn-hide-ans {
        background: linear-gradient(135deg, var(--danger, #f43f5e), #e11d48);
        color: #fff;
        box-shadow: 0 4px 14px rgba(220, 38, 38, 0.3);
    }

    .btn-hide-ans:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(220, 38, 38, 0.4);
    }

    /* Result screen styling */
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
        stroke: var(--success);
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
    <!-- Active Practice Card -->
    <div class="test-card" id="practice-card">
        <!-- Stats Row -->
        <div class="test-stats-row">
            <div class="test-stat-item" id="progress-text">
                <i class="fa-solid fa-layer-group"></i> Câu: 1 / 1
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

        <!-- Progress Bar -->
        <div class="progress-bar-container">
            <div class="progress-bar-fill" id="progress-bar-fill"></div>
        </div>

        <!-- Content -->
        <div class="vi-prompt-title">Dịch nghĩa tiếng Việt</div>
        <div class="vi-prompt-text" id="prompt-vi">Đang tải câu hỏi...</div>

        <div class="input-label">Viết lại câu bằng tiếng Anh</div>
        <textarea id="answer-input" class="answer-textarea auto-expand-textarea"
            placeholder="Nhập câu tiếng Anh tương ứng tại đây..." autofocus></textarea>

        <!-- Show Answer Box -->
        <div id="show-answer-box"
            style="display: none; background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.3); border-radius: 10px; padding: 16px; margin-bottom: 24px; animation: fadeIn 0.3s ease-out;">
            <div
                style="font-size: 13px; font-weight: 700; text-transform: uppercase; color: #d97706; margin-bottom: 8px; letter-spacing: 0.5px;">
                <i class="fa-solid fa-eye"></i> Gợi ý đáp án
            </div>
            <div id="show-answer-text" style="font-size: 16px; color: var(--title-color); font-weight: 500;"></div>
        </div>

        <!-- Feedback Box -->
        <div class="feedback-area" id="feedback-area">
            <div class="feedback-title" id="feedback-status-title">Kết quả đối chiếu</div>
            <div class="feedback-diff" id="feedback-diff-html"></div>
            <div class="feedback-stats">
                <span class="feedback-accuracy" id="feedback-accuracy-badge">Độ chính xác: 0%</span>
                <span style="font-size: 13px; color: var(--text-muted);" id="correct-ans-label"></span>
            </div>
        </div>

        <!-- Action buttons -->
        <div class="test-actions">
            <button type="button" class="btn-test btn-show-ans" id="btn-show-ans">
                <i class="fa-solid fa-eye"></i> Hiện đáp án
            </button>
            <button type="button" class="btn-test btn-check" id="btn-check-ans">
                <i class="fa-solid fa-circle-check"></i> Kiểm tra (Enter)
            </button>
            <button type="button" class="btn-test btn-retry" id="btn-retry-question" style="display: none;">
                Thử lại <i class="fa-solid fa-arrow-right"></i>
            </button>
            <button type="button" class="btn-test btn-next" id="btn-next-question" style="display: none;">
                Tiếp theo <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>
    </div>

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
        <p class="result-desc" id="result-comment">Bạn đã hoàn thành bài luyện tập ghi nhớ viết câu song ngữ.</p>

        <!-- Stats details -->
        <div class="result-stats-table">
            <div class="res-stat-col" style="border-right: 1px solid rgba(255,255,255,0.06);">
                <span class="res-stat-label">Tổng thời gian</span>
                <span class="res-stat-val" id="res-time">0s</span>
            </div>
            <div class="res-stat-col">
                <span class="res-stat-label">Độ chính xác TB</span>
                <span class="res-stat-val" id="res-accuracy">0%</span>
            </div>
        </div>

        <div style="display: flex; gap: 16px; justify-content: center;">
            <a href="<?php echo base_url('essay/practice/' . $essay['id']); ?>" class="btn-back">
                <i class="fa-solid fa-rotate-right"></i> Luyện tập lại
            </a>
            <button type="button" class="btn-test btn-check" id="btn-save-result" style="box-shadow: none;">
                <i class="fa-solid fa-floppy-disk"></i> Lưu kết quả & Về Dashboard
            </button>
        </div>
    </div>
</div>

<script>
    // Data passed from PHP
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

    let currentIndex = 0;
    const totalQuestions = Math.min(linesEn.length, linesVi.length);

    let scores = [];
    let isChecked = false;
    let isShowingAnswer = false;
    let secondsElapsed = 0;
    let timerInterval = null;

    // Elements
    const promptVi = document.getElementById('prompt-vi');
    const answerInput = document.getElementById('answer-input');
    const btnCheckAns = document.getElementById('btn-check-ans');
    const btnShowAns = document.getElementById('btn-show-ans');
    const showAnswerBox = document.getElementById('show-answer-box');
    const showAnswerText = document.getElementById('show-answer-text');
    const btnNextQuestion = document.getElementById('btn-next-question');
    const btnRetryQuestion = document.getElementById('btn-retry-question');
    const feedbackArea = document.getElementById('feedback-area');
    const feedbackDiffHtml = document.getElementById('feedback-diff-html');
    const feedbackAccuracyBadge = document.getElementById('feedback-accuracy-badge');
    const correctAnsLabel = document.getElementById('correct-ans-label');
    const progressText = document.getElementById('progress-text');
    const timerText = document.getElementById('timer-text');
    const progressBarFill = document.getElementById('progress-bar-fill');
    const btnPrev = document.getElementById('btn-prev');
    const btnNext = document.getElementById('btn-next');
    const btnJump = document.getElementById('btn-jump');
    const jumpInput = document.getElementById('jump-to-sentence');


    // Start practice
    function initPractice() {
        if (totalQuestions === 0) {
            alert('Bài viết chưa có nội dung hoặc dòng tương ứng!');
            window.location.href = "<?php echo base_url('essay/practice/' . $essay['id']); ?>";
            return;
        }

        jumpInput.max = totalQuestions;
        loadQuestion(0);
        startTimer();
    }

    // Timer functions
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

    // Load question
    function loadQuestion(index) {
        if (index < 0 || index >= totalQuestions) {
            return;
        }
        currentIndex = index;
        isChecked = false;
        isShowingAnswer = false;
        answerInput.value = '';
        answerInput.disabled = false;
        answerInput.focus();

        promptVi.innerText = linesVi[index];
        jumpInput.value = index + 1;

        // Progress display
        progressText.innerHTML = `<i class="fa-solid fa-layer-group"></i> Câu: ${index + 1} / ${totalQuestions}`;
        const progressPercent = ((index + 1) / totalQuestions) * 100;
        progressBarFill.style.width = `${progressPercent}%`;

        feedbackArea.style.display = 'none';
        if (showAnswerBox) showAnswerBox.style.display = 'none';
        btnShowAns.className = 'btn-test btn-show-ans';
        btnShowAns.innerHTML = '<i class="fa-solid fa-eye"></i> Hiện đáp án';
        btnCheckAns.style.display = 'inline-flex';
        btnShowAns.style.display = 'inline-flex';
        btnNextQuestion.style.display = 'none';

        // Hide retry button when loading a new question
        btnRetryQuestion.style.display = 'none';
        btnNext.disabled = index === totalQuestions - 1;
    }

    // Escape HTML values
    function escapeHTML(str) {
        return str
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    // Word diff algorithm using dynamic programming (LCS)
    function diffWords(target, input) {
        // Clean double spaces and trim
        let targetClean = target.trim().replace(/\s+/g, ' ');
        let inputClean = input.trim().replace(/\s+/g, ' ');

        let tWords = targetClean.split(' ');
        let iWords = inputClean.split(' ');

        if (inputClean === '') {
            // All words missing
            let html = tWords.map(w => `<span class="missing-word">${escapeHTML(w)}</span>`).join(' ');
            return { html: html, accuracy: 0 };
        }

        // DP table for LCS
        let dp = Array(tWords.length + 1).fill(null).map(() => Array(iWords.length + 1).fill(0));

        for (let i = 1; i <= tWords.length; i++) {
            for (let j = 1; j <= iWords.length; j++) {
                let w1 = tWords[i - 1].toLowerCase().replace(/[.,\/#!$%\^&\*;:{}=\-_`~()]/g, "");
                let w2 = iWords[j - 1].toLowerCase().replace(/[.,\/#!$%\^&\*;:{}=\-_`~()]/g, "");
                if (w1 === w2) {
                    dp[i][j] = dp[i - 1][j - 1] + 1;
                } else {
                    dp[i][j] = Math.max(dp[i - 1][j], dp[i][j - 1]);
                }
            }
        }

        // Backtrack
        let html = [];
        let i = tWords.length, j = iWords.length;
        let matchedCount = dp[i][j];

        while (i > 0 || j > 0) {
            if (i > 0 && j > 0) {
                let w1 = tWords[i - 1].toLowerCase().replace(/[.,\/#!$%\^&\*;:{}=\-_`~()]/g, "");
                let w2 = iWords[j - 1].toLowerCase().replace(/[.,\/#!$%\^&\*;:{}=\-_`~()]/g, "");
                if (w1 === w2) {
                    html.unshift(`<span class="correct-word">${escapeHTML(tWords[i - 1])}</span>`);
                    i--; j--;
                    continue;
                }
            }
            if (j > 0 && (i === 0 || dp[i][j - 1] >= dp[i - 1][j])) {
                html.unshift(`<span class="extra-word">${escapeHTML(iWords[j - 1])}</span>`);
                j--;
            } else {
                html.unshift(`<span class="missing-word">${escapeHTML(tWords[i - 1])}</span>`);
                i--;
            }
        }

        // Accuracy is based on matched words relative to total words in target
        let accuracy = Math.round((matchedCount / tWords.length) * 100);
        return { html: html.join(' '), accuracy: accuracy };
    }

    // Check answer
    function checkAnswer() {
        if (isChecked) return;

        const userInput = answerInput.value;
        const correctTarget = linesEn[currentIndex];

        const diffResult = diffWords(correctTarget, userInput);
        // Update scores array: replace existing entry for currentIndex or add new
        const existingIdx = scores.findIndex(s => s.index === currentIndex);
        if (existingIdx >= 0) {
            scores[existingIdx].score = diffResult.accuracy;
        } else {
            scores.push({ index: currentIndex, score: diffResult.accuracy });
        }
        touchPractice({ index: currentIndex, score: diffResult.accuracy });

        // Display Diff
        feedbackDiffHtml.innerHTML = diffResult.html;
        feedbackAccuracyBadge.innerText = `Độ chính xác: ${diffResult.accuracy}%`;

        // Update badge color based on score
        feedbackAccuracyBadge.className = 'feedback-accuracy';
        if (diffResult.accuracy >= 80) {
            feedbackAccuracyBadge.classList.add('score-high');
        } else if (diffResult.accuracy >= 50) {
            feedbackAccuracyBadge.classList.add('score-medium');
        } else {
            feedbackAccuracyBadge.classList.add('score-low');
        }

        // Show correct sentence label
        correctAnsLabel.innerHTML = `Đáp án gốc: <em style="color:#000;">${escapeHTML(correctTarget)}</em>`;

        // Disable input
        answerInput.disabled = true;

        // Toggle buttons
        if (showAnswerBox) showAnswerBox.style.display = 'none';
        feedbackArea.style.display = 'block';
        btnCheckAns.style.display = 'none';
        btnShowAns.style.display = 'none';
        btnNextQuestion.style.display = 'inline-flex';
        // Show retry button if current answer is not perfect
        if (diffResult.accuracy < 100) {
            btnRetryQuestion.style.display = 'inline-flex';
        } else {
            btnRetryQuestion.style.display = 'none';
        }

        isChecked = true;
        btnNextQuestion.focus();
    }

    function toggleAnswer() {
        if (isChecked) return;

        isShowingAnswer = !isShowingAnswer;

        if (isShowingAnswer) {
            showAnswerText.innerText = linesEn[currentIndex];
            showAnswerBox.style.display = 'block';

            btnShowAns.className = 'btn-test btn-hide-ans';
            btnShowAns.innerHTML = '<i class="fa-solid fa-eye-slash"></i> Ẩn đáp án';
        } else {
            showAnswerBox.style.display = 'none';

            btnShowAns.className = 'btn-test btn-show-ans';
            btnShowAns.innerHTML = '<i class="fa-solid fa-eye"></i> Hiện đáp án';
        }
    }

    // Navigation functions
    function nextQuestion() {
        if (currentIndex < totalQuestions - 1) {
            loadQuestion(currentIndex + 1);
        } else {
            showFinalResults();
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

    // Final result page
    function showFinalResults() {
        stopTimer();
        document.getElementById('practice-card').style.display = 'none';

        // Calculate average accuracy
        const sum = scores.reduce((acc, s) => acc + s.score, 0);
        const avgScore = scores.length > 0 ? Math.round(sum / scores.length) : 0;

        // Elements
        const finalScoreText = document.getElementById('final-score-percent');
        const scoreRingFill = document.getElementById('score-ring-fill');
        const resultCongrats = document.getElementById('result-congrats');
        const resultComment = document.getElementById('result-comment');
        const resTime = document.getElementById('res-time');
        const resAccuracy = document.getElementById('res-accuracy');

        // Update texts
        finalScoreText.innerText = `${avgScore}%`;
        resAccuracy.innerText = `${avgScore}%`;

        // Timer formatting
        const mins = Math.floor(secondsElapsed / 60);
        const secs = secondsElapsed % 60;
        resTime.innerText = `${mins > 0 ? mins + 'm ' : ''}${secs}s`;

        // Customize feedbacks
        if (avgScore >= 80) {
            resultCongrats.innerText = "Tuyệt vời! 🎉";
            resultComment.innerText = "Trí nhớ của bạn thật xuất sắc. Bạn đã làm chủ hoàn toàn bài văn này!";
        } else if (avgScore >= 50) {
            resultCongrats.innerText = "Khá tốt! 👍";
            resultComment.innerText = "Bạn đã ghi nhớ được phần lớn nội dung bài viết. Hãy ôn luyện thêm vài lần để đạt điểm tối đa!";
        } else {
            resultCongrats.innerText = "Cố gắng lên! 💪";
            resultComment.innerText = "Bạn cần chú ý kỹ hơn các cấu trúc câu trong bài. Luyện tập đều đặn sẽ giúp cải thiện điểm số đấy!";
        }

        // Ring offset transition
        // Ring perimeter = 2 * PI * r = 2 * 3.14159 * 70 = 439.82 (approx 440)
        const offset = 440 - (440 * avgScore) / 100;

        // Display result card
        document.getElementById('result-card').style.display = 'block';
        setTimeout(() => {
            scoreRingFill.style.strokeDashoffset = offset;
        }, 100);
    }

    // Save practice result to database
    function savePracticeResult() {
        const sum = scores.reduce((acc, s) => acc + s.score, 0);
        const avgScore = scores.length > 0 ? Math.round(sum / scores.length) : 0;

        const formData = new FormData();
        formData.append('essay_id', essayId);
        formData.append('mode', 'writing');
        formData.append('score', avgScore);
        formData.append('duration', secondsElapsed);
        formData.append('sentence_scores', JSON.stringify(scores));

        fetch(saveResultUrl, {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    window.location.href = "<?php echo base_url(); ?>";
                } else {
                    alert('Có lỗi xảy ra khi lưu kết quả: ' + data.message);
                }
            })
            .catch(err => {
                console.error('Lỗi khi gửi kết quả:', err);
                alert('Không thể kết nối đến máy chủ để lưu kết quả.');
            });
    }

    // Retry button reloads current question
    btnRetryQuestion.addEventListener('click', function () {
        // Reset UI for current question
        loadQuestion(currentIndex);
    });
    btnCheckAns.addEventListener('click', checkAnswer);
    btnShowAns.addEventListener('click', toggleAnswer);
    btnNextQuestion.addEventListener('click', nextQuestion);
    btnPrev.addEventListener('click', prevQuestion);
    btnNext.addEventListener('click', nextQuestion);
    btnJump.addEventListener('click', jumpToQuestion);
    document.getElementById('btn-save-result').addEventListener('click', savePracticeResult);

    // Keyboard support
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && isShowingAnswer) {
            e.preventDefault();
            toggleAnswer();
        }
    });

    answerInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            if (!isChecked) {
                checkAnswer();
            }
        }
    });

    jumpInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            jumpToQuestion();
        }
    });

    btnNextQuestion.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            nextQuestion();
        }
    });

    // Start on load
    window.addEventListener('DOMContentLoaded', initPractice);
    window.addEventListener('DOMContentLoaded', function () {
        const textarea = document.querySelector('.auto-expand-textarea');

        if (textarea) {
            // Hàm điều chỉnh chiều cao
            function adjustHeight() {
                textarea.style.height = 'auto'; // Reset về auto để tính lại scrollHeight
                textarea.style.height = textarea.scrollHeight + 'px'; // Gán chiều cao bằng đúng nội dung chữ
            }

            // Lắng nghe sự kiện người dùng gõ chữ
            textarea.addEventListener('input', adjustHeight);

            // Chạy 1 lần ban đầu phòng trường hợp có sẵn text
            adjustHeight();
        }
    });
</script>