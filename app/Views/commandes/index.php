<?php require __DIR__ . '/../layout/header.php'; ?>

<?php if (isset($_GET['success'])): ?>
<div class="sl-alert sl-alert-s">
    <i class="bi bi-check-circle"></i>
    <?= (int)$_GET['success'] === 1 ? 'Vente enregistrée avec succès.' : 'Commande annulée.' ?>
</div>
<?php endif; ?>

<!-- Page Header -->
<div class="sl-ph sl-a">
    <h4><i class="bi bi-receipt"></i> Historique des ventes</h4>
    <?php if ($role !== 'Admin'): ?>
    <a href="index.php?page=commandes&action=caisse" class="sl-btn sl-btn-p">
        <i class="bi bi-cart-plus"></i> Nouvelle vente
    </a>
    <?php endif; ?>
</div>

<!-- Sales Table -->
<div class="sl-card sl-a sl-a1">
    <div style="padding:0;overflow-x:auto">
        <table class="sl-tbl">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Date</th>
                    <?php if ($role === 'Admin'): ?><th>Vendeur</th><?php endif; ?>
                    <th>Articles</th>
                    <th>Total</th>
                    <th>Statut</th>
                    <th style="text-align:right">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($commandes)): ?>
                <tr><td colspan="7">
                    <div class="sl-empty"><i class="bi bi-inbox"></i> Aucune vente enregistrée.</div>
                </td></tr>
                <?php endif; ?>
                <?php foreach ($commandes as $c): ?>
                <tr>
                    <td style="font-weight:600;color:var(--sl-muted)">#<?= $c['idCommande'] ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($c['dateCommande'])) ?></td>
                    <?php if ($role === 'Admin'): ?>
                    <td style="font-weight:500"><?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']) ?></td>
                    <?php endif; ?>
                    <td><span class="sl-b m"><?= $c['nbArticles'] ?> article<?= $c['nbArticles'] > 1 ? 's' : '' ?></span></td>
                    <td style="font-weight:600"><?= number_format($c['total'] ?? 0, 2, ',', ' ') ?> <small style="color:var(--sl-muted)">DH</small></td>
                    <td>
                        <?php
                        $map = ['En cours' => 'w', 'Validée' => 's', 'Annulée' => 'd'];
                        $cls = $map[$c['statut']] ?? 'm';
                        ?>
                        <span class="sl-b <?= $cls ?>"><?= $c['statut'] ?></span>
                    </td>
                    <td style="text-align:right;white-space:nowrap">
                        <a href="index.php?page=commandes&action=detail&id=<?= $c['idCommande'] ?>"
                           class="sl-btn sl-btn-i sl-btn-sm">
                            <i class="bi bi-eye"></i> Détail
                        </a>
                        <?php if ($role === 'Admin' && $c['statut'] === 'Validée'): ?>
                        <a href="index.php?page=commandes&action=annuler&id=<?= $c['idCommande'] ?>"
                           class="sl-btn sl-btn-d sl-btn-sm"
                           onclick="return confirm('Annuler cette commande ?')">
                            <i class="bi bi-x-lg"></i> Annuler
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
