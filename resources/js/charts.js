// Grafik dimuat hanya jika ada <canvas data-stock-chart="..."> di halaman.
if (document.querySelector('canvas[data-stock-chart]')) {
    import('chart.js/auto').then(({ default: Chart }) => {
        const charts = [];
        const isDark = () => document.documentElement.classList.contains('dark');
        const palette = () => (isDark()
            ? { grid: 'rgba(255,255,255,0.06)', tick: '#94a3b8' }
            : { grid: '#f1f5f9', tick: '#94a3b8' });

        const rgba = (hex, alpha) => {
            const n = parseInt(hex.slice(1), 16);
            return `rgba(${n >> 16}, ${(n >> 8) & 255}, ${n & 255}, ${alpha})`;
        };

        document.querySelectorAll('canvas[data-stock-chart]').forEach((canvas) => {
            const cfg = JSON.parse(canvas.dataset.stockChart);
            const p = palette();

            charts.push(new Chart(canvas, {
                type: 'line',
                data: {
                    labels: cfg.labels,
                    datasets: cfg.series.map((s) => ({
                        label: s.label,
                        data: s.data,
                        borderColor: s.color,
                        borderWidth: 2.5,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 0,
                        pointHoverRadius: 5,
                        pointHoverBackgroundColor: s.color,
                        backgroundColor: (ctx) => {
                            const { chart } = ctx;
                            const { ctx: c, chartArea } = chart;
                            if (!chartArea) return rgba(s.color, 0.2);
                            const g = c.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                            g.addColorStop(0, rgba(s.color, 0.35));
                            g.addColorStop(1, rgba(s.color, 0));
                            return g;
                        },
                    })),
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: { legend: { display: false }, tooltip: { padding: 10, cornerRadius: 12 } },
                    scales: {
                        x: { grid: { display: false }, border: { display: false }, ticks: { color: p.tick } },
                        y: { beginAtZero: true, grid: { color: p.grid }, border: { display: false }, ticks: { color: p.tick, precision: 0 } },
                    },
                },
            }));
        });

        // Warna sumbu ikut berubah saat tema diganti
        window.addEventListener('theme-changed', () => {
            const p = palette();
            charts.forEach((chart) => {
                chart.options.scales.x.ticks.color = p.tick;
                chart.options.scales.y.ticks.color = p.tick;
                chart.options.scales.y.grid.color = p.grid;
                chart.update();
            });
        });
    });
}
