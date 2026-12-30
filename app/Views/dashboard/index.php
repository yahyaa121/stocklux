<?php require __DIR__ . '/../layout/header.php'; ?>

<!-- Page Header -->
<div class="sl-ph sl-a">
    <h4><i class="bi bi-grid-1x2"></i> Tableau de bord</h4>
    <span style="font-size:.82rem;color:var(--sl-muted)">
        <i class="bi bi-calendar3"></i> <?= date('d/m/Y') ?>
    </span>
</div>

<!-- KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4 sl-a sl-a1">
        <div class="sl-kpi">
            <div class="sl-kpi-i s"><i class="bi bi-cash-stack"></i></div>
            <div>
                <div class="sl-kpi-l">Chiffre d'affaires</div>
                <div class="sl-kpi-v"><?= number_format($ca, 2, ',', ' ') ?> <small style="font-size:.7rem;font-weight:400;color:var(--sl-muted)">DH</small></div>
            </div>
        </div>
    </div>
    <div class="col-md-4 sl-a sl-a2">
        <div class="sl-kpi">
            <div class="sl-kpi-i p"><i class="bi bi-receipt"></i></div>
            <div>
                <div class="sl-kpi-l">Ventes validées</div>
                <div class="sl-kpi-v"><?= $nbVentes ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4 sl-a sl-a3">
        <div class="sl-kpi">
            <div class="sl-kpi-i w"><i class="bi bi-box-seam"></i></div>
            <div>
                <div class="sl-kpi-l">Produits en catalogue</div>
                <div class="sl-kpi-v"><?= $nbProduits ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <!-- Revenue Chart -->
    <div class="col-lg-8 sl-a sl-a2">
        <div class="sl-card">
            <div class="sl-card-h">
                <i class="bi bi-graph-up"></i> Chiffre d'affaires — 12 derniers mois
            </div>
            <div class="sl-card-b">
                <canvas id="chartCA" height="115"></canvas>
            </div>
        </div>
    </div>

    <!-- Top Products -->
    <div class="col-lg-4 sl-a sl-a3">
        <div class="sl-card" style="height:100%">
            <div class="sl-card-h">
                <i class="bi bi-trophy"></i> Top 5 produits
            </div>
            <div style="padding:0">
                <?php if (empty($topProduits)): ?>
                <div class="sl-empty"><i class="bi bi-inbox"></i> Aucune donnée</div>
                <?php else: ?>
                <table class="sl-tbl">
                    <thead><tr><th>Produit</th><th>Qté</th><th>CA</th></tr></thead>
                    <tbody>
                    <?php foreach ($topProduits as $i => $p): ?>
                    <tr>
                        <td style="font-weight:500">
                            <?php if ($i === 0): ?><span style="margin-right:4px">🥇</span>
                            <?php elseif ($i === 1): ?><span style="margin-right:4px">🥈</span>
                            <?php elseif ($i === 2): ?><span style="margin-right:4px">🥉</span>
                            <?php endif; ?>
                            <?= htmlspecialchars($p['nomProduit']) ?>
                        </td>
                        <td><span class="sl-b g"><?= $p['totalVendu'] ?></span></td>
                        <td style="font-weight:600;white-space:nowrap"><?= number_format($p['totalCA'], 0, ',', ' ') ?> <small style="color:var(--sl-muted)">DH</small></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Stock Alerts -->
<?php if (!empty($alertes)): ?>
<div class="sl-card mb-4 sl-a sl-a3">
    <div class="sl-card-h danger-h">
        <i class="bi bi-exclamation-triangle"></i>
        <?= count($alertes) ?> produit(s) en rupture imminente
    </div>
    <div style="padding:0">
        <table class="sl-tbl">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Catégorie</th>
                    <th>Stock actuel</th>
                    <th>Seuil d'alerte</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($alertes as $a): ?>
                <tr class="row-d">
                    <td style="font-weight:500"><?= htmlspecialchars($a['nomProduit']) ?></td>
                    <td><?= htmlspecialchars($a['nomCategorie'] ?? '-') ?></td>
                    <td><span class="sl-b d stock"><?= $a['quantiteStock'] ?></span></td>
                    <td><?= $a['seuilAlerte'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- Weekly Sales -->
<div class="sl-card sl-a sl-a4">
    <div class="sl-card-h">
        <i class="bi bi-calendar-week"></i> Ventes des 7 derniers jours
    </div>
    <div class="sl-card-b">
        <canvas id="chartSemaine" height="80"></canvas>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const gold   = '#C8A96E';
const goldBg = 'rgba(200,169,110,0.15)';
const green  = '#3D8B6E';
const greenBg = 'rgba(61,139,110,0.08)';
const gridC  = 'rgba(0,0,0,0.04)';
const fontC  = '#8A8A95';

const defaults = Chart.defaults;
defaults.font.family = "'DM Sans', sans-serif";
defaults.font.size = 12;
defaults.color = fontC;

const moisLabels = <?= json_encode(array_column($caParMois, 'mois')) ?>;
const moisData   = <?= json_encode(array_map('floatval', array_column($caParMois, 'ca'))) ?>;

new Chart(document.getElementById('chartCA'), {
    type: 'bar',
    data: {
        labels: moisLabels,
        datasets: [{
            label: 'CA (DH)',
            data: moisData,
            backgroundColor: gold,
            hoverBackgroundColor: '#B89A5E',
            borderRadius: 6,
            borderSkipped: false,
            maxBarThickness: 40,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false },
            tooltip: {
                backgroundColor: '#1A1A1F',
                titleColor: '#fff',
                bodyColor: 'rgba(255,255,255,0.8)',
                borderColor: 'rgba(200,169,110,0.2)',
                borderWidth: 1,
                cornerRadius: 8,
                padding: 10,
                callbacks: { label: ctx => ctx.parsed.y.toLocaleString('fr-FR') + ' DH' }
            }
        },
        scales: {
            y: { beginAtZero: true, grid: { color: gridC }, ticks: { callback: v => (v/1000)+'k' } },
            x: { grid: { display: false } }
        }
    }
});

const semaineLabels = <?= json_encode(array_column($ventesRecentes, 'jour')) ?>;
const semaineData   = <?= json_encode(array_map('floatval', array_column($ventesRecentes, 'ca'))) ?>;

new Chart(document.getElementById('chartSemaine'), {
    type: 'line',
    data: {
        labels: semaineLabels,
        datasets: [{
            label: 'CA (DH)',
            data: semaineData,
            borderColor: green,
            backgroundColor: greenBg,
            fill: true,
            tension: 0.4,
            pointRadius: 5,
            pointBackgroundColor: '#fff',
            pointBorderColor: green,
            pointBorderWidth: 2,
            pointHoverRadius: 7,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false },
            tooltip: {
                backgroundColor: '#1A1A1F',
                titleColor: '#fff',
                bodyColor: 'rgba(255,255,255,0.8)',
                borderColor: 'rgba(61,139,110,0.3)',
                borderWidth: 1,
                cornerRadius: 8,
                padding: 10,
                callbacks: { label: ctx => ctx.parsed.y.toLocaleString('fr-FR') + ' DH' }
            }
        },
        scales: {
            y: { beginAtZero: true, grid: { color: gridC } },
            x: { grid: { display: false } }
        }
    }
});
</script>

<?php require __DIR__ . '/../layout/footer.php'; ?>
