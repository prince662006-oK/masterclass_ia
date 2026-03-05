<?php
session_start();
require_once 'connect_db.php';

// Sécurité : Vérifier si c'est bien un propriétaire
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'proprietaire') {
    header("Location: login.php");
    exit();
}

$id_proprio = $_SESSION['user_id'];

// 1. Récupérer les stats du propriétaire
// Nombre de biens
$stmt = $connexion->prepare("SELECT COUNT(*) FROM proprietes WHERE id_proprietaire = ?");
$stmt->execute([$id_proprio]);
$total_biens = $stmt->fetchColumn();

// Total encaissé (à lier avec la table paiements plus tard)
$total_encaisse = 0; 

// 2. Liste des biens pour l'affichage
$stmt_biens = $connexion->prepare("SELECT * FROM proprietes WHERE id_proprietaire = ? ORDER BY created_at DESC");
$stmt_biens->execute([$id_proprio]);
$mes_biens = $stmt_biens->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Propriétaire | Immo-Cash</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --main: #27ae60; --dark: #2c3e50; --bg: #f4f7f6; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); margin: 0; display: flex; }
        
        /* Sidebar */
        .sidebar { width: 250px; height: 100vh; background: var(--dark); color: white; padding: 20px; position: fixed; }
        .sidebar h2 { color: var(--main); font-size: 1.5rem; text-align: center; }
        .sidebar nav a { display: block; color: white; text-decoration: none; padding: 15px; border-radius: 8px; margin-bottom: 10px; transition: 0.3s; }
        .sidebar nav a:hover { background: rgba(255,255,255,0.1); }
        .sidebar nav a.active { background: var(--main); }

        /* Main Content */
        .main-content { margin-left: 250px; padding: 30px; width: 100%; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .stat-card h3 { margin: 0; color: #7f8c8d; font-size: 0.9rem; }
        .stat-card .value { font-size: 1.8rem; font-weight: bold; color: var(--dark); margin-top: 10px; }

        .btn-add { background: var(--main); color: white; padding: 12px 25px; border-radius: 8px; text-decoration: none; font-weight: bold; }
        
        .property-list { background: white; border-radius: 12px; padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; border-bottom: 2px solid var(--bg); color: #7f8c8d; }
        td { padding: 15px; border-bottom: 1px solid var(--bg); }
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; }
        .badge-dispo { background: #eefdf3; color: #27ae60; }
        .badge-occupe { background: #fff5f5; color: #e74c3c; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>IMMO-CASH</h2>
    <nav>
        <a href="#" class="active"><i class="fas fa-home"></i> Vue d'ensemble</a>
        <a href="ajouter_bien.php"><i class="fas fa-plus-circle"></i> Ajouter un bien</a>
        <a href="mes_locataires.php"><i class="fas fa-users"></i> Mes Locataires</a>
        <a href="portefeuille.php"><i class="fas fa-wallet"></i> Portefeuille</a>
        <a href="logout.php" style="margin-top: 50px; color: #ff7675;"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
    </nav>
</div>

<div class="main-content">
    <div class="header">
        <h1>Bienvenue, <?= htmlspecialchars($_SESSION['nom_user']) ?> 👋</h1>
        <a href="ajouter_bien.php" class="btn-add"><i class="fas fa-plus"></i> Nouveau Bien</a>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Mes Propriétés</h3>
            <div class="value"><?= $total_biens ?></div>
        </div>
        <div class="stat-card">
            <h3>Encaissé (Ce mois)</h3>
            <div class="value"><?= number_format($total_encaisse, 0, ',', ' ') ?> <small>FCFA</small></div>
        </div>
        <div class="stat-card">
            <h3>Taux d'occupation</h3>
            <div class="value">0%</div>
        </div>
    </div>

    <div class="property-list">
        <h2>Mes Biens en ligne</h2>
        <table>
            <thead>
                <tr>
                    <th>Bien</th>
                    <th>Localisation</th>
                    <th>Loyer</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($mes_biens as $bien): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($bien['titre']) ?></strong><br><small><?= $bien['type_bien'] ?></small></td>
                    <td><?= htmlspecialchars($bien['ville']) ?>, <?= htmlspecialchars($bien['quartier']) ?></td>
                    <td><?= number_format($bien['loyer_mensuel'], 0, ',', ' ') ?> <?= $bien['devise'] ?></td>
                    <td>
                        <span class="badge <?= $bien['statut'] == 'disponible' ? 'badge-dispo' : 'badge-occupe' ?>">
                            <?= ucfirst($bien['statut']) ?>
                        </span>
                    </td>
                    <td>
                        <a href="#" title="Modifier"><i class="fas fa-edit" style="color: #3498db;"></i></a>
                        <a href="#" title="Supprimer" style="margin-left: 10px;"><i class="fas fa-trash" style="color: #e74c3c;"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($mes_biens)): ?>
                    <tr><td colspan="5" style="text-align:center; padding:30px; color:#95a5a6;">Vous n'avez pas encore ajouté de bien.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>