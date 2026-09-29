<style>
    
    .read-container {
        /* max-width: 800px; */
        margin: 40px auto;
        padding: 32px;
        background: var(--panel-bg);
        border: 1px solid var(--panel-border);
        border-radius: var(--card-radius);
        backdrop-filter: blur(10px);
    }
    .read-header {
        border-bottom: 1px solid var(--panel-border);
        padding-bottom: 24px;
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items : center;
    }
    .read-title {
        font-size: 28px;
        font-weight: 800;
        color: var(--title-color);
        margin: 0;
    }
    .content-section {
        margin-bottom: 40px;
    }
    .content-title {
        font-size: 20px;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 16px;
        padding-bottom: 8px;
        border-bottom: 2px solid var(--primary);
        display: inline-block;
    }
    .essay-content {
        font-size: 17px;
        line-height: 1.8;
        color: var(--text-color);
        /*white-space: pre-wrap;  Preserve line breaks */
        text-align: justify;
  
        /* Tự động ngắt từ có dấu gạch nối để tránh khoảng trắng quá rộng giữa các từ */
        hyphens: auto; 
        
        /* Giúp xử lý khoảng cách chữ mượt mà hơn trên các trình duyệt hiện đại */
        text-justify: inter-word;
    }
    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: var(--btn-ghost-bg);
        border: 1px solid var(--btn-ghost-border);
        color: var(--text-color);
        border-radius: 8px;
        text-decoration: none;
        transition: var(--transition);
        font-weight: 600;
    }
    .back-btn:hover {
        background: var(--btn-ghost-hover);
        color: var(--title-color);
    }
</style>

<div class="read-container">
    <div class="read-header">
        <h1 class="read-title"><?php echo html_escape($essay['title']); ?></h1>
    </div>
    <div class="read-buttons" style="display: flex; gap: 16px; margin-bottom: 24px;">
            <a href="<?php echo base_url('essay'); ?>" class="back-btn" title="Back to Essays">
                <i class="fa-solid fa-arrow-left"></i>  Quay lại
            </a>
            <a href="<?php echo base_url('essay/edit/' . $essay['id']); ?>" class="back-btn" title="Edit Essay">
                <i class="fa-solid fa-edit"></i>  Chỉnh sửa
            </a>
            <a href="#" class="back-btn" title="Print Essay" onclick="window.print(); return false;">
                <i class="fa-solid fa-print"></i>  In ra giấy
            </a>
        </div>
    <div class="content-section">
        <h2 class="content-title">English</h2>
        <div class="essay-content">
            <?php echo nl2br(html_escape($essay['content_en'])); ?>
        </div>
    </div>

    <div class="content-section">
        <h2 class="content-title">Vietnamese</h2>
        <div class="essay-content">
            <?php echo nl2br(html_escape($essay['content_vi'])); ?>
        </div>
    </div>
</div>
