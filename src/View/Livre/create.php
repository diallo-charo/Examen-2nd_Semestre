<!-- Contenu CENTRAL -->
<?php

use APP\Config\UtilsFront;

$errors = $errors ?? [];
$old = $old ?? [];    
// var_dump($errors);
?>

<main class="flex-1 w-full max-w-2xl mx-auto px-4 py-10">
 
        <div class="flex items-center gap-3 mb-6">
            <a href="/Livre/liste" class="text-amber-700 hover:text-amber-900 font-semibold transition">
                &larr; Retour
            </a>
        </div>
 
        <div class="bg-white rounded-xl shadow-[0_4px_15px_rgba(0,0,0,0.1)] p-8">
            <h2 class="text-xl font-bold text-amber-800 mb-6 text-center">
                Ajouter un livre
            </h2>
 
            <form action="/Livre/create" method="POST" class="flex flex-col gap-5">
 
                <!-- ISBN -->
                <div class="flex flex-col gap-1">
                    <label for="isbn" class="text-sm font-semibold text-gray-700">
                        ISBN
                    </label>
                    <input
                        type="text"
                        id="isbn"
                        name="isbn"
                        placeholder="978-2-1234-5678-9"
                        class="border border-amber-300 rounded-lg px-3 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition"
                        value="<?php UtilsFront::returnOld($old,"isbn") ;?>"
                    >
                    <?php UtilsFront::showErrors($errors,"isbn")?>
                </div>
 
                <!-- Titre -->
                <div class="flex flex-col gap-1">
                    <label for="titre" class="text-sm font-semibold text-gray-700">
                        Titre
                    </label>
                    <input
                        type="text"
                        name="titre"
                        placeholder="Le Petit Prince"
                        class="border border-amber-300 focus:ring-amber-500 focus:border-amber-500 rounded-lg px-3 py-2 text-gray-800 focus:outline-none focus:ring-2   transition
                        <?php UtilsFront::checkAndColorBorder($errors,"titre")?>"
                        value=" <?php UtilsFront::returnOld($old,"titre"); ?> "
                    >
                    <?php UtilsFront::showErrors($errors,"titre")?>
                </div>
 
                <!-- Auteur -->
                <div class="flex flex-col gap-1">
                    <label for="auteur" class="text-sm font-semibold text-gray-700">
                        Auteur
                    </label>
                    <input
                        type="text"
                        name="auteur"
                        placeholder="Antoine de Saint-Exupéry"
                        class="border border-amber-300 rounded-lg px-3 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition"
                        value="<?php UtilsFront::returnOld($old,"auteur") ;?>"
                    >
                    <?php UtilsFront::showErrors($errors,"auteur")?>
                </div>
 
                <!-- Date de publication -->
                <div class="flex flex-col gap-1">
                    <label for="datePub" class="text-sm font-semibold text-gray-700">
                        Date de publication
                    </label>
                    <input
                        type="date"
                        id="datePub"
                        name="datePub"
                        min="1000-01-01"
                        max="2026-12-31"
                        placeholder="1943-04-05"
                        value="<?php UtilsFront::returnOld($old,"datePub") ;?>"
                        class="border border-amber-300 rounded-lg px-3 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition"
                    >
                    <?php UtilsFront::showErrors($errors,"datePub")?>
                </div>
 
                <!-- Quantite totale -->
                <div class="flex flex-col gap-1">
                    <label for="quantiteTotal" class="text-sm font-semibold text-gray-700">
                        Quantité totale
                    </label>
                    <input
                        type="number"
                        id="quantiteTotal"
                        name="quantiteTotal"
                        min="0"
                        placeholder="10"
                        value="<?php UtilsFront::returnOld($old,"quantiteTotal") ;?>"
                        class="border border-amber-300 rounded-lg px-3 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition"
                    >
                    <?php UtilsFront::showErrors($errors,"quantiteTotal")?>
                </div>
 
                <!-- Boutons -->
                <div class="flex gap-3 mt-2">
                    <a href="/Livre/liste"
                       class="flex-1 text-center border border-amber-300 text-amber-700 font-semibold py-2.5 rounded-lg hover:bg-amber-50 transition">
                        Annuler
                    </a>
                    <button
                        type="submit"
                        class="flex-1 bg-amber-700 hover:bg-amber-800 text-white font-semibold py-2.5 rounded-lg transition shadow-sm"
                    >
                        Enregistrer
                    </button>
                </div>
 
            </form>
        </div>
 
    </main>