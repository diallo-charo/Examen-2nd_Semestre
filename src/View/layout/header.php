<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="/src/public/assets/favicon.ico">
    <title>BiblioTech</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-amber-100 min-h-screen mx-auto flex flex-col font-sans ">
   <nav class="flex bg-amber-700 p-3 text-white shadow-[0_4px_10px_rgba(0,0,0,0.4)] backdrop-blur-sm">
    <div class="w-full max-w-5xl mx-auto flex justify-between items-center px-3">
    <div>
        <h1 class="font-extrabold text-white-500 p-2 text-xl">
          BiblioTech
        </h1>
    </div>
    <div class=" flex gap-4 font-semibold  text-xm text-gray-200 ">
        <a href="/Livre/liste"  class=" p-2 border-b-2 border-transparent hover:border-white transition">
           Livre
        </a>
        <a href="/Emprunt/liste" class=" p-2 border-b-2 border-transparent hover:border-white transition ">
            Demandes Emprunts
        </a>
        <a href="/Adherent/liste" class=" p-2 border-b-2 border-transparent hover:border-white transition ">
            Adherent
        </a>
    </div>
    <div class="flex items-center gap-4">
        <span class="text-sm font-semibold text-gray-100">
            <?php echo isset($_SESSION['user']) ? $_SESSION['user']->getRole()->value : "USER" ?>
        </span>
        <form action="/security/logout" method="POST">
            <button type="submit"
                    class="bg-amber-900 hover:bg-amber-950 text-white text-sm font-semibold px-3 py-1.5 rounded-lg transition shadow-sm">
                Déconnexion
            </button>
        </form>
    </div>
  </nav>

    <!-- Contenu CENTRAL -->