<?php require __DIR__ . '/../layout/header.php'; ?>

<?php if (isset($_GET['erreur'])): ?>
<div class="sl-alert sl-alert-d">
    <i class="bi bi-exclamation-circle"></i>
    <?= htmlspecialchars(urldecode($_GET['erreur'])) ?>
</div>
<?php endif; ?>

<div class="sl-ph sl-a">
    <h4><i class="bi bi-shop"></i> Point de vente</h4>
    <a href="index.php?page=commandes&action=index" class="sl-btn sl-btn-sec sl-btn-sm">
        <i class="bi bi-arrow-left"></i> Historique
    </a>
</div>

<div class="row g-4">

    <!-- Product Catalog -->
    <div class="col-lg-7">
        <div class="row g-3">
            <?php foreach ($produits as $p): ?>
            <?php $disabled = $p['quantiteStock'] <= 0; ?>
            <div class="col-md-6 sl-a">
                <div class="sl-pc <?= $disabled ? 'off' : '' ?>">
                    <div class="sl-pc-name"><?= htmlspecialchars($p['nomProduit']) ?></div>
                    <div class="sl-pc-cat"><?= htmlspecialchars($p['nomCategorie'] ?? '') ?></div>
                    <div class="sl-pc-price"><?= number_format($p['prixVente'], 2, ',', ' ') ?> DH</div>
                    <div style="margin-bottom:.7rem">
                        <?php if ($p['quantiteStock'] <= $p['seuilAlerte']): ?>
                        <span class="sl-b d">Stock : <?= $p['quantiteStock'] ?></span>
                        <?php else: ?>
                        <span class="sl-b s">Stock : <?= $p['quantiteStock'] ?></span>
                        <?php endif; ?>
                    </div>

                    <?php if (!$disabled): ?>
                    <form method="POST" action="index.php?page=commandes&action=ajouterPanier"
                          style="display:flex;gap:.5rem;margin-top:auto">
                        <input type="hidden" name="idProduit" value="<?= $p['idProduit'] ?>">
                        <input type="number" name="quantite" value="1" min="1"
                               max="<?= $p['quantiteStock'] ?>"
                               class="sl-fc" style="width:68px;padding:.4rem .6rem;font-size:.85rem;text-align:center">
                        <button type="submit" class="sl-btn sl-btn-p sl-btn-sm" style="flex:1;justify-content:center">
                            <i class="bi bi-cart-plus"></i> Ajouter
                        </button>
                    </form>
                    <?php else: ?>
                    <div style="margin-top:auto">
                        <span class="sl-b d"><i class="bi bi-x-circle" style="font-size:.7rem;margin-right:3px"></i> Rupture</span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Cart -->
    <div class="col-lg-5">
        <div class="sl-card sl-cart sl-a sl-a2">
            <div class="sl-cart-h">
                <span><i class="bi bi-cart3"></i>&nbsp; Panier</span>
                <?php if (!empty($_SESSION['panier'])): ?>
                <a href="index.php?page=commandes&action=viderPanier"
                   class="sl-btn sl-btn-d sl-btn-sm" style="border-color:rgba(192,84,79,.3);color:#E87C78;font-size:.72rem;padding:.2rem .6rem">
                    Vider
                </a>
                <?php endif; ?>
            </div>

            <?php if (empty($_SESSION['panier'])): ?>
            <div class="sl-empty" style="padding:3rem 1rem">
                <i class="bi bi-cart" style="font-size:2.5rem;opacity:.15"></i>
                <div style="margin-top:.3rem">Panier vide</div>
            </div>
            <?php else: ?>
            <div style="padding:0">
                <table class="sl-tbl">
                    <thead>
                        <tr><th>Produit</th><th>Qté</th><th>Prix</th><th></th></tr>
                    </thead>
                    <tbody>
                        <?php $total = 0; ?>
                        <?php foreach ($_SESSION['panier'] as $item): ?>
                        <?php $sous = $item['quantite'] * $item['prixVente']; $total += $sous; ?>
                        <tr>
                            <td style="font-weight:500;font-size:.84rem"><?= htmlspecialchars($item['nomProduit']) ?></td>
                            <td><span class="sl-b g"><?= $item['quantite'] ?></span></td>
                            <td style="font-weight:600;font-size:.84rem;white-space:nowrap"><?= number_format($sous, 2, ',', ' ') ?> <small style="color:var(--sl-muted)">DH</small></td>
                            <td style="text-align:right">
                                <a href="index.php?page=commandes&action=retirerPanier&id=<?= $item['idProduit'] ?>"
                                   style="color:var(--sl-danger);font-size:1rem;transition:.2s" title="Retirer">
                                    <i class="bi bi-x-circle"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="sl-cart-f">
                <div class="sl-cart-tot">
                    <span>Total TTC</span>
                    <span class="amt"><?= number_format($total, 2, ',', ' ') ?> DH</span>
                </div>
                <form method="POST" action="index.php?page=commandes&action=valider">
                    <button type="submit" class="sl-btn sl-btn-s" style="width:100%;justify-content:center;padding:.7rem">
                        <i class="bi bi-check-circle"></i> Valider la vente
                    </button>
                </form>
            </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
