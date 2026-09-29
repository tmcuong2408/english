    </main>
    
    <style>
        footer.main-footer {
            border-top: 1px solid var(--panel-border);
            background: rgba(8, 12, 20, 0.9);
            padding: 24px 0;
            margin-top: auto;
            text-align: center;
            font-size: 14px;
            color: var(--text-muted);
        }
        
        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
        }

        .footer-logo {
            font-weight: 700;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-links {
            display: flex;
            gap: 24px;
        }

        .footer-links a {
            color: var(--text-muted);
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: var(--primary);
        }

        @media (max-width: 600px) {
            .footer-container {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
    
    <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-logo">
                <i class="fa-solid fa-graduation-cap text-primary" style="color: var(--primary);"></i>
                Bilingual Arena
            </div>
            <div>
                &copy; <?php echo date('Y'); ?> Bilingual Arena - Hệ thống luyện ghi nhớ song ngữ Anh-Việt
            </div>
            <div class="footer-links">
                <a href="<?php echo base_url(); ?>">Trang chủ</a>
                <a href="<?php echo base_url('essay/add'); ?>">Thêm bài</a>
            </div>
        </div>
    </footer>
</body>
</html>
