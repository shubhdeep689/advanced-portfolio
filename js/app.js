/**
 * SHUBHDEEP PORTFOLIO - ADVANCED INTERACTIVE ENGINE
 * Powers Spotlight cursor, 3D card tilt, typewriter, modals, command palette, audio, & animations.
 */

document.addEventListener('DOMContentLoaded', () => {
  // Initialize Lucide Icons
  if (window.lucide) {
    window.lucide.createIcons();
  }

  // Audio Feedback Synthesizer using Web Audio API
  class SoundEngine {
    constructor() {
      this.enabled = localStorage.getItem('sound_fx_enabled') === 'true';
      this.ctx = null;
      this.updateUI();
    }

    initCtx() {
      if (!this.ctx) {
        const AudioCtx = window.AudioContext || window.webkitAudioContext;
        if (AudioCtx) {
          this.ctx = new AudioCtx();
        }
      }
    }

    toggle() {
      this.enabled = !this.enabled;
      localStorage.setItem('sound_fx_enabled', this.enabled);
      this.updateUI();
      if (this.enabled) {
        this.playClick(600, 0.05);
        showToast('UI Sound Effects Enabled 🔊', 'info');
      } else {
        showToast('UI Sound Effects Muted 🔇', 'info');
      }
    }

    updateUI() {
      const icon = document.getElementById('sound-icon');
      if (icon) {
        icon.setAttribute('data-lucide', this.enabled ? 'volume-2' : 'volume-x');
        if (window.lucide) window.lucide.createIcons();
      }
    }

    playClick(freq = 520, duration = 0.04) {
      if (!this.enabled) return;
      try {
        this.initCtx();
        if (!this.ctx) return;
        if (this.ctx.state === 'suspended') {
          this.ctx.resume();
        }
        const osc = this.ctx.createOscillator();
        const gain = this.ctx.createGain();
        osc.type = 'sine';
        osc.frequency.setValueAtTime(freq, this.ctx.currentTime);
        osc.frequency.exponentialRampToValueAtTime(freq * 1.5, this.ctx.currentTime + duration);

        gain.gain.setValueAtTime(0.04, this.ctx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.001, this.ctx.currentTime + duration);

        osc.connect(gain);
        gain.connect(this.ctx.destination);
        osc.start();
        osc.stop(this.ctx.currentTime + duration);
      } catch (e) {
        // AudioContext policy fallback
      }
    }
  }

  const sound = new SoundEngine();
  window.portfolioSound = sound;

  const soundBtn = document.getElementById('sound-toggle-btn');
  if (soundBtn) {
    soundBtn.addEventListener('click', () => sound.toggle());
  }

  // =========================================================================
  // TOAST NOTIFICATION SYSTEM
  // =========================================================================
  window.showToast = function(message, type = 'info') {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = 'toast';

    let icon = 'check-circle-2';
    let borderColor = 'rgba(56, 189, 248, 0.4)';
    if (type === 'error') {
      icon = 'alert-circle';
      borderColor = 'rgba(239, 68, 68, 0.4)';
    } else if (type === 'success') {
      icon = 'sparkles';
      borderColor = 'rgba(34, 197, 94, 0.4)';
    }

    toast.style.borderColor = borderColor;
    toast.innerHTML = `
      <i data-lucide="${icon}" class="w-5 h-5 text-cyan-400 flex-shrink-0"></i>
      <span class="text-xs font-medium text-slate-200">${message}</span>
    `;

    container.appendChild(toast);
    if (window.lucide) window.lucide.createIcons();

    // Trigger entrance animation
    requestAnimationFrame(() => {
      toast.classList.add('show');
    });

    sound.playClick(750, 0.06);

    setTimeout(() => {
      toast.classList.remove('show');
      setTimeout(() => toast.remove(), 400);
    }, 3500);
  };

  // =========================================================================
  // 21ST.DEV SPOTLIGHT TRACKER
  // =========================================================================
  const heroSpotlight = document.getElementById('hero-spotlight');
  const heroSection = document.getElementById('hero');

  window.addEventListener('pointermove', (e) => {
    // Update global CSS mouse variables for card reflections
    document.querySelectorAll('.spotlight-card').forEach((card) => {
      const rect = card.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      card.style.setProperty('--mouse-x', `${x}px`);
      card.style.setProperty('--mouse-y', `${y}px`);
    });

    // Move hero spotlight smoothly if near hero
    if (heroSpotlight && heroSection) {
      const heroRect = heroSection.getBoundingClientRect();
      if (e.clientY <= heroRect.bottom + 200) {
        heroSpotlight.style.left = `${e.clientX}px`;
        heroSpotlight.style.top = `${e.clientY}px`;
      }
    }
  });

  // =========================================================================
  // TYPEWRITER ANIMATION (Roles)
  // =========================================================================
  const typewriterElement = document.getElementById('typewriter-text');
  const typewriterWords = Array.isArray(window.HERO_SETTINGS?.typewriter_words) && window.HERO_SETTINGS.typewriter_words.length
    ? window.HERO_SETTINGS.typewriter_words
    : (PORTFOLIO_DATA?.profile?.roles || []);

  if (typewriterElement && typewriterWords.length) {
    const roles = typewriterWords;
    let roleIdx = 0;
    let charIdx = 0;
    let isDeleting = false;
    let typeSpeed = 90;

    function typeLoop() {
      const currentRole = roles[roleIdx];
      if (isDeleting) {
        typewriterElement.textContent = currentRole.substring(0, charIdx - 1);
        charIdx--;
        typeSpeed = 40;
      } else {
        typewriterElement.textContent = currentRole.substring(0, charIdx + 1);
        charIdx++;
        typeSpeed = 90;
      }

      if (!isDeleting && charIdx === currentRole.length) {
        isDeleting = true;
        typeSpeed = 1800;
      } else if (isDeleting && charIdx === 0) {
        isDeleting = false;
        roleIdx = (roleIdx + 1) % roles.length;
        typeSpeed = 400;
      }

      setTimeout(typeLoop, typeSpeed);
    }

    typeLoop();
  }

  // =========================================================================
  // NUMBER COUNTERS (Triggered on Scroll)
  // =========================================================================
  const counterElements = document.querySelectorAll('.counter-number');
  let countersTriggered = false;

  const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting && !countersTriggered) {
        countersTriggered = true;
        counterElements.forEach((counter) => {
          const target = parseInt(counter.getAttribute('data-target'), 10) || 0;
          const duration = 1600;
          const step = Math.max(1, Math.floor(target / (duration / 25)));
          let current = 0;

          const timer = setInterval(() => {
            current += step;
            if (current >= target) {
              counter.textContent = target;
              clearInterval(timer);
            } else {
              counter.textContent = current;
            }
          }, 25);
        });
      }
    });
  }, { threshold: 0.3 });

  const statsGrid = document.getElementById('stats-counter-grid');
  if (statsGrid) {
    counterObserver.observe(statsGrid);
  }

  // =========================================================================
  // INFINITE MARQUEE GENERATOR
  // =========================================================================
  const marqueeTrack = document.getElementById('marquee-track-1');
  const homepageSkills = Array.isArray(window.HOMEPAGE_SKILLS) && window.HOMEPAGE_SKILLS.length
    ? window.HOMEPAGE_SKILLS
    : (PORTFOLIO_DATA?.skills?.items ?? []);

  if (marqueeTrack && homepageSkills.length) {
    const list = homepageSkills.map(skill => skill.name || 'Skill');
    const tripleList = [...list, ...list, ...list];
    marqueeTrack.innerHTML = tripleList.map(skill => `
      <div class="marquee-pill">
        <span class="w-2 h-2 rounded-full bg-cyan-400"></span>
        <span>${escapeHtml(skill)}</span>
      </div>
    `).join('');
  }

  // =========================================================================
  // SKILLS GRID & FILTER TABS
  // =========================================================================
  const skillsGrid = document.getElementById('skills-grid');
  const skillTabs = document.querySelectorAll('.skill-tab');

  function renderSkills(category = 'all') {
    const sourceSkills = Array.isArray(window.HOMEPAGE_SKILLS) && window.HOMEPAGE_SKILLS.length
      ? window.HOMEPAGE_SKILLS
      : (PORTFOLIO_DATA?.skills?.items ?? []);

    if (!skillsGrid || !sourceSkills.length) return;

    const items = sourceSkills.filter(item => {
      if (category === 'all') return true;

      const categories = Array.isArray(item.categories)
        ? item.categories
        : (typeof item.category === 'string'
            ? item.category.split(',').map(value => value.trim().toLowerCase()).filter(Boolean)
            : []);

      return categories.includes(category);
    });

    skillsGrid.innerHTML = items.map(skill => `
      <div class="p-3.5 rounded-xl bg-slate-900/80 border border-white/[0.08] hover:border-cyan-500/40 transition-all duration-300 group hover:-translate-y-1 spotlight-card">
        <div class="flex items-center justify-between mb-2">
          <span class="text-xs font-semibold text-white group-hover:text-cyan-300 transition-colors">${escapeHtml(skill.name)}</span>
          <span class="text-[11px] font-mono text-cyan-400">${Number(skill.level) || 0}%</span>
        </div>
        <div class="w-full h-1.5 bg-slate-800 rounded-full overflow-hidden">
          <div class="h-full bg-gradient-to-r from-cyan-500 to-blue-600 rounded-full transition-all duration-700" style="width: ${Number(skill.level) || 0}%"></div>
        </div>
      </div>
    `).join('');

    if (window.lucide) window.lucide.createIcons();
  }

  renderSkills('all');

  skillTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      skillTabs.forEach(t => {
        t.classList.remove('active', 'bg-gradient-to-r', 'from-cyan-500', 'to-blue-600', 'text-white', 'shadow-md');
        t.classList.add('bg-slate-900/80', 'text-slate-400', 'border', 'border-white/10');
      });
      tab.classList.add('active', 'bg-gradient-to-r', 'from-cyan-500', 'to-blue-600', 'text-white', 'shadow-md');
      tab.classList.remove('bg-slate-900/80', 'text-slate-400');
      sound.playClick(580, 0.03);
      renderSkills(tab.getAttribute('data-category'));
    });
  });


// =========================================================================
// PROJECT CARDS - PHP / DATABASE DRIVEN
// =========================================================================

const projectsContainer = document.getElementById('projects-container');

// 3D tilt for PHP-rendered project cards
if (projectsContainer) {

  document.querySelectorAll('.project-card').forEach(card => {

    card.addEventListener('pointermove', (e) => {

      const rect = card.getBoundingClientRect();

      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;

      const centerX = rect.width / 2;
      const centerY = rect.height / 2;

      const rotateX =
        ((y - centerY) / centerY) * -5;

      const rotateY =
        ((x - centerX) / centerX) * 5;

      card.style.transform =
        `perspective(1000px)
         rotateX(${rotateX}deg)
         rotateY(${rotateY}deg)
         scale3d(1.01, 1.01, 1.01)`;

      card.style.setProperty(
        '--glare-x',
        `${(x / rect.width) * 100}%`
      );

      card.style.setProperty(
        '--glare-y',
        `${(y / rect.height) * 100}%`
      );

    });

    card.addEventListener('pointerleave', () => {

      card.style.transform =
        'perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1,1,1)';

    });

  });

}


// =========================================================================
// SAFE HTML ESCAPE
// =========================================================================

function escapeHtml(value) {

  const div = document.createElement('div');

  div.textContent = value ?? '';

  return div.innerHTML;

}

function getBrandIconMarkup(iconName, className = 'w-4 h-4') {
  const normalized = String(iconName || '').trim().toLowerCase();

  if (normalized === 'linkedin') {
    return `
      <svg viewBox="0 0 24 24" fill="currentColor" class="${className}" aria-hidden="true">
        <path d="M6.94 8.6A1.57 1.57 0 1 1 6.94 5.46a1.57 1.57 0 0 1 0 3.14ZM5.5 10.16h2.88v7.39H5.5zm4.4 0h2.76v1.06h.04c.38-.73 1.31-1.5 2.7-1.5 2.89 0 3.42 1.9 3.42 4.36v3.47h-2.88v-3.22c0-1-.03-2.29-1.4-2.29-1.41 0-1.64 1.1-1.64 2.23v3.28H9.9z"/>
      </svg>
    `;
  }

  return `<i data-lucide="${escapeHtml(normalized || 'external-link')}" class="${className}"></i>`;
}

function copyEmail() {
  const email = PORTFOLIO_DATA?.profile?.email || 'shubhdeep.dev@example.com';

  if (navigator.clipboard && window.isSecureContext) {
    navigator.clipboard.writeText(email)
      .then(() => showToast('Email address copied to clipboard!', 'success'))
      .catch(() => {
        const textarea = document.createElement('textarea');
        textarea.value = email;
        textarea.setAttribute('readonly', '');
        textarea.style.position = 'fixed';
        textarea.style.left = '-9999px';
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);
        showToast('Email address copied to clipboard!', 'success');
      });
    return;
  }

  const textarea = document.createElement('textarea');
  textarea.value = email;
  textarea.setAttribute('readonly', '');
  textarea.style.position = 'fixed';
  textarea.style.left = '-9999px';
  document.body.appendChild(textarea);
  textarea.select();
  document.execCommand('copy');
  document.body.removeChild(textarea);
  showToast('Email address copied to clipboard!', 'success');
}

function openExternalLink(url) {
  if (!url) return;

  const profileUrl = typeof url === 'string' && (url === 'github' || url === 'linkedin' || url === 'instagram' || url === 'whatsapp' || url === 'facebook' || url === 'x' || url === 'telegram')
    ? (window.PORTFOLIO_SOCIALS?.[url]?.url || '')
    : url;

  if (!profileUrl) return;
  window.open(profileUrl, '_blank', 'noopener,noreferrer');
}

function scrollToSection(targetId) {
  if (!targetId) return;

  const target = document.getElementById(targetId);
  if (target) {
    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    return;
  }

  const fallbackLink = document.querySelector(`a[href$="#${CSS.escape(targetId)}"]`);
  if (fallbackLink) {
    fallbackLink.click();
    return;
  }

  if (window.location.pathname !== '/portfolio/index.php') {
    window.location.href = `/portfolio/index.php#${encodeURIComponent(targetId)}`;
  } else {
    window.location.hash = targetId;
  }
}

function togglePaletteSound() {
  if (window.portfolioSound) {
    window.portfolioSound.toggle();
    return;
  }

  const soundToggle = document.getElementById('sound-toggle-btn');
  if (soundToggle) {
    soundToggle.click();
  }
}

  // =========================================================================
  // PROJECT DETAILS MODAL
  // =========================================================================
  const projectModal = document.getElementById('project-modal');
  const modalCloseBtn = document.getElementById('modal-close-btn');
  
  function openProjectModal(projectId) {
    const projects = window.DATABASE_PROJECTS || [];

    const project = projects.find(
        p => Number(p.id) === Number(projectId)
    );

    if (!project) {
        console.error("Project not found:", projectId);
        return;
    }

    // Remove existing modal if any
    const existingModal = document.getElementById("project-modal");

    if (existingModal) {
        existingModal.remove();
    }

    // Technologies
    const technologies = (project.technologies || "")
        .split(",")
        .map(tech => tech.trim())
        .filter(Boolean);

    const technologyHTML = technologies.length
        ? technologies.map(tech => `
            <span class="rounded-full border border-cyan-400/10 bg-cyan-400/5 px-3 py-1 text-xs text-cyan-300">
                ${escapeHtml(tech)}
            </span>
        `).join("")
        : "";

    // Links
    const githubHTML = project.github_url
        ? `
            <a
                href="${escapeHtml(project.github_url)}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-2 rounded-xl border border-white/10 px-4 py-2.5 text-sm text-slate-300 transition hover:bg-white/5"
            >
                <i data-lucide="github" class="h-4 w-4"></i>
                GitHub
            </a>
        `
        : "";

    const liveHTML = project.live_url
        ? `
            <a
                href="${escapeHtml(project.live_url)}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-2 rounded-xl bg-cyan-400 px-4 py-2.5 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300"
            >
                <i data-lucide="external-link" class="h-4 w-4"></i>
                Live Demo
            </a>
        `
        : "";

    // Image
    const imageHTML = project.image
        ? `
            <div class="relative h-56 overflow-hidden">
                <img
                    src="${escapeHtml(project.image)}"
                    alt="${escapeHtml(project.title || "Project")}"
                    class="h-full w-full object-cover"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent"></div>
            </div>
        `
        : "";

    // Modal
    const modal = document.createElement("div");

    modal.id = "project-modal";

    modal.className =
        "fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm";

    modal.innerHTML = `
        <div
            class="relative w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-2xl border border-white/10 bg-slate-900 shadow-2xl"
        >

            <!-- CLOSE BUTTON -->

            <button
                type="button"
                id="close-project-modal"
                class="absolute right-4 top-4 z-10 flex h-10 w-10 items-center justify-center rounded-full border border-white/10 bg-slate-950/80 text-slate-300 transition hover:bg-cyan-400 hover:text-slate-950"
                aria-label="Close project details"
            >
                <i data-lucide="x" class="h-5 w-5"></i>
            </button>

            ${imageHTML}

            <div class="p-6 sm:p-8">

                <span class="font-mono text-xs uppercase tracking-widest text-cyan-400">
                    Project Details
                </span>

                <h2 class="mt-2 text-2xl sm:text-3xl font-bold text-white">
                    ${escapeHtml(project.title || "Untitled Project")}
                </h2>

                ${
                    project.description
                        ? `
                            <p class="mt-5 text-sm leading-7 text-slate-400">
                                ${escapeHtml(project.description)}
                            </p>
                        `
                        : ""
                }

                ${
                    technologyHTML
                        ? `
                            <div class="mt-6">
                                <h3 class="mb-3 text-sm font-semibold text-white">
                                    Technologies
                                </h3>

                                <div class="flex flex-wrap gap-2">
                                    ${technologyHTML}
                                </div>
                            </div>
                        `
                        : ""
                }

                <div class="mt-7 flex flex-wrap gap-3">
                    ${githubHTML}
                    ${liveHTML}
                </div>

            </div>
        </div>
    `;

    document.body.appendChild(modal);

    // Render Lucide icons
    if (typeof lucide !== "undefined") {
        lucide.createIcons();
    }

    // Close button
    const closeButton = document.getElementById("close-project-modal");

    if (closeButton) {
        closeButton.addEventListener("click", () => {
            modal.remove();
        });
    }

    // Close when clicking outside modal
    modal.addEventListener("click", (event) => {
        if (event.target === modal) {
            modal.remove();
        }
    });

    // Close with Escape
    document.addEventListener(
        "keydown",
        function escapeHandler(event) {
            if (event.key === "Escape") {
                modal.remove();
                document.removeEventListener("keydown", escapeHandler);
            }
        }
    );
}



  function closeProjectModal() {
    if (!projectModal) return;
    projectModal.classList.remove('active');
    projectModal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }

  // Delegate clicks for modal opening
  document.addEventListener('click', (e) => {

    const btn = e.target.closest('.project-details-btn');

    if (!btn) return;

    const projId = btn.getAttribute('data-project-id');

    openProjectModal(projId);

  });

  if (modalCloseBtn) {
    modalCloseBtn.addEventListener('click', closeProjectModal);
  }

  if (projectModal) {
    projectModal.addEventListener('click', (e) => {
      if (e.target === projectModal) {
        closeProjectModal();
      }
    });
  }

  // =========================================================================
  // TIMELINE RENDERING
  // =========================================================================
  const timelineContainer = document.getElementById('timeline-container');
  if (timelineContainer && !timelineContainer.dataset.serverRendered && PORTFOLIO_DATA?.experience) {
    const itemsHtml = PORTFOLIO_DATA.experience.map(item => `
      <div class="timeline-item relative mb-12 last:mb-0 group">
        <!-- Glowing Dot -->
        <div class="timeline-dot absolute -left-[2.25rem] sm:-left-[3.75rem] top-0">
          <i data-lucide="sparkles" class="w-4 h-4 text-cyan-400"></i>
        </div>

        <!-- Content Card -->
        <div class="rounded-2xl bg-slate-900/70 border border-white/10 p-6 sm:p-7 backdrop-blur-xl hover:border-cyan-500/40 transition-all spotlight-card ml-2 sm:ml-4">
          <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
            <span class="px-2.5 py-0.5 rounded-full text-xs font-mono font-medium bg-gradient-to-r ${item.gradient} text-white shadow-sm">
              ${item.badge}
            </span>
            <span class="text-xs font-mono text-slate-400 flex items-center gap-1">
              <i data-lucide="calendar" class="w-3.5 h-3.5 text-cyan-400"></i>
              ${item.period}
            </span>
          </div>

          <h3 class="text-lg sm:text-xl font-bold text-white">${item.role}</h3>
          <p class="text-xs sm:text-sm font-mono text-cyan-400 mb-4">${item.organization} • ${item.location}</p>

          <ul class="space-y-2 text-xs sm:text-sm text-slate-300">
            ${item.details.map(d => `
              <li class="flex items-start gap-2">
                <span class="text-cyan-400 mt-0.5">▸</span>
                <span>${d}</span>
              </li>
            `).join('')}
          </ul>
        </div>
      </div>
    `).join('');

    timelineContainer.innerHTML = `
      <div class="timeline-line"></div>
      ${itemsHtml}
    `;

    if (window.lucide) window.lucide.createIcons();
  }
// =========================================================================
// REAL GITHUB CONTRIBUTION HEATMAP
// =========================================================================

async function loadGitHubData() {
  const heatmap = document.getElementById('github-heatmap');

  if (!heatmap) return;

  try {
    heatmap.innerHTML = `
      <div class="col-span-full text-center py-8 text-slate-500 text-xs font-mono">
        Loading GitHub activity...
      </div>
    `;

    const response = await fetch('/portfolio/api/github.php', {
      method: 'GET',
      headers: {
        'Accept': 'application/json'
      },
      cache: 'no-store'
    });

    if (!response.ok) {
      throw new Error(`GitHub API proxy returned ${response.status}`);
    }

    const data = await response.json();

    if (!data.success) {
      throw new Error(
        data.error || 'Unable to load GitHub data.'
      );
    }

    renderGitHubHeatmap(data);
    updateGitHubStats(data);

  } catch (error) {
    console.error('GitHub data error:', error);

    heatmap.innerHTML = `
      <div class="col-span-full text-center py-8 text-slate-500 text-xs font-mono">
        GitHub activity is temporarily unavailable.
      </div>
    `;
  }
}


// =========================================================================
// RENDER REAL GITHUB CONTRIBUTION CALENDAR
// =========================================================================

function renderGitHubHeatmap(data) {
  const heatmap = document.getElementById('github-heatmap');

  if (!heatmap) return;

  const weeks = data.contributions?.weeks || [];

  if (!weeks.length) {
    heatmap.innerHTML = `
      <div class="col-span-full text-center py-8 text-slate-500 text-xs">
        No contribution data available.
      </div>
    `;

    return;
  }

  let html = '';

  weeks.forEach(week => {

    html += `<div class="github-week">`;

    (week.contributionDays || []).forEach(day => {

      const count = Number(day.contributionCount || 0);

      const date = new Date(`${day.date}T00:00:00`);

      const formattedDate = date.toLocaleDateString('en-IN', {
        day: 'numeric',
        month: 'short',
        year: 'numeric'
      });

      html += `
        <div
          class="github-cell"
          style="background-color: ${day.color || '#161b22'};"
          title="${count} contribution${count === 1 ? '' : 's'} on ${formattedDate}"
          data-date="${day.date}"
          data-count="${count}"
        ></div>
      `;
    });

    html += `</div>`;
  });

  heatmap.innerHTML = html;
}


// =========================================================================
// UPDATE GITHUB STATS
// =========================================================================

function updateGitHubStats(data) {

  const totalElement =
    document.getElementById('gh-total-contribs');

  if (totalElement) {

    const total =
      Number(data.contributions?.total || 0);

    totalElement.textContent =
      total.toLocaleString();
  }


  const usernameElement =
    document.querySelector('[data-github-username]');

  if (usernameElement) {

    usernameElement.textContent =
      data.profile?.username || 'shubhdeep689';
  }
}


// =========================================================================
// START GITHUB DATA LOADING
// =========================================================================

loadGitHubData();
  // =========================================================================
  // TESTIMONIALS RENDERING
  // =========================================================================
  const testimonialsGrid = document.getElementById('testimonials-grid');
  if (testimonialsGrid && PORTFOLIO_DATA?.testimonials) {
    testimonialsGrid.innerHTML = PORTFOLIO_DATA.testimonials.map(t => `
      <div class="rounded-2xl bg-slate-900/70 border border-white/10 p-6 sm:p-7 backdrop-blur-xl flex flex-col justify-between spotlight-card">
        <div>
          <div class="flex items-center gap-1 text-amber-400 mb-4">
            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
            <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
          </div>
          <p class="text-sm text-slate-300 leading-relaxed italic mb-6">
            "${t.quote}"
          </p>
        </div>

        <div class="flex items-center gap-3 pt-4 border-t border-white/[0.06]">
          <div class="w-10 h-10 rounded-full bg-gradient-to-tr ${t.gradient} flex items-center justify-center font-bold text-white text-xs">
            ${t.avatar}
          </div>
          <div>
            <h4 class="text-sm font-bold text-white">${t.author}</h4>
            <span class="text-[11px] text-slate-400 font-mono">${t.role}</span>
          </div>
        </div>
      </div>
    `).join('');

    if (window.lucide) window.lucide.createIcons();
  }

  // =========================================================================
  // COMMAND PALETTE (Ctrl+K / Cmd+K)
  // =========================================================================
  const cmdPaletteModal = document.getElementById('cmd-palette-modal');
  const cmdPaletteBtn = document.getElementById('cmd-palette-btn');
  const cmdPaletteInput = document.getElementById('cmd-palette-input');
  const cmdPaletteResults = document.getElementById('cmd-palette-results');
  let selectedIndex = 0;
  let currentFilteredActions = [];

  function openCommandPalette() {
    if (!cmdPaletteModal) return;
    cmdPaletteModal.classList.add('active');
    cmdPaletteModal.setAttribute('aria-hidden', 'false');
    cmdPaletteInput.value = '';
    selectedIndex = 0;
    renderCommandPaletteActions('');
    setTimeout(() => cmdPaletteInput.focus(), 50);
    sound.playClick(600, 0.04);
  }

  function closeCommandPalette() {
    if (!cmdPaletteModal) return;
    cmdPaletteModal.classList.remove('active');
    cmdPaletteModal.setAttribute('aria-hidden', 'true');
  }

  function renderCommandPaletteActions(query = '') {
    if (!cmdPaletteResults || !PORTFOLIO_DATA?.commandPaletteActions) return;
    const actions = PORTFOLIO_DATA.commandPaletteActions;
    const q = query.toLowerCase().trim();

    currentFilteredActions = actions.filter(item => 
      !q || item.title.toLowerCase().includes(q) || item.category.toLowerCase().includes(q)
    );

    if (currentFilteredActions.length === 0) {
      cmdPaletteResults.innerHTML = `
        <div class="p-6 text-center text-xs text-slate-500 font-mono">
          No matching commands found for "${query}".
        </div>
      `;
      return;
    }

    cmdPaletteResults.innerHTML = currentFilteredActions.map((action, idx) => `
      <div class="cmd-item p-2.5 rounded-lg flex items-center justify-between cursor-pointer transition-colors ${idx === selectedIndex ? 'bg-cyan-500/20 text-white border border-cyan-500/30' : 'text-slate-300 hover:bg-white/5'}"
           data-index="${idx}">
        <div class="flex items-center gap-3">
          <span class="inline-flex ${idx === selectedIndex ? 'text-cyan-300' : 'text-slate-400'}">
            ${getBrandIconMarkup(action.icon, 'w-4 h-4')}
          </span>
          <span class="text-xs font-medium">${action.title}</span>
        </div>
        <span class="text-[10px] font-mono text-slate-400 uppercase tracking-wider">${action.category}</span>
      </div>
    `).join('');

    if (window.lucide) window.lucide.createIcons();

    // Attach click listeners to items
    cmdPaletteResults.querySelectorAll('.cmd-item').forEach(item => {
      item.addEventListener('click', () => {
        const idx = parseInt(item.getAttribute('data-index'), 10);
        executeCommandAction(currentFilteredActions[idx]);
      });
    });
  }

  function executeCommandAction(actionObj) {
    if (!actionObj) return;
    closeCommandPalette();
    sound.playClick(700, 0.05);

    const actionText = (actionObj.action || '').trim();

    if (actionText.startsWith('scrollTo(')) {
      const match = actionText.match(/scrollTo\(\s*['"]([^'"]+)['"]\s*\)/);
      if (match) {
        scrollToSection(match[1]);
        return;
      }
    }

    if (actionText.startsWith('openExternal(')) {
      const match = actionText.match(/openExternal\(\s*['"]([^'"]+)['"]\s*\)/);
      if (match) {
        openExternalLink(match[1]);
        return;
      }
    }

    if (actionText.startsWith('copyEmail(')) {
      copyEmail();
      return;
    }

    if (actionText.startsWith('toggleSound(')) {
      togglePaletteSound();
      return;
    }

    if (actionObj.id.startsWith('view-')) {
      if (actionObj.id === 'view-github') openExternalLink(PORTFOLIO_DATA.profile.github);
      if (actionObj.id === 'view-linkedin') openExternalLink(PORTFOLIO_DATA.profile.linkedin);
      return;
    }

    if (actionObj.id === 'copy-email') {
      copyEmail();
      return;
    }

    if (actionObj.id === 'toggle-sound') {
      togglePaletteSound();
      return;
    }

    const targetEl = document.getElementById(actionObj.id);
    if (targetEl) {
      targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  }

  if (cmdPaletteBtn) {
    cmdPaletteBtn.addEventListener('click', openCommandPalette);
  }

  if (cmdPaletteInput) {
    cmdPaletteInput.addEventListener('input', (e) => {
      selectedIndex = 0;
      renderCommandPaletteActions(e.target.value);
    });

    cmdPaletteInput.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowDown') {
        e.preventDefault();
        selectedIndex = (selectedIndex + 1) % currentFilteredActions.length;
        renderCommandPaletteActions(cmdPaletteInput.value);
      } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        selectedIndex = (selectedIndex - 1 + currentFilteredActions.length) % currentFilteredActions.length;
        renderCommandPaletteActions(cmdPaletteInput.value);
      } else if (e.key === 'Enter') {
        e.preventDefault();
        if (currentFilteredActions[selectedIndex]) {
          executeCommandAction(currentFilteredActions[selectedIndex]);
        }
      } else if (e.key === 'Escape') {
        closeCommandPalette();
      }
    });
  }

  if (cmdPaletteModal) {
    cmdPaletteModal.addEventListener('click', (e) => {
      if (e.target === cmdPaletteModal) {
        closeCommandPalette();
      }
    });
  }

  // Global Keyboard Shortcuts (Ctrl+K, Cmd+K, Escape)
  window.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      if (cmdPaletteModal?.classList.contains('active')) {
        closeCommandPalette();
      } else {
        openCommandPalette();
      }
    } else if (e.key === 'Escape') {
      closeCommandPalette();
      closeProjectModal();
    }
  });

  // =========================================================================
  // DIRECT EMAIL COPY HELPER
  // =========================================================================
  const copyEmailCard = document.getElementById('copy-email-card');
  if (copyEmailCard) {
    copyEmailCard.addEventListener('click', () => {
      const email = PORTFOLIO_DATA?.profile?.email || 'shubhdeep.dev@example.com';
      navigator.clipboard.writeText(email).then(() => {
        showToast('Email copied to clipboard: ' + email, 'success');
      }).catch(() => {
        showToast('Direct email: ' + email, 'info');
      });
    });
  }

  const mobileMenuBtn = document.getElementById('mobile-menu-btn');
  const mobileNav = document.getElementById('mobile-nav');

  if (mobileMenuBtn && mobileNav) {
    const setMobileNavOpen = isOpen => {
      mobileNav.classList.toggle('hidden', !isOpen);
      mobileMenuBtn.setAttribute('aria-expanded', String(isOpen));
      mobileMenuBtn.setAttribute('aria-label', isOpen ? 'Close navigation menu' : 'Open navigation menu');
    };

    mobileMenuBtn.addEventListener('click', () => {
      setMobileNavOpen(mobileNav.classList.contains('hidden'));
      if (window.portfolioSound) {
        window.portfolioSound.playClick(500, 0.03);
      }
    });

    mobileNav.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => setMobileNavOpen(false));
    });

    document.addEventListener('keydown', event => {
      if (event.key === 'Escape' && !mobileNav.classList.contains('hidden')) {
        setMobileNavOpen(false);
        mobileMenuBtn.focus();
      }
    });
  }

  // Navbar background glass opacity on scroll
  const mainNav = document.getElementById('main-nav');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 40) {
      mainNav.classList.add('shadow-xl', 'shadow-black/40', 'bg-[#060913]/90');
    } else {
      mainNav.classList.remove('shadow-xl', 'shadow-black/40', 'bg-[#060913]/90');
    }
  });

  // Welcome Toast
  setTimeout(() => {
    showToast('Welcome to Shubhdeep\'s Portfolio! Press ⌘K for command palette.', 'info');
  }, 1200);
});

