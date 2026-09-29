<style>
    .form-container {
        /* max-width: 900px; */
        width: 100%;
        margin: 0 auto;
        background: var(--panel-bg);
        border: 1px solid var(--panel-border);
        border-radius: var(--card-radius);
        padding: 32px;
        backdrop-filter: blur(10px);
    }

    .form-header {
        border-bottom: 1px solid var(--panel-border);
        padding-bottom: 16px;
        margin-bottom: 28px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .form-header h2 {
        font-size: 22px;
        font-weight: 700;
        color: var(--title-color);
    }

    .form-header i {
        font-size: 22px;
        color: var(--primary);
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: var(--text-color);
        margin-bottom: 8px;
    }

    .form-control {
        width: 100%;
        background: var(--input-bg);
        border: 1px solid var(--input-border);
        border-radius: 8px;
        color: var(--input-text);
        padding: 12px 16px;
        font-size: 15px;
        font-family: var(--font-family);
        transition: var(--transition);
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary);
        background: var(--input-focus-bg);
        box-shadow: 0 0 0 4px var(--primary-glow);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 180px;
        line-height: 1.6;
    }

    /* Split side-by-side editing */
    .editor-split {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    @media (max-width: 768px) {
        .editor-split {
            grid-template-columns: 1fr;
        }
    }

    /* Tip info box */
    .tip-box {
        background: rgba(99, 102, 241, 0.05);
        border: 1px dashed rgba(99, 102, 241, 0.25);
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 28px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .tip-box i {
        color: var(--primary);
        font-size: 16px;
        margin-top: 2px;
    }

    .tip-text {
        font-size: 13px;
        color: var(--text-muted);
        line-height: 1.5;
    }

    .tip-text strong {
        color: var(--title-color);
    }

    /* Error styles */
    .validation-errors {
        background: rgba(244, 63, 94, 0.08);
        border: 1px solid rgba(244, 63, 94, 0.2);
        border-radius: 8px;
        padding: 16px;
        color: var(--danger);
        font-size: 14px;
        margin-bottom: 24px;
        list-style-type: none;
    }

    .validation-errors li {
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .validation-errors li:last-child {
        margin-bottom: 0;
    }

    /* Action footer */
    .form-footer-actions {
        display: flex;
        justify-content: flex-end;
        gap: 16px;
        border-top: 1px solid var(--panel-border);
        padding-top: 24px;
        margin-top: 8px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        text-decoration: none;
    }

    .btn-submit {
        background: linear-gradient(135deg, var(--primary), var(--primary-hover));
        color: #fff;
        border: none;
        box-shadow: 0 4px 14px var(--primary-glow);
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px var(--primary-glow);
    }

    .btn-cancel {
        background: var(--btn-ghost-bg);
        border: 1px solid var(--btn-ghost-border);
        color: var(--text-color);
    }

    .btn-cancel:hover {
        background: var(--btn-ghost-hover);
        color: var(--title-color);
    }
</style>

<div class="form-container">
    <div class="form-header">
        <i class="fa-solid <?php echo $essay ? 'fa-pen-to-square' : 'fa-circle-plus'; ?>"></i>
        <h2><?php echo $essay ? 'Chỉnh Sửa Bài Văn Song Ngữ' : 'Thêm Bài Văn Song Ngữ Mới'; ?></h2>
    </div>

    <!-- Instructions Tip -->
    <div class="tip-box">
        <i class="fa-solid fa-circle-info"></i>
        <div class="tip-text">
            <strong>Mẹo so khớp dòng học tập:</strong> Để tính năng kiểm tra ghi nhớ hoạt động tốt nhất, hãy chia bài
            văn thành các dòng/đoạn ngắn. Mỗi dòng trong ô <strong>Tiếng Anh</strong> nên tương ứng chính xác với dòng
            dịch ở ô <strong>Dịch nghĩa tiếng Việt</strong>.
            <br><em>Ví dụ:</em> Dòng 1 tiếng Anh là "Hello, how are you?" thì Dòng 1 tiếng Việt là "Xin chào, bạn khỏe
            không?".
        </div>
    </div>

    <!-- Error Display -->
    <?php if (validation_errors()): ?>
        <ul class="validation-errors" id="form-errors">
            <?php
            // Convert errors to list items with icons
            $errors = explode("\n", trim(strip_tags(validation_errors())));
            foreach ($errors as $err) {
                if ($err)
                    echo '<li><i class="fa-solid fa-circle-exclamation"></i> ' . html_escape($err) . '</li>';
            }
            ?>
        </ul>
    <?php endif; ?>

    <!-- Form -->
    <?php echo form_open('essay/save', array('id' => 'essay-form')); ?>
    <?php if ($essay): ?>
        <input type="hidden" name="id" value="<?php echo $essay['id']; ?>">
    <?php endif; ?>

    <!-- Title -->
    <div class="form-group">
        <label for="title">Tiêu đề bài văn</label>
        <input type="text" name="title" id="title" class="form-control"
            placeholder="Ví dụ: Giới thiệu bản thân - Introducing Yourself"
            value="<?php echo set_value('title', $essay ? $essay['title'] : ''); ?>" required>
    </div>

    <!-- Editor Split -->
    <div class="editor-split">
        <!-- English -->
        <div class="form-group">
            <label for="content_en">Nội dung tiếng Anh (Dòng nối tiếp dòng)</label>
            <textarea name="content_en" id="content_en" class="form-control"
                placeholder="Nhập văn bản tiếng Anh tại đây..."
                required><?php echo set_value('content_en', $essay ? $essay['content_en'] : ''); ?></textarea>
        </div>

        <!-- Vietnamese -->
        <div class="form-group">
            <label for="content_vi">Dịch nghĩa tiếng Việt (Tương ứng từng dòng)</label>
            <textarea name="content_vi" id="content_vi" class="form-control"
                placeholder="Nhập bản dịch tiếng Việt tương ứng tại đây..."
                required><?php echo set_value('content_vi', $essay ? $essay['content_vi'] : ''); ?></textarea>
        </div>
    </div>

    <!-- Form Actions -->
    <div class="form-footer-actions">
        <a href="<?php echo base_url(); ?>" class="btn btn-cancel" id="btn-form-cancel">
            Hủy bỏ
        </a>
        <button type="submit" class="btn btn-submit" id="btn-form-submit">
            <i class="fa-solid fa-floppy-disk"></i> Lưu bài viết
        </button>
    </div>
    <?php echo form_close(); ?>
</div>