<?php

session_start();

require_once __DIR__ . '/../includes/db.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {

        $error = 'Please enter your username and password.';

    } else {

        $stmt = $conn->prepare("
            SELECT id, username, password
            FROM admins
            WHERE username = ?
            LIMIT 1
        ");

        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();

        if ($admin && password_verify($password, $admin['password'])) {

            session_regenerate_id(true);

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];

            header("Location: dashboard.php");
            exit;

        } else {

            $error = 'Invalid username or password.';
        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Admin Login | Shubhdeep Portfolio</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script src="https://unpkg.com/lucide@latest"></script>

</head>

<body class="min-h-screen overflow-hidden bg-slate-950 text-white">

    <!-- BACKGROUND -->

    <div
        class="pointer-events-none fixed inset-0
               bg-[radial-gradient(circle_at_20%_20%,rgba(34,211,238,.10),transparent_30%),
                   radial-gradient(circle_at_80%_80%,rgba(139,92,246,.10),transparent_30%)]"
    ></div>

    <div
        class="pointer-events-none fixed inset-0 opacity-[0.04]"
        style="
            background-image:
                linear-gradient(rgba(255,255,255,.5) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.5) 1px, transparent 1px);
            background-size: 40px 40px;
        "
    ></div>


    <!-- LOGIN -->

    <main
        class="relative flex min-h-screen
               items-center justify-center
               px-5"
    >

        <div class="w-full max-w-md">

            <!-- BRAND -->

            <div class="mb-8 text-center">

                <div
                    class="mx-auto mb-5 flex h-14 w-14
                           items-center justify-center
                           rounded-2xl
                           border border-cyan-400/20
                           bg-cyan-400/10
                           text-cyan-400
                           shadow-lg shadow-cyan-500/10"
                >

                    <i
                        data-lucide="shield-check"
                        class="h-7 w-7"
                    ></i>

                </div>

                <p
                    class="font-mono text-[10px]
                           uppercase tracking-[.3em]
                           text-cyan-400"
                >
                    Portfolio Control Panel
                </p>

                <h1
                    class="mt-3 text-3xl
                           font-black tracking-tight"
                >
                    Admin Login
                </h1>

                <p
                    class="mt-2 text-sm
                           text-slate-500"
                >
                    Sign in to manage your portfolio.
                </p>

            </div>


            <!-- CARD -->

            <div
                class="rounded-3xl
                       border border-white/10
                       bg-slate-900/70
                       p-7
                       shadow-2xl
                       shadow-black/30
                       backdrop-blur-2xl"
            >

                <?php if ($error): ?>

                    <div
                        class="mb-5 flex items-start gap-3
                               rounded-xl
                               border border-red-400/20
                               bg-red-400/5
                               p-4
                               text-sm text-red-300"
                    >

                        <i
                            data-lucide="alert-circle"
                            class="mt-0.5 h-4 w-4 shrink-0"
                        ></i>

                        <span>
                            <?= htmlspecialchars($error) ?>
                        </span>

                    </div>

                <?php endif; ?>


                <form method="POST" class="space-y-5">

                    <!-- USERNAME -->

                    <div>

                        <label
                            for="username"
                            class="mb-2 block
                                   font-mono text-xs
                                   text-slate-400"
                        >
                            Username
                        </label>

                        <div class="relative">

                            <i
                                data-lucide="user"
                                class="absolute left-4 top-1/2
                                       h-4 w-4
                                       -translate-y-1/2
                                       text-slate-500"
                            ></i>

                            <input
                                type="text"
                                id="username"
                                name="username"
                                autocomplete="username"
                                required
                                class="w-full rounded-xl
                                       border border-white/10
                                       bg-slate-950/70
                                       py-3.5 pl-11 pr-4
                                       text-sm text-white
                                       outline-none
                                       placeholder:text-slate-600
                                       focus:border-cyan-400/40
                                       focus:ring-2
                                       focus:ring-cyan-400/10"
                                placeholder="Enter username"
                            >

                        </div>

                    </div>


                    <!-- PASSWORD -->

                    <div>

                        <label
                            for="password"
                            class="mb-2 block
                                   font-mono text-xs
                                   text-slate-400"
                        >
                            Password
                        </label>

                        <div class="relative">

                            <i
                                data-lucide="lock"
                                class="absolute left-4 top-1/2
                                       h-4 w-4
                                       -translate-y-1/2
                                       text-slate-500"
                            ></i>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                autocomplete="current-password"
                                required
                                class="w-full rounded-xl
                                       border border-white/10
                                       bg-slate-950/70
                                       py-3.5 pl-11 pr-12
                                       text-sm text-white
                                       outline-none
                                       placeholder:text-slate-600
                                       focus:border-cyan-400/40
                                       focus:ring-2
                                       focus:ring-cyan-400/10"
                                placeholder="Enter password"
                            >

                            <button
                                type="button"
                                id="togglePassword"
                                class="absolute right-3 top-1/2
                                       -translate-y-1/2
                                       rounded-lg p-2
                                       text-slate-500
                                       transition
                                       hover:text-cyan-400"
                            >
                                <i
                                    data-lucide="eye"
                                    class="h-4 w-4"
                                ></i>
                            </button>

                        </div>

                    </div>


                    <!-- BUTTON -->

                    <button
                        type="submit"
                        class="group flex w-full
                               items-center justify-center
                               gap-2 rounded-xl
                               bg-gradient-to-r
                               from-cyan-400
                               to-blue-500
                               px-5 py-3.5
                               text-sm font-bold
                               text-slate-950
                               shadow-lg
                               shadow-cyan-500/10
                               transition
                               hover:-translate-y-0.5
                               hover:shadow-cyan-500/25"
                    >

                        <span>Sign In</span>

                        <i
                            data-lucide="arrow-right"
                            class="h-4 w-4
                                   transition-transform
                                   group-hover:translate-x-1"
                        ></i>

                    </button>

                </form>

            </div>


            <!-- FOOTER -->

            <p
                class="mt-6 text-center
                       font-mono text-[10px]
                       text-slate-600"
            >
                PRIVATE ADMIN AREA
            </p>

        </div>

    </main>


    <script>

        lucide.createIcons();

        const password =
            document.getElementById('password');

        const toggle =
            document.getElementById('togglePassword');

        toggle.addEventListener('click', () => {

            const isPassword =
                password.type === 'password';

            password.type =
                isPassword ? 'text' : 'password';

            toggle.innerHTML = isPassword
                ? '<i data-lucide="eye-off" class="h-4 w-4"></i>'
                : '<i data-lucide="eye" class="h-4 w-4"></i>';

            lucide.createIcons();

        });

    </script>

</body>

</html>