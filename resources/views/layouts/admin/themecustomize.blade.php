
    <!-- ================= THEME CUSTOMIZER ================= -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="customizerPanel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title font-display">
                Customize
            </h5>

            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>

        <div class="offcanvas-body">
            <p class="text-muted small">
                Personalize the console appearance.
                Changes save automatically.
            </p>

            <h6 class="small fw-bold text-uppercase mt-3 mb-2" style="letter-spacing: .06em;">
                Mode
            </h6>

            <div class="mode-toggle">
                <div class="mode-opt active" data-mode="light">
                    <i class="bi bi-sun"></i>
                    Light
                </div>

                <div class="mode-opt" data-mode="dark">
                    <i class="bi bi-moon-stars"></i>
                    Dark
                </div>
            </div>

            <h6 class="small fw-bold text-uppercase mt-4 mb-2" style="letter-spacing: .06em;">
                Accent Color
            </h6>

            <div class="d-flex gap-3">
                <div class="swatch active" data-accent="gold" style="background: #c79a3b;">
                    <i class="bi bi-check-lg"></i>
                </div>

                <div class="swatch" data-accent="green" style="background: #146b4f;">
                    <i class="bi bi-check-lg"></i>
                </div>

                <div class="swatch" data-accent="maroon" style="background: #9c4239;">
                    <i class="bi bi-check-lg"></i>
                </div>

                <div class="swatch" data-accent="navy" style="background: #2e4e7d;">
                    <i class="bi bi-check-lg"></i>
                </div>
            </div>

            <h6 class="small fw-bold text-uppercase mt-4 mb-2" style="letter-spacing: .06em;">
                Sidebar
            </h6>

            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="sidebarDefaultCollapsed">

                <label class="form-check-label small" for="sidebarDefaultCollapsed">
                    Start collapsed by default
                </label>
            </div>

            <hr class="my-4">

            <button type="button" class="btn-outline-soft w-100 justify-content-center" id="resetTheme">
                Reset to Defaults
            </button>
        </div>
    </div>