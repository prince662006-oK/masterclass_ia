<?php
session_start();
require_once 'connect_db.php'; // Vérifie bien le nom de ton fichier de connexion

// Sécurité : Uniquement pour les propriétaires connectés
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'proprietaire') {
    header("Location: login.php");
    exit();
}

$message = "";

if (isset($_POST['enregistrer'])) {
    $id_proprio = $_SESSION['user_id'];
    $titre = htmlspecialchars($_POST['titre']);
    $type = $_POST['type_bien'];
    $pays = htmlspecialchars($_POST['pays']);
    $ville = htmlspecialchars($_POST['ville']);
    $commune = htmlspecialchars($_POST['commune']);
    $quartier = htmlspecialchars($_POST['quartier']);
    $loyer = $_POST['loyer'];
    $description = htmlspecialchars($_POST['description']);

    // Gestion de l'image
    if (!empty($_FILES['photo']['name'])) {
        $image_nom = $_FILES['photo']['name'];
        $image_tmp = $_FILES['photo']['tmp_name'];
        $destination = "uploads/" . time() . "_" . $image_nom;

        if (move_uploaded_file($image_tmp, $destination)) {
            $sql = "INSERT INTO proprietes (id_proprietaire, titre, type_bien, pays, ville, commune, quartier, loyer_mensuel, image_principale, description) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $connexion->prepare($sql);
            
            if ($stmt->execute([$id_proprio, $titre, $type, $pays, $ville, $commune, $quartier, $loyer, $destination, $description])) {
                $message = "<div class='alert-success'><i class='fas fa-check-circle'></i> Bien immobilier ajouté avec succès !</div>";
            } else {
                $message = "<div class='alert-danger'>Erreur lors de l'enregistrement en base de données.</div>";
            }
        } else {
            $message = "<div class='alert-danger'>Erreur lors du téléchargement de l'image. Vérifiez le dossier 'uploads'.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Bien | Immo-Cash</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --main: #27ae60; --dark: #2c3e50; --bg: #f4f7f6; }
        body { font-family: 'Poppins', sans-serif; background: var(--bg); margin: 0; display: flex; }
        
        /* Sidebar (Même style que ton dashboard) */
        .sidebar { width: 250px; height: 100vh; background: var(--dark); color: white; padding: 20px; position: fixed; }
        .sidebar h2 { color: var(--main); font-size: 1.5rem; text-align: center; margin-bottom: 30px; }
        .sidebar nav a { display: block; color: white; text-decoration: none; padding: 15px; border-radius: 8px; margin-bottom: 10px; transition: 0.3s; }
        .sidebar nav a:hover { background: rgba(255,255,255,0.1); }
        .sidebar nav a.active { background: var(--main); }

        /* Main Content */
        .main-content { margin-left: 250px; padding: 40px; width: calc(100% - 250px); }
        
        .container-form { max-width: 900px; margin: auto; background: white; padding: 35px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        
        h1 { color: var(--dark); font-size: 1.8rem; margin-top: 0; margin-bottom: 25px; border-bottom: 2px solid var(--bg); padding-bottom: 15px; }
        
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 20px; }
        .form-group.full { grid-column: span 2; }
        
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #444; font-size: 0.9rem; }
        input, select, textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-family: inherit; font-size: 0.95rem; }
        input:focus, select:focus, textarea:focus { border-color: var(--main); outline: none; box-shadow: 0 0 5px rgba(39, 174, 96, 0.2); }
        
        .btn-submit { background: var(--main); color: white; border: none; padding: 16px; border-radius: 8px; font-weight: bold; cursor: pointer; width: 100%; font-size: 1.1rem; transition: 0.3s; margin-top: 10px; }
        .btn-submit:hover { background: #219150; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(33, 145, 80, 0.3); }

        .alert-success { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 25px; border-left: 5px solid #28a745; }
        .alert-danger { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 25px; border-left: 5px solid #dc3545; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>IMMO-CASH</h2>
    <nav>
        <a href="proprietaire_dash.php"><i class="fas fa-home"></i> Vue d'ensemble</a>
        <a href="ajouter_bien.php" class="active"><i class="fas fa-plus-circle"></i> Ajouter un bien</a>
        <a href="#"><i class="fas fa-users"></i> Mes Locataires</a>
        <a href="#"><i class="fas fa-wallet"></i> Portefeuille</a>
        <a href="logout.php" style="margin-top: 50px; color: #ff7675;"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
    </nav>
</div>

<div class="main-content">
    <div class="container-form">
        <h1><i class="fas fa-house-medical"></i> Nouveau Bien Immobilier</h1>

        <?= $message ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group full">
                <label>Titre de l'annonce (ex: Villa duplex avec piscine)</label>
                <input type="text" name="titre" placeholder="Soyez précis pour attirer les locataires" required>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Type de bien</label>
                    <select name="type_bien">
                        <option value="studio">Studio</option>
                        <option value="appartement">Appartement</option>
                        <option value="villa">Villa</option>
                        <option value="magasin">Magasin / Boutique</option>
                        <option value="terrain">Terrain</option>
                        <option value="residence">Résidence meublée</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Loyer mensuel (FCFA)</label>
                    <input type="number" name="loyer" placeholder="Ex: 250000" required>
                </div>
                <div class="form-group">
                    <label>Pays</label>
                    <select name="pays">
                        <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                        <option value="Sénégal">Sénégal</option>
                        <option value="Burkina Faso">Burkina Faso</option>
                        <option value="Mali">Mali</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Ville</label>
                    <input type="text" name="ville" placeholder="Ex: Abidjan" required>
                </div>
                <div class="form-group">
                    <label>Commune</label>
                    <input type="text" name="commune" placeholder="Ex: Cocody">
                </div>
                <div class="form-group">
                    <label>Quartier</label>
                    <input type="text" name="quartier" placeholder="Ex: Rivera Palmeraie" required>
                </div>
            </div>

            <div class="form-group full">
                <label>Description détaillée (nombre de pièces, commodités, etc.)</label>
                <textarea name="description" rows="4" placeholder="Ex: 3 chambres, salon spacieux, cuisine équipée, garage 2 voitures..."></textarea>
            </div>

            <div class="form-group full">
                <label>Photo principale (Image de couverture)</label>
                <input type="file" name="photo" accept="image/*" required>
            </div>

            <button type="submit" name="enregistrer" class="btn-submit">
                <i class="fas fa-paper-plane"></i> Publier l'annonce sur Immo-Cash
            </button>
        </form>
    </div>
</div>

</body>
</html>