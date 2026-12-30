<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>StockLux — Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            font-family:'DM Sans',-apple-system,sans-serif;
            background:#111115;
            position:relative;
            overflow:hidden;
        }
        /* ── Subtle background texture ── */
        body::before{
            content:'';position:absolute;inset:0;
            background:
                radial-gradient(ellipse 80% 60% at 20% 80%, rgba(200,169,110,0.06) 0%, transparent 60%),
                radial-gradient(ellipse 60% 50% at 80% 20%, rgba(200,169,110,0.04) 0%, transparent 60%);
            pointer-events:none;
        }
        /* Decorative lines */
        body::after{
            content:'';position:absolute;
            top:50%;left:50%;transform:translate(-50%,-50%);
            width:500px;height:500px;
            border:1px solid rgba(200,169,110,0.06);
            border-radius:50%;
            pointer-events:none;
        }

        .login-wrap{
            width:100%;max-width:420px;
            position:relative;z-index:1;
            padding:0 1.5rem;
        }
        .login-card{
            background:rgba(255,255,255,0.03);
            backdrop-filter:blur(20px);
            border:1px solid rgba(200,169,110,0.12);
            border-radius:16px;
            padding:2.8rem 2.2rem 2.4rem;
            animation:cardIn .6s ease-out both;
        }
        @keyframes cardIn{from{opacity:0;transform:translateY(16px) scale(.98)}to{opacity:1;transform:translateY(0) scale(1)}}

        /* ── Brand ── */
        .brand-area{text-align:center;margin-bottom:2.2rem}
        .brand-icon{
            width:56px;height:56px;
            border-radius:14px;
            background:rgba(200,169,110,0.1);
            border:1px solid rgba(200,169,110,0.18);
            display:inline-flex;align-items:center;justify-content:center;
            margin-bottom:1rem;
            color:#C8A96E;font-size:1.4rem;
        }
        .brand-name{
            font-family:'Playfair Display',Georgia,serif;
            font-weight:700;font-size:1.8rem;
            color:#fff;letter-spacing:3px;
            text-transform:uppercase;
        }
        .brand-name span{color:#C8A96E}
        .brand-dot{
            display:inline-block;width:6px;height:6px;
            background:#C8A96E;border-radius:50%;
            vertical-align:middle;margin-left:2px;
        }
        .brand-sub{
            color:rgba(255,255,255,0.3);
            font-size:.82rem;margin-top:.4rem;
            letter-spacing:.5px;
        }

        /* ── Separator ── */
        .sep{
            height:1px;
            background:linear-gradient(90deg, transparent, rgba(200,169,110,0.15), transparent);
            margin:0 0 1.8rem;
        }

        /* ── Alert ── */
        .login-alert{
            background:rgba(192,84,79,0.08);
            border:1px solid rgba(192,84,79,0.18);
            color:#E87C78;
            padding:.6rem .9rem;
            border-radius:8px;
            font-size:.82rem;
            margin-bottom:1.2rem;
            display:flex;align-items:center;gap:.5rem;
        }

        /* ── Form ── */
        .field{margin-bottom:1.3rem}
        .field-label{
            display:block;
            font-size:.75rem;font-weight:500;
            color:rgba(255,255,255,0.35);
            margin-bottom:.4rem;
            letter-spacing:.5px;
            text-transform:uppercase;
        }
        .field-input{
            width:100%;
            background:rgba(255,255,255,0.05);
            border:1px solid rgba(255,255,255,0.1);
            border-radius:8px;
            padding:.7rem 1rem;
            font-family:'DM Sans',sans-serif;
            font-size:.9rem;
            color:#fff;
            transition:.25s ease;
            outline:none;
        }
        .field-input::placeholder{color:rgba(255,255,255,0.2)}
        .field-input:focus{
            border-color:rgba(200,169,110,0.5);
            background:rgba(255,255,255,0.07);
            box-shadow:0 0 0 3px rgba(200,169,110,0.08);
        }

        /* ── Button ── */
        .btn-login{
            width:100%;
            padding:.75rem;
            background:linear-gradient(135deg, #C8A96E, #B89A5E);
            border:none;
            border-radius:8px;
            color:#fff;
            font-family:'DM Sans',sans-serif;
            font-weight:600;
            font-size:.9rem;
            letter-spacing:.5px;
            cursor:pointer;
            transition:.3s ease;
            display:flex;align-items:center;justify-content:center;gap:.5rem;
            margin-top:.4rem;
        }
        .btn-login:hover{
            background:linear-gradient(135deg, #D4BC8B, #C8A96E);
            transform:translateY(-1px);
            box-shadow:0 6px 20px rgba(200,169,110,0.25);
        }
        .btn-login:active{transform:translateY(0)}

        /* ── Footer ── */
        .login-foot{
            text-align:center;
            margin-top:1.5rem;
            color:rgba(255,255,255,0.15);
            font-size:.72rem;
            letter-spacing:.5px;
        }
    </style>
</head>
<body>

<div class="login-wrap">
    <div class="login-card">
        <div class="brand-area">
            <div class="brand-icon"><i class="bi bi-gem"></i></div>
            <div class="brand-name">Stock<span>Lux</span><span class="brand-dot"></span></div>
            <div class="brand-sub">Gestion de stock premium</div>
        </div>

        <div class="sep"></div>

        <?php if (!empty($erreur)): ?>
        <div class="login-alert">
            <i class="bi bi-exclamation-circle"></i>
            <?= htmlspecialchars($erreur) ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=login">
            <div class="field">
                <label class="field-label">Adresse email</label>
                <input type="email" name="email" class="field-input"
                       placeholder="votre@email.com"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="field">
                <label class="field-label">Mot de passe</label>
                <input type="password" name="password" class="field-input"
                       placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-login">
                <i class="bi bi-arrow-right-circle"></i> Se connecter
            </button>
        </form>

        <div class="login-foot">STOCKLUX &copy; <?= date('Y') ?></div>
    </div>
</div>

</body>
</html>
