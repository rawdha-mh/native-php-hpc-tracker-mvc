<link rel="stylesheet" href="/css/experiments.css">

<div class="container">
  <div class="card">
    <div class="card-header">
      <h1>Experiments</h1>
      <span class="badge"><?= count($experiments ?? []) ?> total</span>
    </div>

    <div class="toolbar">
      <div class="controls">
        <label for="metric" class="small">Metric</label>
        <select id="metric" class="select">
          <?php foreach (($metrics ?? []) as $m): ?>
            <option value="<?= htmlspecialchars($m) ?>"><?= htmlspecialchars($m) ?></option>
          <?php endforeach; ?>
        </select>

        <label class="small" style="margin-left:8px;">
          <input type="checkbox" id="selectAll"> Select all
        </label>
      </div>

      <div class="spacer"></div>

      <input class="input" id="search" type="search" placeholder="Filter by name or description…">
    </div>

    <div class="table-wrap">
      <table id="expTable" aria-describedby="table-help">
        <thead>
          <tr>
            <th style="width:48px;"></th>
            <th style="width:70px;">ID</th>
            <th>Name</th>
            <th>Description</th>
            <th style="width:190px;">Created</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach (($experiments ?? []) as $e): ?>
            <tr>
              <td><input type="checkbox" class="expCheck" value="<?= (int)$e['id'] ?>"></td>
              <td><?= (int)$e['id'] ?></td>
              <td><?= htmlspecialchars($e['name']) ?></td>
              <td class="small"><?= htmlspecialchars($e['description'] ?? '') ?></td>
              <td class="small"><?= htmlspecialchars($e['created_at'] ?? '') ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="actions">
      <button id="compareBtn" class="btn" disabled>Compare selected</button>
      <a class="btn secondary link" href="/jobs">Back to Jobs</a>
      <span id="selCount" class="small" style="margin-left:auto;">0 selected</span>
    </div>
  </div>
</div>

<form id="cmpForm" action="/experiments/compare" method="get" style="display:none;">
  <input type="hidden" name="metric" id="metricField">
  <input type="hidden" name="ids" id="idsField">
</form>

<script>
const $ = sel => document.querySelector(sel);
const $$ = sel => [...document.querySelectorAll(sel)];

const metricSel = $('#metric');
const search = $('#search');
const selectAll = $('#selectAll');
const compareBtn = $('#compareBtn');
const selCount = $('#selCount');
const checks = $$('.expCheck');

function updateSelectionUI() {
  const selected = checks.filter(c => c.checked).map(c => c.value);
  compareBtn.disabled = selected.length === 0;
  selCount.textContent = selected.length + ' selected';
  selectAll.checked = selected.length && selected.length === checks.length;
}

selectAll.addEventListener('change', () => {
  checks.forEach(c => { c.checked = selectAll.checked; });
  updateSelectionUI();
});
checks.forEach(c => c.addEventListener('change', updateSelectionUI));
updateSelectionUI();

compareBtn.addEventListener('click', () => {
  const ids = checks.filter(c => c.checked).map(c => c.value);
  $('#idsField').value = ids.join(',');
  $('#metricField').value = metricSel.value;
  $('#cmpForm').submit();
});

// Live filter
search.addEventListener('input', () => {
  const q = search.value.toLowerCase();
  $$('#expTable tbody tr').forEach(tr => {
    const text = tr.textContent.toLowerCase();
    tr.style.display = text.includes(q) ? '' : 'none';
  });
});
</script>
