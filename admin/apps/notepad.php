<?php
require_once __DIR__ . '/../includes/auth.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Notes</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-white">
<div class="mx-auto max-w-5xl p-6 md:p-10">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-cyan-400">Mini App</p>
            <h1 class="mt-2 text-3xl font-bold">Quick Notes</h1>
        </div>
        <div class="flex gap-3">
            <a href="index.php" class="rounded-xl border border-white/10 px-4 py-2.5 text-sm text-slate-300 hover:bg-white/5">Back</a>
            <button id="saveBtn" class="rounded-xl bg-cyan-400 px-4 py-2.5 text-sm font-semibold text-slate-950 hover:bg-cyan-300">Save</button>
        </div>
    </div>

    <textarea id="notes" class="h-[70vh] w-full rounded-2xl border border-white/10 bg-slate-900 p-4 text-base text-slate-100 outline-none ring-0 placeholder:text-slate-500" placeholder="Write anything here..."></textarea>
</div>

<script>
  const notesEl = document.getElementById('notes');
  const saveBtn = document.getElementById('saveBtn');
  const STORAGE_KEY = 'quick_notes_private';

  const saved = localStorage.getItem(STORAGE_KEY);
  if (saved) {
    notesEl.value = saved;
  }

  saveBtn.addEventListener('click', () => {
    localStorage.setItem(STORAGE_KEY, notesEl.value);
    saveBtn.textContent = 'Saved';
    saveBtn.classList.add('bg-emerald-400');
    saveBtn.classList.remove('bg-cyan-400');
    setTimeout(() => {
      saveBtn.textContent = 'Save';
      saveBtn.classList.remove('bg-emerald-400');
      saveBtn.classList.add('bg-cyan-400');
    }, 1200);
  });
</script>
</body>
</html>
