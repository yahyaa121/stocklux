<?php require __DIR__ . '/../layout/header.php'; ?>

<?php if (!empty($alertes)): ?>
<div class="sl-alert sl-alert-d">
    <i class="bi bi-exclamation-triangle"></i>
    <strong><?= count($alertes) ?> produit(s)</strong>&nbsp;en rupture de stock imminente !
</div>
<?php endif; ?>

<?php if (isset($_GET['success'])): ?>
<div class="sl-alert sl-alert-s">
    <i class="bi bi-check-circle"></i>
    <?= match((int)$_GET['success']) {
        1 => 'Produit ajouté avec succès.',
        2 => 'Produit modifié avec succès.',
        3 => 'Produit supprimé.',
        default => ''
    } ?>
</div>
<?php endif; ?>

<?php if (isset($_GET['erreur']) && $_GET['erreur'] === 'delete'): ?>
<div class="sl-alert sl-alert-d">
    <i class="bi bi-x-circle"></i>
    Ce produit ne peut pas être supprimé car il est lié à des commandes.
</div>
<?php endif; ?>

<!-- Page Header -->
<div class="sl-ph sl-a">
    <h4><i class="bi bi-box-seam"></i> Catalogue Produits</h4>
    <?php if ($role === 'Admin'): ?>
    <a href="index.php?page=produits&action=create" class="sl-btn sl-btn-p">
        <i class="bi bi-plus-lg"></i> Ajouter un produit
    </a>
    <?php endif; ?>
</div>

<!-- Filters -->
<form method="GET" action="index.php" class="sl-a sl-a1" style="display:flex;gap:.6rem;margin-bottom:1.5rem;flex-wrap:wrap">
    <input type="hidden" name="page" value="produits">
    <input type="hidden" name="action" value="index">
    <input type="text" name="keyword" class="sl-fc" placeholder="Rechercher un produit…"
           value="<?= htmlspecialchars($keyword) ?>"
           style="flex:2;min-width:200px">
    <select name="idCategorie" class="sl-fc" style="flex:1;min-width:180px">
        <option value="">Toutes les catégories</option>
        <?php foreach ($categories as $cat): ?>
        <option value="<?= $cat['idCategorie'] ?>"
            <?= ($idCategorie == $cat['idCategorie']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($cat['nomCategorie']) ?>
        </option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="sl-btn sl-btn-sec">
        <i class="bi bi-funnel"></i> Filtrer
    </button>
</form>

<!-- Products Table -->
<div class="sl-card sl-a sl-a2">
    <div style="padding:0;overflow-x:auto">
        <table class="sl-tbl">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Catégorie</th>
                    <?php if ($role !== 'Fournisseur'): ?>
                    <th>Prix Achat</th>
                    <th>Prix Vente</th>
                    <?php endif; ?>
                    <th>Stock</th>
                    <?php if ($role === 'Admin'): ?>
                    <th style="text-align:right">Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($produits)): ?>
                <tr><td colspan="6">
                    <div class="sl-empty"><i class="bi bi-search"></i> Aucun produit trouvé.</div>
                </td></tr>
                <?php endif; ?>
                <?php foreach ($produits as $p): ?>
                <tr class="<?= $p['quantiteStock'] <= $p['seuilAlerte'] ? 'row-d' : '' ?>">
                    <td style="font-weight:500"><?= htmlspecialchars($p['nomProduit']) ?></td>
                    <td><span class="sl-b g"><?= htmlspecialchars($p['nomCategorie'] ?? '-') ?></span></td>
                    <?php if ($role !== 'Fournisseur'): ?>
                    <td><?= number_format($p['prixAchat'], 2, ',', ' ') ?> <small style="color:var(--sl-muted)">DH</small></td>
                    <td style="font-weight:600"><?= number_format($p['prixVente'], 2, ',', ' ') ?> <small style="color:var(--sl-muted)">DH</small></td>
                    <?php endif; ?>
                    <td>
                        <?php if ($p['quantiteStock'] <= $p['seuilAlerte']): ?>
                        <span class="sl-b d stock"><?= $p['quantiteStock'] ?></span>
                        <span class="sl-b d" style="margin-left:4px;font-size:.68rem"><i class="bi bi-exclamation-triangle" style="font-size:.65rem"></i> Alerte</span>
                        <?php else: ?>
                        <span class="sl-b s stock"><?= $p['quantiteStock'] ?></span>
                        <?php endif; ?>
                    </td>
                    <?php if ($role === 'Admin'): ?>
                    <td style="text-align:right;white-space:nowrap">
                        <a href="index.php?page=produits&action=edit&id=<?= $p['idProduit'] ?>"
                           class="sl-btn sl-btn-w sl-btn-sm">
                            <i class="bi bi-pencil"></i> Modifier
                        </a>
                        <a href="index.php?page=produits&action=delete&id=<?= $p['idProduit'] ?>"
                           class="sl-btn sl-btn-d sl-btn-sm"
                           onclick="return confirm('Supprimer ce produit ?')">
                            <i class="bi bi-trash3"></i>
                        </a>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
