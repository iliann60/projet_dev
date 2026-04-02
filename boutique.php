<?php 
include('includes/db.php'); 

// On récupère tous les produits
$requete= $db->query("SELECT * FROM produit");
$produits= $requete->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Boutique | D-HARDWARE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body { background-color: #020617; color: white; font-family: sans-serif; }
        .card-hardware { background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="bg-[#020617] text-white p-6">
    <nav class="mb-20 flex justify-between items-center max-w-6xl mx-auto">
        <a href="index.html" class="text-2xl font-bold">D-<span class="text-cyan-400">HARDWARE</span></a>
        <div class="flex items-center space-x-6 text-[10px] font-black uppercase tracking-widest">
            <a href="index.html">Accueil</a>
            <a href="boutique.php" class="text-cyan-400">Boutique</a>
            <a href="services.html">Services</a>
            <a href="devis.html">Devis</a>
            <a href="equipe.html">Équipe</a>
            <a href="panier.html">Panier</a>
            <a href="contact.php" class="ml-4 px-4 py-2 bg-cyan-500 text-slate-950 rounded-lg">Contact</a>
        </div>
    </nav>

<main class="container mx-auto py-20 px-6">
    <h1 class="text-4xl font-black mb-12 uppercase tracking-widest text-center">Catalogue <span class="text-cyan-400">Premium</span></h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <?php foreach($produits as $p): ?>
        <div class="card-hardware p-6 rounded-3xl hover:border-cyan-400 transition-all" data-aos="fade-up">
            <img src="assets/images/<?php echo $p['image']; ?>" class="w-full h-48 object-contain mb-6">
            <h2 class="text-xl font-bold mb-2"><?php echo $p['nom_prod']; ?></h2>
            <p class="text-slate-400 text-sm mb-4"><?php echo $p['description']; ?></p>
            <div class="flex justify-between items-center">
                <span class="text-2xl font-black text-cyan-400"><?php echo $p['prix']; ?>€</span>
                <button onclick="ajouterAuPanier(<?php echo $p['id_prod']; ?>, '<?php echo $p['nom_prod']; ?>', <?php echo $p['prix']; ?>)" class="bg-white text-slate-950 px-4 py-2 rounded-lg font-bold text-xs uppercase">
                    Ajouter
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</main>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init();

    // Petite fonction JS pour le panier (Bonus LocalStorage)
    function ajouterAuPanier(id, nom, prix) {
        let panier= JSON.parse(localStorage.getItem('panier')) || [];
        panier.push({id: id, nom: nom, prix: prix});
        localStorage.setItem('panier', JSON.stringify(panier));
        alert(nom + " ajouté au panier !");
    }
</script>

</body>
</html>