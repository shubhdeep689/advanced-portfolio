<?php
$formGame = $formGame ?? [];
$formValue = static function (string $key, string $default = '') use ($formGame): string {
    return escapeFunGameValue($formGame[$key] ?? $default);
};
?>

<div>
    <label for="title" class="mb-2 block text-sm font-medium text-slate-300">Game title *</label>
    <input id="title" name="title" type="text" maxlength="120" required value="<?= $formValue('title') ?>"
        class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none focus:border-cyan-400">
</div>

<div>
    <label for="description" class="mb-2 block text-sm font-medium text-slate-300">Description</label>
    <textarea id="description" name="description" rows="4"
        class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none focus:border-cyan-400"><?= $formValue('description') ?></textarea>
</div>

<div>
    <label for="url" class="mb-2 block text-sm font-medium text-slate-300">Game URL</label>
    <input id="url" name="url" type="text" maxlength="500" value="<?= $formValue('url') ?>"
        placeholder="games/my-game/ or https://example.com/game"
        class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none focus:border-cyan-400">
    <p class="mt-2 text-xs text-slate-500">Leave blank to list it as coming soon. Use a local path or an http(s) URL.</p>
</div>

<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="icon" class="mb-2 block text-sm font-medium text-slate-300">Icon</label>
        <input id="icon" name="icon" type="text" maxlength="32" value="<?= $formValue('icon', '🎮') ?>"
            class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none focus:border-cyan-400">
    </div>
    <div>
        <label for="accent" class="mb-2 block text-sm font-medium text-slate-300">Card color</label>
        <select id="accent" name="accent"
            class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none focus:border-cyan-400">
            <?php foreach (['cyan' => 'Cyan', 'green' => 'Green', 'purple' => 'Purple', 'amber' => 'Amber'] as $accentValue => $accentLabel): ?>
                <option value="<?= $accentValue ?>"<?= ($formGame['accent'] ?? 'cyan') === $accentValue ? ' selected' : '' ?>><?= $accentLabel ?></option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<div>
    <label for="display_order" class="mb-2 block text-sm font-medium text-slate-300">Display order</label>
    <input id="display_order" name="display_order" type="number" min="0" step="1" value="<?= $formValue('display_order', '0') ?>"
        class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white outline-none focus:border-cyan-400">
</div>

<div class="flex flex-wrap gap-x-8 gap-y-4">
    <label class="flex cursor-pointer items-center gap-3 text-sm text-slate-300">
        <input type="checkbox" name="featured" value="1" class="h-4 w-4 accent-cyan-400"<?= !empty($formGame['featured']) ? ' checked' : '' ?>>
        Feature on home page
    </label>
    <label class="flex cursor-pointer items-center gap-3 text-sm text-slate-300">
        <input type="checkbox" name="is_new" value="1" class="h-4 w-4 accent-cyan-400"<?= !empty($formGame['is_new']) ? ' checked' : '' ?>>
        Mark as new
    </label>
</div>
