<style>
    .test-container {
        max-width: 700px;
        margin: 0 auto;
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
        background: linear-gradient(90deg, var(--success), #059669);
        width: 0%;
        transition: width 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Flashcard Container and Flip Animation */
    .flashcard-wrapper {
        perspective: 1000px;
        margin-bottom: 32px;
        height: 280px;
        cursor: pointer;
    }

    .flashcard-inner {
        position: relative;
        width: 100%;
        height: 100%;
        text-align: center;
        transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        transform-style: preserve-3d;
    }

    .flashcard-wrapper.flipped .flashcard-inner {
        transform: rotateY(180deg);
    }

    .card-face {
        position: absolute;
        width: 100%;
        height: 100%;
        backface-visibility: hidden;
        -webkit-backface-visibility: hidden;
        border-radius: var(--card-radius);
        border: 1px solid var(--panel-border);
        padding: 40px 32px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        box-shadow: 0 10px 25px -5px var(--card-hover-shadow);
    }

    .card-front {
        background: var(--card-front-bg);
        color: var(--card-front-text);
    }

    .card-front::after {
        content: 'Chạm để lật thẻ 🔄';
        position: absolute;
        bottom: 20px;
        font-size: 13px;
        color: var(--text-muted);
        font-weight: 500;
        letter-spacing: 0.5px;
    }

    .card-back {
        background: var(--card-back-bg);
        border-color: var(--card-back-border);
        color: var(--card-back-text);
        transform: rotateY(180deg);
    }

    .card-back::after {
        content: 'Đáp án tiếng Anh';
        position: absolute;
        bottom: 20px;
        font-size: 13px;
        color: var(--primary);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .card-lbl {
        font-size: 11px;
        text-transform: uppercase;
        color: var(--text-muted);
        letter-spacing: 1.5px;
        margin-bottom: 12px;
        font-weight: 700;
    }

    .card-front .card-lbl {
        color: var(--accent);
    }

    .card-txt {
        font-size: 22px;
        font-weight: 600;
        line-height: 1.5;
        max-width: 550px;
    }

    /* Flip options */
    .flashcard-actions {
        display: flex;
        justify-content: center;
        gap: 16px;
        margin-top: 24px;
        min-height: 50px;
    }

    .btn-rate {
        flex: 1;
        max-width: 160px;
        padding: 12px 0;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        color: #fff;
        transition: var(--transition);
        animation: fadeInUp 0.3s ease-out;
    }

    .rate-forgot {
        background: rgba(244, 63, 94, 0.1);
        border: 1px solid rgba(244, 63, 94, 0.3);
        color: var(--danger);
    }

    .rate-forgot:hover {
        background: var(--danger);
        color: #fff;
        box-shadow: 0 4px 12px var(--danger-glow);
    }

    .rate-vague {
        background: rgba(234, 179, 8, 0.1);
        border: 1px solid rgba(234, 179, 8, 0.3);
        color: var(--warning);
    }

    .rate-vague:hover {
        background: var(--warning);
        color: #fff;
        box-shadow: 0 4px 12px rgba(234, 179, 8, 0.3);
    }

    .rate-mastered {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.3);
        color: var(--success);
    }

    .rate-mastered:hover {
        background: var(--success);
        color: #fff;
        box-shadow: 0 4px 12px var(--success-glow);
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

    /* Results */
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

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(5px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="test-container">
    <!-- Active Practice Area -->
    <div id="practice-card">
        <div class="test-stats-row">
            <div class="test-stat-item" id="progress-text">
                <i class="fa-solid fa-layer-group"></i> Thẻ: 1 / 1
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

        <div class="progress-bar-container">
            <div class="progress-bar-fill" id="progress-bar-fill"></div>
        </div>

        <!-- The 3D Rotating Card -->
        <div class="flashcard-wrapper" id="flashcard-wrapper">
            <div class="flashcard-inner">
                <!-- Front Side: Vietnamese -->
                <div class="card-face card-front">
                    <span class="card-lbl">Nghĩa tiếng Việt</span>
                    <div class="card-txt" id="card-vi-text">Đang tải thẻ...</div>
                </div>
                <!-- Back Side: English -->
                <div class="card-face card-back">
                    <span class="card-lbl">Đáp án tiếng Anh</span>
                    <div class="card-txt" id="card-en-text">Loading answer...</div>
                </div>
            </div>
        </div>

        <!-- Rating Buttons (Visible only when flipped) -->
        <div class="flashcard-actions" id="rating-actions">
            <!-- Dynamically populated in JS based on flip state -->
            <button type="button" class="btn-test btn-check" id="btn-flip" style="background: linear-gradient(135deg, var(--primary), var(--primary-hover)); box-shadow: 0 4px 14px var(--primary-glow);">
                <i class="fa-solid fa-rotate"></i> Lật thẻ để xem đáp án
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
        <p class="result-desc" id="result-comment">Bạn đã hoàn thành bài luyện tập ghi nhớ qua thẻ song ngữ.</p>

        <div class="result-stats-table">
            <div class="res-stat-col" style="border-right: 1px solid rgba(255,255,255,0.06);">
                <span class="res-stat-label">Tổng thời gian</span>
                <span class="res-stat-val" id="res-time">0s</span>
            </div>
            <div class="res-stat-col">
                <span class="res-stat-label">Tỷ lệ thuộc bài</span>
                <span class="res-stat-val" id="res-accuracy">0%</span>
            </div>
        </div>

        <div style="display: flex; gap: 16px; justify-content: center;">
            <a href="<?php echo base_url('essay/practice/' . $essay['id']); ?>" class="btn-back">
                <i class="fa-solid fa-rotate-right"></i> Luyện tập lại
            </a>
            <button type="button" class="btn-test btn-check" id="btn-save-result" style="box-shadow: none; background: linear-gradient(135deg, var(--success), #059669);">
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

    let currentIndex = 0;
    const totalCards = Math.min(linesEn.length, linesVi.length);

    let ratings = []; // 0, 50, or 100 for each card
    let secondsElapsed = 0;
    let timerInterval = null;
    let finalScore = 0;

    // Elements
    const cardViText = document.getElementById('card-vi-text');
    const cardEnText = document.getElementById('card-en-text');
    const flashcardWrapper = document.getElementById('flashcard-wrapper');
    const ratingActions = document.getElementById('rating-actions');
    const progressText = document.getElementById('progress-text');
    const timerText = document.getElementById('timer-text');
    const progressBarFill = document.getElementById('progress-bar-fill');
    const btnPrev = document.getElementById('btn-prev');
    const btnNext = document.getElementById('btn-next');
    const btnJump = document.getElementById('btn-jump');
    const jumpInput = document.getElementById('jump-to-sentence');


    function initFlashcard() {
        if (totalCards === 0) {
            alert('Bài văn chưa có nội dung!');
            window.location.href = "<?php echo base_url('essay/practice/' . $essay['id']); ?>";
            return;
        }

        jumpInput.max = totalCards;
        loadCard(0);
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

    function loadCard(index) {
        if (index < 0 || index >= totalCards) {
            return;
        }
        currentIndex = index;
        jumpInput.value = index + 1;
        flashcardWrapper.classList.remove('flipped');
        
        cardViText.innerText = linesVi[index];
        cardEnText.innerText = linesEn[index];

        progressText.innerHTML = `<i class="fa-solid fa-layer-group"></i> Thẻ: ${index + 1} / ${totalCards}`;
        const progressPercent = ((index + 1) / totalCards) * 100;
        progressBarFill.style.width = `${progressPercent}%`;

        // Render "Flip" button initially
        ratingActions.innerHTML = `
            <button type="button" class="btn-test btn-check" id="btn-flip" style="background: linear-gradient(135deg, var(--primary), var(--primary-hover)); box-shadow: 0 4px 14px var(--primary-glow);">
                <i class="fa-solid fa-rotate"></i> Lật thẻ xem đáp án
            </button>
        `;

        document.getElementById('btn-flip').addEventListener('click', flipCard);
        btnPrev.disabled = index === 0;
        btnNext.disabled = index === totalCards - 1;
    }

    function flipCard() {
        if (flashcardWrapper.classList.contains('flipped')) return;

        flashcardWrapper.classList.add('flipped');

        // Delay updating action buttons slightly to smooth transition
        setTimeout(() => {
            ratingActions.innerHTML = `
                <button type="button" class="btn-rate rate-forgot" id="rate-0">
                    <i class="fa-solid fa-xmark"></i> Quên rồi
                </button>
                <button type="button" class="btn-rate rate-vague" id="rate-50">
                    <i class="fa-solid fa-circle-question"></i> Mang máng
                </button>
                <button type="button" class="btn-rate rate-mastered" id="rate-100">
                    <i class="fa-solid fa-check"></i> Thuộc lòng
                </button>
            `;

            document.getElementById('rate-0').addEventListener('click', () => recordScore(0));
            document.getElementById('rate-50').addEventListener('click', () => recordScore(50));
            document.getElementById('rate-100').addEventListener('click', () => recordScore(100));
        }, 150);
    }

    function recordScore(score) {
        const existingRatingIndex = ratings.findIndex(r => r.index === currentIndex);
        if (existingRatingIndex > -1) {
            ratings[existingRatingIndex].score = score;
        } else {
            ratings.push({index: currentIndex, score: score});
        }
        touchPractice({index: currentIndex, score: score});
        
        if (currentIndex < totalCards - 1) {
            loadCard(currentIndex + 1);
        } else {
            showFinalResults();
        }
    }
    
    function nextQuestion() {
        if (currentIndex < totalCards - 1) {
            loadCard(currentIndex + 1);
        }
    }

    function prevQuestion() {
        if (currentIndex > 0) {
            loadCard(currentIndex - 1);
        }
    }

    function jumpToQuestion() {
        const questionNum = parseInt(jumpInput.value, 10);
        if (!isNaN(questionNum) && questionNum >= 1 && questionNum <= totalCards) {
            loadCard(questionNum - 1);
        } else {
            alert(`Vui lòng nhập số từ 1 đến ${totalCards}`);
        }
    }

    function showFinalResults() {
        stopTimer();
        document.getElementById('practice-card').style.display = 'none';

        const sum = ratings.reduce((a, b) => a + b.score, 0);
        finalScore = ratings.length > 0 ? Math.round(sum / ratings.length) : 0;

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
            resultCongrats.innerText = "Xuất sắc! 🎩";
            resultComment.innerText = `Điểm ghi nhớ: ${finalScore}%. Bài văn này đã in sâu vào tâm trí bạn!`;
        } else if (finalScore >= 50) {
            resultCongrats.innerText = "Khá ổn! 🚀";
            resultComment.innerText = `Điểm ghi nhớ: ${finalScore}%. Một số câu còn hơi mơ hồ, hãy tiếp tục ôn tập nhé!`;
        } else {
            resultCongrats.innerText = "Cố gắng luyện tập thêm! 📚";
            resultComment.innerText = `Điểm ghi nhớ: ${finalScore}%. Hãy dành thêm chút thời gian xem lại bản dịch Anh-Việt của bài này nhé.`;
        }

        const offset = 440 - (440 * finalScore) / 100;
        document.getElementById('result-card').style.display = 'block';
        setTimeout(() => {
            scoreRingFill.style.strokeDashoffset = offset;
        }, 100);
    }

    function savePracticeResult() {
        const sum = ratings.reduce((a, b) => a + b.score, 0);
        finalScore = ratings.length > 0 ? Math.round(sum / ratings.length) : 0;
        
        const formData = new FormData();
        formData.append('essay_id', essayId);
        formData.append('mode', 'flashcard');
        formData.append('score', finalScore);
        formData.append('duration', secondsElapsed);
        formData.append('sentence_scores', JSON.stringify(ratings));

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

    // Keyboard support (Space to flip, 1-2-3 to rate)
    document.addEventListener('keydown', (e) => {
        if (document.getElementById('practice-card').style.display === 'none') return;

        if (e.code === 'Space') {
            e.preventDefault();
            const btnFlip = document.getElementById('btn-flip');
            if (btnFlip) {
                flipCard();
            }
        } else if (flashcardWrapper.classList.contains('flipped')) {
            if (e.key === '1') {
                recordScore(0);
            } else if (e.key === '2') {
                recordScore(50);
            } else if (e.key === '3') {
                recordScore(100);
            }
        }
    });

    flashcardWrapper.addEventListener('click', () => {
        const btnFlip = document.getElementById('btn-flip');
        if (btnFlip) {
            flipCard();
        }
    });
    
    btnPrev.addEventListener('click', prevQuestion);
    btnNext.addEventListener('click', nextQuestion);
    btnJump.addEventListener('click', jumpToQuestion);
    document.getElementById('btn-save-result').addEventListener('click', savePracticeResult);

    window.addEventListener('DOMContentLoaded', initFlashcard);
</script>
