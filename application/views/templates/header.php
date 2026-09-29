<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'Ôn Tập Song Ngữ Anh-Việt'; ?></title>
    <!-- Theme setup script to prevent flash of wrong theme -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-color: #080c14;
            --panel-bg: rgba(17, 24, 39, 0.7);
            --panel-border: rgba(255, 255, 255, 0.06);
            --text-color: #f3f4f6;
            --text-muted: #9ca3af;
            --primary: #6366f1;
            --primary-glow: rgba(99, 102, 241, 0.4);
            --primary-hover: #4f46e5;
            --accent: #d946ef;
            --accent-glow: rgba(217, 70, 239, 0.3);
            --success: #10b981;
            --success-glow: rgba(16, 185, 129, 0.2);
            --danger: #f43f5e;
            --danger-glow: rgba(244, 63, 94, 0.2);
            --warning: #eab308;
            --card-radius: 16px;
            --font-family: 'Plus Jakarta Sans', sans-serif;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);

            /* Helper CSS variables for dark/light themes */
            --title-color: #ffffff;
            --bg-glow-1: rgba(99, 102, 241, 0.15);
            --bg-glow-2: rgba(217, 70, 239, 0.1);
            --bg-glow-3: rgba(16, 185, 129, 0.05);
            --btn-ghost-bg: rgba(255, 255, 255, 0.05);
            --btn-ghost-border: rgba(255, 255, 255, 0.08);
            --btn-ghost-hover: rgba(255, 255, 255, 0.1);
            --badge-bg: rgba(255, 255, 255, 0.04);
            --badge-border: rgba(255, 255, 255, 0.06);
            --input-bg: rgba(255, 255, 255, 0.03);
            --input-border: rgba(255, 255, 255, 0.1);
            --input-text: #ffffff;
            --input-focus-bg: rgba(255, 255, 255, 0.05);
            --textarea-bg: rgba(0, 0, 0, 0.2);
            --textarea-disabled-bg: rgba(255, 255, 255, 0.01);
            --feedback-bg: rgba(255, 255, 255, 0.02);
            --border-dashed: rgba(255, 255, 255, 0.15);
            --cloze-row-bg: rgba(0, 0, 0, 0.1);
            --cloze-row-border: rgba(255, 255, 255, 0.02);
            --cloze-row-hover-bg: rgba(0, 0, 0, 0.15);
            --cloze-row-hover-border: rgba(255, 255, 255, 0.06);
            --blank-bg: rgba(255, 255, 255, 0.05);
            --blank-border: rgba(255, 255, 255, 0.15);
            --blank-text: #ffffff;
            --card-front-bg: linear-gradient(135deg, rgba(17, 24, 39, 0.9), rgba(22, 28, 45, 0.8));
            --card-front-text: #ffffff;
            --card-back-bg: linear-gradient(135deg, rgba(99, 102, 241, 0.15), rgba(139, 92, 246, 0.1));
            --card-back-border: rgba(99, 102, 241, 0.3);
            --card-back-text: #ffffff;
            --nav-bg: rgba(8, 12, 20, 0.8);
            --footer-bg: rgba(8, 12, 20, 0.9);
        }

        [data-theme="light"] {
            --bg-color: #f8fafc;
            --panel-bg: rgba(255, 255, 255, 0.85);
            --panel-border: rgba(0, 0, 0, 0.08);
            --text-color: #0f172a;
            --text-muted: #64748b;
            --primary: #4f46e5;
            --primary-glow: rgba(79, 70, 229, 0.15);
            --primary-hover: #4338ca;
            --accent: #d946ef;
            --accent-glow: rgba(217, 70, 239, 0.15);
            --success: #10b981;
            --success-glow: rgba(16, 185, 129, 0.15);
            --danger: #ef4444;
            --danger-glow: rgba(239, 68, 68, 0.15);
            --warning: #f59e0b;

            /* Helper CSS variables for light theme */
            --title-color: #0f172a;
            --bg-glow-1: rgba(99, 102, 241, 0.05);
            --bg-glow-2: rgba(217, 70, 239, 0.03);
            --bg-glow-3: rgba(16, 185, 129, 0.02);
            --btn-ghost-bg: rgba(0, 0, 0, 0.03);
            --btn-ghost-border: rgba(0, 0, 0, 0.08);
            --btn-ghost-hover: rgba(0, 0, 0, 0.06);
            --badge-bg: rgba(0, 0, 0, 0.04);
            --badge-border: rgba(0, 0, 0, 0.06);
            --input-bg: #ffffff;
            --input-border: #cbd5e1;
            --input-text: #0f172a;
            --input-focus-bg: #ffffff;
            --textarea-bg: rgba(0, 0, 0, 0.03);
            --textarea-disabled-bg: rgba(0, 0, 0, 0.01);
            --feedback-bg: rgba(0, 0, 0, 0.01);
            --border-dashed: rgba(0, 0, 0, 0.15);
            --cloze-row-bg: rgba(0, 0, 0, 0.02);
            --cloze-row-border: rgba(0, 0, 0, 0.05);
            --cloze-row-hover-bg: rgba(0, 0, 0, 0.04);
            --cloze-row-hover-border: rgba(0, 0, 0, 0.08);
            --blank-bg: rgba(0, 0, 0, 0.03);
            --blank-border: rgba(0, 0, 0, 0.15);
            --blank-text: #0f172a;
            --card-front-bg: linear-gradient(135deg, #ffffff, #f1f5f9);
            --card-front-text: #0f172a;
            --card-back-bg: linear-gradient(135deg, rgba(99, 102, 241, 0.08), rgba(139, 92, 246, 0.05));
            --card-back-border: rgba(99, 102, 241, 0.15);
            --card-back-text: #4f46e5;
            --nav-bg: rgba(255, 255, 255, 0.85);
            --footer-bg: rgba(255, 255, 255, 0.9);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--bg-color);
            background-image: 
                radial-gradient(at 10% 20%, var(--bg-glow-1) 0px, transparent 50%),
                radial-gradient(at 90% 10%, var(--bg-glow-2) 0px, transparent 50%),
                radial-gradient(at 50% 80%, var(--bg-glow-3) 0px, transparent 50%);
            background-attachment: fixed;
            color: var(--text-color);
            font-family: var(--font-family);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            line-height: 1.6;
        }

        /* Navbar style */
        header.main-nav {
            background: var(--nav-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--panel-border);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            height: 70px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-link {
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-icon {
            font-size: 24px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 2px 8px var(--primary-glow));
        }

        .logo-text {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.5px;
            color: var(--title-color);
            background: linear-gradient(135deg, var(--title-color) 60%, var(--text-muted));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .logo-tag {
            font-size: 10px;
            padding: 2px 6px;
            background: rgba(99, 102, 241, 0.15);
            border: 1px solid rgba(99, 102, 241, 0.3);
            border-radius: 4px;
            color: var(--primary);
            font-weight: 700;
            text-transform: uppercase;
        }

        .nav-links {
            display: flex;
            gap: 16px;
            align-items: center;
        }

        .nav-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            color: var(--text-color);
            background: transparent;
            border: 1px solid transparent;
            transition: var(--transition);
        }

        .nav-btn:hover {
            color: var(--title-color);
            background: var(--btn-ghost-hover);
        }

        .nav-btn.primary-btn {
            background: linear-gradient(135deg, var(--primary), var(--primary-hover));
            box-shadow: 0 4px 14px var(--primary-glow);
            border: none;
            color: #fff;
        }

        .nav-btn.primary-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px var(--primary-glow);
            color: #fff;
        }

        .theme-toggle-btn {
            background: var(--btn-ghost-bg) !important;
            border: 1px solid var(--btn-ghost-border) !important;
            color: var(--text-color) !important;
            width: 40px;
            height: 40px;
            border-radius: 50% !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 !important;
            transition: var(--transition);
        }

        .theme-toggle-btn:hover {
            background: var(--btn-ghost-hover) !important;
            color: var(--title-color) !important;
            transform: scale(1.05);
        }

        /* Container & Grid layout */
        main.main-content {
            flex: 1;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
            padding: 32px 24px;
        }

        /* Alert styling */
        .alert {
            background: var(--panel-bg);
            border: 1px solid var(--panel-border);
            padding: 16px 20px;
            border-radius: var(--card-radius);
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 16px;
            animation: slideIn 0.3s ease-out;
        }

        .alert-success {
            border-left: 4px solid var(--success);
            background: rgba(16, 185, 129, 0.05);
        }

        .alert-error {
            border-left: 4px solid var(--danger);
            background: rgba(244, 63, 94, 0.05);
        }

        .alert i {
            font-size: 20px;
        }

        .alert-success i {
            color: var(--success);
        }

        .alert-error i {
            color: var(--danger);
        }

        .alert-content {
            font-weight: 500;
            font-size: 15px;
        }

        @keyframes slideIn {
            from { transform: translateY(-10px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const themeToggleBtn = document.getElementById('theme-toggle');
            if (themeToggleBtn) {
                const getTheme = () => document.documentElement.getAttribute('data-theme') || 'dark';
                
                // Update icon based on theme
                const updateToggleIcon = (theme) => {
                    const icon = themeToggleBtn.querySelector('i');
                    if (theme === 'light') {
                        icon.className = 'fa-solid fa-moon';
                    } else {
                        icon.className = 'fa-solid fa-sun';
                    }
                };

                // Set initial icon
                updateToggleIcon(getTheme());

                // Toggle theme on click
                themeToggleBtn.addEventListener('click', () => {
                    const currentTheme = getTheme();
                    const newTheme = currentTheme === 'light' ? 'dark' : 'light';
                    
                    document.documentElement.setAttribute('data-theme', newTheme);
                    localStorage.setItem('theme', newTheme);
                    updateToggleIcon(newTheme);
                });
            }
        });
    </script>
</head>
<body>
    <header class="main-nav">
        <div class="nav-container">
            <a href="<?php echo base_url(); ?>" class="logo-link" id="nav-logo">
                <i class="fa-solid fa-graduation-cap logo-icon"></i>
                <span class="logo-text">Bilingual Arena</span>
                <span class="logo-tag">Pro</span>
            </a>
            <nav class="nav-links">
                <a href="<?php echo base_url(); ?>" class="nav-btn" id="nav-home">
                    <i class="fa-solid fa-house"></i> Trang chủ
                </a>
                <button id="theme-toggle" class="nav-btn theme-toggle-btn" aria-label="Toggle theme" style="cursor: pointer;">
                    <i class="fa-solid fa-sun"></i>
                </button>
                <a href="<?php echo base_url('essay/add'); ?>" class="nav-btn primary-btn" id="nav-add">
                    <i class="fa-solid fa-plus"></i> Thêm Bài Mới
                </a>
            </nav>
        </div>
    </header>
    
    <main class="main-content">
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success" id="alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <div class="alert-content"><?php echo $this->session->flashdata('success'); ?></div>
            </div>
        <?php endif; ?>
        
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-error" id="alert-error">
                <i class="fa-solid fa-circle-xmark"></i>
                <div class="alert-content"><?php echo $this->session->flashdata('error'); ?></div>
            </div>
        <?php endif; ?>
