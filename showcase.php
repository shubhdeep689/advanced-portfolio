 <?php
require_once __DIR__ . '/includes/db.php';

$pageTitle = "Shubhdeep | Python & Django Developer";

ensureTimelineFeaturedColumns($conn);

$experiences = [];
$experienceResult = $conn->query("SELECT * FROM experience WHERE is_featured = 1 ORDER BY display_order ASC, id DESC");
if ($experienceResult) {
    while ($row = $experienceResult->fetch_assoc()) {
        $experiences[] = $row;
    }
}

$education = [];
$educationResult = $conn->query("SELECT * FROM education WHERE is_featured = 1 ORDER BY display_order ASC, id DESC");
if ($educationResult) {
    while ($row = $educationResult->fetch_assoc()) {
        $education[] = $row;
    }
}

$socialLinksMap = getSocialLinksMap($conn);
$githubProfileUrl = $socialLinksMap['github']['url'] ?? 'https://github.com/';

include __DIR__ . '/includes/header.php';
?>



    <!-- =========================================================================
       GITHUB ACTIVITY SECTION (Heatmap Visualizer + Stats)
       ========================================================================= -->
  <section id="github" class="relative py-20 px-4 sm:px-6 lg:px-8 max-w-5xl mx-auto">
    <div class="rounded-2xl bg-slate-900/70 border border-white/10 p-6 sm:p-8 backdrop-blur-xl relative overflow-hidden spotlight-card">
      <div class="bento-gradient-overlay"></div>
      
      <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-3">
          <div class="p-3 rounded-xl bg-slate-800 border border-white/10 text-white">
            <i data-lucide="github" class="w-6 h-6"></i>
          </div>
          <div>
            <h3 class="text-xl font-bold text-white">GitHub Activity & Contributions of last 365 days</h3>
            <span class="text-xs text-slate-400 font-mono"><?= htmlspecialchars(parse_url($githubProfileUrl, PHP_URL_HOST) ?: $githubProfileUrl) ?></span>
          </div>
        </div>

        <div class="flex items-center gap-4 text-xs font-mono">
          <div class="flex items-center gap-1.5 text-slate-400">
            <span class="text-emerald-400 font-bold text-sm"
      id="gh-total-contribs">
    —
</span>

<span>
    contributions
</span>
          </div>
          <a href="<?= htmlspecialchars($githubProfileUrl) ?>" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/15 text-white transition-colors flex items-center gap-1.5">
            <span>View Profile</span>
            <i data-lucide="external-link" class="w-3 h-3"></i>
          </a>
        </div>
      </div>

      <!-- Mock Contribution Heatmap Grid -->
      <div class="github-grid mb-4" id="github-heatmap">
        <!-- Generated via JS for clean realistic distribution -->
      </div>

  
        <div class="flex items-center gap-1.5 text-[11px]">
          <span>Less</span>
          <span class="w-2.5 h-2.5 rounded bg-white/5 inline-block"></span>
          <span class="w-2.5 h-2.5 rounded bg-[#0e4429] inline-block"></span>
          <span class="w-2.5 h-2.5 rounded bg-[#006d32] inline-block"></span>
          <span class="w-2.5 h-2.5 rounded bg-[#26a641] inline-block"></span>
          <span class="w-2.5 h-2.5 rounded bg-[#39d353] inline-block"></span>
          <span>More</span>
        </div>
      </div>

    </div>
  </section>

  
  <!-- =========================================================================
       EXPERIENCE & EDUCATION TIMELINE (Gradient Nodes)
       ========================================================================= -->
  <section id="experience" class="relative py-24 px-4 sm:px-6 lg:px-8 max-w-5xl mx-auto">
    
    <!-- Section Header -->
    <div class="text-center max-w-2xl mx-auto mb-16">
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/25 text-emerald-400 text-xs font-mono font-medium mb-3">
        <i data-lucide="briefcase" class="w-3.5 h-3.5"></i>
        <span>My Journey</span>
      </div>
      <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
        Experience & <span class="gradient-text-emerald">Education</span>
      </h2>
      <p class="text-slate-400 mt-4 text-base">
        A progressive timeline of hands-on software development and academic grounding.
      </p>
    </div>

    <!-- Timeline Wrapper -->
    <div class="relative pl-6 sm:pl-12" id="timeline-container" data-server-rendered="true">
      <div class="timeline-line"></div>

      <?php if (!empty($experiences)): ?>
        <?php foreach ($experiences as $experience): ?>
          <div class="relative mb-12">
            <div class="absolute -left-[31px] sm:-left-[43px] top-2 w-4 h-4 rounded-full bg-emerald-400 border-4 border-slate-950 shadow-lg shadow-emerald-400/30"></div>

            <div class="rounded-2xl border border-white/10 bg-slate-900/60 backdrop-blur-xl p-6 transition-all duration-300 hover:border-emerald-400/30 hover:bg-slate-900/80">
              <div class="flex flex-wrap items-center gap-2 mb-3">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-mono">
                  <i data-lucide="briefcase" class="w-3.5 h-3.5"></i>
                  Experience
                </span>
                <?php if (!empty($experience['start_date']) || !empty($experience['end_date'])): ?>
                  <span class="text-xs text-slate-500 font-mono">
                    <?= htmlspecialchars($experience['start_date'] ?? '') ?> - <?= htmlspecialchars($experience['end_date'] ?? 'Present') ?>
                  </span>
                <?php endif; ?>
              </div>

              <h3 class="text-xl font-bold text-white">
                <?= htmlspecialchars($experience['role'] ?? '') ?>
              </h3>

              <?php if (!empty($experience['company'])): ?>
                <p class="text-cyan-400 font-medium mt-1">
                  <?= htmlspecialchars($experience['company']) ?>
                </p>
              <?php endif; ?>

              <?php if (!empty($experience['description'])): ?>
                <p class="text-slate-400 text-sm leading-relaxed mt-4">
                  <?= nl2br(htmlspecialchars($experience['description'])) ?>
                </p>
              <?php endif; ?>

              <?php if (!empty($experience['location'])): ?>
                <div class="flex items-center gap-2 mt-4 text-xs text-slate-500">
                  <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                  <?= htmlspecialchars($experience['location']) ?>
                </div>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>

      <?php if (!empty($education)): ?>
        <?php foreach ($education as $edu): ?>
          <div class="relative mb-12">
            <div class="absolute -left-[31px] sm:-left-[43px] top-2 w-4 h-4 rounded-full bg-cyan-400 border-4 border-slate-950 shadow-lg shadow-cyan-400/30"></div>

            <div class="rounded-2xl border border-white/10 bg-slate-900/60 backdrop-blur-xl p-6 transition-all duration-300 hover:border-cyan-400/30 hover:bg-slate-900/80">
              <div class="flex flex-wrap items-center gap-2 mb-3">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-cyan-500/10 border border-cyan-500/20 text-cyan-400 text-xs font-mono">
                  <i data-lucide="graduation-cap" class="w-3.5 h-3.5"></i>
                  Education
                </span>
                <?php if (!empty($edu['start_date']) || !empty($edu['end_date'])): ?>
                  <span class="text-xs text-slate-500 font-mono">
                    <?= htmlspecialchars($edu['start_date'] ?? '') ?> - <?= htmlspecialchars($edu['end_date'] ?? 'Present') ?>
                  </span>
                <?php endif; ?>
              </div>

              <h3 class="text-xl font-bold text-white">
                <?= htmlspecialchars($edu['degree'] ?? '') ?>
              </h3>

              <?php if (!empty($edu['institution'])): ?>
                <p class="text-cyan-400 font-medium mt-1">
                  <?= htmlspecialchars($edu['institution']) ?>
                </p>
              <?php endif; ?>

              <?php if (!empty($edu['field_of_study'])): ?>
                <p class="text-slate-300 text-sm mt-1">
                  <?= htmlspecialchars($edu['field_of_study']) ?>
                </p>
              <?php endif; ?>

              <?php if (!empty($edu['description'])): ?>
                <p class="text-slate-400 text-sm leading-relaxed mt-4">
                  <?= nl2br(htmlspecialchars($edu['description'])) ?>
                </p>
              <?php endif; ?>

              <?php if (!empty($edu['location'])): ?>
                <div class="flex items-center gap-2 mt-4 text-xs text-slate-500">
                  <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                  <?= htmlspecialchars($edu['location']) ?>
                </div>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>

      <?php if (empty($experiences) && empty($education)): ?>
        <div class="text-center py-12">
          <i data-lucide="clock-3" class="w-10 h-10 mx-auto text-slate-600 mb-4"></i>
          <p class="text-slate-500">Experience and education information will be added soon.</p>
        </div>
      <?php endif; ?>
    </div>

  </section>

     <!-- =========================================================================
       INTERACTIVE 3D SPLINE SCENE (21st.dev Component)
       ========================================================================= -->
  <section id="interactive-3d" class="relative py-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
    <div class="rounded-3xl border border-white/10 bg-black/[0.96] relative overflow-hidden shadow-2xl shadow-cyan-500/10 spotlight-card border-beam-container">
      
      <!-- Spotlight Ambient Element -->
      <div class="spotlight-element absolute -top-40 left-0 md:left-60 md:-top-20 w-[350px] h-[350px] rounded-full bg-[radial-gradient(circle_at_center,var(--tw-gradient-stops),transparent_80%)] blur-2xl from-cyan-400/20 via-blue-500/15 to-transparent pointer-events-none"></div>

      <div class="flex flex-col lg:flex-row min-h-[480px]">
        <!-- Left Content -->
        <div class="flex-1 p-8 sm:p-12 relative z-10 flex flex-col justify-center">
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-cyan-500/10 border border-cyan-500/20 text-cyan-400 text-xs font-mono font-medium mb-4 w-fit">
            <i data-lucide="box" class="w-3.5 h-3.5"></i>
            <span>Interactive 3D Experience</span>
          </div>

          <h2 class="text-3xl sm:text-5xl font-extrabold bg-clip-text text-transparent bg-gradient-to-b from-neutral-50 via-slate-200 to-neutral-400 tracking-tight leading-tight">
            Interactive 3D
          </h2>

          <p class="mt-4 text-neutral-300 text-sm sm:text-base max-w-lg leading-relaxed font-normal">
            Bring your UI to life with beautiful 3D scenes. Create immersive experiences that capture attention and enhance your design.
          </p>

          <div class="mt-8 flex flex-wrap items-center gap-3 text-xs font-mono text-slate-400">
            <span class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/5 border border-white/10">
              <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span> Real-time WebGL
            </span>
            <span class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/5 border border-white/10">
              <i data-lucide="move" class="w-3.5 h-3.5 text-cyan-400"></i> Hover & Drag to Rotate
            </span>
          </div>
        </div>

        <!-- Right 3D Spline Scene Canvas -->
        <div class="flex-1 relative min-h-[360px] sm:min-h-[460px] lg:min-h-full flex items-center justify-center">
          <spline-viewer url="https://prod.spline.design/kZDDjO5HuC9GJUM2/scene.splinecode" class="w-full h-full min-h-[360px] sm:min-h-[460px]"></spline-viewer>
        </div>
      </div>

    </div>
  </section>


</body>
</html>

<?php include __DIR__ . '/includes/footer.php'; ?>