
  <!-- =========================================================================
       FOOTER
       ========================================================================= -->
  <?php
    $footerSocials = [];
    if (function_exists('getSocialLinks')) {
      $footerSocials = getSocialLinks($conn ?? null);
    }
    $footerSettings = getFooterSettings($conn ?? null);
    $footerQuickLinks = getFooterQuickLinks($conn ?? null);
  ?>
  <footer class="relative z-10 border-t border-white/[0.08] bg-[#04060d] py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-6">
      
      <div class="flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-cyan-500 to-blue-600 p-[1px]">
          <div class="w-full h-full bg-[#060913] rounded-[7px] flex items-center justify-center font-mono font-bold text-cyan-400 text-xs">
            <?= htmlspecialchars(substr((string)($footerSettings['brand_name'] ?? 'S'), 0, 1)) ?>
          </div>
        </div>
        <p class="text-xs text-slate-400">
          <?= htmlspecialchars($footerSettings['copyright_text'] ?? 'Crafted with ♥ by Shubhdeep • Python & Django Developer') ?>
        </p>
      </div>

      <div class="flex flex-col items-center gap-3 sm:flex-row sm:gap-6">
        <div class="flex items-center gap-3">
          <?php foreach ($footerSocials as $social): ?>
            <a
              href="<?= htmlspecialchars($social['url']) ?>"
              target="_blank"
              rel="noopener noreferrer"
              class="flex h-8 w-8 items-center justify-center rounded-lg border border-white/10 bg-white/[0.03] text-slate-400 transition-all hover:-translate-y-0.5 hover:border-cyan-400/30 hover:bg-cyan-400/10 hover:text-cyan-300"
              title="<?= htmlspecialchars($social['label']) ?>"
              aria-label="<?= htmlspecialchars($social['label']) ?>"
            >
              <?= renderSocialIconHtml($social['icon'], 'h-4 w-4') ?>
            </a>
          <?php endforeach; ?>
        </div>

        <div class="flex items-center gap-3 text-xs text-slate-400">
          <?php foreach ($footerQuickLinks as $link): ?>
            <a href="<?= htmlspecialchars($link['url']) ?>" class="hover:text-cyan-400 transition-colors">
              <?= htmlspecialchars($link['label']) ?>
            </a>
          <?php endforeach; ?>

          <a
            href="/portfolio/admin/login.php"
            class="inline-flex items-center justify-center rounded-xl border border-red-500/35 bg-red-500/10 p-2.5 text-red-300 shadow-[0_0_25px_rgba(239,68,68,0.12)] transition-all hover:-translate-y-0.5 hover:border-red-400 hover:bg-red-500/20 hover:text-red-200"
            aria-label="Private access request"
            title="Private access request"
          >
            <i data-lucide="shield-alert" class="h-4 w-4"></i>
          </a>
        </div>
      </div>

    </div>
  </footer>

  <!-- =========================================================================
       PROJECT DETAILS MODAL (Expanded View)
       ========================================================================= -->
  <div id="project-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="modal-panel max-h-[90vh] flex flex-col">
      <!-- Modal Header -->
      <div class="p-6 border-b border-white/10 flex items-start justify-between">
        <div>
          <span id="modal-project-badge" class="px-2.5 py-0.5 rounded-full text-[10px] font-mono font-medium bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 uppercase tracking-wide">Category</span>
          <h3 id="modal-project-title" class="text-2xl font-bold text-white mt-1.5">Project Title</h3>
          <p id="modal-project-subtitle" class="text-xs text-slate-400 font-mono mt-0.5">Subtitle</p>
        </div>
        <button id="modal-close-btn" class="p-2 rounded-xl bg-white/5 hover:bg-white/10 text-slate-400 hover:text-white transition-colors">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>

      <!-- Modal Body (Scrollable) -->
      <div class="p-6 overflow-y-auto space-y-6 text-sm">
        <div>
          <h4 class="text-xs font-mono uppercase tracking-wider text-cyan-400 mb-2 font-semibold">Overview</h4>
          <p id="modal-project-desc" class="text-slate-300 leading-relaxed">Description goes here...</p>
        </div>

        <div>
          <h4 class="text-xs font-mono uppercase tracking-wider text-purple-400 mb-2 font-semibold">Architecture & Backend Highlights</h4>
          <p id="modal-project-arch" class="text-slate-300 leading-relaxed font-mono text-xs bg-slate-950/80 p-3.5 rounded-xl border border-white/[0.08]">Architecture notes...</p>
        </div>

        <div>
          <h4 class="text-xs font-mono uppercase tracking-wider text-emerald-400 mb-2 font-semibold">Key Capabilities</h4>
          <ul id="modal-project-features" class="space-y-2 text-slate-300">
            <!-- Features list items -->
          </ul>
        </div>

        <div>
          <h4 class="text-xs font-mono uppercase tracking-wider text-amber-400 mb-2 font-semibold">Technology Stack</h4>
          <div id="modal-project-tech" class="flex flex-wrap gap-2">
            <!-- Tech badges -->
          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="p-5 border-t border-white/10 bg-slate-950/50 flex items-center justify-between">
        <a id="modal-github-link" href="#" target="_blank" rel="noopener noreferrer" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/15 text-white text-xs font-semibold flex items-center gap-2 transition-colors">
          <i data-lucide="github" class="w-4 h-4"></i>
          <span>View Source Code</span>
        </a>

        <a id="modal-demo-link" href="#" target="_blank" rel="noopener noreferrer" class="px-5 py-2 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white text-xs font-semibold flex items-center gap-2 transition-all shadow-md shadow-cyan-500/20">
          <span>Live Demo Preview</span>
          <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
        </a>
      </div>
    </div>
  </div>

  <!-- =========================================================================
       COMMAND PALETTE MODAL (Ctrl+K / Cmd+K)
       ========================================================================= -->
  <div id="cmd-palette-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="modal-panel max-w-lg">
      <div class="p-4 border-b border-white/10 flex items-center gap-3">
        <i data-lucide="search" class="w-4 h-4 text-cyan-400"></i>
        <input type="text" id="cmd-palette-input" placeholder="Type a command or jump to section..."
               class="w-full bg-transparent text-sm text-white placeholder-slate-500 focus:outline-none font-mono">
        <kbd class="px-1.5 py-0.5 rounded bg-slate-800 text-[10px] text-slate-400 border border-slate-700">ESC</kbd>
      </div>

      <div class="p-2 max-h-72 overflow-y-auto" id="cmd-palette-results">
        <!-- Injected via JavaScript -->
      </div>

      <div class="px-4 py-2.5 bg-slate-950/60 border-t border-white/[0.06] flex items-center justify-between text-[11px] text-slate-500 font-mono">
        <span>Use <kbd class="text-slate-400">↑</kbd> <kbd class="text-slate-400">↓</kbd> to navigate</span>
        <span>Press <kbd class="text-slate-400">ENTER</kbd> to select</span>
      </div>
    </div>
  </div>

  <!-- Central Data & Interactive Engine -->
  <script src="js/data.js"></script>
  <script src="js/app.js"></script>
</body>
</html>

