<?php
session_start();
include('includes/db.php');

// 1. GESTION DE LA CONNEXION
$erreur= "";
if (isset($_POST['login'])) {
    $user= $_POST['identifiant'];
    $mdp= $_POST['mdp'];

    // On vérifie les identifiants (Remplace par ce que tu veux)
    if ($user == "admin" && $mdp == "1009") {
        $_SESSION['admin_auth']= true;
    } else {
        $erreur= "Identifiants incorrects !";
    }
}

// 2. GESTION DE LA DÉCONNEXION
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin | D-HARDWARE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #020617; color: white; font-family: sans-serif; }
        .admin-card { background: rgba(15, 23, 42, 0.8); border: 1px solid #1e293b; border-radius: 24px; }
    </style>
</head>
<body class="p-6">

    <?php if (!isset($_SESSION['admin_auth'])): ?>
        <div class="flex items-center justify-center min-h-screen">
            <div class="admin-card p-10 w-full max-w-sm">
                <h1 class="text-2xl font-black mb-6 text-center italic">ACCÈS <span class="text-cyan-400">ADMIN</span></h1>
                
                <?php if($erreur): ?>
                    <p class="text-red-400 text-xs mb-4 text-center font-bold uppercase"><?php echo $erreur; ?></p>
                <?php endif; ?>

                <form method="POST" class="space-y-4">
                    <input type="text" name="identifiant" placeholder="Identifiant" class="w-full p-4 rounded-xl bg-slate-800 border border-slate-700 text-sm" required>
                    <input type="password" name="mdp" placeholder="Mot de passe" class="w-full p-4 rounded-xl bg-slate-800 border border-slate-700 text-sm" required>
                    <button type="submit" name="login" class="w-full bg-cyan-500 text-slate-950 font-black py-4 rounded-xl uppercase text-xs tracking-widest hover:bg-white transition-all">
                        Se connecter
                    </button>
                </form>
                <p class="mt-6 text-center text-[10px] text-slate-600 uppercase tracking-widest underline"><a href="index.html">Retour au site</a></p>
            </div>
        </div>

    <?php else: ?>
        <header class="flex justify-between items-center mb-12 max-w-6xl mx-auto">
            <div>
                <h1 class="text-3xl font-black italic">PANNEAU <span class="text-cyan-400">ADMIN</span></h1>
                <p class="text-slate-500 text-xs uppercase tracking-widest font-bold">Connecté en tant que DUONG Ilian</p>
            </div>
            <div class="space-x-4">
                <a href="index.html" class="text-xs font-bold uppercase hover:text-cyan-400 transition-all">Site Public</a>
                <a href="?logout=1" class="px-6 py-2 bg-red-500/10 text-red-500 border border-red-500/20 rounded-lg text-xs font-bold uppercase hover:bg-red-500 hover:text-white transition-all">Déconnexion</a>
            </div>
        </header>

        <main class="max-w-6xl mx-auto admin-card overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-800/50 text-cyan-400 text-[10px] uppercase font-black tracking-widest">
                    <tr>
                        <th class="p-6">Date</th>
                        <th class="p-6">Client</th>
                        <th class="p-6">Email</th>
                        <th class="p-6">Usage</th>
                        <th class="p-6">Message</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    <?php
                    $requete= $db->query("SELECT * FROM message ORDER BY date_envoi DESC");
                    while($m= $requete->fetch()):
                    ?>
                    <tr class="hover:bg-slate-800/30 transition-all">
                        <td class="p-6 text-slate-500 text-sm"><?php echo date('d/m H:i', strtotime($m['date_envoi'])); ?></td>
                        <td class="p-6 font-bold"><?php echo $m['nom_client']; ?></td>
                        <td class="p-6 text-cyan-400 text-sm"><?php echo $m['email_client']; ?></td>
                        <td class="p-6"><span class="bg-slate-800 px-3 py-1 rounded-md text-[10px]"><?php echo $m['sujet']; ?></span></td>
                        <td class="p-6 text-slate-400 italic text-sm">"<?php echo $m['contenu']; ?>"</td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </main>
    <?php endif; ?>

</body>
</html>