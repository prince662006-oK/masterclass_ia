<?php
session_start();
require_once 'connect_db.php';

// Récupération des biens avec les infos du propriétaire pour le bouton contact
$query = "SELECT p.*, u.telephone FROM proprietes p 
          JOIN users u ON p.id_proprietaire = u.id_user 
          WHERE p.statut = 'disponible' ORDER BY p.created_at DESC";
$stmt = $connexion->prepare($query);
$stmt->execute();
$biens = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Immo-Cash | Catalogue Immobilier</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --main: #27ae60; --dark: #2c3e50; --light: #f4f7f6; }
        body { font-family: 'Poppins', sans-serif; margin: 0; background: var(--light); }

        /* HEADER & NAV */
        nav { background: white; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); position: sticky; top:0; z-index:1000; }
        .logo { color: var(--main); font-size: 1.7rem; font-weight: 800; text-decoration: none; }
        .btn-connexion { background: var(--dark); color: white; padding: 10px 20px; border-radius: 30px; text-decoration: none; font-size: 0.9rem; transition: 0.3s; }
        .btn-connexion:hover { background: var(--main); }

        /* SLIDER (Images qui défilent) */
        .slider { width: 100%; height: 450px; overflow: hidden; position: relative; }
        .slides { display: flex; width: 300%; height: 100%; animation: slide 15s infinite; }
        .slide { width: 100%; height: 100%; background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center; }
        @keyframes slide {
            0% { transform: translateX(0); }
            30% { transform: translateX(0); }
            33% { transform: translateX(-33.33%); }
            63% { transform: translateX(-33.33%); }
            66% { transform: translateX(-66.66%); }
            96% { transform: translateX(-66.66%); }
        }
        .slide-content { background: rgba(0,0,0,0.5); padding: 30px; border-radius: 15px; color: white; text-align: center; }

        /* BARRE DE RECHERCHE INTELLIGENTE */
        .search-box { position: relative; max-width: 700px; margin: -40px auto 40px; z-index: 100; padding: 0 20px; }
        .search-box input { width: 100%; padding: 20px 30px; border-radius: 50px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.1); font-size: 1.1rem; outline: none; }

        /* GRILLE E-COMMERCE */
        .container { padding: 20px 5% 80px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 25px; }
        
        .card { background: white; border-radius: 12px; overflow: hidden; transition: 0.3s; border: 1px solid #eee; }
        .card:hover { box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .card-img { width: 100%; height: 220px; object-fit: cover; }
        .card-body { padding: 15px; }
        .card-price { color: var(--main); font-size: 1.4rem; font-weight: 800; }
        .card-title { font-size: 1rem; font-weight: 600; margin: 5px 0; color: var(--dark); height: 45px; overflow: hidden; }
        .card-location { color: #7f8c8d; font-size: 0.85rem; margin-bottom: 15px; }
        
        .btn-contact { display: block; text-align: center; background: #25D366; color: white; padding: 10px; border-radius: 6px; text-decoration: none; font-weight: bold; transition: 0.3s; }
        .btn-contact:hover { background: #128C7E; }
         /* IA CHATBOX STYLE */
.ai-chat-trigger {
    position: fixed; bottom: 30px; right: 30px;
    background: var(--main); color: white;
    width: 60px; height: 60px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.5rem; cursor: pointer; box-shadow: 0 5px 15px rgba(0,0,0,0.2); z-index: 2000;
}
.chat-window {
    position: fixed; bottom: 100px; right: 30px;
    width: 350px; height: 450px; background: white;
    border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    display: none; flex-direction: column; z-index: 2000; overflow: hidden;
}
.chat-header { background: var(--dark); color: white; padding: 15px; font-weight: bold; }
.chat-messages { flex: 1; padding: 15px; overflow-y: auto; font-size: 0.9rem; color: #333; }
.chat-input { display: flex; border-top: 1px solid #eee; }
.chat-input input { flex: 1; border: none; padding: 15px; outline: none; }
.chat-input button { background: var(--main); color: white; border: none; padding: 15px; cursor: pointer; }
.msg-ai { background: #f0f7f6; padding: 10px; border-radius: 10px; margin-bottom: 10px; border-left: 3px solid var(--main); }
.msg-user { background: #eee; padding: 10px; border-radius: 10px; margin-bottom: 10px; text-align: right; }
        /* FOOTER MAGNIFIQUE */
        footer { background: var(--dark); color: white; padding: 60px 5% 20px; margin-top: 50px; }
        .footer-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 40px; margin-bottom: 40px; }
        .footer-col h3 { color: var(--main); margin-bottom: 20px; }
        .footer-col p, .footer-col a { color: #bdc3c7; text-decoration: none; font-size: 0.9rem; display: block; margin-bottom: 10px; }
        .footer-bottom { border-top: 1px solid #444; padding-top: 20px; text-align: center; font-size: 0.8rem; color: #7f8c8d; }
    </style>
</head>
<body>

<nav>
    <a href="index.php" class="logo">IMMO-CASH</a>
    <div class="nav-links">
            <a href="login.php" class="btn-connexion">
                <i class="fas fa-user"></i> Mon Espace
            </a>
    </div>
</nav>

<div class="slider">
    <div class="slides">
        <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80');">
            <div class="slide-content"><h2>Trouvez la maison de vos rêves</h2><p>Le meilleur de l'immobilier en Côte d'Ivoire</p></div>
        </div>
        <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1200&q=80');">
            <div class="slide-content"><h2>Des terrains sécurisés</h2><p>Investissez pour l'avenir dès aujourd'hui</p></div>
        </div>
        <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1200&q=80');">
            <div class="slide-content"><h2>Paiement par Mobile Money</h2><p>Simple, Rapide et Sécurisé</p></div>
        </div>
    </div>
</div>

<div class="search-box">
    <input type="text" id="search" placeholder="Tapez une ville, un quartier ou un type de bien (ex: Cocody studio)...">
</div>

<div class="container">
    <h2 style="color: var(--dark);">Nos Biens Disponibles</h2>
    <div class="grid" id="bienGrid">
        <?php foreach($biens as $b): ?>
        <div class="card" data-search="<?= strtolower($b['titre'].' '.$b['ville'].' '.$b['quartier'].' '.$b['type_bien']) ?>">
            <img src="<?= htmlspecialchars($b['image_principale']) ?>" class="card-img">
            <div class="card-body">
                <div class="card-price"><?= number_format($b['loyer_mensuel'], 0, ',', ' ') ?> FCFA</div>
                <div class="card-title"><?= htmlspecialchars($b['titre']) ?></div>
                <div class="card-location"><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($b['quartier']) ?>, <?= htmlspecialchars($b['ville']) ?></div>
                <a href="https://wa.me/<?= $b['telephone'] ?>?text=Bonjour, je suis intéressé par votre annonce : <?= $b['titre'] ?>" class="btn-contact">
                    <i class="fab fa-whatsapp"></i> Contacter
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<footer>
    <div class="footer-grid">
        <div class="footer-col">
            <h3>IMMO-CASH</h3>
            <p>La première plateforme de gestion immobilière connectée en Afrique de l'Ouest.</p>
        </div>
        <div class="footer-col">
            <h3>Navigation</h3>
            <a href="#">Toutes les annonces</a>
            <a href="#">Comment ça marche ?</a>
            <a href="#">Devenir partenaire</a>
        </div>
        <div class="footer-col">
            <h3>Contact</h3>
            <p><i class="fas fa-phone"></i> +225 XX XX XX XX</p>
            <p><i class="fas fa-envelope"></i> contact@immo-cash.ci</p>
        </div>
    </div>
    <div class="footer-bottom">
        &copy; 2026 Immo-Cash propulsé par <strong>Tech-Pro</strong>. Tous droits réservés.
    </div>
</footer>

<script>
// 1. On récupère les données des biens depuis PHP pour l'IA
const catalogueBiens = <?php echo json_encode($biens); ?>;

// Fonction pour ouvrir/fermer le chat
function toggleChat() {
    const win = document.getElementById('chatWindow');
    if (win.style.display === 'flex') {
        win.style.display = 'none';
    } else {
        win.style.display = 'flex';
    }
}

// Permettre l'envoi avec la touche "Entrée"
document.getElementById('aiInput')?.addEventListener('keypress', function (e) {
    if (e.key === 'Enter') {
        askAI();
    }
});

async function askAI() {
    const input = document.getElementById('aiInput');
    const msgContainer = document.getElementById('chatMsgs');
    const question = input.value;
    
    if (!question.trim()) return;

    // Afficher le message de l'utilisateur
    msgContainer.innerHTML += `<div class="msg-user">${question}</div>`;
    input.value = '';
    msgContainer.scrollTop = msgContainer.scrollHeight;

    // Afficher l'indicateur de chargement
    msgContainer.innerHTML += `<div class="msg-ai" id="loading">L'IA réfléchit...</div>`;
    
    setTimeout(() => {
        const loadingDoc = document.getElementById('loading');
        if (loadingDoc) loadingDoc.remove();
        
        let reponse = "";
        const q = question.toLowerCase();

        // Logique de filtrage par mots-clés
        let suggestion = catalogueBiens.find(bien => {
            if (q.includes("terrain") || q.includes("hectare") || q.includes("lot") || q.includes("terre")) {
                return bien.type_bien.toLowerCase().includes("terrain");
            }
            if (q.includes("maison") || q.includes("villa") || q.includes("appartement") || q.includes("studio")) {
                return !bien.type_bien.toLowerCase().includes("terrain");
            }
            return false;
        });

        // Si aucun mot-clé spécifique, on prend le premier de la liste
        if (!suggestion) suggestion = catalogueBiens[0];

        if (suggestion) {
            const isTerrain = suggestion.type_bien.toLowerCase().includes("terrain");
            const typeLabel = isTerrain ? "ce terrain" : "cette propriété";
            const prixLabel = isTerrain ? "Prix de vente" : "Loyer mensuel";
            
            reponse = `D'après votre recherche, je vous suggère ${typeLabel} à <strong>${suggestion.ville}</strong> (${suggestion.quartier}). <br><br> 
                       📌 <strong>${suggestion.titre}</strong><br>
                       💰 ${prixLabel} : ${new Intl.NumberFormat().format(suggestion.loyer_mensuel)} FCFA.<br><br>
                       Souhaitez-vous contacter le propriétaire ?`;
        } else {
            reponse = "Je suis désolé, je n'ai aucun bien en catalogue actuellement. Revenez plus tard !";
        }

        msgContainer.innerHTML += `<div class="msg-ai">${reponse}</div>`;
        msgContainer.scrollTop = msgContainer.scrollHeight;
    }, 1500);
} // <--- C'est cette accolade qui manquait ! DE RECHERCHE AUTOMATIQUE (Sans bouton)
    document.getElementById('search').addEventListener('input', function(e) {
        let val = e.target.value.toLowerCase();
        let cards = document.querySelectorAll('.card');
        
        cards.forEach(card => {
            let content = card.getAttribute('data-search');
            if(content.includes(val)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
</script>
<div class="ai-chat-trigger" onclick="toggleChat()">
    <i class="fas fa-robot"></i>
</div>

<div class="chat-window" id="chatWindow">
    <div class="chat-header"><i class="fas fa-magic"></i> Assistant IMMO-CASH</div>
    <div class="chat-messages" id="chatMsgs">
        <div class="msg-ai">Bonjour ! Je suis votre assistant IA. Je connais toutes nos résidences. Comment puis-je vous aider ?</div>
    </div>
    <div class="chat-input">
        <input type="text" id="aiInput" placeholder="Posez votre question...">
        <button onclick="askAI()"><i class="fas fa-paper-plane"></i></button>
    </div>
</div>
</body>
</html>