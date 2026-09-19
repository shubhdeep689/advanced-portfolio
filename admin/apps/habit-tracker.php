<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';

ensureHabitTrackerTable($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    $action = $_POST['action'] ?? '';
    $date = normalizeHabitTrackerDate($_POST['date'] ?? '');

    if ($action === 'reset') {
        echo json_encode(['success' => resetHabitTrackerData($conn)]);
        exit;
    }

    if ($date === null) {
        echo json_encode(['success' => false, 'message' => 'Invalid date.']);
        exit;
    }

    if ($action === 'toggle') {
        $action = 'add';
    }

    if ($action === 'add') {
        $result = updateHabitTrackerSession($conn, $date, 1);
        echo json_encode(array_merge($result, ['removed' => false]));
        exit;
    }

    if ($action === 'remove') {
        $result = updateHabitTrackerSession($conn, $date, -1);
        echo json_encode(array_merge($result, ['removed' => true]));
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Unsupported action.']);
    exit;
}

$trackerData = getHabitTrackerSessionMap($conn);
$summary = getHabitTrackerSummary($conn);
$allDates = array_keys($trackerData);
sort($allDates, SORT_STRING);

$chartLabels = [];
$chartValues = [];
foreach ($allDates as $dateKey) {
    $chartLabels[] = $dateKey;
    $chartValues[] = (int) ($trackerData[$dateKey] ?? 0);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Habit Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background: radial-gradient(circle at top, rgba(34, 211, 238, 0.12), transparent 35%), #020817;
        }

        .glass {
            background: rgba(15, 23, 42, 0.8);
            border: 1px solid rgba(148, 163, 184, 0.18);
            backdrop-filter: blur(8px);
        }
    </style>
</head>
<body class="min-h-screen text-slate-100">
<div class="mx-auto max-w-6xl px-4 py-6 md:px-8 md:py-10">
    <div class="mb-8 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-cyan-400">Personal App</p>
            <h1 class="mt-2 text-3xl font-bold sm:text-4xl">Habit Tracker</h1>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="index.php" class="rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-slate-200 hover:bg-white/10">Back to apps</a>
            <button id="resetButton" class="rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-2.5 text-sm font-medium text-red-300 hover:bg-red-500/20">Reset Data</button>
        </div>
    </div>

    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
        <div class="glass rounded-2xl p-5">
            <p class="text-sm text-slate-400">Total Sessions</p>
            <div id="count" class="mt-3 text-3xl font-bold text-cyan-300"><?= (int) $summary['total_sessions'] ?></div>
        </div>

        <div class="glass rounded-2xl p-5">
            <p class="text-sm text-slate-400">Longest No-Habit Streak</p>
            <div class="mt-3 text-3xl font-bold text-violet-300"><span id="streak"><?= (int) $summary['longest_streak'] ?></span> <span class="text-lg text-slate-400">days</span></div>
        </div>

        <div class="glass rounded-2xl p-5">
            <p class="text-sm text-slate-400">Current No-Habit Streak</p>
            <div class="mt-3 text-3xl font-bold text-emerald-300"><span id="currentStreak"><?= (int) $summary['current_streak'] ?></span> <span class="text-lg text-slate-400">days</span></div>
        </div>

        <div class="glass rounded-2xl p-5">
            <p class="text-sm text-slate-400">Progress</p>
            <div class="mt-4 h-3 overflow-hidden rounded-full bg-slate-800">
                <div id="progressBar" class="h-full rounded-full bg-gradient-to-r from-emerald-400 to-cyan-400" style="width: 0%"></div>
            </div>
        </div>
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <div class="glass rounded-2xl p-4 sm:p-6">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-xl font-semibold text-white">Calendar</h2>
                <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Daily logs</p>
            </div>
            <div id="calendar" class="overflow-hidden rounded-xl border border-white/10 bg-slate-950/60 p-2"></div>
        </div>

        <div class="glass rounded-2xl p-4 sm:p-6">
            <h2 class="text-xl font-semibold text-white">Weekly & Monthly Stats</h2>
            <div class="mt-6 space-y-4">
                <div class="rounded-xl border border-white/10 bg-slate-900/60 p-4">
                    <p class="text-sm text-slate-400">This Week</p>
                    <p class="mt-2 text-2xl font-bold text-cyan-300"><span id="weeklyCount"><?= (int) $summary['weekly_count'] ?></span> times</p>
                </div>

                <div class="rounded-xl border border-white/10 bg-slate-900/60 p-4">
                    <p class="text-sm text-slate-400">This Month</p>
                    <p class="mt-2 text-2xl font-bold text-violet-300"><span id="monthlyCount"><?= (int) $summary['monthly_count'] ?></span> times</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8 glass rounded-2xl p-4 sm:p-6">
        <h2 class="text-xl font-semibold text-white">Progress Chart</h2>
        <div class="mt-4 h-[280px]">
            <canvas id="habitChart"></canvas>
        </div>
    </div>
</div>

<script>
  const trackerData = <?= json_encode($trackerData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
  const allDates = <?= json_encode($allDates, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;

  const countEl = document.getElementById('count');
  const streakEl = document.getElementById('streak');
  const currentStreakEl = document.getElementById('currentStreak');
  const weeklyCountEl = document.getElementById('weeklyCount');
  const monthlyCountEl = document.getElementById('monthlyCount');
  const resetButton = document.getElementById('resetButton');
  const progressBar = document.getElementById('progressBar');

  let savedDates = { ...trackerData };

  function getTotalSessions() {
    return Object.values(savedDates).reduce((sum, value) => sum + Number(value || 0), 0);
  }

  function startOfDay(date) {
    const d = new Date(date);
    d.setHours(0, 0, 0, 0);
    return d;
  }

  function getLongestStreak() {
    const dates = Object.keys(savedDates).sort();
    if (!dates.length) return 0;

    const today = startOfDay(new Date());
    const earliest = startOfDay(new Date(dates[0]));
    let best = 0;
    let current = 0;
    let cursor = new Date(earliest);

    while (cursor <= today) {
      const key = cursor.toISOString().slice(0, 10);
      if (savedDates[key]) {
        current = 0;
      } else {
        current += 1;
        best = Math.max(best, current);
      }
      cursor.setDate(cursor.getDate() + 1);
    }

    return best;
  }

  function getCurrentStreak() {
    const dates = Object.keys(savedDates).sort();
    if (!dates.length) return 0;

    const today = startOfDay(new Date());
    let cursor = new Date(today);
    let streak = 0;

    while (true) {
      const key = cursor.toISOString().slice(0, 10);
      if (savedDates[key]) {
        break;
      }
      streak += 1;
      cursor.setDate(cursor.getDate() - 1);
    }

    return streak;
  }

  function calculateWeeklyMonthly() {
    const now = new Date();
    const weekStart = new Date(now);
    weekStart.setDate(now.getDate() - 7);
    const monthStart = new Date(now.getFullYear(), now.getMonth(), 1);

    let weekly = 0;
    let monthly = 0;

    Object.entries(savedDates).forEach(([date, count]) => {
      const d = new Date(date + 'T00:00:00');
      if (d >= weekStart) weekly += Number(count || 0);
      if (d >= monthStart) monthly += Number(count || 0);
    });

    return { weekly, monthly };
  }

  function updateStats() {
    const total = getTotalSessions();
    const longest = getLongestStreak();
    const current = getCurrentStreak();
    const { weekly, monthly } = calculateWeeklyMonthly();

    countEl.textContent = total;
    streakEl.textContent = longest;
    currentStreakEl.textContent = current;
    weeklyCountEl.textContent = weekly;
    monthlyCountEl.textContent = monthly;

    const progress = Math.min(100, (total / 30) * 100);
    progressBar.style.width = progress + '%';
  }

  function renderCalendar() {
    const calendarEl = document.getElementById('calendar');
    const now = new Date();
    const year = now.getFullYear();
    const month = now.getMonth();
    const firstDay = new Date(year, month, 1);
    const lastDay = new Date(year, month + 1, 0);
    const startWeekday = firstDay.getDay();
    const totalDays = lastDay.getDate();
    const days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

    let html = '<div class="grid grid-cols-7 gap-2 text-center text-xs uppercase tracking-[0.2em] text-slate-500">';
    days.forEach((day) => {
      html += `<div class="py-2">${day}</div>`;
    });
    html += '</div>';

    html += '<div class="mt-3 grid grid-cols-7 gap-2">';

    for (let i = 0; i < startWeekday; i++) {
      html += '<div class="h-16 rounded-xl border border-dashed border-white/5 bg-slate-900/30"></div>';
    }

    for (let day = 1; day <= totalDays; day++) {
      const date = new Date(year, month, day);
      const key = date.toISOString().slice(0, 10);
      const value = Number(savedDates[key] || 0);
      const isToday = date.toDateString() === new Date().toDateString();
      const hasEntry = value > 0;

      const baseClasses = hasEntry
        ? 'border-emerald-400/70 bg-emerald-500/12 text-emerald-100 shadow-md shadow-emerald-500/20 ring-1 ring-emerald-400/30 rounded-2xl'
        : 'border-slate-700 bg-slate-900/70 text-slate-300 rounded-xl';

      const todayClasses = isToday ? 'ring-2 ring-cyan-400/80' : '';

      html += `
        <div
          data-date="${key}"
          class="flex h-20 flex-col justify-between border p-2 text-xs transition ${baseClasses} ${todayClasses}"
          title="${key}: ${value} entry${value === 1 ? '' : 'ies'}"
        >
          <div class="flex items-center justify-between">
            <span class="font-semibold">${day}</span>
            <span class="rounded-full px-1.5 py-0.5 text-[10px] font-medium ${hasEntry ? 'bg-emerald-500/20 text-emerald-200' : 'bg-slate-800 text-slate-400'}">${value || 0}</span>
          </div>
          <div class="mt-1 flex items-center justify-between gap-1">
            <button type="button" class="entry-action flex h-6 w-6 items-center justify-center rounded-md border ${hasEntry ? 'border-rose-400/40 bg-rose-500/10 text-rose-200 hover:bg-rose-500/20' : 'border-white/10 bg-slate-800/80 text-slate-300 hover:bg-slate-700'}" data-date="${key}" data-action="remove" aria-label="Remove one entry for ${key}">−</button>
            <button type="button" class="entry-action flex h-6 w-6 items-center justify-center rounded-md border ${hasEntry ? 'border-emerald-400/40 bg-emerald-500/15 text-emerald-100 hover:bg-emerald-500/25' : 'border-cyan-500/30 bg-cyan-500/10 text-cyan-200 hover:bg-cyan-500/20'}" data-date="${key}" data-action="add" aria-label="Add one entry for ${key}">+</button>
          </div>
        </div>
      `;
    }

    html += '</div>';
    calendarEl.innerHTML = html;

    calendarEl.querySelectorAll('.entry-action').forEach((button) => {
      button.addEventListener('click', async (event) => {
        event.stopPropagation();
        const date = button.dataset.date;
        const action = button.dataset.action;

        const response = await fetch('habit-tracker.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: `action=${encodeURIComponent(action)}&date=${encodeURIComponent(date)}`
        });

        const result = await response.json();
        if (result && result.success) {
          if (result.count && result.count > 0) {
            savedDates[date] = result.count;
          } else {
            delete savedDates[date];
          }
          updateStats();
          renderCalendar();
          updateChart();
        }
      });
    });
  }

  const chartConfig = {
    type: 'line',
    data: {
      labels: <?= json_encode($chartLabels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
      datasets: [{
        label: 'Sessions',
        data: <?= json_encode($chartValues, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
        borderColor: '#22d3ee',
        backgroundColor: 'rgba(34, 211, 238, 0.2)',
        borderWidth: 3,
        fill: true,
        tension: 0.4,
        pointRadius: 4,
        pointBackgroundColor: '#a78bfa'
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false }
      },
      scales: {
        x: { ticks: { color: '#cbd5e1' }, grid: { color: 'rgba(148, 163, 184, 0.1)' } },
        y: { ticks: { color: '#cbd5e1' }, grid: { color: 'rgba(148, 163, 184, 0.1)' } }
      }
    }
  };

  const chart = new Chart(document.getElementById('habitChart'), chartConfig);

  function updateChart() {
    const labels = Object.keys(savedDates).sort();
    const values = labels.map((date) => Number(savedDates[date] || 0));
    chart.data.labels = labels;
    chart.data.datasets[0].data = values;
    chart.update();
  }

  resetButton.addEventListener('click', async () => {
    const confirmed = window.confirm('Reset all habit tracker data?');
    if (!confirmed) return;

    const response = await fetch('habit-tracker.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'action=reset'
    });

    const result = await response.json();
    if (result && result.success) {
      savedDates = {};
      updateStats();
      renderCalendar();
      updateChart();
    }
  });

  updateStats();
  renderCalendar();
</script>
</body>
</html>
