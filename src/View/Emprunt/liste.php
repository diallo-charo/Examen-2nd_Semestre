
    <!-- Contenu CENTRAL -->
    <main class="flex-1 w-full max-w-5xl mx-auto px-4 py-8">
    
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-amber-800">
                Demandes d'emprunt
            </h2>
        </div>

        <!-- Filtre par statut -->
        <div class="flex gap-3 mb-6">
            <a href="/emprunt/liste"
               class="px-4 py-2 rounded-lg text-sm font-semibold border-2 border-amber-700 bg-amber-700 text-white transition">
                Tous
            </a>
            <a href="/emprunt/liste?statu=ATTENTE"
               class="px-4 py-2 rounded-lg text-sm font-semibold border-2 border-amber-400 text-amber-700 hover:bg-amber-200 transition">
                En attente
            </a>
            <a href="/emprunt/liste?statu=ACCEPTER"
               class="px-4 py-2 rounded-lg text-sm font-semibold border-2 border-green-500 text-green-700 hover:bg-green-100 transition">
                Acceptées
            </a>
            <a href="/emprunt/liste?statu=REFUSER"
               class="px-4 py-2 rounded-lg text-sm font-semibold border-2 border-red-400 text-red-600 hover:bg-red-100 transition">
                Refusées
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-[0_4px_15px_rgba(0,0,0,0.1)] overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-amber-700 text-white">
                    <tr>
                        <th class="px-4 py-3 text-sm font-semibold">Adhérent</th>
                        <th class="px-4 py-3 text-sm font-semibold">Livre(s)</th>
                        <th class="px-4 py-3 text-sm font-semibold">Date emprunt</th>
                        <th class="px-4 py-3 text-sm font-semibold">Date retour</th>
                        <th class="px-4 py-3 text-sm font-semibold text-center">Statut</th>
                        <th class="px-4 py-3 text-sm font-semibold text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-amber-100" id="tableau-body">
                <?php
                    // Vérification si la variable $emprunts est définie et non vide
                    $emprunts = $emprunts ?? [];
                    // var_dump($emprunts); // Affiche le contenu de $emprunts pour le débogage
                ?>
                    <!-- Ligne exemple 1 : ATTENTE -->
                     <?php  if (!empty($emprunts)) : ?>
                     <?php foreach ($emprunts as $emprunt) :?>
                    <tr class="hover:bg-amber-50 transition demande-row" data-statu="ATTENTE">
                        <td class="px-4 py-3 text-sm font-semibold text-gray-800"><?php echo $emprunt->getUser()->getNom() ?></td>
                        <td class="px-4 py-3 text-sm text-gray-700"><?php echo $emprunt->getLivre()->getTitre() ?></td>
                        <td class="px-4 py-3 text-sm text-gray-700"> <?php echo $emprunt->getDateEmprunt() ?></td>
                        <td class="px-4 py-3 text-sm text-gray-700"> <?php echo $emprunt->getDateRetour() ?></td>
                        <td class="px-4 py-3 text-sm text-center">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                <?= $emprunt->getStatu() ?>
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-center">
                            <div class="flex gap-2 justify-center">
                                <form action="/emprunt/accepter/1" method="POST">
                                    <button type="submit" class="text-green-600 hover:text-green-800 font-medium hover:underline transition">
                                        Accepter
                                    </button>
                                </form>
                                <form action="/emprunt/refuser/1" method="POST">
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium hover:underline transition">
                                        Refuser
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>

                    <!-- Ligne exemple 2 : ACCEPTER -->
                    <tr class="hover:bg-amber-50 transition demande-row" data-statu="ACCEPTER">
                        <td class="px-4 py-3 text-sm font-semibold text-gray-800">Ndiaye Fatou</td>
                        <td class="px-4 py-3 text-sm text-gray-700">1984, Le Hobbit</td>
                        <td class="px-4 py-3 text-sm text-gray-700">10/06/2026</td>
                        <td class="px-4 py-3 text-sm text-gray-700">24/06/2026</td>
                        <td class="px-4 py-3 text-sm text-center">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                ACCEPTÉE
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-center text-gray-400 italic text-xs">
                            —
                        </td>
                    </tr>

                    <!-- Ligne exemple 3 : REFUSER -->
                    <tr class="hover:bg-amber-50 transition demande-row" data-statu="REFUSER">
                        <td class="px-4 py-3 text-sm font-semibold text-gray-800">Sow Ibrahim</td>
                        <td class="px-4 py-3 text-sm text-gray-700">Les Misérables</td>
                        <td class="px-4 py-3 text-sm text-gray-700">05/06/2026</td>
                        <td class="px-4 py-3 text-sm text-gray-700">19/06/2026</td>
                        <td class="px-4 py-3 text-sm text-center">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-600">
                                REFUSÉE
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-center text-gray-400 italic text-xs">
                            —
                        </td>
                    </tr>

                    <!-- Etat vide (à conditionner en PHP)
                    <tr id="ligne-vide" class="hidden">
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                            Aucune demande pour ce statut.
                        </td>
                    </tr>
                    -->

                </tbody>
            </table>
        </div>

    </main>
