<?php
declare(strict_types=1);
?>
    </main>
    <footer class="site-footer">
        <div class="footer-container">
            <p>&copy; <?= date('Y') ?> Campus Hub &bull; BTech Degree Capstone Project</p>
            <p class="footer-meta">Server Time: <?= date('Y-m-d H:i:s T') ?> | Built strictly according to BTech PHP Tutorial syllabus</p>
        </div>
    </footer>
    </div><!-- /.perspective-stage -->
    <script>
    (function() {
        // Theme Registry
        var THEMES = {
            'midnight-indigo': {
                name: 'Midnight Indigo',
                swatches: ['#2E3A8C', '#8B5CF6', '#EDE9FE']
            },
            'cherry-alabaster': {
                name: 'Cherry & Alabaster',
                swatches: ['#C51D34', '#E07A8A', '#FAF6F2']
            },
            'matcha-cream': {
                name: 'Matcha & Cream',
                swatches: ['#4A7C59', '#7A8B53', '#FAF8F2']
            },
            'lavender-graphite': {
                name: 'Lavender & Graphite',
                swatches: ['#7C66DC', '#A78BFA', '#F7F7FD']
            }
        };

        // DOM elements
        var doc = document.documentElement;
        var palettePickerBtn = document.getElementById('palette-picker-btn');
        var paletteDropdown = document.getElementById('palette-dropdown');
        var paletteCloseBtn = document.getElementById('palette-close-btn');
        var activePaletteNameEl = document.getElementById('active-palette-name');
        var swatchPreviewEl = document.getElementById('palette-swatch-preview');
        var navModeToggle = document.getElementById('theme-toggle');
        var dashboardModeToggle = document.getElementById('dashboard-mode-toggle');
        var modeSegmentLight = document.getElementById('btn-mode-light');
        var modeSegmentDark = document.getElementById('btn-mode-dark');
        var paletteCards = document.querySelectorAll('.palette-card-option');
        var dashboardChips = document.querySelectorAll('.theme-chip-btn');

        // State
        var currentPalette = doc.getAttribute('data-palette') || 'midnight-indigo';
        var currentMode = doc.getAttribute('data-mode') || doc.getAttribute('data-theme') || 'light';

        if (!THEMES[currentPalette]) currentPalette = 'midnight-indigo';
        if (currentMode !== 'light' && currentMode !== 'dark') currentMode = 'light';

        function applyTheme(palette, mode, persist) {
            if (!THEMES[palette]) palette = 'midnight-indigo';
            if (mode !== 'light' && mode !== 'dark') mode = 'light';

            currentPalette = palette;
            currentMode = mode;

            doc.setAttribute('data-palette', palette);
            doc.setAttribute('data-mode', mode);
            doc.setAttribute('data-theme', mode); // backwards compatibility

            if (persist) {
                try {
                    localStorage.setItem('campushub_palette', palette);
                    localStorage.setItem('campushub_mode', mode);
                    localStorage.setItem('campushub_theme', mode);
                    document.cookie = "palette=" + palette + ";path=/;max-age=" + (60 * 60 * 24 * 30) + ";SameSite=Lax";
                    document.cookie = "theme=" + mode + ";path=/;max-age=" + (60 * 60 * 24 * 30) + ";SameSite=Lax";
                } catch (e) {}
            }

            syncUI();
        }

        function syncUI() {
            var themeInfo = THEMES[currentPalette] || THEMES['midnight-indigo'];

            // 1. Update Navbar Label
            if (activePaletteNameEl) {
                activePaletteNameEl.textContent = themeInfo.name;
            }

            // 2. Update Swatch Dots
            if (swatchPreviewEl) {
                var dots = swatchPreviewEl.querySelectorAll('.swatch-dot');
                if (dots.length >= 3) {
                    dots[0].style.backgroundColor = themeInfo.swatches[0];
                    dots[1].style.backgroundColor = themeInfo.swatches[1];
                    dots[2].style.backgroundColor = themeInfo.swatches[2];
                }
            }

            // 3. Update Navbar Mode Toggle
            if (navModeToggle) {
                var navIcon = navModeToggle.querySelector('.theme-toggle-icon');
                var navText = navModeToggle.querySelector('.theme-toggle-text');
                if (navIcon) navIcon.textContent = currentMode === 'dark' ? '☀️' : '🌙';
                if (navText) navText.textContent = currentMode === 'dark' ? 'Light' : 'Dark';
                navModeToggle.setAttribute('aria-label', currentMode === 'dark' ? 'Switch to light mode' : 'Switch to dark mode');
            }

            // 4. Update Dashboard Mode Toggle
            if (dashboardModeToggle) {
                var dashIcon = dashboardModeToggle.querySelector('.dashboard-mode-icon');
                var dashText = dashboardModeToggle.querySelector('.dashboard-mode-label');
                if (dashIcon) dashIcon.textContent = currentMode === 'dark' ? '☀️' : '🌙';
                if (dashText) dashText.textContent = currentMode === 'dark' ? 'Light Mode' : 'Dark Mode';
            }

            // 5. Update Modal Mode Segments
            if (modeSegmentLight && modeSegmentDark) {
                if (currentMode === 'light') {
                    modeSegmentLight.classList.add('active');
                    modeSegmentDark.classList.remove('active');
                } else {
                    modeSegmentLight.classList.remove('active');
                    modeSegmentDark.classList.add('active');
                }
            }

            // 6. Update Palette Cards in Modal
            paletteCards.forEach(function(card) {
                var palId = card.getAttribute('data-palette-id');
                var isActive = palId === currentPalette;
                card.setAttribute('aria-checked', isActive ? 'true' : 'false');
                if (isActive) {
                    card.classList.add('active');
                } else {
                    card.classList.remove('active');
                }
            });

            // 7. Update Dashboard Chips (if on dashboard.php)
            dashboardChips.forEach(function(chip) {
                var palId = chip.getAttribute('data-palette-target');
                var isActive = palId === currentPalette;
                if (isActive) {
                    chip.classList.add('active');
                } else {
                    chip.classList.remove('active');
                }
            });
        }

        // Initialize UI
        applyTheme(currentPalette, currentMode, false);

        // Dropdown toggle
        if (palettePickerBtn && paletteDropdown) {
            palettePickerBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                var isHidden = paletteDropdown.hasAttribute('hidden');
                if (isHidden) {
                    paletteDropdown.removeAttribute('hidden');
                    palettePickerBtn.setAttribute('aria-expanded', 'true');
                } else {
                    paletteDropdown.setAttribute('hidden', '');
                    palettePickerBtn.setAttribute('aria-expanded', 'false');
                }
            });

            if (paletteCloseBtn) {
                paletteCloseBtn.addEventListener('click', function() {
                    paletteDropdown.setAttribute('hidden', '');
                    palettePickerBtn.setAttribute('aria-expanded', 'false');
                });
            }

            // Close on click outside
            document.addEventListener('click', function(e) {
                var wrapper = document.getElementById('theme-controls-wrapper');
                if (wrapper && !wrapper.contains(e.target)) {
                    paletteDropdown.setAttribute('hidden', '');
                    palettePickerBtn.setAttribute('aria-expanded', 'false');
                }
            });

            // Close on Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && !paletteDropdown.hasAttribute('hidden')) {
                    paletteDropdown.setAttribute('hidden', '');
                    palettePickerBtn.setAttribute('aria-expanded', 'false');
                    palettePickerBtn.focus();
                }
            });
        }

        // Palette Card clicks inside modal
        paletteCards.forEach(function(card) {
            card.addEventListener('click', function() {
                var palId = card.getAttribute('data-palette-id');
                applyTheme(palId, currentMode, true);
            });
        });

        // Dashboard Theme Chip clicks
        dashboardChips.forEach(function(chip) {
            chip.addEventListener('click', function() {
                var palId = chip.getAttribute('data-palette-target');
                applyTheme(palId, currentMode, true);
            });
        });

        // Mode Segment Button clicks
        if (modeSegmentLight) {
            modeSegmentLight.addEventListener('click', function() {
                applyTheme(currentPalette, 'light', true);
            });
        }
        if (modeSegmentDark) {
            modeSegmentDark.addEventListener('click', function() {
                applyTheme(currentPalette, 'dark', true);
            });
        }

        // Quick Mode Toggle (Navbar)
        if (navModeToggle) {
            navModeToggle.addEventListener('click', function() {
                var nextMode = currentMode === 'dark' ? 'light' : 'dark';
                applyTheme(currentPalette, nextMode, true);
            });
        }

        // Quick Mode Toggle (Dashboard)
        if (dashboardModeToggle) {
            dashboardModeToggle.addEventListener('click', function() {
                var nextMode = currentMode === 'dark' ? 'light' : 'dark';
                applyTheme(currentPalette, nextMode, true);
            });
        }
    })();
    </script>

    <!-- 3D Physics Engine: Tilt, Specular Reflections, Parallax & Particle Mesh -->
    <script>
    (function() {
        // 1. Interactive 3D Card Tilt with Specular Reflection
        var tiltCards = document.querySelectorAll('.card, .kpi-card, .notice-card, .hero-section, .theme-studio-dashboard-card, .palette-card-option');
        
        tiltCards.forEach(function(card) {
            var bounds;
            
            function onMouseEnter() {
                bounds = card.getBoundingClientRect();
                card.style.transition = 'transform 0.12s cubic-bezier(0.2, 0.8, 0.2, 1), box-shadow 0.12s ease';
            }
            
            function onMouseMove(e) {
                if (!bounds) bounds = card.getBoundingClientRect();
                var x = e.clientX - bounds.left;
                var y = e.clientY - bounds.top;
                var centerX = bounds.width / 2;
                var centerY = bounds.height / 2;
                
                // Subtle, elegant tilt (max ±5.5 degrees)
                var rotateX = ((y - centerY) / centerY) * -5.5;
                var rotateY = ((x - centerX) / centerX) * 5.5;
                
                // Dynamic specular sheen tracking
                card.style.setProperty('--mouse-x', x + 'px');
                card.style.setProperty('--mouse-y', y + 'px');
                
                card.style.transform = 'perspective(1100px) rotateX(' + rotateX.toFixed(2) + 'deg) rotateY(' + rotateY.toFixed(2) + 'deg) translateZ(12px) translateY(-4px)';
            }
            
            function onMouseLeave() {
                card.style.transition = 'transform 0.45s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.45s ease';
                card.style.transform = 'perspective(1100px) rotateX(0deg) rotateY(0deg) translateZ(0) translateY(0)';
            }
            
            card.addEventListener('mouseenter', onMouseEnter, { passive: true });
            card.addEventListener('mousemove', onMouseMove, { passive: true });
            card.addEventListener('mouseleave', onMouseLeave, { passive: true });
        });

        // 2. Subtle 3D Ambient Particle Mesh Canvas
        var canvas = document.getElementById('ambient-3d-canvas');
        if (canvas && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            var ctx = canvas.getContext('2d');
            var width, height;
            var particles = [];
            var particleCount = Math.min(36, Math.floor(window.innerWidth / 38));
            var mouse = { x: -1000, y: -1000 };
            
            function resizeCanvas() {
                width = canvas.width = window.innerWidth;
                height = canvas.height = window.innerHeight;
            }
            resizeCanvas();
            window.addEventListener('resize', resizeCanvas, { passive: true });
            
            window.addEventListener('mousemove', function(e) {
                mouse.x = e.clientX;
                mouse.y = e.clientY;
            }, { passive: true });

            function getThemeColor() {
                var style = getComputedStyle(document.documentElement);
                var isDark = document.documentElement.getAttribute('data-mode') === 'dark';
                var colorHex = (style.getPropertyValue('--primary') || '#4F46E5').trim();
                return { hex: colorHex, isDark: isDark };
            }

            // Create 3D particles with z depth
            for (var i = 0; i < particleCount; i++) {
                particles.push({
                    x: Math.random() * window.innerWidth,
                    y: Math.random() * window.innerHeight,
                    z: 0.3 + Math.random() * 0.7,
                    vx: (Math.random() - 0.5) * 0.4,
                    vy: (Math.random() - 0.5) * 0.4,
                    radius: 1.5 + Math.random() * 2.0
                });
            }

            var animFrameId;
            function renderParticles() {
                ctx.clearRect(0, 0, width, height);
                var theme = getThemeColor();
                var primaryHex = theme.hex;
                var baseAlpha = theme.isDark ? 0.45 : 0.22;

                for (var i = 0; i < particles.length; i++) {
                    var p = particles[i];
                    p.x += p.vx * p.z;
                    p.y += p.vy * p.z;

                    if (p.x < -20) p.x = width + 20;
                    if (p.x > width + 20) p.x = -20;
                    if (p.y < -20) p.y = height + 20;
                    if (p.y > height + 20) p.y = -20;

                    // Delicate cursor reaction
                    var dx = mouse.x - p.x;
                    var dy = mouse.y - p.y;
                    var dist = Math.sqrt(dx * dx + dy * dy);
                    if (dist < 120) {
                        var force = (120 - dist) / 120 * 0.4;
                        p.x -= (dx / dist) * force;
                        p.y -= (dy / dist) * force;
                    }

                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.radius * p.z, 0, Math.PI * 2);
                    ctx.fillStyle = primaryHex;
                    ctx.globalAlpha = baseAlpha * p.z;
                    ctx.fill();

                    // Filament connections
                    for (var j = i + 1; j < particles.length; j++) {
                        var p2 = particles[j];
                        var pdist = Math.hypot(p.x - p2.x, p.y - p2.y);
                        if (pdist < 110) {
                            ctx.beginPath();
                            ctx.moveTo(p.x, p.y);
                            ctx.lineTo(p2.x, p2.y);
                            ctx.strokeStyle = primaryHex;
                            ctx.globalAlpha = (1 - pdist / 110) * (baseAlpha * 0.5) * p.z;
                            ctx.lineWidth = 0.8;
                            ctx.stroke();
                        }
                    }
                }
                ctx.globalAlpha = 1;
                animFrameId = requestAnimationFrame(renderParticles);
            }
            renderParticles();

            document.addEventListener('visibilitychange', function() {
                if (document.hidden) {
                    cancelAnimationFrame(animFrameId);
                } else {
                    renderParticles();
                }
            });
        }

        // 3. Subtle Parallax for Background Lighting Orbs
        var orb1 = document.getElementById('orb-1');
        var orb2 = document.getElementById('orb-2');
        var orb3 = document.getElementById('orb-3');
        var ticking = false;
        
        window.addEventListener('mousemove', function(e) {
            if (!ticking && orb1 && orb2) {
                window.requestAnimationFrame(function() {
                    var xOffset = (e.clientX / window.innerWidth - 0.5) * 45;
                    var yOffset = (e.clientY / window.innerHeight - 0.5) * 45;
                    orb1.style.transform = 'translate3d(' + (xOffset * 0.8) + 'px, ' + (yOffset * 0.8) + 'px, 0)';
                    orb2.style.transform = 'translate3d(' + (-xOffset * 0.6) + 'px, ' + (-yOffset * 0.6) + 'px, 0)';
                    if (orb3) orb3.style.transform = 'translate3d(' + (xOffset * 0.4) + 'px, ' + (-yOffset * 0.4) + 'px, 0)';
                    ticking = false;
                });
                ticking = true;
            }
        }, { passive: true });
    })();
    </script>
</body>
</html>
