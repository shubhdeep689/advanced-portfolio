
<?php
require_once __DIR__ . '/includes/db.php';

$pageTitle = "Contact | Shubhdeep";
$socialLinks = getSocialLinks($conn);

$contactSuccess = false;
$contactError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $message === '') {

        $contactError = 'Please fill in all required fields.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $contactError = 'Please enter a valid email address.';

    } else {

        $stmt = $conn->prepare("
            INSERT INTO contact_messages
            (name, email, subject, message, is_read)
            VALUES (?, ?, ?, ?, 0)
        ");

        if ($stmt) {

            $stmt->bind_param('ssss', $name, $email, $subject, $message);

            if ($stmt->execute()) {

                $contactSuccess = true;

            } else {

                $contactError = 'Something went wrong while sending your message.';
            }

            $stmt->close();

        } else {

            $contactError = 'Unable to process your message right now.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<!-- =========================================================================
     PREMIUM CONTACT SECTION
     ========================================================================= -->
<section
    id="contact"
    class="relative min-h-screen overflow-hidden px-4 py-24 sm:px-6 lg:px-8"
>

    <!-- Ambient gradient -->
    <div class="pointer-events-none absolute -left-40 top-20 h-[500px] w-[500px] rounded-full bg-cyan-500/10 blur-[130px]"></div>

    <div class="pointer-events-none absolute -right-40 bottom-0 h-[600px] w-[600px] rounded-full bg-purple-600/10 blur-[150px]"></div>

    <div class="pointer-events-none absolute left-1/2 top-1/2 h-[400px] w-[400px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-blue-600/5 blur-[120px]"></div>


    <!-- MAIN CONTAINER -->
    <div class="relative z-10 mx-auto max-w-6xl">

        <!-- Section heading -->
        <div class="mb-12 max-w-2xl">

            <div
                class="mb-5 inline-flex items-center gap-2 rounded-full border border-cyan-400/20 bg-cyan-400/[0.06] px-3.5 py-1.5 font-mono text-[11px] text-cyan-300 backdrop-blur-xl"
            >
                <span class="relative flex h-2 w-2">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative h-2 w-2 rounded-full bg-emerald-400"></span>
                </span>

                AVAILABLE FOR OPPORTUNITIES
            </div>

            <h1
                class="text-4xl font-black tracking-tight text-white sm:text-5xl lg:text-6xl"
            >
                Let's build
                <span
                    class="bg-gradient-to-r from-cyan-300 via-blue-400 to-purple-500 bg-clip-text text-transparent"
                >
                    something.
                </span>
            </h1>

            <p class="mt-5 max-w-xl text-sm leading-7 text-slate-400 sm:text-base">
                Have a project, opportunity, or idea?
                Send me a message and let's turn it into something useful.
            </p>

        </div>


        <!-- CONTACT GRID -->
        <div class="grid gap-6 lg:grid-cols-12">


            <!-- =============================================================
                 LEFT SIDE
                 ============================================================= -->
            <div class="lg:col-span-5">

                <div
                    class="group relative h-full overflow-hidden rounded-3xl border border-white/10 bg-gradient-to-br from-slate-900/95 via-slate-950/95 to-slate-900/90 p-7 backdrop-blur-2xl shadow-2xl shadow-cyan-500/5 sm:p-8"
                >

                    <!-- Gradient glow -->
                    <div
                        class="pointer-events-none absolute -right-24 -top-24 h-64 w-64 rounded-full bg-cyan-500/10 blur-[80px] transition-all duration-700 group-hover:bg-cyan-400/20"
                    ></div>

                    <div
                        class="pointer-events-none absolute -bottom-24 -left-24 h-64 w-64 rounded-full bg-purple-500/10 blur-[80px]"
                    ></div>


                    <!-- Decorative code -->
                    <div class="absolute right-6 top-6 font-mono text-[9px] tracking-widest text-slate-700">
                        CONTACT_01
                    </div>


                    <div class="relative z-10 flex h-full flex-col">

                        <div>

                            <div
                                class="mb-6 flex h-14 w-14 items-center justify-center rounded-2xl border border-cyan-400/20 bg-gradient-to-br from-cyan-400/10 to-blue-500/10 text-cyan-300 shadow-lg shadow-cyan-500/10"
                            >
                                <i data-lucide="send" class="h-6 w-6"></i>
                            </div>

                            <h2 class="text-2xl font-bold text-white">
                                Start a conversation
                            </h2>

                            <p class="mt-3 text-sm leading-6 text-slate-400">
                                Whether it's a Django application, backend system,
                                database project, or a developer opportunity —
                                I'm open to hearing from you.
                            </p>

                        </div>


                        <!-- EMAIL CARD -->
                        <button
                            id="copy-email-card"
                            type="button"
                            class="group/email mt-8 w-full rounded-2xl border border-white/10 bg-white/[0.03] p-4 text-left transition-all duration-300 hover:-translate-y-1 hover:border-cyan-400/30 hover:bg-cyan-400/[0.05] hover:shadow-xl hover:shadow-cyan-500/10"
                        >

                            <div class="flex items-center justify-between">

                                <div class="flex items-center gap-3">

                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-400/10 text-cyan-400 transition-transform duration-300 group-hover/email:scale-110"
                                    >
                                        <i data-lucide="mail" class="h-4 w-4"></i>
                                    </div>

                                    <div>
                                        <p class="font-mono text-[10px] uppercase tracking-widest text-slate-500">
                                            Direct Email
                                        </p>

                                        <p class="mt-1 text-sm font-semibold text-slate-200 group-hover/email:text-cyan-300">
                                            shubhdeep.dev@example.com
                                        </p>
                                    </div>

                                </div>

                                <i
                                    data-lucide="copy"
                                    class="h-4 w-4 text-slate-600 transition-colors group-hover/email:text-cyan-400"
                                ></i>

                            </div>

                        </button>


                        <!-- LOCATION -->
                        <div
                            class="mt-3 rounded-2xl border border-white/10 bg-white/[0.03] p-4"
                        >

                            <div class="flex items-center gap-3">

                                <div
                                    class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-400/10 text-emerald-400"
                                >
                                    <i data-lucide="map-pin" class="h-4 w-4"></i>
                                </div>

                                <div>
                                    <p class="font-mono text-[10px] uppercase tracking-widest text-slate-500">
                                        Based In
                                    </p>

                                    <p class="mt-1 text-sm font-semibold text-slate-200">
                                        Punjab, India
                                    </p>
                                </div>

                            </div>

                        </div>


                        <!-- SOCIALS -->
                        <div class="mt-auto pt-8">

                            <p class="mb-3 font-mono text-[10px] uppercase tracking-widest text-slate-600">
                                Connect
                            </p>

                            <div class="flex flex-wrap gap-3">

                                <?php foreach ($socialLinks as $social): ?>
                                    <?php if (empty($social['url'])) continue; ?>
                                    <a
                                        href="<?= htmlspecialchars($social['url']) ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="flex h-11 w-11 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] text-slate-400 transition-all hover:-translate-y-1 hover:border-cyan-400/30 hover:bg-cyan-400/10 hover:text-cyan-300"
                                        title="<?= htmlspecialchars($social['label']) ?>"
                                    >
                                        <?= renderSocialIconHtml($social['icon'], 'h-5 w-5') ?>
                                    </a>
                                <?php endforeach; ?>

                                <a
                                    href="mailto:shubhdeep.dev@example.com"
                                    class="flex h-11 w-11 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] text-slate-400 transition-all hover:-translate-y-1 hover:border-purple-400/30 hover:bg-purple-400/10 hover:text-purple-300"
                                    title="Email"
                                >
                                    <i data-lucide="mail" class="h-5 w-5"></i>
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- =============================================================
                 RIGHT SIDE — FORM
                 ============================================================= -->
            <div class="lg:col-span-7">

                <div
                    class="relative overflow-hidden rounded-3xl border border-white/10 bg-gradient-to-br from-slate-900/95 to-slate-950 p-7 shadow-2xl backdrop-blur-2xl sm:p-8"
                >

                    <!-- Top gradient line -->
                    <div
                        class="absolute left-0 right-0 top-0 h-px bg-gradient-to-r from-transparent via-cyan-400 to-transparent"
                    ></div>


                    <!-- Decorative gradient -->
                    <div
                        class="pointer-events-none absolute -right-32 -top-32 h-72 w-72 rounded-full bg-blue-500/10 blur-[100px]"
                    ></div>

                    <div
                        class="pointer-events-none absolute -bottom-32 -left-32 h-72 w-72 rounded-full bg-purple-500/10 blur-[100px]"
                    ></div>


                    <div class="relative z-10">

                        <?php if ($contactSuccess): ?>

                            <div class="mb-6 rounded-xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-300">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="check-circle" class="h-4 w-4"></i>
                                    <span>Message sent successfully! I'll get back to you soon.</span>
                                </div>
                            </div>

                        <?php elseif ($contactError): ?>

                            <div class="mb-6 rounded-xl border border-red-400/20 bg-red-400/10 px-4 py-3 text-sm text-red-300">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="alert-circle" class="h-4 w-4"></i>
                                    <span><?= htmlspecialchars($contactError) ?></span>
                                </div>
                            </div>

                        <?php endif; ?>

                        <!-- FORM HEADER -->
                        <div class="mb-7 flex items-center justify-between">

                            <div>
                                <p class="font-mono text-[10px] uppercase tracking-[0.2em] text-cyan-400">
                                    Message
                                </p>

                                <h3 class="mt-2 text-xl font-bold text-white">
                                    Tell me about your project
                                </h3>
                            </div>

                            <div
                                class="hidden h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] text-slate-500 sm:flex"
                            >
                                <i data-lucide="terminal" class="h-4 w-4"></i>
                            </div>

                        </div>


                       <form id="contact-form" method="POST" action="contact.php" class="space-y-5">

                            <!-- NAME + EMAIL -->
                            <div class="grid gap-5 sm:grid-cols-2">

                                <div class="group">
                                    <label
                                        for="contact-name"
                                        class="mb-2 block font-mono text-[10px] uppercase tracking-widest text-slate-500"
                                    >
                                        Your Name *
                                    </label>

                                    <div class="relative">

                                        <i
                                            data-lucide="user"
                                            class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-600 transition-colors group-focus-within:text-cyan-400"
                                        ></i>

                                        <input
                                            type="text"
                                            id="contact-name"
                                            name="name"
                                            required
                                            placeholder="John Doe"
                                            class="w-full rounded-xl border border-white/10 bg-slate-950/80 py-3.5 pl-11 pr-4 text-sm text-white outline-none placeholder:text-slate-700 transition-all focus:border-cyan-400/50 focus:bg-cyan-400/[0.03] focus:ring-1 focus:ring-cyan-400/20"
                                        >

                                    </div>
                                </div>


                                <div class="group">

                                    <label
                                        for="contact-email"
                                        class="mb-2 block font-mono text-[10px] uppercase tracking-widest text-slate-500"
                                    >
                                        Your Email *
                                    </label>

                                    <div class="relative">

                                        <i
                                            data-lucide="at-sign"
                                            class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-600 transition-colors group-focus-within:text-cyan-400"
                                        ></i>

                                        <input
                                            type="email"
                                            id="contact-email"
                                            name="email"
                                            required
                                            placeholder="john@example.com"
                                            class="w-full rounded-xl border border-white/10 bg-slate-950/80 py-3.5 pl-11 pr-4 text-sm text-white outline-none placeholder:text-slate-700 transition-all focus:border-cyan-400/50 focus:bg-cyan-400/[0.03] focus:ring-1 focus:ring-cyan-400/20"
                                        >

                                    </div>

                                </div>

                            </div>


                            <!-- SUBJECT -->
                            <div class="group">

                                <label
                                    for="contact-subject"
                                    class="mb-2 block font-mono text-[10px] uppercase tracking-widest text-slate-500"
                                >
                                    Subject / Project Type
                                </label>

                                <div class="relative">

                                    <i
                                        data-lucide="layers"
                                        class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-600 transition-colors group-focus-within:text-blue-400"
                                    ></i>

                                    <input
                                        type="text"
                                        id="contact-subject"
                                        name="subject"
                                        placeholder="Django Project / Developer Opportunity"
                                        class="w-full rounded-xl border border-white/10 bg-slate-950/80 py-3.5 pl-11 pr-4 text-sm text-white outline-none placeholder:text-slate-700 transition-all focus:border-blue-400/50 focus:bg-blue-400/[0.03] focus:ring-1 focus:ring-blue-400/20"
                                    >

                                </div>

                            </div>


                            <!-- MESSAGE -->
                            <div class="group">

                                <div class="mb-2 flex items-center justify-between">

                                    <label
                                        for="contact-message"
                                        class="font-mono text-[10px] uppercase tracking-widest text-slate-500"
                                    >
                                        Message *
                                    </label>

                                    <span class="font-mono text-[9px] text-slate-700">
                                        01 / 01
                                    </span>

                                </div>

                                <div class="relative">

                                    <i
                                        data-lucide="message-square"
                                        class="pointer-events-none absolute left-4 top-4 h-4 w-4 text-slate-600 transition-colors group-focus-within:text-purple-400"
                                    ></i>

                                    <textarea
                                        id="contact-message"
                                        name="message"
                                        rows="6"
                                        required
                                        placeholder="Tell me about your project, timeline, or opportunity..."
                                        class="w-full resize-none rounded-xl border border-white/10 bg-slate-950/80 py-3.5 pl-11 pr-4 text-sm leading-6 text-white outline-none placeholder:text-slate-700 transition-all focus:border-purple-400/50 focus:bg-purple-400/[0.03] focus:ring-1 focus:ring-purple-400/20"
                                    ></textarea>

                                </div>

                            </div>


                            <!-- SUBMIT -->
                            <button
                                type="submit"
                                id="contact-submit-btn"
                                class="group relative w-full overflow-hidden rounded-xl bg-gradient-to-r from-cyan-400 via-blue-500 to-purple-600 py-4 text-sm font-bold text-white shadow-xl shadow-cyan-500/10 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-cyan-500/25"
                            >

                                <span class="relative z-10 flex items-center justify-center gap-2">

                                    <span>Send Message</span>

                                    <i
                                        data-lucide="arrow-up-right"
                                        class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1 group-hover:-translate-y-1"
                                    ></i>

                                </span>

                                <!-- Shine -->
                                <span
                                    class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent transition-transform duration-700 group-hover:translate-x-full"
                                ></span>

                            </button>


                            <div class="flex items-center justify-center gap-2 text-center">

                                <i
                                    data-lucide="clock-3"
                                    class="h-3 w-3 text-slate-600"
                                ></i>

                                <p class="font-mono text-[10px] text-slate-600">
                                    Usually responds within 24 hours
                                </p>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>


        <!-- BOTTOM STATUS BAR -->
        <div
            class="mt-6 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-white/10 bg-white/[0.02] px-5 py-4 backdrop-blur-xl"
        >

            <div class="flex items-center gap-3">

                <span class="relative flex h-2 w-2">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60"></span>
                    <span class="relative h-2 w-2 rounded-full bg-emerald-400"></span>
                </span>

                <span class="font-mono text-[10px] uppercase tracking-widest text-slate-500">
                    Connection available
                </span>

            </div>

            <div class="flex items-center gap-4 font-mono text-[10px] text-slate-600">

                <span>PYTHON</span>
                <span class="text-cyan-500">/</span>
                <span>DJANGO</span>
                <span class="text-blue-500">/</span>
                <span>DATABASE</span>

            </div>

        </div>

    </div>

</section>


<?php
include __DIR__ . '/includes/footer.php';
?>
