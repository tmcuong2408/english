<style>
    .practice-header {
        background: var(--panel-bg);
        border: 1px solid var(--panel-border);
        border-radius: var(--card-radius);
        padding: 32px;
        margin-bottom: 32px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        backdrop-filter: blur(10px);
    }

    .practice-header-info h1 {
        font-size: 26px;
        font-weight: 800;
        color: var(--title-color);
        margin-bottom: 8px;
        letter-spacing: -0.5px;
    }

    .practice-header-info p {
        color: var(--text-muted);
        font-size: 15px;
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    .practice-header-info p span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-back {
        background: var(--btn-ghost-bg);
        border: 1px solid var(--btn-ghost-border);
        color: var(--text-color);
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: var(--transition);
    }

    .btn-back:hover {
        background: var(--btn-ghost-hover);
        color: var(--title-color);
    }

    /* Modes Grid */
    .modes-title {
        font-size: 20px;
        font-weight: 700;
        color: var(--title-color);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .modes-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 24px;
        margin-bottom: 48px;
    }

    .mode-card {
        background: var(--panel-bg);
        border: 1px solid var(--panel-border);
        border-radius: var(--card-radius);
        padding: 32px 24px;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        overflow: hidden;
        transition: var(--transition);
        backdrop-filter: blur(10px);
    }

    .mode-card::before {
        content: '';
        position: absolute;
        width: 120px;
        height: 120px;
        top: -60px;
        right: -60px;
        border-radius: 50%;
        pointer-events: none;
        transition: var(--transition);
    }

    .mode-card-writing::before { background: radial-gradient(circle, var(--primary-glow) 0%, transparent 70%); }
    .mode-card-cloze::before { background: radial-gradient(circle, var(--accent-glow) 0%, transparent 70%); }
    .mode-card-flashcard::before { background: radial-gradient(circle, var(--success-glow) 0%, transparent 70%); }

    .mode-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px -10px rgba(0, 0, 0, 0.4);
    }

    .mode-card-writing:hover { border-color: rgba(99, 102, 241, 0.4); }
    .mode-card-cloze:hover { border-color: rgba(217, 70, 239, 0.4); }
    .mode-card-flashcard:hover { border-color: rgba(16, 185, 129, 0.4); }

    .mode-icon {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: #fff;
        margin-bottom: 24px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }

    .mode-card-writing .mode-icon { background: linear-gradient(135deg, #6366f1, #4f46e5); }
    .mode-card-cloze .mode-icon { background: linear-gradient(135deg, #d946ef, #a21caf); }
    .mode-card-flashcard .mode-icon { background: linear-gradient(135deg, #10b981, #059669); }

    .mode-name {
        font-size: 20px;
        font-weight: 700;
        color: var(--title-color);
        margin-bottom: 12px;
    }

    .mode-desc {
        font-size: 14px;
        color: var(--text-muted);
        line-height: 1.5;
        margin-bottom: 28px;
        flex-grow: 1;
        max-width: 280px;
    }

    .btn-start-mode {
        width: 100%;
        padding: 12px 20px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: var(--transition);
    }

    .mode-card-writing .btn-start-mode { background: rgba(99, 102, 241, 0.1); border: 1px solid rgba(99, 102, 241, 0.3); color: var(--primary); }
    .mode-card-cloze .btn-start-mode { background: rgba(217, 70, 239, 0.1); border: 1px solid rgba(217, 70, 239, 0.3); color: var(--accent); }
    .mode-card-flashcard .btn-start-mode { background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); color: var(--success); }

    .mode-card-writing:hover .btn-start-mode { background: var(--primary); color: #fff; box-shadow: 0 4px 12px var(--primary-glow); border-color: transparent; }
    .mode-card-cloze:hover .btn-start-mode { background: var(--accent); color: #fff; box-shadow: 0 4px 12px var(--accent-glow); border-color: transparent; }
    .mode-card-flashcard:hover .btn-start-mode { background: var(--success); color: #fff; box-shadow: 0 4px 12px var(--success-glow); border-color: transparent; }

    /* History section */
    .history-container {
        background: var(--panel-bg);
        border: 1px solid var(--panel-border);
        border-radius: var(--card-radius);
        padding: 32px;
        backdrop-filter: blur(10px);
    }

    .history-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--title-color);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .history-table-wrapper {
        overflow-x: auto;
    }

    .history-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
        font-size: 14px;
    }

    .history-table th {
        color: var(--text-muted);
        font-weight: 600;
        padding: 12px 16px;
        border-bottom: 1px solid var(--panel-border);
    }

    .history-table td {
        padding: 16px;
        border-bottom: 1px solid var(--panel-border);
        color: var(--text-color);
    }

    .history-table tr:last-child td {
        border-bottom: none;
    }

    .history-mode-badge {
        font-size: 12px;
        font-weight: 600;
        padding: 4px 8px;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .history-writing { background: rgba(99, 102, 241, 0.1); color: var(--primary); }
    .history-cloze { background: rgba(217, 70, 239, 0.1); color: var(--accent); }
    .history-flashcard { background: rgba(16, 185, 129, 0.1); color: var(--success); }

    .no-history {
        text-align: center;
        padding: 32px 0;
        color: var(--text-muted);
        font-style: italic;
    }
</style>

<!-- Practice Header -->
<div class="practice-header">
    <div class="practice-header-info">
        <h1><?php echo html_escape($essay['title']); ?></h1>
        <p>
            <span><i class="fa-solid fa-file-word"></i> <?php echo $essay['word_count']; ?> từ</span>
            <span><i class="fa-solid fa-rotate-left"></i> Đã luyện tập <?php echo $essay['practice_count']; ?> lần</span>
            <?php if ($essay['last_practice_at']): ?>
                <span><i class="fa-solid fa-calendar-days"></i> Gần nhất: <?php echo date('d/m/Y H:i', strtotime($essay['last_practice_at'])); ?></span>
            <?php endif; ?>
        </p>
    </div>
    <a href="<?php echo base_url(); ?>" class="btn-back" id="btn-back-dashboard">
        <i class="fa-solid fa-arrow-left"></i> Quay lại
    </a>
</div>

<!-- Modes Selection -->
<h2 class="modes-title">
    <i class="fa-solid fa-gamepad" style="color: var(--primary);"></i>
    Chọn chế độ ôn luyện
</h2>

<div class="modes-grid">
    <!-- Writing Mode -->
    <div class="mode-card mode-card-writing" id="mode-writing">
        <div class="mode-icon"><i class="fa-solid fa-keyboard"></i></div>
        <div class="mode-name">Ghi nhớ viết câu</div>
        <div class="mode-desc">Hệ thống hiển thị nghĩa tiếng Việt từng dòng, bạn gõ lại tiếng Anh. Hỗ trợ đối chiếu độ trùng khớp từng từ.</div>
        <a href="<?php echo base_url('essay/test/' . $essay['id'] . '/writing'); ?>" class="btn-start-mode" id="start-writing-btn">
            <i class="fa-solid fa-play"></i> Bắt đầu học
        </a>
    </div>

    <!-- Cloze Mode -->
    <div class="mode-card mode-card-cloze" id="mode-cloze">
        <div class="mode-icon"><i class="fa-solid fa-puzzle-piece"></i></div>
        <div class="mode-name">Điền chỗ trống</div>
        <div class="mode-desc">Các từ vựng quan trọng trong bài văn sẽ được ẩn đi. Bạn dựa vào bản dịch để điền từ đúng vào ô trống.</div>
        <a href="<?php echo base_url('essay/test/' . $essay['id'] . '/cloze'); ?>" class="btn-start-mode" id="start-cloze-btn">
            <i class="fa-solid fa-play"></i> Bắt đầu học
        </a>
    </div>

    <!-- Flashcard Mode -->
    <div class="mode-card mode-card-flashcard" id="mode-flashcard">
        <div class="mode-icon"><i class="fa-solid fa-layer-group"></i></div>
        <div class="mode-name">Thẻ ghi nhớ</div>
        <div class="mode-desc">Xem bản dịch tiếng Việt, tự suy nghĩ bản dịch tiếng Anh và lật thẻ để kiểm tra câu trả lời của bạn.</div>
        <a href="<?php echo base_url('essay/test/' . $essay['id'] . '/flashcard'); ?>" class="btn-start-mode" id="start-flashcard-btn">
            <i class="fa-solid fa-play"></i> Bắt đầu học
        </a>
    </div>
</div>

<!-- Practice History -->
<div class="history-container">
    <h3 class="history-title">
        <i class="fa-solid fa-clock-rotate-left" style="color: var(--primary);"></i>
        Lịch sử ôn luyện gần đây
    </h3>
    
    <div class="history-table-wrapper">
        <?php if (empty($history)): ?>
            <div class="no-history" id="no-history">Bạn chưa thực hiện lần ôn luyện nào cho bài văn này. Hãy chọn một chế độ phía trên để bắt đầu!</div>
        <?php else: ?>
            <table class="history-table" id="history-table">
                <thead>
                    <tr>
                        <th>Chế độ ôn tập</th>
                        <th>Thời gian thực hiện</th>
                        <th>Độ chính xác / Điểm</th>
                        <th>Thời gian làm bài</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($history as $log): ?>
                        <tr>
                            <td>
                                <?php if ($log['mode'] === 'writing'): ?>
                                    <span class="history-mode-badge history-writing"><i class="fa-solid fa-keyboard"></i> Viết câu</span>
                                <?php elseif ($log['mode'] === 'cloze'): ?>
                                    <span class="history-mode-badge history-cloze"><i class="fa-solid fa-puzzle-piece"></i> Điền từ</span>
                                <?php else: ?>
                                    <span class="history-mode-badge history-flashcard"><i class="fa-solid fa-layer-group"></i> Thẻ nhớ</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('d/m/Y H:i:s', strtotime($log['practiced_at'])); ?></td>
                            <td>
                                <?php 
                                    $s = floatval($log['score']);
                                    $c = 'color: var(--danger); font-weight: 700;';
                                    if ($s >= 80) $c = 'color: var(--success); font-weight: 700;';
                                    elseif ($s >= 50) $c = 'color: var(--warning); font-weight: 700;';
                                ?>
                                <span style="<?php echo $c; ?>"><?php echo round($s, 1); ?>%</span>
                            </td>
                            <td>
                                <?php 
                                    $min = floor($log['duration_seconds'] / 60);
                                    $sec = $log['duration_seconds'] % 60;
                                    echo ($min > 0 ? $min . ' phút ' : '') . $sec . ' giây';
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
