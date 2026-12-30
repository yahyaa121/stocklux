<?php require __DIR__ . '/../layout/header.php'; ?>

<div style="max-width:620px" class="sl-a">

    <!-- Back link -->
    <a href="index.php?page=produits&action=index" style="font-size:.82rem;color:var(--sl-muted);text-decoration:none;display:inline-flex;align-items:center;gap:.3rem;margin-bottom:1rem">
        <i class="bi bi-arrow-left"></i> Retour au catalogue
    </a>

    <h4 style="margin-bottom:1.5rem">
        <i class="bi bi-<?= isset($current) ? 'pencil' : 'plus-circle' ?>" style="color:var(--sl-gold);font-size:1.1rem"></i>
        <?= isset($current) ? 'Modifier' : 'Ajouter' ?> un produit
    </h4>

    <?php if (!empty($erreur)): ?>
    <div class="sl-alert sl-alert-d"><i class="bi bi-exclamation-circle"></i> <?= $erreur ?></div>
    <?php endif; ?>

    <div class="sl-card">
        <div class="sl-card-b" style="padding:1.6rem">
            <form method="POST">
                <div style="margin-bottom:1.1rem">
                    <label class="sl-fl">Nom du produit <span style="color:var(--sl-danger)">*</span></label>
                    <input type="text" name="nomProduit" class="sl-fc" required
                           placeholder="ex : Longines HydroConquest 41mm"
                           value="<?= htmlspecialchars($current['nomProduit'] ?? '') ?>">
                </div>

                <div style="margin-bottom:1.1rem">
                    <label class="sl-fl">Description</label>
                    <textarea name="description" class="sl-fc" rows="3"
                              placeholder="Description du produit…"><?= htmlspecialchars($current['description'] ?? '') ?></textarea>
                </div>

                <div class="row g-3" style="margin-bottom:1.1rem">
                    <div class="col-6">
                        <label class="sl-fl">Prix Achat (DH) <span style="color:var(--sl-danger)">*</span></label>
                        <input type="number" step="0.01" min="0" name="prixAchat" class="sl-fc" required
                               value="<?= $current['prixAchat'] ?? '' ?>">
                    </div>
                    <div class="col-6">
                        <label class="sl-fl">Prix Vente (DH) <span style="color:var(--sl-danger)">*</span></label>
                        <input type="number" step="0.01" min="0" name="prixVente" class="sl-fc" required
                               value="<?= $current['prixVente'] ?? '' ?>">
                    </div>
                </div>

                <div class="row g-3" style="margin-bottom:1.1rem">
                    <div class="col-6">
                        <label class="sl-fl">Quantité en stock <span style="color:var(--sl-danger)">*</span></label>
                        <input type="number" min="0" name="quantiteStock" class="sl-fc" required
                               value="<?= $current['quantiteStock'] ?? 0 ?>">
                    </div>
                    <div class="col-6">
                        <label class="sl-fl">Seuil d'alerte <span style="color:var(--sl-danger)">*</span></label>
                        <input type="number" min="0" name="seuilAlerte" class="sl-fc" required
                               value="<?= $current['seuilAlerte'] ?? 5 ?>">
                    </div>
                </div>

                <div style="margin-bottom:1.6rem">
                    <label class="sl-fl">Catégorie <span style="color:var(--sl-danger)">*</span></label>
                    <select name="idCategorie" class="sl-fc" required>
                        <option value="">— Choisir une catégorie —</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['idCategorie'] ?>"
                            <?= ($current['idCategorie'] ?? '') == $cat['idCategorie'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['nomCategorie']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="display:flex;gap:.6rem">
                    <button type="submit" class="sl-btn sl-btn-s" style="flex:1">
                        <i class="bi bi-check-lg"></i> Enregistrer
                    </button>
                    <a href="index.php?page=produits&action=index" class="sl-btn sl-btn-sec" style="flex:1;justify-content:center">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
