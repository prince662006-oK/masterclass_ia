<?php
session_start();
require_once 'connect_db.php';

// Sécurité : Uniquement pour les propriétaires
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'proprietaire') {
    header("Location: login.php");
    exit();
}

$id_proprio = $_SESSION['user_id'];

// Requête pour récupérer les locataires, leurs biens et le statut de leurs paiements
$query = "SELECT u.nom_user as locataire_nom, u.telephone, p.titre as bien_nom, 
          l.id_location, l.date_debut, p.loyer_mensuel
          FROM locations l
          JOIN users u ON l.id_locataire = u.id_user
          JOIN proprietes p ON l.id_propriete = p.id_propriete
          WHERE p.id_proprietaire = ? AND l.statut_contrat = 'actif'";

$stmt = $connexion->prepare($query);
$stmt->execute([$id_proprio]);
$locataires = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Locataires | Immo-Cash</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --main: #27ae60; --dark: #2c3e50; --bg: #f4f7f6; }
        body { font-family: 'Poppins', sans-serif; background: var(--bg); margin: 0; display: flex; }
        
        /* Sidebar */
        .sidebar { width: 250px; height: 100vh; background: var(--dark); color: white; padding: 20px; position: fixed; }
        .sidebar h2 { color: var(--main); text-align: center; margin-bottom: 30px; }
        .sidebar a { display: block; color: white; text-decoration: none; padding: 15px; border-radius: 8px; margin-bottom: 10px; }
        .sidebar a.active { background: var(--main); }

        /* Content */
        .main-content { margin-left: 250px; padding: 40px; width: calc(100% - 250px); }
        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        
        .card-table { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; color: #7f8c8d; border-bottom: 2px solid #eee; }
        td { padding: 15px; border-bottom: 1px solid #eee; color: var(--dark); }
        
        .badge-bien { background: #e8f5e9; color: #27ae60; padding: 5px 10px; border-radius: 5px; font-size: 0.85rem; font-weight: bold; }
        .btn-action { padding: 8px 12px; border-radius: 5px; text-decoration: none; font-size: 0.9rem; margin-right: 5px; }
        .btn-call { background: #3498db; color: white; }
        .btn-history { background: var(--dark); color: white; }
        
        .stats-mini { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 12px; border-left: 5px solid var(--main); }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>IMMO-CASH</h2>
    <nav>
        <a href="proprietaire_dash.php"><i class="fas fa-home"></i> Vue d'ensemble</a>
        <a href="ajouter_bien.php"><i class="fas fa-plus-circle"></i> Ajouter un bien</a>
        <a href="mes_locataires.php" class="active"><i class="fas fa-users"></i> Mes Locataires</a>
        <a href="#"><i class="fas fa-wallet"></i> Portefeuille</a>
        <a href="logout.php" style="margin-top: 50px; color: #ff7675;"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
    </nav>
</div>

<div class="main-content">
    <div class="header-flex">
        <h1><i class="fas fa-users"></i> Gestion des Locataires</h1>
        <a href="ajouter_location.php" class="badge-bien" style="text-decoration:none; padding:10px 20px;">+ Assigner un locataire</a>
    </div>

    <div class="stats-mini">
        <div class="stat-card">
            <small>Total Locataires</small>
            <div style="font-size:1.5rem; font-weight:bold;"><?= count($locataires) ?></div>
        </div>
        <div class="stat-card" style="border-left-color: #f1c40f;">
            <small>Loyers attendus</small>
            <div style="font-size:1.5rem; font-weight:bold;">En cours...</div>
        </div>
    </div>

    <div class="card-table">
        <table>
            <thead>
                <tr>
                    <th>Locataire</th>
                    <th>Bien occupé</th>
                    <th>Loyer</th>
                    <th>Date d'entrée</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($locataires as $l): ?>
                <tr>
                    <td>
                        <strong><?= htmlspecialchars($l['locataire_nom']) ?></strong><br>
                        <small style="color:#7f8c8d;"><?= $l['telephone'] ?></small>
                    </td>
                    <td><span class="badge-bien"><?= htmlspecialchars($l['bien_nom']) ?></span></td>
                    <td><strong><?= number_format($l['loyer_mensuel'], 0, ',', ' ') ?> F</strong></td>
                    <td><?= date('d/m/Y', strtotime($l['date_debut'])) ?></td>
                    <td>
                        <a href="https://wa.me/<?= $l['telephone'] ?>" class="btn-action btn-call" title="Contacter WhatsApp"><i class="fab fa-whatsapp"></i></a>
                        <a href="historique_paiements.php?id=<?= $l['id_location'] ?>" class="btn-action btn-history" title="Historique paiements"><i class="fas fa-history"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                
                <?php if(count($locataires) == 0): ?>
                <tr>
                    <td colspan="5" style="text-align:center; padding:30px; color:#999;">Aucun locataire actif pour le moment.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>