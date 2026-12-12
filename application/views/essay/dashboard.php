<style>
    /* Stats Section */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 24px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: var(--panel-bg);
        border: 1px solid var(--panel-border);
        border-radius: var(--card-radius);
        padding: 24px;
        display: flex;
        align-items: center;
        gap: 20px;
        position: relative;
        overflow: hidden;
        transition: var(--transition);
        backdrop-filter: blur(10px);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        width: 150px;
        height: 150px;
        background: radial-gradient(circle, var(--primary-glow) 0%, transparent 70%);
        top: -75px;
        right: -75px;
        pointer-events: none;
    }

    .stat-card.accent-card::before {
        background: radial-gradient(circle, var(--accent-glow) 0%, transparent 70%);
    }

    .stat-card.success-card::before {
        background: radial-gradient(circle, var(--success-glow) 0%, transparent 70%);
    }

    .stat-card:hover {
        transform: translateY(-4px);
        border-color: rgba(255, 255, 255, 0.12);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #fff;
    }

    .stat-1 .stat-icon { background: linear-gradient(135deg, #6366f1, #4f46e5); }
    .stat-2 .stat-icon { background: linear-gradient(135deg, #d946ef, #a21caf); }
    .stat-3 .stat-icon { background: linear-gradient(135deg, #10b981, #059669); }

    .stat-info h3 {
        font-size: 14px;
        color: var(--text-muted);
        font-weight: 500;
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-number {
        font-size: 32px;
        font-weight: 800;
        color: var(--title-color);
    }

    /* Section Headers */
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .section-title {
        font-size: 22px;
        font-weight: 700;
        background: linear-gradient(135deg, var(--title-color) 70%, var(--text-muted));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Essay Cards */
    .essay-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 24px;
    }

    .essay-card {
        background: var(--panel-bg);
        border: 1px solid var(--panel-border);
        border-radius: var(--card-radius);
        padding: 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        transition: var(--transition);
        backdrop-filter: blur(10px);
    }

    .essay-card:hover {
        transform: translateY(-6px);
        border-color: rgba(99, 102, 241, 0.4);
        box-shadow: 0 15px 30px -10px rgba(99, 102, 241, 0.2);
    }

    .essay-header {
        margin-bottom: 16px;
    }

    .essay-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--title-color);
        margin-bottom: 8px;
        line-height: 1.4;
        transition: var(--transition);
    }

    .essay-card:hover .essay-title {
        color: var(--primary);
    }

    .essay-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 20px;
    }

    .meta-badge {
        font-size: 12px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--badge-bg);
        border: 1px solid var(--badge-border);
        color: var(--text-muted);
    }

    .meta-badge i {
        font-size: 11px;
    }

    .badge-primary {
        background: rgba(99, 102, 241, 0.1);
        border-color: rgba(99, 102, 241, 0.2);
        color: var(--primary);
    }

    .score-badge {
        font-size: 12px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 20px;
    }

    .score-high {
        background: rgba(16, 185, 129, 0.15);
        border: 1px solid rgba(16, 185, 129, 0.3);
        color: var(--success);
    }

    .score-medium {
        background: rgba(234, 179, 8, 0.15);
        border: 1px solid rgba(234, 179, 8, 0.3);
        color: var(--warning);
    }

    .score-low {
        background: rgba(244, 63, 94, 0.15);
        border: 1px solid rgba(244, 63, 94, 0.3);
        color: var(--danger);
    }

    .essay-excerpt {
        font-size: 14px;
        color: var(--text-muted);
        margin-bottom: 20px;
        line-height: 1.5;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .essay-actions {
        display: flex;
        gap: 12px;
        align-items: center;
        border-top: 1px solid var(--panel-border);
        padding-top: 16px;
        margin-top: auto;
    }

    .action-btn {
        flex: 1;
        padding: 10px 14px;
        font-size: 13px;
        font-weight: 600;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        text-decoration: none;
        transition: var(--transition);
        cursor: pointer;
    }

    .btn-practice {
        background: linear-gradient(135deg, var(--primary), var(--primary-hover));
        color: #fff;
        border: none;
        box-shadow: 0 4px 10px rgba(99, 102, 241, 0.2);
    }

    .btn-practice:hover {
        box-shadow: 0 6px 15px rgba(99, 102, 241, 0.3);
        transform: translateY(-1px);
    }

    .btn-read {
        background: linear-gradient(135deg, #22d3ee, #06b6d4);
        color: #fff;
        border: none;
        box-shadow: 0 4px 10px rgba(23, 24, 24, 0.2);
    }

    .btn-read:hover {
        box-shadow: 0 6px 15px rgba(34, 211, 238, 0.3);
        transform: translateY(-1px);
    }

    

    .btn-edit:hover {
        background: var(--btn-ghost-hover);
        color: var(--title-color);
    }

    .btn-delete {
        background: rgba(244, 63, 94, 0.05);
        border: 1px solid rgba(244, 63, 94, 0.1);
        color: var(--danger);
    }

    .btn-delete:hover {
        background: var(--danger);
        color: #fff;
    }

    /* Empty state */
    .empty-state {
        background: var(--panel-bg);
        border: 1px dashed var(--border-dashed);
        border-radius: var(--card-radius);
        padding: 60px 40px;
        text-align: center;
        max-width: 600px;
        margin: 40px auto;
        backdrop-filter: blur(10px);
    }

    .empty-icon {
        font-size: 48px;
        color: var(--primary);
        margin-bottom: 20px;
        opacity: 0.8;
    }

    .empty-state h3 {
        font-size: 20px;
        color: var(--title-color);
        margin-bottom: 8px;
    }

    .empty-state p {
        color: var(--text-muted);
        font-size: 15px;
        margin-bottom: 24px;
    }

    #search-form {
    display: flex;
    align-items: center;
    background: var(--panel-bg);
    border: 1px solid var(--panel-border);
    border-radius: var(--card-radius);
    padding: 8px;
    transition: var(--transition);
    backdrop-filter: blur(10px);
    margin-bottom: 24px;
}

#search-form:focus-within {
    border-color: rgba(99, 102, 241, `0.4`);
    box-shadow: 0 0 0 3px rgba(99, 102, 241, `0.2`);
}

.search-icon {
    font-size: 16px;
    color: var(--text-muted);
    margin: 0 8px 0 4px;
}

.search-input {
    flex-grow: 1;
    background: transparent;
    border: none;
    outline: none;
    color: var(--title-color);
    font-size: 15px;
}

.search-input::placeholder {
    color: var(--text-muted);
}

.search-button {
    background: linear-gradient(135deg, var(--primary), var(--primary-hover));
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 10px 20px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
}

.search-button:hover {
    box-shadow: 0 4px 15px rgba(99, 102, 241, `0.3`);
    transform: translateY(-1px);
}
    /* Search Form Styling */
    .search-section {
        margin-bottom: 24px;
    }

    .search-input-group {
        display: flex;
        align-items: center;
        background: var(--panel-bg);
        border: 1px solid var(--panel-border);
        border-radius: var(--card-radius);
        padding: 8px;
        transition: var(--transition);
        backdrop-filter: blur(10px);
        box-shadow: var(--panel-shadow); /* Assuming a panel-shadow variable exists or default */
    }

    .search-input-group:focus-within {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px var(--primary-glow);
    }

    .search-input-field {
        flex-grow: 1;
        background: transparent;
        border: none;
        outline: none;
        color: var(--title-color);
        font-size: 15px;
        padding: 6px 12px; /* Adjust padding for better look */
    }

    .search-input-field::placeholder {
        color: var(--text-muted);
    }

    .search-button-field {
        /* Using existing btn-primary styles but adjusting for integration */
        padding: 8px 16px; /* Adjusted padding */
        font-size: 14px;
        border-radius: 8px; /* Ensure consistency with card-radius or a slightly smaller one */
        margin-left: 8px; /* Space between input and button */
        background: linear-gradient(135deg, var(--primary), var(--primary-hover));
        color: #fff;
        border: none;
        cursor: pointer;
        transition: var(--transition);
    }

    .search-button-field:hover {
        box-shadow: 0 4px 15px var(--primary-glow);
        transform: translateY(-1px);
    }
</style>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card stat-1" id="stat-essays">
        <div class="stat-icon"><i class="fa-solid fa-book-open"></i></div>
        <div class="stat-info">
            <h3>Tổng số bài văn</h3>
            <div class="stat-number"><?php echo $stats['total_essays']; ?></div>
        </div>
    </div>
    
    <div class="stat-card stat-2 accent-card" id="stat-practices">
        <div class="stat-icon"><i class="fa-solid fa-graduation-cap"></i></div>
        <div class="stat-info">
            <h3>Lượt ôn luyện</h3>
            <div class="stat-number"><?php echo $stats['total_practices']; ?></div>
        </div>
    </div>
    
    <div class="stat-card stat-3 success-card" id="stat-accuracy">
        <div class="stat-icon"><i class="fa-solid fa-circle-check"></i></div>
        <div class="stat-info">
            <h3>Độ chính xác TB</h3>
            <div class="stat-number"><?php echo $stats['avg_score']; ?>%</div>
        </div>
    </div>
</div>

<!-- Essays Section -->
<div class="section-header">
    <h2 class="section-title">
        <i class="fa-solid fa-clock-rotate-left" style="color: var(--primary);"></i>
        Các bài ôn luyện gần đây
    </h2>
</div>

<?php if (empty($recent_essays)): ?>
    <div class="empty-state" id="empty-state">
        <div class="empty-icon"><i class="fa-solid fa-book-bookmark"></i></div>
        <h3>Chưa có bài văn nào được luyện tập</h3>
        <p>Hãy chọn một bài và bắt đầu luyện tập để thấy ở đây!</p>
    </div>
<?php else: ?>
    <div class="essay-grid" id="essay-grid">
        <?php foreach ($recent_essays as $essay): ?>
            <div class="essay-card" id="essay-card-<?php echo $essay['id']; ?>">
                <div class="essay-header">
                    <h3 class="essay-title"><?php echo html_escape($essay['title']); ?></h3>
                    <div class="essay-meta">
                        <span class="meta-badge" title="Số từ tiếng Anh">
                            <i class="fa-solid fa-file-word"></i> <?php echo $essay['word_count']; ?> từ
                        </span>
                        <span class="meta-badge" title="Số lần đã luyện tập">
                            <i class="fa-solid fa-rotate-left"></i> <?php echo $essay['practice_count']; ?> lần
                        </span>
                        
                        <?php if ($essay['last_score'] !== NULL): ?>
                            <?php
                            $score = floatval($essay['last_score']);
                            $score_class = 'score-low';
                            if ($score >= 80)
                                $score_class = 'score-high';
                            elseif ($score >= 50)
                                $score_class = 'score-medium';
                            ?>
                            <span class="score-badge <?php echo $score_class; ?>" title="Điểm số lần tập gần nhất">
                                <i class="fa-solid fa-bullseye"></i> Gần nhất: <?php echo round($score, 1); ?>%
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="essay-excerpt">
                        <?php echo html_escape(character_limiter($essay['content_vi'], 120)); ?>
                    </div>
                </div>
                
                <div class="essay-actions">
                    <a href="<?php echo base_url('essay/practice/' . $essay['id']); ?>" class="action-btn btn-practice" id="practice-btn-<?php echo $essay['id']; ?>">
                        <i class="fa-solid fa-bolt"></i> Ôn bài
                    </a>
                    <a href="<?php echo base_url('essay/read/' . $essay['id']); ?>" class="action-btn btn-read" id="read-btn-<?php echo $essay['id']; ?>">
                        <i class="fa-solid fa-book-open"></i> Đọc bài
                    </a>
                    <a href="<?php echo base_url('essay/delete/' . $essay['id']); ?>" class="action-btn btn-delete" id="delete-btn-<?php echo $essay['id']; ?>" title="Xóa bài viết" onclick="return confirm('Bạn có chắc chắn muốn xóa bài văn này?');">
                        <i class="fa-solid fa-trash-can"></i>Xóa
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- All Essays Section -->
<div class="section-header" style="margin-top: 40px;">
    <h2 class="section-title">
        <i class="fa-solid fa-list-check" style="color: var(--primary);"></i>
        Tất cả bài văn
    </h2>
</div>
<div class="section-header search-section">
    <?php echo form_open(base_url(''), array('method' => 'get', 'id' => 'search-form')); ?>
        <div class="search-input-group">
            <input type="text" name="q" class="form-control search-input-field" placeholder="Tìm kiếm bài văn theo tiêu đề..." value="<?php echo html_escape($this->input->get('q')); ?>">
            <button type="submit" class="btn btn-primary search-button-field"><i class="fa-solid fa-search"></i> Tìm kiếm</button>
        </div>
    <?php echo form_close(); ?>
</div>

<?php if (empty($essays)): ?>
    <div class="empty-state">
        <h3>Không tìm thấy bài văn nào.</h3>
    </div>
<?php else: ?>
    <div class="essay-grid" id="essay-grid-all">
        <?php foreach ($essays as $essay): ?>
            <div class="essay-card" id="essay-card-all-<?php echo $essay['id']; ?>">
                <div class="essay-header">
                    <h3 class="essay-title">
                        <a style="text-decoration: none;" href="<?php echo base_url('essay/practice/' . $essay['id']) ?>">
                        <?php echo html_escape($essay['title']); ?>
                        </a>
                    </h3>
                    <div class="essay-meta">
                        <span class="meta-badge" title="Số từ tiếng Anh">
                            <i class="fa-solid fa-file-word"></i> <?php echo $essay['word_count']; ?> từ
                        </span>
                        <span class="meta-badge" title="Số lần đã luyện tập">
                            <i class="fa-solid fa-rotate-left"></i> <?php echo $essay['practice_count']; ?> lần
                        </span>
                        
                        <?php if ($essay['last_score'] !== NULL): ?>
                            <?php
                            $score = floatval($essay['last_score']);
                            $score_class = 'score-low';
                            if ($score >= 80)
                                $score_class = 'score-high';
                            elseif ($score >= 50)
                                $score_class = 'score-medium';
                            ?>
                            <span class="score-badge <?php echo $score_class; ?>" title="Điểm số lần tập gần nhất">
                                <i class="fa-solid fa-bullseye"></i> Gần nhất: <?php echo round($score, 1); ?>%
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="essay-excerpt">
                        <?php echo html_escape(character_limiter($essay['content_vi'], 120)); ?>
                    </div>
                </div>
                
                <div class="essay-actions">
                    <a href="<?php echo base_url('essay/practice/' . $essay['id']); ?>" class="action-btn btn-practice">
                        <i class="fa-solid fa-bolt"></i> Ôn bài
                    </a>
                    <a href="<?php echo base_url('essay/read/' . $essay['id']); ?>" class="action-btn btn-read">
                        <i class="fa-solid fa-book-open"></i> Đọc bài
                    </a>
                    <a href="<?php echo base_url('essay/delete/' . $essay['id']); ?>" class="action-btn btn-delete" title="Xóa bài viết" onclick="return confirm('Bạn có chắc chắn muốn xóa bài văn này?');">
                        <i class="fa-solid fa-trash-can"></i> Xóa
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
