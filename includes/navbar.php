<!-- =========================================================================
     STICKY GLASSMORPHIC NAVBAR
     ========================================================================= -->

<header
    class="fixed top-2 left-2 right-2 lg:top-0 lg:left-0 lg:right-0 z-50 overflow-hidden rounded-xl lg:rounded-none transition-all duration-300 backdrop-blur-md bg-[#060913]/90 border border-white/[0.06] lg:border-x-0 lg:border-t-0"
    id="main-nav">

    <div class="w-full max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between">

        <!-- ================================================================
             BRAND LOGO
             ================================================================ -->

        <a
            href="/portfolio/index.php"
            class="flex items-center gap-2 sm:gap-3 group focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 rounded-lg p-1">

            <!-- Logo Box -->
            <div
                class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-tr from-cyan-500 via-blue-600 to-indigo-600 p-[1px] shadow-lg shadow-cyan-500/20 group-hover:shadow-cyan-500/40 transition-all duration-300">

                <div
                    class="w-full h-full bg-[#090e1c] rounded-[11px] flex items-center justify-center font-bold font-mono text-cyan-400 text-lg group-hover:scale-105 transition-transform">

                    S

                </div>

            </div>

            <!-- Brand Text -->
            <div class="flex flex-col">

                <span
                    class="font-extrabold text-base sm:text-lg tracking-tight text-white group-hover:text-cyan-300 transition-colors">

                    Shubhdeep<span class="text-cyan-400">.dev</span>

                </span>

                <span
                    class="hidden lg:block text-[11px] text-slate-400 font-mono tracking-wider -mt-1">

                    <?= htmlspecialchars($siteNavbarTagline ?: 'Python & Django') ?>

                </span>

            </div>

        </a>


        <!-- ================================================================
             DESKTOP NAVIGATION
             ================================================================ -->

        <nav
            class="hidden lg:flex flex-wrap items-center justify-center gap-1 bg-slate-900/60 p-1.5 rounded-full border border-white/[0.08] shadow-inner max-w-full">

            <!-- Home -->
            <a
                href="/portfolio/index.php"
                class="px-3 py-1.5 rounded-full text-xs sm:text-sm font-medium text-slate-300 hover:text-white hover:bg-white/[0.08] transition-all">
                Home
            </a>


            <!--  Showcase -->
            <a
                href="/portfolio/showcase.php"
                class="px-3 py-1.5 rounded-full text-xs sm:text-sm font-medium text-slate-300 hover:text-white hover:bg-white/[0.08] transition-all flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                About
            </a>


           




            <!-- Projects -->
            <a
                href="/portfolio/projects.php"
                class="px-3 py-1.5 rounded-full text-xs sm:text-sm font-medium text-slate-300 hover:text-white hover:bg-white/[0.08] transition-all">
                Projects
            </a>


            <!-- Offerings -->
            <a
                href="/portfolio/offerings.php"
                class="px-3 py-1.5 rounded-full text-xs sm:text-sm font-medium text-slate-300 hover:text-white hover:bg-white/[0.08] transition-all">
                Offerings
            </a>

            <a
                href="/portfolio/admin/index.php"
                class="px-3 py-1.5 rounded-full text-xs sm:text-sm font-medium text-slate-300 hover:text-white hover:bg-white/[0.08] transition-all">
                Manage
            </a>


            


            <!-- Contact -->
            <a
                href="/portfolio/contact.php"
                class="px-3 py-1.5 rounded-full text-xs sm:text-sm font-medium text-slate-300 hover:text-white hover:bg-white/[0.08] transition-all">
                Contact
            </a>

        </nav>


        <!-- ================================================================
             RIGHT ACTION ITEMS
             ================================================================ -->

        <div class="flex items-center gap-2 sm:gap-2.5">


            <!-- ============================================================
                 COMMAND PALETTE
                 ============================================================ -->

            <button
                id="cmd-palette-btn"
                type="button"
                class="hidden lg:flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-900/80 border border-white/10 text-slate-400 hover:text-cyan-300 hover:border-cyan-500/40 text-xs font-mono transition-all duration-200"
                title="Open Command Palette (Ctrl+K)">

                <i
                    data-lucide="search"
                    class="w-3.5 h-3.5">
                </i>

                <span class="hidden sm:inline">
                    Search
                </span>

                <kbd
                    class="px-1.5 py-0.5 rounded bg-slate-800 text-[10px] text-slate-400 border border-slate-700">

                    Ctrl K

                </kbd>

            </button>


            <!-- ============================================================
                 SOUND TOGGLE
                 ============================================================ -->

            <button
                id="sound-toggle-btn"
                type="button"
                class="hidden lg:inline-flex p-2 rounded-lg bg-slate-900/80 border border-white/10 text-slate-400 hover:text-cyan-300 hover:border-cyan-500/40 transition-colors"
                title="Toggle UI Sound Feedback">

                <i
                    data-lucide="volume-2"
                    id="sound-icon"
                    class="w-4 h-4">
                </i>

            </button>


            <!-- ============================================================
                 LET'S TALK CTA
                 ============================================================ -->

            <a
                href="/portfolio/contact.php"
                class="hidden lg:inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold uppercase tracking-wider bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white shadow-lg shadow-cyan-500/20 hover:shadow-cyan-500/35 transition-all duration-200 hover:-translate-y-0.5">

                <span>
                    Let's Talk
                </span>

                <i
                    data-lucide="arrow-right"
                    class="w-3.5 h-3.5">
                </i>

            </a>

            <button
                type="button"
                class="lg:hidden inline-flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-xl border border-white/10 bg-slate-900/80 text-slate-300 hover:text-white"
                aria-label="Open navigation menu"
                aria-expanded="false"
                aria-controls="mobile-nav"
                id="mobile-menu-btn">
                <i data-lucide="menu" class="h-5 w-5"></i>
            </button>

        </div>

    </div>

    <div
        id="mobile-nav"
        class="lg:hidden hidden border-t border-white/10 bg-[#060913]/95 px-3 sm:px-4 py-3 backdrop-blur-xl">

        <div class="grid grid-cols-2 gap-1.5">
            <a href="/portfolio/index.php" class="rounded-lg px-3 py-2.5 text-sm text-slate-300 hover:bg-white/5 hover:text-white">Home</a>
            <a href="/portfolio/showcase.php" class="rounded-lg px-3 py-2.5 text-sm text-slate-300 hover:bg-white/5 hover:text-white">About</a>
            <a href="/portfolio/projects.php" class="rounded-lg px-3 py-2.5 text-sm text-slate-300 hover:bg-white/5 hover:text-white">Projects</a>
            <a href="/portfolio/offerings.php" class="rounded-lg px-3 py-2.5 text-sm text-slate-300 hover:bg-white/5 hover:text-white">Offerings</a>
            <a href="/portfolio/admin/index.php" class="rounded-lg px-3 py-2.5 text-sm text-slate-300 hover:bg-white/5 hover:text-white">Manage</a>
            <a href="/portfolio/contact.php" class="rounded-lg px-3 py-2.5 text-sm text-slate-300 hover:bg-white/5 hover:text-white">Contact</a>
        </div>

    </div>

</header>