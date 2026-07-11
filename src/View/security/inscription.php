<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="/src/public/assets/favicon.ico">
    <title>BiblioTech - Inscription</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-amber-100 min-h-screen mx-auto flex flex-col items-center justify-center font-sans px-4 py-10">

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
            Créer un compte
        </h2>
        <?php

            use APP\Config\UtilsFront;

            $errors = $errors ?? [];
        ?>
        <form action="/security/create" method="POST" class="flex flex-col gap-5">

            <!-- Nom -->
            <div class="flex flex-col gap-1">
                <label for="nom" class="text-sm font-semibold text-gray-700">
                    Nom
                </label>
                <input
                    type="text"
                    id="nom"
                    name="nom"
                    placeholder="nom"
                    class="border border-amber-300 rounded-lg px-3 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition"
                >
            </div>
            <?php UtilsFront::showErrors($errors,"nom")?>

            <!-- Prenom -->
            <div class="flex flex-col gap-1">
                <label for="prenom" class="text-sm font-semibold text-gray-700">
                    Prénom
                </label>
                <input
                    type="text"
                    name="prenom"
                    placeholder="Prénom"
                    class="border border-amber-300 rounded-lg px-3 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition"
                >
            </div>
            <?php UtilsFront::showErrors($errors,"prenom")?>

            <!-- Date de naissance -->
            <div class="flex flex-col gap-1">
                <label for="dateNaissance" class="text-sm font-semibold text-gray-700">
                    Date de naissance
                </label>
                <input
                    type="date"
                    name="dateNaissance"
                    class="border border-amber-300 rounded-lg px-3 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition"
                >
            </div>
            <?php UtilsFront::showErrors($errors,"dateNaissance")?>

            <!-- Login -->
            <div class="flex flex-col gap-1">
                <label for="login" class="text-sm font-semibold text-gray-700">
                    Login
                </label>
                <input
                    type="text"
                    name="login"
                    placeholder="diallo"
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
                    name="passWord"
                    placeholder="••••••••"
                    class="border border-amber-300 rounded-lg px-3 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition"
                >
            </div>
            <?php UtilsFront::showErrors($errors,"passWord")?>

            <!-- Bouton inscription -->
            <button
                type="submit"
                value="security/create"
                class="bg-amber-700 hover:bg-amber-800 text-white font-semibold py-2.5 rounded-lg transition shadow-sm mt-2"
            >
                Créer mon compte
            </button>
        </form>

        <!-- Lien vers login -->
        <p class="text-center text-sm text-gray-600 mt-6">
            Déjà un compte ?
            <a href="/security/login" class="text-amber-700 font-semibold hover:text-amber-800 hover:underline transition">
                Se connecter
            </a>
        </p>
    </div>
    <?php if (isset($errors['connexion'])) {
                echo $errors['connexion'];
            } 
        ?>
    <p class="text-amber-700 text-xs mt-6">
        &copy; 2026 BiblioTech - École E221
    </p>

</body>
</html>