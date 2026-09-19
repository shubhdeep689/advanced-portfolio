<?php
require_once __DIR__ . '/../includes/auth.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Text Tools</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-white">
<div class="mx-auto max-w-5xl p-6 md:p-10">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-purple-400">Mini App</p>
            <h1 class="mt-2 text-3xl font-bold">Text Tools</h1>
        </div>
        <a href="index.php" class="rounded-xl border border-white/10 px-4 py-2.5 text-sm text-slate-300 hover:bg-white/5">Back</a>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">Input</label>
            <textarea id="inputText" rows="14" class="w-full rounded-2xl border border-white/10 bg-slate-900 p-4 text-slate-100 outline-none" placeholder="Type or paste text here..."></textarea>
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-300">Output</label>
            <textarea id="outputText" rows="14" class="w-full rounded-2xl border border-white/10 bg-slate-900 p-4 text-slate-100 outline-none" readonly></textarea>

            <div class="mt-4 flex flex-wrap gap-3">
                <button data-action="uppercase" class="rounded-xl bg-purple-400 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-purple-300">UPPERCASE</button>
                <button data-action="lowercase" class="rounded-xl border border-white/10 px-4 py-2 text-sm text-slate-200 hover:bg-white/5">lowercase</button>
                <button data-action="title" class="rounded-xl border border-white/10 px-4 py-2 text-sm text-slate-200 hover:bg-white/5">Title Case</button>
                <button data-action="trim" class="rounded-xl border border-white/10 px-4 py-2 text-sm text-slate-200 hover:bg-white/5">Trim</button>
            </div>
        </div>
    </div>
</div>

<script>
  const inputText = document.getElementById('inputText');
  const outputText = document.getElementById('outputText');

  function apply(action) {
    const value = inputText.value;
    let result = value;

    switch (action) {
      case 'uppercase':
        result = value.toUpperCase();
        break;
      case 'lowercase':
        result = value.toLowerCase();
        break;
      case 'title':
        result = value.toLowerCase().replace(/\b\w/g, (char) => char.toUpperCase());
        break;
      case 'trim':
        result = value.trim();
        break;
    }

    outputText.value = result;
  }

  document.querySelectorAll('[data-action]').forEach((button) => {
    button.addEventListener('click', () => apply(button.dataset.action));
  });
</script>
</body>
</html>
