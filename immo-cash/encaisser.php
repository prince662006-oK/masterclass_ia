<?php
session_start();
require_once 'connect_db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'proprietaire') {
    header("Location: login.php");
    exit();
}

$message = "";

// On récupère l'ID de la location via l'URL
if (isset($_GET['id_loc'])) {
    $id_loc = $_GET['id_loc'];
    
    // Récupérer les infos du loyer
    $stmt = $connexion->prepare("SELECT l.*, p.loyer_mensuel, u.nom_user 
                                FROM locations l 
                                JOIN proprietes p ON l.id_propriete = p.id_propriete
                                JOIN users u ON l.id_locataire = u.id_user
                                WHERE l.id_location = ?");
    $stmt->execute([$id_loc]);
    $info = $stmt->fetch();
}

if (isset($_POST['valider_payement'])) {
    $montant = $_POST['montant'];
    $mois = $_POST['mois'] . " " . $_POST['annee'];
    $loyer_total = $info['loyer_mensuel'];
    
    // Calcul du reliquat
    $reste = $loyer_total - $montant;
    if ($reste < 0) $reste = 0; // Au cas où il paie plus

    $ins = $connexion->prepare("INSERT INTO paiements (id_location, montant_verse, reste_a_payer, mois_concerne) VALUES (?, ?, ?, ?)");
    
    if ($ins->execute([$id_loc, $montant, $reste, $mois])) {
        $message = "<div class='alert-success'>Paiement enregistré ! Reçu généré avec succès.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Encaisser un Loyer | Immo-Cash</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --main: #27ae60; --dark: #2c3e50; }
        body { font-family: 'Poppins', sans-serif; background: #f4f7f6; margin: 0; padding: 40px; }
        .pay-card { background: white; max-width: 500px; margin: auto; padding: 30px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .info-loyer { background: #eefdf3; padding: 15px; border-radius: 10px; margin-bottom: 20px; border-left: 5px solid var(--main); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: var(--dark); }
        input, select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .btn-pay { width: 100%; background: var(--main); color: white; border: none; padding: 15px; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 1rem; }
        .alert-success { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; }
    </style>
</head>
<body>

<div class="pay-card">
    <h2 style="text-align:center; color: var(--dark);">Encaisser Loyer</h2>
    <?= $message ?>
    
    <div class="info-loyer">
        <b>Locataire :</b> <?= $info['nom_user'] ?><br>
        <b>Loyer prévu :</b> <?= number_format($info['loyer_mensuel'], 0, ',', ' ') ?> FCFA
    </div>

    <form method="POST">
        <div class="form-group">
            <label>Montant versé (FCFA)</label>
            <input type="number" name="montant" placeholder="Ex: 50000" required>
        </div>

        <div style="display:flex; gap:10px;">
            <div class="form-group" style="flex:2;">
                <label>Mois</label>
                <select name="mois">
                    <option>Janvier</option><option>Février</option><option>Mars</option>
                    <option>Avril</option><option>Mai</option><option>Juin</option>
                    <option>Juillet</option><option>Août</option><option>Septembre</option>
                    <option>Octobre</option><option>Novembre</option><option>Décembre</option>
                </select>
            </div>
            <div class="form-group" style="flex:1;">
                <label>Année</label>
                <input type="number" name="annee" value="2026">
            </div>
        </div>

        <button type="submit" name="valider_payement" class="btn-pay">Confirmer le paiement</button>
    </form>
    
    <p style="text-align:center;"><a href="mes_locataires.php" style="color:#7f8c8d; text-decoration:none;">Annuler</a></p>
</div>

</body>
</html>