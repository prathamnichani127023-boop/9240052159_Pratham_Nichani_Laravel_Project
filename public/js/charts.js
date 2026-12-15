/* Chart helper: turns <canvas data-chart='{...}'> into Chart.js charts.
   Config: {type:'bar|line|doughnut', labels:[], data:[], label:'', money:false}
   Follows the light/dark theme toggle. */
(function () {
  if (!window.Chart) return;

  const css = n => getComputedStyle(document.documentElement).getPropertyValue(n).trim();
  const fallback = ['#6366f1', '#0ea5e9', '#10b981', '#f59e0b', '#ec4899', '#8b5cf6', '#14b8a6', '#f97316'];
  const named = {
    Pending: '#f59e0b', Confirmed: '#22c55e', Cancelled: '#ef4444', 'Checked In': '#6366f1', 'Checked Out': '#94a3b8',
    Paid: '#22c55e', Failed: '#ef4444', Refunded: '#94a3b8',
    Available: '#22c55e', Occupied: '#ef4444', Maintenance: '#94a3b8',
  };
  const inr = v => '₹' + Number(v).toLocaleString('en-IN', { maximumFractionDigits: 2 });
  const charts = [];

  function theme() {
    Chart.defaults.font.family = 'Inter, system-ui, sans-serif';
    Chart.defaults.color = css('--muted');
    Chart.defaults.borderColor = css('--border');
    charts.forEach(({ chart, cfg }) => {
      if (cfg.type === 'doughnut') chart.data.datasets[0].borderColor = css('--surface');
      chart.update('none');
    });
  }

  function build(canvas) {
    let cfg;
    try { cfg = JSON.parse(canvas.dataset.chart); } catch (e) { return; }
    const total = (cfg.data || []).reduce((a, b) => a + Number(b), 0);
    if (!total && cfg.type === 'doughnut') {
      canvas.parentElement.innerHTML = '<div class="d-flex align-items-center justify-content-center h-100 text-muted">No data yet</div>';
      return;
    }
    const colors = cfg.labels.map((l, i) => named[l] || fallback[i % fallback.length]);
    const isRound = cfg.type === 'doughnut';
    const fmt = v => (cfg.money ? inr(v) : v);

    const dataset = isRound
      ? { data: cfg.data, backgroundColor: colors, borderColor: css('--surface'), borderWidth: 3, hoverOffset: 8 }
      : cfg.type === 'line'
        ? { label: cfg.label, data: cfg.data, borderColor: '#6366f1', backgroundColor: 'rgba(99,102,241,.15)', fill: true, tension: .35, pointRadius: 4, pointBackgroundColor: '#6366f1' }
        : { label: cfg.label, data: cfg.data, backgroundColor: cfg.labels.some(l => named[l]) ? colors : '#6366f1', borderRadius: 8, maxBarThickness: 48 };

    const chart = new Chart(canvas, {
      type: cfg.type,
      data: { labels: cfg.labels, datasets: [dataset] },
      options: {
        responsive: true, maintainAspectRatio: false,
        cutout: isRound ? '62%' : undefined,
        plugins: {
          legend: { display: isRound, position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } },
          tooltip: { callbacks: { label: c => ` ${isRound ? c.label + ': ' : ''}${fmt(c.parsed.y ?? c.parsed)}` } },
        },
        scales: isRound ? {} : {
          x: { grid: { display: false } },
          y: { beginAtZero: true, ticks: { precision: 0, callback: v => (cfg.money ? inr(v) : v) } },
        },
      },
    });
    charts.push({ chart, cfg });
  }

  theme();
  document.querySelectorAll('canvas[data-chart]').forEach(build);
  new MutationObserver(theme).observe(document.documentElement, { attributes: true, attributeFilter: ['data-bs-theme'] });
})();
