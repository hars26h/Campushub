<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

$config = require __DIR__ . '/../config/config.php';
$pageTitle = isset($pageTitle) ? $pageTitle . ' - ' . $config['site_name'] : $config['site_name'];
$user = current_user();

// Theme & Palette preferences from 30-day cookies (Section 16, Exercise 16.2)
$validPalettes = ['midnight-indigo', 'cherry-alabaster', 'matcha-cream', 'lavender-graphite'];
$palette = $_COOKIE['palette'] ?? 'midnight-indigo';
if (!in_array($palette, $validPalettes, true)) {
    $palette = 'midnight-indigo';
}

$mode = $_COOKIE['theme'] ?? 'light';
if (!in_array($mode, ['light', 'dark'], true)) {
    $mode = 'light';
}
?>
<!DOCTYPE html>
<html lang="en" data-palette="<?= e($palette) ?>" data-mode="<?= e($mode) ?>" data-theme="<?= e($mode) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="style.css">
    <script>
        // Apply saved theme & palette immediately before render to prevent screen flash (FOUC)
        (function() {
            try {
                var mP = document.cookie.match(/(?:^|; )palette=([a-z-]+)(?:;|$)/);
                var pal = (mP ? mP[1] : null) || localStorage.getItem('campushub_palette') || 'midnight-indigo';
                var mM = document.cookie.match(/(?:^|; )theme=(light|dark)(?:;|$)/);
                var mod = (mM ? mM[1] : null) || localStorage.getItem('campushub_mode') || 'light';
                var validP = ['midnight-indigo', 'cherry-alabaster', 'matcha-cream', 'lavender-graphite'];
                if (validP.indexOf(pal) === -1) pal = 'midnight-indigo';
                if (mod !== 'light' && mod !== 'dark') mod = 'light';
                document.documentElement.setAttribute('data-palette', pal);
                document.documentElement.setAttribute('data-mode', mod);
                document.documentElement.setAttribute('data-theme', mod);
            } catch (e) {}
        })();
    </script>
</head>
<body>
    <!-- 3D Sophisticated Ambient Lighting & Particle Canvas -->
    <div class="ambient-glow orb-1" id="orb-1" aria-hidden="true"></div>
    <div class="ambient-glow orb-2" id="orb-2" aria-hidden="true"></div>
    <div class="ambient-glow orb-3" id="orb-3" aria-hidden="true"></div>
    <canvas id="ambient-3d-canvas" class="ambient-3d-canvas" aria-hidden="true"></canvas>

    <div class="perspective-stage">
        <header class="navbar">
        <div class="nav-container">
            <a href="index.php" class="brand-logo">🎓 <?= e($config['site_name']) ?></a>
            <nav class="nav-links">
                <a href="index.php">Home</a>
                <a href="notices.php">Notices</a>
                <?php if ($user === null): ?>
                    <a href="register.php">Register</a>
                    <a href="login.php" class="btn btn-outline">Login</a>
                <?php else: ?>
                    <a href="dashboard.php">Dashboard</a>
                    <?php if ($user['role'] === 'student'): ?>
                        <a href="upload.php">Upload Documents</a>
                    <?php elseif ($user['role'] === 'faculty'): ?>
                        <a href="enter_marks.php">Enter Marks</a>
                    <?php elseif ($user['role'] === 'admin'): ?>
                        <a href="admin.php">Admin Panel</a>
                        <a href="logview.php">Logs</a>
                    <?php endif; ?>
                    <span class="user-badge"><?= e($user['name']) ?> (<?= e($user['role']) ?>)</span>
                    <a href="logout.php" class="btn btn-danger-outline">Logout</a>
                <?php endif; ?>
                
                <!-- Theme Palette Studio & Quick Mode Switcher -->
                <div class="theme-controls" id="theme-controls-wrapper">
                    <button type="button" id="palette-picker-btn" class="palette-picker-btn" aria-haspopup="dialog" aria-expanded="false" title="Choose Theme Palette">
                        <span class="palette-icon">🎨</span>
                        <span class="palette-name-label" id="active-palette-name">Midnight Indigo</span>
                        <span class="palette-swatch-preview" id="palette-swatch-preview">
                            <span class="swatch-dot dot-1"></span>
                            <span class="swatch-dot dot-2"></span>
                            <span class="swatch-dot dot-3"></span>
                        </span>
                    </button>

                    <button type="button" id="theme-toggle" class="theme-toggle-btn mode-toggle-btn" aria-label="Toggle Light / Dark Mode" title="Toggle Light / Dark Mode">
                        <span class="theme-toggle-icon">🌙</span>
                        <span class="theme-toggle-text">Dark</span>
                    </button>

                    <!-- Floating Interactive Color Palette Dropdown -->
                    <div class="palette-dropdown" id="palette-dropdown" role="dialog" aria-label="Theme Palette Switcher" hidden>
                        <div class="palette-dropdown-header">
                            <div>
                                <h4 class="palette-dropdown-title">🎨 Theme Studio</h4>
                                <p class="palette-dropdown-subtitle">Select your aesthetic &amp; appearance</p>
                            </div>
                            <button type="button" class="palette-close-btn" id="palette-close-btn" aria-label="Close theme studio">&times;</button>
                        </div>

                        <!-- Mode Segmented Control -->
                        <div class="palette-mode-bar">
                            <span class="mode-bar-label">Appearance</span>
                            <div class="mode-segmented-control" role="group" aria-label="Color Mode">
                                <button type="button" class="mode-segment-btn" data-set-mode="light" id="btn-mode-light">
                                    <span>☀️</span> Light
                                </button>
                                <button type="button" class="mode-segment-btn" data-set-mode="dark" id="btn-mode-dark">
                                    <span>🌙</span> Dark
                                </button>
                            </div>
                        </div>

                        <!-- Theme Cards Grid -->
                        <div class="palette-options-grid" role="radiogroup" aria-label="Themes">
                            <!-- Theme 1: Midnight Indigo -->
                            <button type="button" class="palette-card-option" data-palette-id="midnight-indigo" role="radio" aria-checked="false">
                                <div class="palette-card-top">
                                    <span class="palette-card-name">Midnight Indigo</span>
                                    <span class="palette-card-check">✓ Active</span>
                                </div>
                                <div class="palette-card-swatches">
                                    <span class="palette-swatch" style="background: #2E3A8C;" title="Midnight Indigo"></span>
                                    <span class="palette-swatch" style="background: #8B5CF6;" title="Electric Violet"></span>
                                    <span class="palette-swatch" style="background: #EDE9FE;" title="Soft Lavender"></span>
                                    <span class="palette-swatch" style="background: #0B0F19;" title="Deep Navy"></span>
                                </div>
                                <div class="palette-card-desc">Cool white, soft lavender, subtle blue gradients &amp; midnight navy</div>
                            </button>

                            <!-- Theme 2: Cherry & Alabaster -->
                            <button type="button" class="palette-card-option" data-palette-id="cherry-alabaster" role="radio" aria-checked="false">
                                <div class="palette-card-top">
                                    <span class="palette-card-name">Cherry &amp; Alabaster</span>
                                    <span class="palette-card-check">✓ Active</span>
                                </div>
                                <div class="palette-card-swatches">
                                    <span class="palette-swatch" style="background: #C51D34;" title="Rich Cherry Red"></span>
                                    <span class="palette-swatch" style="background: #E07A8A;" title="Muted Rose"></span>
                                    <span class="palette-swatch" style="background: #FAF6F2;" title="Warm Alabaster"></span>
                                    <span class="palette-swatch" style="background: #1C0B10;" title="Deep Cherry-Black"></span>
                                </div>
                                <div class="palette-card-desc">Rich cherry red, warm alabaster white &amp; elegant burgundy</div>
                            </button>

                            <!-- Theme 3: Matcha & Cream -->
                            <button type="button" class="palette-card-option" data-palette-id="matcha-cream" role="radio" aria-checked="false">
                                <div class="palette-card-top">
                                    <span class="palette-card-name">Matcha &amp; Cream</span>
                                    <span class="palette-card-check">✓ Active</span>
                                </div>
                                <div class="palette-card-swatches">
                                    <span class="palette-swatch" style="background: #4A7C59;" title="Muted Matcha Green"></span>
                                    <span class="palette-swatch" style="background: #7A8B53;" title="Subtle Olive"></span>
                                    <span class="palette-swatch" style="background: #FAF8F2;" title="Warm Cream"></span>
                                    <span class="palette-swatch" style="background: #101E13;" title="Deep Forest Green"></span>
                                </div>
                                <div class="palette-card-desc">Muted matcha green, warm cream, sage surfaces &amp; emerald calm</div>
                            </button>

                            <!-- Theme 4: Lavender & Graphite -->
                            <button type="button" class="palette-card-option" data-palette-id="lavender-graphite" role="radio" aria-checked="false">
                                <div class="palette-card-top">
                                    <span class="palette-card-name">Lavender &amp; Graphite</span>
                                    <span class="palette-card-check">✓ Active</span>
                                </div>
                                <div class="palette-card-swatches">
                                    <span class="palette-swatch" style="background: #7C66DC;" title="Pastel Lavender"></span>
                                    <span class="palette-swatch" style="background: #A78BFA;" title="Neon Lavender"></span>
                                    <span class="palette-swatch" style="background: #F7F7FD;" title="Clean Pearl White"></span>
                                    <span class="palette-swatch" style="background: #171722;" title="Deep Graphite"></span>
                                </div>
                                <div class="palette-card-desc">Pastel lavender, clean pearl white, soft lilac &amp; deep graphite</div>
                            </button>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <main class="main-content">
        <?php if ($flash = get_flash()): ?>
            <div class="alert alert-<?= e($flash['type'] === 'pass' ? 'success' : ($flash['type'] === 'error' ? 'error' : 'info')) ?>">
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>
