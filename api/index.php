<?php require_once 'config.php'; ?>
<?php include 'header.php'; ?>

<noscript>
    <div class="max-w-4xl mx-auto mb-4 p-4 bg-yellow-50 dark:bg-yellow-900/20 text-yellow-700 dark:text-yellow-400 rounded-xl border border-yellow-200 dark:border-yellow-800 text-center text-sm">
        JavaScript es necesario para usar la calculadora. Por favor, actívalo en tu navegador.
    </div>
</noscript>

<div class="max-w-4xl mx-auto">
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-brand-500 to-emerald-600 text-white mb-4 shadow-lg shadow-brand-500/20">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
        </div>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Calculadora de Interés Compuesto</h1>
        <p class="text-gray-500 dark:text-gray-400 mt-2">Planifica el crecimiento de tus inversiones a lo largo del tiempo.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-200 animate-card">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Parámetros</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Capital Inicial ($)</label>
                        <input type="number" id="calc-capital" value="1000" min="0" class="w-full px-4 py-2.5 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-brand-500 outline-none transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Aporte Periódico ($)</label>
                        <div class="flex">
                            <input type="number" id="calc-aporte" value="0" min="0" class="w-full px-4 py-2.5 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 text-gray-900 dark:text-white rounded-l-lg focus:ring-2 focus:ring-brand-500 outline-none transition-colors border-r-0">
                            <select id="calc-aporte-frecuencia" class="w-28 px-3 py-2.5 bg-gray-50 dark:bg-gray-600 border border-gray-200 dark:border-gray-600 text-gray-600 dark:text-gray-200 rounded-r-lg focus:ring-2 focus:ring-brand-500 outline-none transition-colors text-sm">
                                <option value="mensual">Mensual</option>
                                <option value="semanal">Semanal</option>
                                <option value="diaria">Diaria</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tasa de Interés (%)</label>
                        <div class="flex">
                            <input type="number" id="calc-tasa" value="5" step="0.1" min="0" class="w-full px-4 py-2.5 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 text-gray-900 dark:text-white rounded-l-lg focus:ring-2 focus:ring-brand-500 outline-none transition-colors border-r-0">
                            <select id="calc-tipo" class="w-28 px-3 py-2.5 bg-gray-50 dark:bg-gray-600 border border-gray-200 dark:border-gray-600 text-gray-600 dark:text-gray-200 rounded-r-lg focus:ring-2 focus:ring-brand-500 outline-none transition-colors text-sm">
                                <option value="mensual">Mensual</option>
                                <option value="anual">Anual</option>
                                <option value="diaria">Diaria</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tiempo (Meses)</label>
                        <input type="range" id="calc-tiempo-range" min="1" max="120" value="12" class="w-full accent-brand-600">
                        <div class="flex items-center justify-between mt-1">
                            <span class="text-xs text-gray-400">1 mes</span>
                            <input type="number" id="calc-tiempo" value="12" min="1" max="600" class="w-20 text-center px-2 py-1 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 text-gray-900 dark:text-white rounded-lg text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                            <span class="text-xs text-gray-400">600 meses</span>
                        </div>
                    </div>
                    <button onclick="calcularInteres()" class="w-full bg-gradient-to-r from-gray-800 to-gray-900 dark:from-gray-600 dark:to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white font-medium py-3 px-4 rounded-lg transition-all duration-200 shadow-sm active:scale-[0.98]">
                        Calcular Rendimiento
                    </button>
                </div>
            </div>
        </div>

        <div class="lg:col-span-3 space-y-4">
            <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-200 animate-card">
                <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4">Resultado Estimado</h3>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Balance Final</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white" id="res-balance">$0.00</p>
                    </div>
                    <div class="p-4 bg-green-50 dark:bg-green-900/20 rounded-xl">
                        <p class="text-xs text-green-600 dark:text-green-400 mb-1">Ganancia Pura</p>
                        <p class="text-2xl font-bold text-green-600 dark:text-green-400" id="res-ganancia">+$0.00</p>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-3 pt-4 border-t border-gray-200 dark:border-gray-600">
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Total Invertido</p>
                        <p class="font-medium text-gray-800 dark:text-gray-200 text-sm" id="res-invertido">$0.00</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Rendimiento</p>
                        <p class="font-medium text-emerald-600 dark:text-emerald-400 text-sm" id="res-rendimiento">0.00%</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Total Aportes</p>
                        <p class="font-medium text-gray-800 dark:text-gray-200 text-sm" id="res-aportes">$0.00</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-200 animate-card">
                <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4">Evolución del Capital</h3>
                <div class="relative h-56">
                    <canvas id="calcChart"></canvas>
                    <div id="chart-fallback" class="absolute inset-0 flex items-center justify-center text-gray-400 dark:text-gray-600 text-sm hidden">
                        No se pudo cargar el gráfico. Verifica tu conexión a internet.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"
        onerror="document.getElementById('calcChart').classList.add('hidden');document.getElementById('chart-fallback').classList.remove('hidden')">
</script>
<script>
var chart = null;

function calcularInteres() {
    var capital = Math.max(0, parseFloat(document.getElementById('calc-capital').value) || 0);
    var aporte = Math.max(0, parseFloat(document.getElementById('calc-aporte').value) || 0);
    var frecuenciaAporte = document.getElementById('calc-aporte-frecuencia').value;
    var tasaStr = Math.max(0, parseFloat(document.getElementById('calc-tasa').value) || 0);
    var tipo = document.getElementById('calc-tipo').value;
    var meses = Math.max(1, parseInt(document.getElementById('calc-tiempo').value) || 1);

    var aporteMensual;
    if (frecuenciaAporte === 'semanal') {
        aporteMensual = aporte * 52 / 12;
    } else if (frecuenciaAporte === 'diaria') {
        aporteMensual = aporte * 365 / 12;
    } else {
        aporteMensual = aporte;
    }

    var tasaMensual;
    if (tipo === 'anual') {
        tasaMensual = Math.pow(1 + tasaStr / 100, 1 / 12) - 1;
    } else if (tipo === 'diaria') {
        tasaMensual = (tasaStr / 100) * 30.44;
    } else {
        tasaMensual = tasaStr / 100;
    }

    var labels = [];
    var dataBalance = [];
    var dataInvertido = [];

    var balance = capital;
    var totalAportes = capital;

    for (var i = 0; i <= meses; i++) {
        if (i === 0) {
            balance = capital;
            totalAportes = capital;
        } else {
            balance = balance * (1 + tasaMensual) + aporteMensual;
            totalAportes += aporteMensual;
        }
        if (meses <= 24 || i % Math.ceil(meses / 12) === 0 || i === meses) {
            labels.push('Mes ' + i);
            dataBalance.push(Math.round(balance * 100) / 100);
            dataInvertido.push(Math.round(totalAportes * 100) / 100);
        }
    }

    var ganancia = balance - totalAportes;
    var rendimiento = totalAportes > 0 ? (ganancia / totalAportes) * 100 : 0;

    var formatoDinero = new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD', minimumFractionDigits: 2, maximumFractionDigits: 2 });

    document.getElementById('res-balance').textContent = formatoDinero.format(balance);
    document.getElementById('res-invertido').textContent = formatoDinero.format(totalAportes);
    document.getElementById('res-ganancia').textContent = (ganancia >= 0 ? '+' : '') + formatoDinero.format(ganancia);
    document.getElementById('res-rendimiento').textContent = (rendimiento >= 0 ? '+' : '') + rendimiento.toFixed(2) + '%';
    document.getElementById('res-aportes').textContent = formatoDinero.format(aporteMensual * meses);

    var isDark = document.documentElement.classList.contains('dark');
    var gridColor = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';
    var textColor = isDark ? '#9ca3af' : '#6b7280';

    if (typeof Chart === 'undefined') return;
    if (chart) chart.destroy();

    var ctx = document.getElementById('calcChart');
    if (!ctx) return;

    chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                { label: 'Balance', data: dataBalance, borderColor: '#22c55e', backgroundColor: 'rgba(34,197,94,0.1)', fill: true, tension: 0.4, pointRadius: meses > 24 ? 0 : 3, borderWidth: 2 },
                { label: 'Invertido', data: dataInvertido, borderColor: '#3b82f6', backgroundColor: 'rgba(59,130,246,0.05)', fill: true, tension: 0.4, pointRadius: meses > 24 ? 0 : 3, borderWidth: 2, borderDash: [5, 5] }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: {
                legend: { labels: { color: textColor, usePointStyle: true, padding: 15 } },
                tooltip: {
                    backgroundColor: isDark ? '#1f2937' : '#fff', titleColor: isDark ? '#f9fafb' : '#111827', bodyColor: isDark ? '#d1d5db' : '#374151',
                    borderColor: isDark ? '#374151' : '#e5e7eb', borderWidth: 1, padding: 10, cornerRadius: 8,
                    callbacks: { label: function(c) { return c.dataset.label + ': ' + formatoDinero.format(c.parsed.y); } }
                }
            },
            scales: { x: { ticks: { color: textColor, maxTicksLimit: 8 }, grid: { color: gridColor } }, y: { beginAtZero: true, ticks: { color: textColor, callback: function(v) { if (typeof formatoDinero !== 'undefined' && formatoDinero.format) { return '$' + v.toLocaleString(); } return v; } }, grid: { color: gridColor } } }
        }
    });
}

document.getElementById('calc-tiempo-range').addEventListener('input', function() {
    document.getElementById('calc-tiempo').value = this.value;
    calcularInteres();
});
document.getElementById('calc-tiempo').addEventListener('input', function() {
    document.getElementById('calc-tiempo-range').value = Math.min(120, Math.max(1, this.value));
    calcularInteres();
});
['calc-capital', 'calc-aporte', 'calc-aporte-frecuencia', 'calc-tasa', 'calc-tipo'].forEach(function(id) {
    var el = document.getElementById(id);
    el.addEventListener('input', calcularInteres);
    el.addEventListener('change', calcularInteres);
});

document.addEventListener('DOMContentLoaded', calcularInteres);
</script>

<?php include 'footer.php'; ?>
