<?php require __DIR__ . '/../layout/header.php'; ?>

<div style="max-width:720px" class="sl-a">

    <a href="index.php?page=commandes&action=index" style="font-size:.82rem;color:var(--sl-muted);text-decoration:none;display:inline-flex;align-items:center;gap:.3rem;margin-bottom:1rem">
        <i class="bi bi-arrow-left"></i> Retour aux ventes
    </a>

    <div class="sl-ph">
        <h4><i class="bi bi-receipt-cutoff"></i> Commande #<?= $cmd['idCommande'] ?></h4>
        <?php
        $map = ['En cours' => 'w', 'Validée' => 's', 'Annulée' => 'd'];
        $cls = $map[$cmd['statut']] ?? 'm';
        ?>
        <span class="sl-b <?= $cls ?>" style="font-size:.8rem;padding:4px 14px"><?= $cmd['statut'] ?></span>
    </div>

    <!-- Order Info Card -->
    <div class="sl-card mb-4 sl-a sl-a1">
        <div class="sl-card-b" style="padding:1.3rem 1.5rem">
            <div class="sl-detail-row">
                <strong>Vendeur</strong>
                <span><?= htmlspecialchars($cmd['prenom'] . ' ' . $cmd['nom']) ?></span>
            </div>
            <div class="sl-detail-row">
                <strong>Date</strong>
                <span><?= date('d/m/Y à H:i', strtotime($cmd['dateCommande'])) ?></span>
            </div>
        </div>
    </div>

    <!-- Order Details Table -->
    <div class="sl-card sl-a sl-a2">
        <div style="padding:0;overflow-x:auto">
            <table class="sl-tbl">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Quantité</th>
                        <th>Prix unitaire</th>
                        <th style="text-align:right">Sous-total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $total = 0; ?>
                    <?php foreach ($details as $d): ?>
                    <?php $sous = $d['quantite'] * $d['prixUnitaireHT']; $total += $sous; ?>
                    <tr>
                        <td style="font-weight:500"><?= htmlspecialchars($d['nomProduit']) ?></td>
                        <td><span class="sl-b g"><?= $d['quantite'] ?></span></td>
                        <td><?= number_format($d['prixUnitaireHT'], 2, ',', ' ') ?> <small style="color:var(--sl-muted)">DH</small></td>
                        <td style="text-align:right;font-weight:600"><?= number_format($sous, 2, ',', ' ') ?> <small style="color:var(--sl-muted)">DH</small></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align:right;font-weight:600;color:var(--sl-muted)">Total TTC</td>
                        <td style="text-align:right;font-weight:700;font-size:1.05rem;color:var(--sl-success)"><?= number_format($total, 2, ',', ' ') ?> DH</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
