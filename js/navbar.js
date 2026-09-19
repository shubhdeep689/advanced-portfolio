/**
 * GLOBAL NAVBAR INHERITANCE LOADER
 * Automatically injects navbar.html into #navbar-placeholder across all pages
 * and highlights the active route.
 */

(function() {
  function getActivePage() {
    const path = window.location.pathname.toLowerCase();
    if (path.includes('offerings')) return 'offerings';
    if (path.includes('showcase')) return 'showcase';
    if (path.includes('contact')) return 'contact';
    return 'index';
  }

  function applyActiveState() {
    const active = getActivePage();

    document.querySelectorAll('.nav-item').forEach(item => {
      const page = item.getAttribute('data-nav');
      if (page === active) {
        item.classList.add('bg-white/[0.12]', 'text-white', 'shadow-sm');
        item.classList.remove('text-slate-300');
      } else {
        item.classList.remove('bg-white/[0.12]', 'text-white', 'shadow-sm');
        item.classList.add('text-slate-300');
      }
    });

    // ============================================================
    // NAVBAR UI CLICK SOUND
    // Reuses the portfolio's existing SoundEngine
    // ============================================================
    document.querySelectorAll('#main-nav a, #main-nav button').forEach(element => {
      if (element.dataset.soundAttached === 'true') return;
      element.dataset.soundAttached = 'true';

      element.addEventListener('click', () => {
        if (window.portfolioSound) {
          window.portfolioSound.playClick(520, 0.04);
        }
      });
    });

    if (window.lucide) {
      window.lucide.createIcons();
    }
  }

  const defaultNavbarHtml = `
<header class="fixed top-0 left-0 right-0 z-50 backdrop-blur-xl bg-[#060913]/85 border-b border-white/[0.07] transition-all" id="main-nav">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
    <a href="index.html" class="flex items-center gap-3 group">
      <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-cyan-500 via-blue-600 to-indigo-600 p-[1px] shadow-lg shadow-cyan-500/20 group-hover:shadow-cyan-500/40 transition-all">
        <div class="w-full h-full bg-[#090e1c] rounded-[11px] flex items-center justify-center font-bold font-mono text-cyan-400 text-lg group-hover:scale-105 transition-transform">
          S
        </div>
      </div>
      <div class="flex flex-col">
        <span class="font-extrabold text-lg tracking-tight text-white group-hover:text-cyan-300 transition-colors">
          Shubhdeep<span class="text-cyan-400">.dev</span>
        </span>
        <span class="text-[11px] text-slate-400 font-mono tracking-wider -mt-1">Python & Django</span>
      </div>
    </a>
    <nav class="flex flex-wrap items-center justify-center gap-1 bg-slate-900/70 p-1.5 rounded-full border border-white/[0.08] shadow-inner" id="nav-links">
      <a href="index.html" class="nav-item px-4 py-1.5 rounded-full text-sm font-medium text-slate-300 hover:text-white hover:bg-white/[0.08] transition-all" data-nav="index">Home</a>
      <a href="offerings.html" class="nav-item px-4 py-1.5 rounded-full text-sm font-medium text-slate-300 hover:text-white hover:bg-white/[0.08] transition-all" data-nav="offerings">Offerings</a>
      <a href="showcase.html" class="nav-item px-4 py-1.5 rounded-full text-sm font-medium text-slate-300 hover:text-white hover:bg-white/[0.08] transition-all" data-nav="showcase">Showcase</a>
      <a href="contact.html" class="nav-item px-4 py-1.5 rounded-full text-sm font-medium text-slate-300 hover:text-white hover:bg-white/[0.08] transition-all" data-nav="contact">Contact</a>
    </nav>
    <div class="flex items-center gap-3">
      <a href="contact.html" class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold uppercase tracking-wider bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white shadow-lg shadow-cyan-500/20 hover:shadow-cyan-500/35 transition-all duration-200 hover:-translate-y-0.5">
        <span>Let's Talk</span>
        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
      </a>
    </div>
  </div>
</header>
  `;

  function initNavbar() {
    const placeholder = document.getElementById('navbar-placeholder');
    if (!placeholder) return;

    // Attempt fetch of navbar.html (when on http://localhost)
    fetch('navbar.html')
      .then(res => {
        if (!res.ok) throw new Error('Status ' + res.status);
        return res.text();
      })
      .then(html => {
        placeholder.innerHTML = html;
        applyActiveState();
      })
      .catch(() => {
        // Fallback for file:// protocol
        placeholder.innerHTML = defaultNavbarHtml;
        applyActiveState();
      });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initNavbar);
  } else {
    initNavbar();
  }
})();

