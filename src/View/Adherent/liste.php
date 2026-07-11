
    <!-- Contenu CENTRAL -->
    <main class="flex-1 w-full max-w-5xl mx-auto px-4 py-8">
        <?php
            $adherents = $adherents ?? [];
        ?>
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-amber-800">
                Liste des adhérents
            </h2>
        </div>

        <div class="bg-white rounded-xl shadow-[0_4px_15px_rgba(0,0,0,0.1)] overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-amber-700 text-white">
                    <tr>
                        <th class="px-4 py-3 text-sm font-semibold">Nom</th>
                        <th class="px-4 py-3 text-sm font-semibold">Prenom</th>
                        <th class="px-4 py-3 text-sm font-semibold">Login</th>
                        <th class="px-4 py-3 text-sm font-semibold">Date de naissance</th>
                        <th class="px-4 py-3 text-sm font-semibold text-center">Rôle</th>
                        <th class="px-4 py-3 text-sm font-semibold text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-amber-100">
                    <!-- Ligne exemple 1 -->
                     <?php if (!empty($adherents)) : ?>
                     <?php foreach ($adherents as $adherent) :?>
                    <tr class="hover:bg-amber-50 transition">
                        <td class="px-4 py-3 text-sm font-semibold text-gray-800"><?php echo $adherent->getNom(); ?></td>
                        <td class="px-4 py-3 text-sm font-semibold text-gray-800"><?php echo $adherent->getPrenom() ?></td>
                        <td class="px-4 py-3 text-sm text-gray-700"><?php echo $adherent->getLogin(); ?></td>
                        <td class="px-4 py-3 text-sm text-gray-700"><?php echo $adherent->getDateNaissance(); ?></td>
                        <td class="px-4 py-3 text-sm text-center">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                ADHÉRENT
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-center">
                            <div class="flex gap-2 justify-center">
                                <a href="/adherent/edit/1" class="text-amber-700 hover:text-amber-900 font-medium hover:underline transition">
                                    Modifier
                                </a>
                                <form action="/adherent/delete/1" method="POST" onsubmit="return confirm('Supprimer cet adhérent ?');">
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium hover:underline transition">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>

                    
                    <?php if (empty($adherents)) : ?>
                        <?php echo '<tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                            Aucun adhérent enregistré pour le moment.
                        </td>
                        </tr>'; ?>
                    <?php endif; ?>

                </tbody>
            </table>
        </div>

    </main>