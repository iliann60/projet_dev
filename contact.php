<?php 
include('includes/db.php'); 

$confirmation= "";
$estimation= 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom= $_POST['nom'];
    $email= $_POST['email'];
    $usage= $_POST['usage'];
    $message_client= $_POST['message'];

    if ($usage == "Bureautique") {
        $estimation= 500;
    } elseif ($usage == "Gaming") {
        $estimation= 1200;
    } else {
        $estimation= 2000;
    }

    $sql= "INSERT INTO message (nom_client, email_client, sujet, contenu) VALUES (?, ?, ?, ?)";
    $stmt= $db->prepare($sql);
    $stmt->execute([$nom, $email, $usage, $message_client]);

    $confirmation= "Merci $nom, votre demande pour un PC $usage a bien été reçue. Estimation : $estimation €.";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contact | D-HARDWARE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #020617; color: white; font-family: sans-serif; }
        .input-dark { background: #0f172a; border: 1px solid #1e293b; color: white; padding: 12px; border-radius: 8px; width: 100%; }
    </style>
</head>
<body class="p-10">

<nav class="mb-20 flex justify-between items-center max-w-6xl mx-auto">
    <a href="index.html" class="text-2xl font-bold">D-<span class="text-cyan-400">HARDWARE</span></a>
    <div class="flex items-center space-x-6 text-[10px] font-black uppercase tracking-widest">
        <a href="index.html" class="hover:text-cyan-400 transition-all">Accueil</a>
        <a href="boutique.php" class="hover:text-cyan-400 transition-all">Boutique</a>
        <a href="services.html" class="hover:text-cyan-400 transition-all">Services</a>
        <a href="devis.html" class="hover:text-cyan-400 transition-all">Devis</a>
        <a href="equipe.html" class="hover:text-cyan-400 transition-all">Équipe</a>
        <a href="panier.html" class="hover:text-cyan-400 transition-all">Panier</a>
        <a href="contact.php" class="ml-4 px-4 py-2 bg-cyan-500 text-slate-950 rounded-lg hover:bg-white transition-all">Contact</a>
    </div>
</nav>

    <main class="max-w-2xl mx-auto bg-slate-900 p-8 rounded-3xl border border-slate-800">
        <h1 class="text-3xl font-bold mb-6">Contact & <span class="text-cyan-400">Devis Rapide</span></h1>

        <?php if($confirmation): ?>
            <div class="bg-cyan-500/10 border border-cyan-500 text-cyan-400 p-4 rounded-xl mb-6">
                <?php echo $confirmation; ?>
            </div>
        <?php endif; ?>

        <form action="contact.php" method="POST" class="space-y-4">
            <div>
                <label>Nom complet</label>
                <input type="text" name="nom" class="input-dark" required>
            </div>

            <div>
                <label>Email</label>
                <input type="email" name="email" class="input-dark" required>
            </div>

            <div>
                <label>Type de configuration souhaitée</label>
                <select name="usage" class="input-dark">
                    <option value="Bureautique">Bureautique (Simple)</option>
                    <option value="Gaming">Gaming (Performance)</option>
                    <option value="Pro">Montage / Pro (Extrême)</option>
                </select>
            </div>

            <div>
                <label>Votre message</label>
                <textarea name="message" rows="4" class="input-dark"></textarea>
            </div>

            <button type="submit" class="w-full bg-cyan-500 text-slate-950 font-bold py-4 rounded-xl hover:bg-white transition-all">
                ENVOYER LA DEMANDE
            </button>
        </form>
    </main>

</body>
</html>