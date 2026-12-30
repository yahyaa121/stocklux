<?php
$role    = $_SESSION['user']['role']   ?? '';
$prenom  = $_SESSION['user']['prenom'] ?? '';
$nom     = $_SESSION['user']['nom']    ?? '';
$page    = $_GET['page']               ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>StockLux — Gestion Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sl-bg:         #F6F4F0;
            --sl-surface:    #FFFFFF;
            --sl-sidebar:    #1A1A1F;
            --sl-sidebar-h:  #26262D;
            --sl-navbar:     #111115;
            --sl-gold:       #C8A96E;
            --sl-gold-lt:    #D4BC8B;
            --sl-gold-dim:   rgba(200,169,110,0.15);
            --sl-text:       #2D2D34;
            --sl-muted:      #8A8A95;
            --sl-border:     #E8E5DF;
            --sl-success:    #3D8B6E;
            --sl-danger:     #C0544F;
            --sl-warning:    #D4A24E;
            --sl-info:       #5B8FB9;
            --sl-r:          10px;
            --sl-rs:         6px;
            --sl-sh:         0 1px 3px rgba(0,0,0,0.04), 0 4px 12px rgba(0,0,0,0.03);
            --sl-sh-md:      0 2px 8px rgba(0,0,0,0.06), 0 8px 24px rgba(0,0,0,0.05);
            --sl-tr:         0.25s cubic-bezier(0.4,0,0.2,1);
        }
        *{box-sizing:border-box}
        body{background:var(--sl-bg);font-family:'DM Sans',-apple-system,sans-serif;color:var(--sl-text);margin:0;min-height:100vh;-webkit-font-smoothing:antialiased}
        ::-webkit-scrollbar{width:6px}::-webkit-scrollbar-track{background:transparent}::-webkit-scrollbar-thumb{background:#ccc;border-radius:3px}
        h1,h2,h3,h4,h5{font-family:'Playfair Display',Georgia,serif;font-weight:600;color:var(--sl-text)}

        /* ── Navbar ── */
        .sl-nav{background:var(--sl-navbar);padding:0 1.5rem;height:60px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid rgba(200,169,110,0.12);position:sticky;top:0;z-index:100}
        .sl-brand{font-family:'Playfair Display',serif;font-weight:700;font-size:1.35rem;color:var(--sl-gold);letter-spacing:2px;text-transform:uppercase;display:flex;align-items:center;gap:.6rem;text-decoration:none}
        .sl-brand i{font-size:1.1rem}
        .sl-brand-dot{width:5px;height:5px;background:var(--sl-gold);border-radius:50%;display:inline-block}
        .sl-nav-r{display:flex;align-items:center;gap:1rem}
        .sl-uinfo{color:rgba(255,255,255,.5);font-size:.82rem}
        .sl-uinfo strong{color:rgba(255,255,255,.85);font-weight:500}
        .sl-role{display:inline-block;padding:2px 10px;border-radius:20px;font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:.8px;border:1px solid var(--sl-gold);color:var(--sl-gold);margin-left:.4rem}
        .sl-logout{background:0;border:1px solid rgba(255,255,255,.12);color:rgba(255,255,255,.5);font-size:.8rem;padding:.35rem .9rem;border-radius:6px;text-decoration:none;transition:var(--sl-tr);display:flex;align-items:center;gap:.4rem}
        .sl-logout:hover{background:rgba(192,84,79,.15);border-color:var(--sl-danger);color:#E87C78}

        /* ── Sidebar ── */
        .sl-side{width:240px;min-width:240px;background:var(--sl-sidebar);min-height:calc(100vh - 60px);padding:1.5rem .75rem 2rem;border-right:1px solid rgba(255,255,255,.04)}
        .sl-snav{font-size:.65rem;font-weight:600;text-transform:uppercase;letter-spacing:1.8px;color:rgba(255,255,255,.22);padding:.5rem 1rem;margin-top:1.2rem;margin-bottom:.2rem}
        .sl-slink{display:flex;align-items:center;gap:.7rem;padding:.65rem 1rem;border-radius:8px;color:rgba(255,255,255,.45);text-decoration:none;font-size:.88rem;font-weight:400;transition:var(--sl-tr);margin-bottom:2px;position:relative}
        .sl-slink i{font-size:1.05rem;width:20px;text-align:center}
        .sl-slink:hover{background:var(--sl-sidebar-h);color:rgba(255,255,255,.8)}
        .sl-slink.active{background:var(--sl-gold-dim);color:var(--sl-gold);font-weight:500}
        .sl-slink.active::before{content:'';position:absolute;left:0;top:50%;transform:translateY(-50%);width:3px;height:55%;background:var(--sl-gold);border-radius:0 3px 3px 0}

        /* ── Main ── */
        .sl-main{flex-grow:1;padding:2rem 2.5rem;min-width:0}

        /* ── Page Header ── */
        .sl-ph{display:flex;justify-content:space-between;align-items:center;margin-bottom:1.8rem}
        .sl-ph h4{font-size:1.5rem;margin:0;display:flex;align-items:center;gap:.6rem}
        .sl-ph h4 i{color:var(--sl-gold);font-size:1.2rem}

        /* ── Cards ── */
        .sl-card{background:var(--sl-surface);border-radius:var(--sl-r);border:1px solid var(--sl-border);box-shadow:var(--sl-sh);overflow:hidden;transition:var(--sl-tr)}
        .sl-card:hover{box-shadow:var(--sl-sh-md)}
        .sl-card-h{padding:1rem 1.25rem;border-bottom:1px solid var(--sl-border);font-weight:600;font-size:.9rem;display:flex;align-items:center;gap:.5rem;color:var(--sl-text);background:var(--sl-surface)}
        .sl-card-h i{color:var(--sl-gold)}
        .sl-card-h.danger-h{background:rgba(192,84,79,0.05);color:var(--sl-danger)}
        .sl-card-h.danger-h i{color:var(--sl-danger)}
        .sl-card-b{padding:1.25rem}

        /* ── KPI ── */
        .sl-kpi{background:var(--sl-surface);border-radius:var(--sl-r);border:1px solid var(--sl-border);box-shadow:var(--sl-sh);padding:1.25rem 1.4rem;display:flex;align-items:center;gap:1.1rem;transition:var(--sl-tr)}
        .sl-kpi:hover{box-shadow:var(--sl-sh-md);transform:translateY(-2px)}
        .sl-kpi-i{width:48px;height:48px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0}
        .sl-kpi-i.s{background:rgba(61,139,110,.1);color:var(--sl-success)}
        .sl-kpi-i.p{background:var(--sl-gold-dim);color:var(--sl-gold)}
        .sl-kpi-i.w{background:rgba(212,162,78,.12);color:var(--sl-warning)}
        .sl-kpi-i.d{background:rgba(192,84,79,.1);color:var(--sl-danger)}
        .sl-kpi-l{font-size:.78rem;color:var(--sl-muted);margin-bottom:.15rem;letter-spacing:.2px}
        .sl-kpi-v{font-size:1.35rem;font-weight:700;line-height:1.2}

        /* ── Tables ── */
        .sl-tbl{width:100%;border-collapse:separate;border-spacing:0;font-size:.88rem}
        .sl-tbl thead th{background:#FAFAF8;font-weight:600;font-size:.73rem;text-transform:uppercase;letter-spacing:.7px;color:var(--sl-muted);padding:.8rem 1rem;border-bottom:1px solid var(--sl-border);white-space:nowrap}
        .sl-tbl tbody td{padding:.75rem 1rem;border-bottom:1px solid #F2F0EC;vertical-align:middle}
        .sl-tbl tbody tr{transition:var(--sl-tr)}
        .sl-tbl tbody tr:hover{background:#FDFCFA}
        .sl-tbl tbody tr:last-child td{border-bottom:0}
        .sl-tbl tbody tr.row-d{background:rgba(192,84,79,.04)}
        .sl-tbl tbody tr.row-d:hover{background:rgba(192,84,79,.08)}
        .sl-tbl tfoot td{padding:.8rem 1rem;font-weight:600;background:#FAFAF8;border-top:1px solid var(--sl-border)}

        /* ── Badges ── */
        .sl-b{display:inline-flex;align-items:center;padding:3px 10px;border-radius:20px;font-size:.72rem;font-weight:600;letter-spacing:.3px}
        .sl-b.s{background:rgba(61,139,110,.1);color:var(--sl-success)}
        .sl-b.d{background:rgba(192,84,79,.1);color:var(--sl-danger)}
        .sl-b.w{background:rgba(212,162,78,.12);color:#B8872A}
        .sl-b.i{background:rgba(91,143,185,.1);color:var(--sl-info)}
        .sl-b.m{background:rgba(138,138,149,.1);color:var(--sl-muted)}
        .sl-b.g{background:var(--sl-gold-dim);color:#A68A4C}
        .sl-b.stock{padding:3px 8px;font-weight:700;font-size:.75rem;border-radius:5px;min-width:28px;text-align:center}

        /* ── Buttons ── */
        .sl-btn{font-family:'DM Sans',sans-serif;font-weight:500;font-size:.85rem;padding:.5rem 1.1rem;border-radius:var(--sl-rs);border:none;cursor:pointer;transition:var(--sl-tr);display:inline-flex;align-items:center;gap:.4rem;text-decoration:none;line-height:1.4}
        .sl-btn-p{background:var(--sl-gold);color:#fff}
        .sl-btn-p:hover{background:#B89A5E;color:#fff;transform:translateY(-1px);box-shadow:0 4px 12px rgba(200,169,110,.3)}
        .sl-btn-sec{background:#EDEAE5;color:var(--sl-text)}
        .sl-btn-sec:hover{background:#E2DED7;color:var(--sl-text)}
        .sl-btn-s{background:var(--sl-success);color:#fff}
        .sl-btn-s:hover{background:#357A60;color:#fff}
        .sl-btn-d{background:transparent;color:var(--sl-danger);border:1px solid rgba(192,84,79,.25)}
        .sl-btn-d:hover{background:rgba(192,84,79,.08);color:#A83E39;border-color:rgba(192,84,79,.4)}
        .sl-btn-w{background:transparent;color:#A68A4C;border:1px solid rgba(200,169,110,.3)}
        .sl-btn-w:hover{background:var(--sl-gold-dim);color:#8A7340}
        .sl-btn-i{background:transparent;color:var(--sl-info);border:1px solid rgba(91,143,185,.25)}
        .sl-btn-i:hover{background:rgba(91,143,185,.08)}
        .sl-btn-sm{font-size:.78rem;padding:.3rem .75rem}

        /* ── Forms ── */
        .sl-fc{font-family:'DM Sans',sans-serif;font-size:.88rem;padding:.55rem .85rem;border:1px solid var(--sl-border);border-radius:var(--sl-rs);background:var(--sl-surface);color:var(--sl-text);transition:var(--sl-tr);width:100%;display:block}
        .sl-fc:focus{outline:none;border-color:var(--sl-gold);box-shadow:0 0 0 3px rgba(200,169,110,.12)}
        .sl-fc::placeholder{color:#B8B8C0}
        select.sl-fc{appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath d='M2 4l4 4 4-4' fill='none' stroke='%238A8A95' stroke-width='1.5'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right .75rem center;padding-right:2rem;background-color:var(--sl-surface)}
        textarea.sl-fc{resize:vertical;min-height:80px}
        .sl-fl{font-size:.8rem;font-weight:500;color:var(--sl-muted);margin-bottom:.35rem;display:block;letter-spacing:.2px}

        /* ── Alerts ── */
        .sl-alert{padding:.8rem 1.1rem;border-radius:var(--sl-rs);font-size:.85rem;display:flex;align-items:center;gap:.6rem;margin-bottom:1rem;border:1px solid transparent}
        .sl-alert-s{background:rgba(61,139,110,.08);border-color:rgba(61,139,110,.15);color:var(--sl-success)}
        .sl-alert-d{background:rgba(192,84,79,.06);border-color:rgba(192,84,79,.12);color:var(--sl-danger)}
        .sl-alert-w{background:rgba(212,162,78,.08);border-color:rgba(212,162,78,.15);color:#A07820}

        /* ── Empty ── */
        .sl-empty{text-align:center;padding:2.5rem 1rem;color:var(--sl-muted);font-size:.9rem}
        .sl-empty i{font-size:2rem;display:block;margin-bottom:.5rem;opacity:.3}

        /* ── Product Card (POS) ── */
        .sl-pc{background:var(--sl-surface);border:1px solid var(--sl-border);border-radius:var(--sl-r);padding:1.1rem 1.2rem;transition:var(--sl-tr);height:100%;display:flex;flex-direction:column}
        .sl-pc:hover{box-shadow:var(--sl-sh-md);border-color:#D8D4CC}
        .sl-pc.off{opacity:.4;pointer-events:none}
        .sl-pc-name{font-weight:600;font-size:.92rem;margin-bottom:.2rem;line-height:1.3}
        .sl-pc-cat{font-size:.75rem;color:var(--sl-muted);margin-bottom:.6rem}
        .sl-pc-price{font-weight:700;font-size:1.1rem;color:var(--sl-success);margin-bottom:.5rem}

        /* ── Cart ── */
        .sl-cart{position:sticky;top:76px}
        .sl-cart-h{background:var(--sl-navbar);color:rgba(255,255,255,.85);padding:.9rem 1.15rem;display:flex;justify-content:space-between;align-items:center;border-radius:var(--sl-r) var(--sl-r) 0 0;font-weight:500;font-size:.9rem}
        .sl-cart-h i{color:var(--sl-gold)}
        .sl-cart-f{padding:1rem 1.15rem;border-top:1px solid var(--sl-border);background:#FDFCFA;border-radius:0 0 var(--sl-r) var(--sl-r)}
        .sl-cart-tot{display:flex;justify-content:space-between;align-items:center;font-weight:600;margin-bottom:.8rem}
        .sl-cart-tot .amt{font-weight:700;font-size:1.15rem;color:var(--sl-success)}

        /* ── Detail card (commande) ── */
        .sl-detail-row{display:flex;gap:.6rem;margin-bottom:.6rem;font-size:.9rem}
        .sl-detail-row strong{color:var(--sl-muted);font-weight:500;min-width:75px}

        /* ── Anim ── */
        @keyframes fadeUp{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}
        .sl-a{animation:fadeUp .4s ease-out both}
        .sl-a1{animation-delay:.05s}.sl-a2{animation-delay:.1s}.sl-a3{animation-delay:.15s}.sl-a4{animation-delay:.2s}

        @media(max-width:768px){.sl-side{display:none}.sl-main{padding:1.25rem}}
    </style>
</head>
<body>

<!-- ═══ Navbar ═══ -->
<nav class="sl-nav">
    <a href="index.php?page=<?= $role === 'Admin' ? 'dashboard' : 'produits' ?>&action=index" class="sl-brand">
        <i class="bi bi-gem"></i> StockLux<span class="sl-brand-dot"></span>
    </a>
    <div class="sl-nav-r">
        <span class="sl-uinfo">
            <strong><?= htmlspecialchars($prenom . ' ' . $nom) ?></strong>
            <span class="sl-role"><?= $role ?></span>
        </span>
        <a href="index.php?page=logout" class="sl-logout">
            <i class="bi bi-box-arrow-right"></i> Déconnexion
        </a>
    </div>
</nav>

<!-- ═══ Layout ═══ -->
<div class="d-flex">
    <div class="sl-side">
        <nav>
            <?php if ($role === 'Admin'): ?>
            <a class="sl-slink <?= $page === 'dashboard' ? 'active' : '' ?>" href="index.php?page=dashboard">
                <i class="bi bi-grid-1x2"></i> Dashboard
            </a>
            <?php endif; ?>
            <a class="sl-slink <?= $page === 'produits' ? 'active' : '' ?>" href="index.php?page=produits&action=index">
                <i class="bi bi-box-seam"></i> Produits
            </a>
            <?php if ($role === 'Admin' || $role === 'Vendeur'): ?>
            <a class="sl-slink <?= $page === 'commandes' ? 'active' : '' ?>" href="index.php?page=commandes&action=index">
                <i class="bi bi-receipt"></i> Ventes
            </a>
            <?php endif; ?>
            <?php if ($role === 'Admin'): ?>
            <div class="sl-snav">Administration</div>
            <a class="sl-slink <?= $page === 'users' ? 'active' : '' ?>" href="index.php?page=users&action=index">
                <i class="bi bi-people"></i> Utilisateurs
            </a>
            <?php endif; ?>
        </nav>
    </div>
    <div class="sl-main">
