<?php
session_start();
require_once 'connect_db.php';

$message = "";

if (isset($_POST['inscription'])) {
    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $tel = htmlspecialchars($_POST['telephone']);
    $pays = htmlspecialchars($_POST['pays']);
    $role = $_POST['role']; // proprietaire ou locataire
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Vérifier si l'email existe déjà
    $verif = $connexion->prepare("SELECT id_user FROM users WHERE email = ?");
    $verif->execute([$email]);

    if ($verif->rowCount() > 0) {
        $message = "Cet email est déjà utilisé.";
    } else {
        $ins = $connexion->prepare("INSERT INTO users (nom_user, email, telephone, password, role, pays_residence) VALUES (?, ?, ?, ?, ?, ?)");
        if ($ins->execute([$nom, $email, $tel, $pass, $role, $pays])) {
            header("Location: login.php?success=1");
            exit();
        } else {
            $message = "Une erreur est survenue lors de l'inscription.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription | Immo-Cash</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --main: #27ae60; --dark: #2c3e50; }
        body { font-family: 'Poppins', sans-serif; background: #f4f7f6; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
        
        .register-box { background: white; width: 100%; max-width: 500px; padding: 40px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .logo { color: var(--main); font-size: 1.8rem; font-weight: 800; text-align: center; margin-bottom: 5px; }
        h1 { text-align: center; color: var(--dark); font-size: 1.5rem; margin-bottom: 30px; }

        .role-selector { display: flex; gap: 10px; margin-bottom: 25px; }
        .role-option { flex: 1; text-align: center; border: 2px solid #eee; padding: 10px; border-radius: 10px; cursor: pointer; transition: 0.3s; }
        .role-option i { display: block; font-size: 1.5rem; margin-bottom: 5px; }
        
        /* Cacher les boutons radio classiques */
        .role-option input { display: none; }
        .role-option:has(input:checked) { border-color: var(--main); background: #f0fdf4; color: var(--main); }

        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 0.9rem; }
        input, select { width: 100%; padding: 12px; border: 2px solid #eee; border-radius: 8px; box-sizing: border-box; }
        input:focus { border-color: var(--main); outline: none; }

        .btn-reg { width: 100%; background: var(--main); color: white; border: none; padding: 14px; border-radius: 8px; font-weight: bold; font-size: 1rem; cursor: pointer; margin-top: 10px; }
        .alert { background: #fee2e2; color: #dc2626; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; }
    </style>
</head>
<body>

<div class="register-box">
    <div class="logo">IMMO-CASH</div>
    <h1>Créer un compte</h1>

    <?php if($message): ?>
        <div class="alert"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="role-selector">
            <label class="role-option">
                <input type="radio" name="role" value="proprietaire" checked>
                <i class="fas fa-building"></i> Propriétaire
            </label>
            <label class="role-option">
                <input type="radio" name="role" value="locataire">
                <i class="fas fa-user-home"></i> Locataire
            </label>
        </div>

        <div class="form-group">
            <label>Nom complet / Nom de l'Agence</label>
            <input type="text" name="nom" placeholder="Ex: Prince Registre" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="contact@exemple.com" required>
        </div>

        <div class="form-group">
            <label>Téléphone (avec indicatif)</label>
            <input type="tel" name="telephone" placeholder="+225 0102030405" required>
        </div>

        <div class="form-group">
            <label>Pays de résidence</label>
            <select name="pays">
                <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                <option value="Sénégal">Sénégal</option>
                <option value="Burkina Faso">Burkina Faso</option>
                <option value="Mali">Mali</option>
                <option value="Autre">Autre (Afrique)</option>
            </select>
        </div>

        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password" placeholder="Min. 6 caractères" required>
        </div>

        <button type="submit" name="inscription" class="btn-reg">Rejoindre Immo-Cash</button>

        <p style="text-align:center; margin-top:20px; font-size:0.9rem;">
            Déjà inscrit ? <a href="login.php" style="color:var(--main); text-decoration:none; font-weight:bold;">Se connecter</a>
        </p>
    </form>
</div>

</body>
</html>