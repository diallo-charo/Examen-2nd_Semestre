

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="/src/public/assets/favicon.ico">
    <title>BiblioTech - Connexion</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<?php

use APP\Config\UtilsFront;

    $errors = $errors ?? [];
    var_dump($errors);
?>
<body class="bg-amber-100 min-h-screen mx-auto flex flex-col items-center justify-center font-sans px-4">

    <!-- Logo -->
    <div class="mb-8 text-center">
        <h1 class="font-extrabold text-amber-800 text-3xl">
            BiblioTech
        </h1>
        <p class="text-amber-700 text-sm mt-1">Gestion de bibliothèque</p>
    </div>

    <!-- Carte du formulaire -->
    <div class="bg-white w-full max-w-sm rounded-xl shadow-[0_4px_15px_rgba(0,0,0,0.15)] p-8">
        <h2 class="text-xl font-bold text-amber-800 mb-6 text-center">
            Connexion
        </h2>

        <form action="/security/login" method="POST" class="flex flex-col gap-5">

            <!-- Email / Identifiant -->
            <div class="flex flex-col gap-1">
                <label for="email" class="text-sm font-semibold text-gray-700">
                    Adresse e-mail
                </label>
                <input
                    type="email"
                    name="login"
                    placeholder="exemple@bibliotech.com"
                    class="border border-amber-300 rounded-lg px-3 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition"
                >
            </div>
            <?php UtilsFront::showErrors($errors,"login")?>

            <!-- Mot de passe -->
            <div class="flex flex-col gap-1">
                <label for="passWord" class="text-sm font-semibold text-gray-700">
                    Mot de passe
                </label>
                <input
                    type="password"
                    id="passWord"
                    name="passWord"
                    placeholder="••••••••"
                    class="border border-amber-300 rounded-lg px-3 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition"
                >
            </div>
            <?php UtilsFront::showErrors($errors,"passWord")?>
            <p class="text-red-600 text-center">
            <?php if (isset($errors['connexion'])) {
                    echo $errors['connexion'];
                } 
            ?>
            </p>

            <!-- Bouton de connexion -->
            <button
                type="submit"
                class="bg-amber-700 hover:bg-amber-800 text-white font-semibold py-2.5 rounded-lg transition shadow-sm mt-2"
            >
                Se connecter
            </button>
        </form>
         <!-- Lien vers inscription -->
        <p class="text-center text-sm text-gray-600 mt-6">
            Pas encore de compte ?
            <a href="/security/inscription" class="text-amber-700 font-semibold hover:text-amber-800 hover:underline transition">
                S'inscrire
            </a>
        </p>
    </div>

    <p class="text-amber-700 text-xs mt-6">
        &copy; 2026 BiblioTech - École E221
    </p>

</body>
</html>