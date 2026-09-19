<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $company = trim($_POST['company'] ?? '');
    $role = trim($_POST['role'] ?? '');
    $employment_type = trim($_POST['employment_type'] ?? '');
    $start_date = trim($_POST['start_date'] ?? '');
    $end_date = trim($_POST['end_date'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $technologies = trim($_POST['technologies'] ?? '');
    $display_order = (int) ($_POST['display_order'] ?? 0);
    $isFeatured = isset($_POST['featured']) ? 1 : 0;

    if ($company === '' || $role === '') {

        $error = 'Company and role are required.';

    } else {

        $stmt = $conn->prepare("
            INSERT INTO experience
            (
                company,
                role,
                employment_type,
                start_date,
                end_date,
                location,
                description,
                technologies,
                display_order,
                is_featured
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "ssssssssii",
            $company,
            $role,
            $employment_type,
            $start_date,
            $end_date,
            $location,
            $description,
            $technologies,
            $display_order,
            $isFeatured
        );

        if ($stmt->execute()) {

            header("Location: index.php");
            exit;

        } else {

            $error = 'Failed to add experience.';
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Experience | Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="min-h-screen bg-slate-950 text-white">

<div class="flex min-h-screen">

    <?php require_once dirname(__DIR__) . '/includes/sidebar.php'; ?>

    <main class="flex-1 p-6 lg:p-10">

        <div class="mx-auto max-w-3xl">

            <a
                href="index.php"
                class="text-sm text-slate-400 hover:text-white"
            >
                ← Back to Experience
            </a>


            <div class="mt-6">

                <h1 class="text-3xl font-bold">
                    Add Experience
                </h1>

                <p class="mt-2 text-slate-400">
                    Add a work, internship, freelance, or other professional experience.
                </p>

            </div>


            <?php if ($error): ?>

                <div class="mt-6 rounded-xl border border-red-500/20 bg-red-500/10 p-4 text-red-300">
                    <?= htmlspecialchars($error) ?>
                </div>

            <?php endif; ?>


            <form
                method="POST"
                class="mt-8 space-y-6 rounded-2xl border border-white/10 bg-white/[0.03] p-6"
            >

                <div class="grid gap-6 sm:grid-cols-2">

                    <div>

                        <label class="mb-2 block text-sm text-slate-300">
                            Company *
                        </label>

                        <input
                            type="text"
                            name="company"
                            required
                            placeholder="Webcom IT"
                            value="<?= htmlspecialchars($_POST['company'] ?? '') ?>"
                            class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 outline-none focus:border-cyan-400"
                        >

                    </div>


                    <div>

                        <label class="mb-2 block text-sm text-slate-300">
                            Role *
                        </label>

                        <input
                            type="text"
                            name="role"
                            required
                            placeholder="Web Development Intern"
                            value="<?= htmlspecialchars($_POST['role'] ?? '') ?>"
                            class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 outline-none focus:border-cyan-400"
                        >

                    </div>

                </div>


                <div>

                    <label class="mb-2 block text-sm text-slate-300">
                        Employment Type
                    </label>

                    <select
                        name="employment_type"
                        class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 outline-none focus:border-cyan-400"
                    >

                        <option value="">Select type</option>

                        <option value="Internship"
                            <?= ($_POST['employment_type'] ?? '') === 'Internship' ? 'selected' : '' ?>>
                            Internship
                        </option>

                        <option value="Full-time"
                            <?= ($_POST['employment_type'] ?? '') === 'Full-time' ? 'selected' : '' ?>>
                            Full-time
                        </option>

                        <option value="Part-time"
                            <?= ($_POST['employment_type'] ?? '') === 'Part-time' ? 'selected' : '' ?>>
                            Part-time
                        </option>

                        <option value="Freelance"
                            <?= ($_POST['employment_type'] ?? '') === 'Freelance' ? 'selected' : '' ?>>
                            Freelance
                        </option>

                        <option value="Contract"
                            <?= ($_POST['employment_type'] ?? '') === 'Contract' ? 'selected' : '' ?>>
                            Contract
                        </option>

                    </select>

                </div>


                <div class="grid gap-6 sm:grid-cols-2">

                    <div>

                        <label class="mb-2 block text-sm text-slate-300">
                            Start Date
                        </label>

                        <input
                            type="text"
                            name="start_date"
                            placeholder="June 2026"
                            value="<?= htmlspecialchars($_POST['start_date'] ?? '') ?>"
                            class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 outline-none focus:border-cyan-400"
                        >

                    </div>


                    <div>

                        <label class="mb-2 block text-sm text-slate-300">
                            End Date
                        </label>

                        <input
                            type="text"
                            name="end_date"
                            placeholder="July 2026 / Present"
                            value="<?= htmlspecialchars($_POST['end_date'] ?? '') ?>"
                            class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 outline-none focus:border-cyan-400"
                        >

                    </div>

                </div>


                <div>

                    <label class="mb-2 block text-sm text-slate-300">
                        Location
                    </label>

                    <input
                        type="text"
                        name="location"
                        placeholder="Mohali, Punjab"
                        value="<?= htmlspecialchars($_POST['location'] ?? '') ?>"
                        class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 outline-none focus:border-cyan-400"
                    >

                </div>


                <div>

                    <label class="mb-2 block text-sm text-slate-300">
                        Description
                    </label>

                    <textarea
                        name="description"
                        rows="6"
                        placeholder="Describe your responsibilities and work..."
                        class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 outline-none focus:border-cyan-400"
                    ><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>

                </div>


                <div>

                    <label class="mb-2 block text-sm text-slate-300">
                        Technologies
                    </label>

                    <input
                        type="text"
                        name="technologies"
                        placeholder="HTML, CSS, Bootstrap, PHP, MySQL"
                        value="<?= htmlspecialchars($_POST['technologies'] ?? '') ?>"
                        class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 outline-none focus:border-cyan-400"
                    >

                    <p class="mt-2 text-xs text-slate-500">
                        Separate technologies with commas.
                    </p>

                </div>


                <div>

                    <label class="mb-2 block text-sm text-slate-300">
                        Display Order
                    </label>

                    <input
                        type="number"
                        name="display_order"
                        value="<?= (int) ($_POST['display_order'] ?? 0) ?>"
                        class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-3 outline-none focus:border-cyan-400"
                    >

                </div>

                <div class="flex items-center gap-3 rounded-xl border border-white/10 bg-black/20 px-4 py-3">
                    <input type="checkbox" name="featured" value="1" class="h-4 w-4 rounded border-white/10 bg-slate-800 text-cyan-400" <?= !empty($_POST['featured']) ? 'checked' : '' ?> >
                    <label class="text-sm text-slate-300">Mark this experience as featured on the public timeline</label>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">

                    <a
                        href="index.php"
                        class="rounded-xl border border-white/10 px-5 py-3 text-center font-semibold text-slate-300 hover:bg-white/10"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="rounded-xl bg-gradient-to-r from-cyan-500 to-blue-600 px-6 py-3 font-semibold"
                    >
                        Add Experience
                    </button>

                </div>

            </form>

        </div>

    </main>

</div>

</body>
</html>