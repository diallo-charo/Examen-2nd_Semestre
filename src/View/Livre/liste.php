 <?php   
    $livres = $livres ?? [];
    

 ?>
 
 <main class="flex-1 w-full max-w-6xl mx-auto px-4 py-8">
 
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-amber-800">
                Liste des livres
            </h2>
            <a href= "/Livre/form" class="bg-amber-700 hover:bg-amber-800 text-white font-semibold px-4 py-2 rounded-lg transition shadow-sm">
                + Ajouter un livre
            </a>
        </div>
 
        <div class="bg-white rounded-xl shadow-[0_4px_15px_rgba(0,0,0,0.1)] overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-amber-700 text-white">
                    <tr>
                        <th class="px-4 py-3 text-sm font-semibold">ISBN</th>
                        <th class="px-4 py-3 text-sm font-semibold">Titre</th>
                        <th class="px-4 py-3 text-sm font-semibold">Auteur</th>
                        <th class="px-4 py-3 text-sm font-semibold">Année pub.</th>
                        <th class="px-4 py-3 text-sm font-semibold text-center">Qté totale</th>
                        <th class="px-4 py-3 text-sm font-semibold text-center">Qté empruntée</th>
                        <th class="px-4 py-3 text-sm font-semibold text-center">Qté dispo</th>
                        <!-- <th class="px-4 py-3 text-sm font-semibold text-center">Actions</th> -->
                    </tr>
                </thead>
                <tbody class="divide-y divide-amber-100">
 
                    <!-- Exemple de ligne 1 -->
                     <?php foreach ($livres as $livre) :?>
                    <tr class="hover:bg-amber-50 transition">
                        <td class="px-4 py-3 text-sm text-gray-700"><?php echo $livre->getIsbn() ?></td>
                        <td class="px-4 py-3 text-sm font-semibold text-gray-800"><?php echo $livre->getTitre() ?></td>
                        <td class="px-4 py-3 text-sm text-gray-700"><?php echo $livre->getAuteur() ?></td>
                        <td class="px-4 py-3 text-sm text-gray-700"><?php echo $livre->getDatePub() ?></td>
                        <td class="px-4 py-3 text-sm text-gray-700 text-center"><?php echo $livre->getQuantiteTotal() ?></td>
                        <td class="px-4 py-3 text-sm text-gray-700 text-center"><?php echo $livre->getQuantiteEmprunt() ?></td>
                        <td class="px-4 py-3 text-sm text-center">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                <?php echo $livre->quantiteDisponible() ?>
                            </span>
                        </td>
                        <!-- <td class="px-4 py-3 text-sm text-center">
                            <div class="flex gap-2 justify-center">
                                <a href="/livre/edit/1" class="text-amber-700 hover:text-amber-900 font-medium hover:underline transition">
                                    Modifier
                                </a>
                                 <form action="/livre/delete/1" method="POST" onsubmit="return confirm('Supprimer ce livre ?');">
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium hover:underline transition">
                                        Supprimer
                                    </button>
                                </form> 
                            </div>
                        </td> -->
                    </tr>
                    <?php endforeach ?>
 
                    <!-- Exemple de ligne 2 -->
 
                    <!-- Etat vide (a retirer / conditionner toi-meme en PHP si la liste est vide) -->
                    <!--
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                            Aucun livre enregistré pour le moment.
                        </td>
                    </tr>
                    -->
 
                </tbody>
            </table>
        </div>
 
    </main>