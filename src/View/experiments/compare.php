<link rel="stylesheet" href="/css/experiments.css">

<div class="container">
  <div class="card">
    <div class="card-header">
      <h1>Compare: <?= htmlspecialchars($metric) ?></h1>
      <span class="badge"><?= count(array_unique(array_map(fn($r)=>$r['experiment'],$rows))) ?> runs</span>
    </div>

    <div class="toolbar">
      <div class="controls">
        <label class="small">Metric</label>
        <select id="metric" class="select">
          <?php
            // Build metric list from data (or hardcode string options if you prefer)
            $metricNames = array_values(array_unique(array_map(fn($r)=>$r['metric'] ?? $metric, $rows)));
            if (!$metricNames) $metricNames = [$metric];
            foreach ($metricNames as $m):
          ?>
            <option value="<?= htmlspecialchars($m) ?>" <?= $m===$metric?'selected':'' ?>>
              <?= htmlspecialchars($m) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <label class="small" style="margin-left:8px;">
          Chart type
          <select id="chartType" class="select">
            <option value="line">Line</option>
            <option value="bar">Bar</option>
          </select>
        </label>
      </div>

      <div class="spacer"></div>

      <button id="downloadBtn" class="btn secondary">Download PNG</button>
      <a class="btn secondary link" href="/experiments">Back</a>
    </div>

   <div class="table-wrap" style="padding:16px;">
        <div class="chart-area">
            <canvas id="cmp"></canvas>
        </div>
    </div>

    <div class="actions">
      <?php $idsStr = implode(',', $ids); ?>
      <a class="btn link" href="/experiments/export?ids=<?= $idsStr ?>&metric=<?= urlencode($metric) ?>&format=csv">Export CSV</a>
      <a class="btn secondary link" href="/experiments/export?ids=<?= $idsStr ?>&metric=<?= urlencode($metric) ?>&format=json">Export JSON</a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const raw   = <?= json_encode($rows) ?>;
const ids   = <?= json_encode($ids) ?>;
const metric = <?= json_encode($metric) ?>;

function buildData(rows) {
  const exps  = [...new Set(rows.map(r=>r.experiment))];
  const steps = [...new Set(rows.map(r=>Number(r.step)))].sort((a,b)=>a-b);
  const datasets = exps.map(name => {
    const byExp = rows.filter(r=>r.experiment===name);
    const vals  = steps.map(s => {
      const f = byExp.find(r=>Number(r.step)===s);
      return f ? Number(f.value) : null;
    });
    return { label: name, data: vals, spanGaps: true };
  });
  return { steps, datasets };
}

let chart;
function initChart(type='line') {
  const ctx = document.getElementById('cmp').getContext('2d');
  const { steps, datasets } = buildData(raw);
  chart = new Chart(ctx, {
    type,
    data: { labels: steps, datasets },
    options: {
      responsive: true,
      maintainAspectRatio: false,       // ← key
      animation: { duration: 200 },
      interaction: { mode: 'nearest', intersect: false },
      plugins: { legend: { position: 'bottom' } },
      scales: {
        x: { title: { display: true, text: 'step' } },
        y: { title: { display: true, text: 'value' } }
      }
    }
  });
}

// Wait for layout to settle before sizing
window.addEventListener('load', () => {
  initChart();

  // Keep it crisp on container/viewport resize
  const area = document.querySelector('.chart-area');
  const ro = new ResizeObserver(() => { if (chart) chart.resize(); });
  ro.observe(area);

  // Hook up your existing controls if you have them:
  const typeSel = document.getElementById('chartType');
  if (typeSel) typeSel.addEventListener('change', e => {
    const currentOpts = chart.options;
    chart.destroy();
    initChart(e.target.value);
    chart.options = currentOpts;
    chart.update();
  });

  const dl = document.getElementById('downloadBtn');
  if (dl) dl.addEventListener('click', () => {
    const a = document.createElement('a');
    a.href = chart.toBase64Image();
    a.download = `compare_<?= htmlspecialchars($metric) ?>.png`;
    a.click();
  });
});
</script>

