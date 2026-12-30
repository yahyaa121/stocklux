<?php require __DIR__ . '/../layout/header.php'; ?>

<?php if (isset($_GET['success'])): ?>
<div class="sl-alert sl-alert-s">
    <i class="bi bi-check-circle"></i>
    <?= match((int)$_GET['success']) {
        1 => 'Utilisateur créé avec succès.',
        2 => 'Utilisateur modifié.',
        3 => 'Utilisateur supprimé.',
        default => ''
    } ?>
</div>
<?php endif; ?>

<?php if (isset($_GET['erreur']) && $_GET['erreur'] === 'self'): ?>
<div class="sl-alert sl-alert-d">
    <i class="bi bi-x-circle"></i>
    Vous ne pouvez pas supprimer votre propre compte.
</div>
<?php endif; ?>

<!-- Page Header -->
<div class="sl-ph sl-a">
    <h4><i class="bi bi-people"></i> Gestion des utilisateurs</h4>
    <a href="index.php?page=users&action=create" class="sl-btn sl-btn-p">
        <i class="bi bi-person-plus"></i> Ajouter
    </a>
</div>

<!-- Users Table -->
<div class="sl-card sl-a sl-a1">
    <div style="padding:0;overflow-x:auto">
        <table class="sl-tbl">
            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Inscription</th>
                    <th>Statut</th>
                    <th style="text-align:right">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td style="font-weight:500">
                        <div style="display:flex;align-items:center;gap:.6rem">
                            <div style="width:34px;height:34px;border-radius:50%;background:var(--sl-gold-dim);display:flex;align-items:center;justify-content:center;color:var(--sl-gold);font-weight:600;font-size:.78rem;flex-shrink:0">
                                <?= strtoupper(mb_substr($u['prenom'],0,1) . mb_substr($u['nom'],0,1)) ?>
                            </div>
                            <?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?>
                        </div>
                    </td>
                    <td style="color:var(--sl-muted)"><?= htmlspecialchars($u['email']) ?></td>
                    <td>
                        <?php
                        $map = ['Admin'=>'d', 'Vendeur'=>'i', 'Fournisseur'=>'m'];
                        $cls = $map[$u['role']] ?? 'm';
                        ?>
                        <span class="sl-b <?= $cls ?>"><?= $u['role'] ?></span>
                    </td>
                    <td><?= date('d/m/Y', strtotime($u['dateInscription'])) ?></td>
                    <td>
                        <?php if ($u['isActive']): ?>
                        <span class="sl-b s"><i class="bi bi-circle-fill" style="font-size:.45rem;margin-right:3px"></i> Actif</span>
                        <?php else: ?>
                        <span class="sl-b m"><i class="bi bi-circle-fill" style="font-size:.45rem;margin-right:3px"></i> Inactif</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align:right;white-space:nowrap">
                        <a href="index.php?page=users&action=edit&id=<?= $u['idUser'] ?>"
                           class="sl-btn sl-btn-w sl-btn-sm">
                            <i class="bi bi-pencil"></i> Modifier
                        </a>
                        <?php if ($u['idUser'] !== (int)$_SESSION['user']['idUser']): ?>
                        <a href="index.php?page=users&action=delete&id=<?= $u['idUser'] ?>"
                           class="sl-btn sl-btn-d sl-btn-sm"
                           onclick="return confirm('Supprimer cet utilisateur ?')">
                            <i class="bi bi-trash3"></i>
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
