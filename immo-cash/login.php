<?php
session_start();
require_once 'connect_db.php'; // On utilise ton fichier de connexion

$erreur = "";

if (isset($_POST['connexion'])) {
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        // Recherche de l'utilisateur
        $stmt = $connexion->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Vérification du mot de passe
        if ($user && password_verify($password, $user['password'])) {
            // Enregistrement des infos en session
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['nom_user'] = $user['nom_user'];
            $_SESSION['role'] = $user['role'];

            // REDIRECTION INTELLIGENTE SELON LE RÔLE
            if ($user['role'] === 'proprietaire') {
                header("Location: proprietaire_dash.php");
            } elseif ($user['role'] === 'locataire') {
                header("Location: locataire_dash.php");
            } else {
                header("Location: index.php"); // Par défaut
            }
            exit();
        } else {
            $erreur = "Email ou mot de passe incorrect.";
        }
    } else {
        $erreur = "Veuillez remplir tous les champs.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | Immo-Cash</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --main: #27ae60; --dark: #2c3e50; }
        body { margin: 0; font-family: 'Poppins', sans-serif; display: flex; height: 100vh; background: #f4f7f6; }
        
        .login-container { display: flex; width: 100%; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        
        /* Côté Gauche - Design */
        .login-side-image { flex: 1.2; background: linear-gradient(rgba(39, 174, 96, 0.8), rgba(44, 62, 80, 0.8)), url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1000&q=80'); background-size: cover; display: flex; flex-direction: column; justify-content: center; align-items: center; color: white; padding: 40px; text-align: center; }
        
        /* Côté Droit - Formulaire */
        .login-side-form { flex: 1; background: white; display: flex; justify-content: center; align-items: center; padding: 40px; }
        .login-box { width: 100%; max-width: 400px; }
        
        .logo { color: var(--main); font-size: 2.2rem; font-weight: 800; text-align: center; margin-bottom: 10px; text-decoration: none; display: block; }
        h2 { text-align: center; color: var(--dark); margin-bottom: 30px; }
        
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #555; }
        input { width: 100%; padding: 14px; border: 2px solid #eee; border-radius: 10px; box-sizing: border-box; transition: 0.3s; }
        input:focus { border-color: var(--main); outline: none; }
        
        .btn-login { width: 100%; background: var(--main); color: white; border: none; padding: 16px; border-radius: 10px; font-size: 1.1rem; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn-login:hover { background: #219150; transform: translateY(-2px); }
        
        .error-msg { background: #fee2e2; color: #dc2626; padding: 12px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #dc2626; font-size: 0.9rem; }
        
        .footer-text { text-align: center; margin-top: 25px; color: #7f8c8d; }
        .footer-text a { color: var(--main); text-decoration: none; font-weight: bold; }
        
        @media (max-width: 768px) { .login-side-image { display: none; } }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-side-image">
        <i class="fas fa-house-user" style="font-size: 5rem; margin-bottom: 20px;"></i>
        <h1>Bienvenue sur Immo-Cash</h1>
        <p>Gérez vos propriétés et vos loyers en toute simplicité, où que vous soyez en Afrique.</p>
    </div>

    <div class="login-side-form">
        <div class="login-box">
            <a href="index.php" class="logo">IMMO-CASH</a>
            <h2>Connectez-vous</h2>

            <?php if($erreur): ?>
                <div class="error-msg"><i class="fas fa-exclamation-triangle"></i> <?= $erreur ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Adresse Email</label>
                    <input type="email" name="email" placeholder="votre@email.com" required>
                </div>
                <div class="form-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
                <button type="submit" name="connexion" class="btn-login">Entrer dans mon espace</button>
            </form>

            <div class="footer-text">
                Pas encore membre ? <a href="inscription.php">Créer un compte gratuitement</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>