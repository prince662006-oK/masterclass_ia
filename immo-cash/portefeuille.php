<?php
session_start();
require_once 'connect_db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'proprietaire') {
    header("Location: login.php");
    exit();
}

$id_proprio = $_SESSION['user_id'];

// 1. Calculer le total des revenus encaissés
$query_total = "SELECT SUM(p.montant_verse) as total_revenu 
                FROM paiements p 
                JOIN locations l ON p.id_location = l.id_location
                JOIN proprietes pr ON l.id_propriete = pr.id_propriete
                WHERE pr.id_proprietaire = ?";
$stmt_total = $connexion->prepare($query_total);
$stmt_total->execute([$id_proprio]);
$total_revenu = $stmt_total->fetch()['total_revenu'] ?? 0;

// 2. Calculer le revenu du mois en cours
$mois_actuel = date('F Y'); // Exemple: February 2026
$query_mois = "SELECT SUM(p.montant_verse) as total_mois 
               FROM paiements p 
               JOIN locations l ON p.id_location = l.id_location
               JOIN proprietes pr ON l.id_propriete = pr.id_propriete
               WHERE pr.id_proprietaire = ? AND p.mois_concerne LIKE ?";
$stmt_mois = $connexion->prepare($query_mois);
$stmt_mois->execute([$id_proprio, "%$mois_actuel%"]);
$total_mois = $stmt_mois->fetch()['total_mois'] ?? 0;

// 3. Liste des dernières transactions reçues
$query_trans = "SELECT p.*, u.nom_user as locataire, pr.titre as bien 
                FROM paiements p
                JOIN locations l ON p.id_location = l.id_location
                JOIN users u ON l.id_locataire = u.id_user
                JOIN proprietes pr ON l.id_propriete = pr.id_propriete
                WHERE pr.id_proprietaire = ? 
                ORDER BY p.date_paiement DESC LIMIT 10";
$stmt_trans = $connexion->prepare($query_trans);
$stmt_trans->execute([$id_proprio]);
$transactions = $stmt_trans->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Portefeuille | Immo-Cash</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --main: #27ae60; --dark: #2c3e50; --gold: #f1c40f; --bg: #f4f7f6; }
        body { font-family: 'Poppins', sans-serif; background: var(--bg); margin: 0; display: flex; }
        
        .sidebar { width: 250px; height: 100vh; background: var(--dark); color: white; padding: 20px; position: fixed; }
        .sidebar h2 { color: var(--main); text-align: center; margin-bottom: 30px; }
        .sidebar a { display: block; color: white; text-decoration: none; padding: 15px; border-radius: 8px; margin-bottom: 10px; }
        .sidebar a.active { background: var(--main); }

        .main-content { margin-left: 250px; padding: 40px; width: 100%; }
        
        /* Stats Design */
        .wallet-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; margin-bottom: 40px; }
        .wallet-card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); position: relative; overflow: hidden; }
        .wallet-card h3 { margin: 0; color: #7f8c8d; font-size: 0.9rem; text-transform: uppercase; }
        .wallet-card .amount { font-size: 2rem; font-weight: 800; color: var(--dark); margin-top: 10px; }
        .wallet-card .icon { position: absolute; right: -10px; bottom: -10px; font-size: 5rem; color: rgba(39, 174, 96, 0.1); transform: rotate(-15deg); }
        .card-income { border-top: 5px solid var(--main); }
        .card-pending { border-top: 5px solid var(--gold); }

        /* Transactions */
        .transaction-box { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .transaction-box h2 { margin-top: 0; font-size: 1.2rem; color: var(--dark); border-bottom: 1px solid #eee; padding-bottom: 15px; }
        
        .t-row { display: flex; align-items: center; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid #f9f9f9; }
        .t-info { display: flex; align-items: center; gap: 15px; }
        .t-icon { width: 45px; height: 45px; background: #eefdf3; color: var(--main); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
        .t-details b { display: block; color: var(--dark); }
        .t-details small { color: #7f8c8d; }
        .t-amount { text-align: right; }
        .t-amount b { color: var(--main); display: block; font-size: 1.1rem; }
        
        .btn-retrait { background: var(--dark); color: white; padding: 12px 25px; border-radius: 10px; border: none; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-retrait:hover { background: var(--main); }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>IMMO-CASH</h2>
    <nav>
        <a href="proprietaire_dash.php"><i class="fas fa-home"></i> Vue d'ensemble</a>
        <a href="mes_locataires.php"><i class="fas fa-users"></i> Mes Locataires</a>
        <a href="portefeuille.php" class="active"><i class="fas fa-wallet"></i> Portefeuille</a>
        <a href="logout.php" style="margin-top: 50px; color: #ff7675;"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
    </nav>
</div>

<div class="main-content">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:30px;">
        <h1>Mon Portefeuille</h1>
        <button class="btn-retrait"><i class="fas fa-hand-holding-usd"></i> Demander un retrait</button>
    </div>

    <div class="wallet-grid">
        <div class="wallet-card card-income">
            <h3>Solde Total Encaissé</h3>
            <div class="amount"><?= number_format($total_revenu, 0, ',', ' ') ?> FCFA</div>
            <i class="fas fa-money-bill-wave icon"></i>
        </div>
        
        <div class="wallet-card card-pending">
            <h3>Revenu de ce mois</h3>
            <div class="amount"><?= number_format($total_mois, 0, ',', ' ') ?> FCFA</div>
            <i class="fas fa-calendar-check icon"></i>
        </div>

        <div class="wallet-card">
            <h3>Locataires Actifs</h3>
            <div class="amount"><?= count($transactions) ?></div>
            <i class="fas fa-user-check icon"></i>
        </div>
    </div>

    <div class="transaction-box">
        <h2>Dernières Transactions</h2>
        
        <?php foreach($transactions as $t): ?>
        <div class="t-row">
            <div class="t-info">
                <div class="t-icon"><i class="fas fa-arrow-down"></i></div>
                <div class="t-details">
                    <b><?= htmlspecialchars($t['locataire']) ?></b>
                    <small><?= htmlspecialchars($t['bien']) ?> • <?= date('d/m/Y', strtotime($t['date_paiement'])) ?></small>
                </div>
            </div>
            <div class="t-amount">
                <b>+ <?= number_format($t['montant_verse'], 0, ',', ' ') ?> F</b>
                <small style="color:var(--main);">Complété</small>
            </div>
        </div>
        <?php endforeach; ?>

        <?php if(empty($transactions)): ?>
            <p style="text-align:center; color:#999; padding:20px;">Aucune transaction enregistrée pour le moment.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>