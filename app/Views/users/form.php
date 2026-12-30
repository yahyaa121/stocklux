<?php require __DIR__ . '/../layout/header.php'; ?>

<div style="max-width:540px" class="sl-a">

    <a href="index.php?page=users&action=index" style="font-size:.82rem;color:var(--sl-muted);text-decoration:none;display:inline-flex;align-items:center;gap:.3rem;margin-bottom:1rem">
        <i class="bi bi-arrow-left"></i> Retour aux utilisateurs
    </a>

    <h4 style="margin-bottom:1.5rem">
        <i class="bi bi-<?= isset($current) ? 'pencil' : 'person-plus' ?>" style="color:var(--sl-gold);font-size:1.1rem"></i>
        <?= isset($current) ? 'Modifier' : 'Ajouter' ?> un utilisateur
    </h4>

    <?php if (!empty($erreur)): ?>
    <div class="sl-alert sl-alert-d"><i class="bi bi-exclamation-circle"></i> <?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <div class="sl-card">
        <div class="sl-card-b" style="padding:1.6rem">
            <form method="POST">
                <div class="row g-3" style="margin-bottom:1.1rem">
                    <div class="col-6">
                        <label class="sl-fl">Prénom <span style="color:var(--sl-danger)">*</span></label>
                        <input type="text" name="prenom" class="sl-fc" required
                               value="<?= htmlspecialchars($current['prenom'] ?? '') ?>">
                    </div>
                    <div class="col-6">
                        <label class="sl-fl">Nom <span style="color:var(--sl-danger)">*</span></label>
                        <input type="text" name="nom" class="sl-fc" required
                               value="<?= htmlspecialchars($current['nom'] ?? '') ?>">
                    </div>
                </div>

                <div style="margin-bottom:1.1rem">
                    <label class="sl-fl">Email <span style="color:var(--sl-danger)">*</span></label>
                    <input type="email" name="email" class="sl-fc" required
                           value="<?= htmlspecialchars($current['email'] ?? '') ?>">
                </div>

                <div style="margin-bottom:1.1rem">
                    <label class="sl-fl">
                        Mot de passe <?= isset($current) ? '<span style="color:var(--sl-muted);font-weight:400;text-transform:none;letter-spacing:0">(laisser vide = inchangé)</span>' : '<span style="color:var(--sl-danger)">*</span>' ?>
                    </label>
                    <input type="password" name="password" class="sl-fc"
                           <?= !isset($current) ? 'required' : '' ?>>
                </div>

                <div class="row g-3" style="margin-bottom:1.6rem">
                    <div class="col-6">
                        <label class="sl-fl">Rôle <span style="color:var(--sl-danger)">*</span></label>
                        <select name="role" class="sl-fc" required>
                            <?php foreach (['Admin','Vendeur','Fournisseur'] as $r): ?>
                            <option value="<?= $r ?>" <?= ($current['role'] ?? '') === $r ? 'selected' : '' ?>>
                                <?= $r ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="sl-fl">Statut</label>
                        <select name="isActive" class="sl-fc">
                            <option value="1" <?= ($current['isActive'] ?? 1) == 1 ? 'selected' : '' ?>>Actif</option>
                            <option value="0" <?= ($current['isActive'] ?? 1) == 0 ? 'selected' : '' ?>>Inactif</option>
                        </select>
                    </div>
                </div>

                <div style="display:flex;gap:.6rem">
                    <button type="submit" class="sl-btn sl-btn-s" style="flex:1">
                        <i class="bi bi-check-lg"></i> Enregistrer
                    </button>
                    <a href="index.php?page=users&action=index" class="sl-btn sl-btn-sec" style="flex:1;justify-content:center">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
