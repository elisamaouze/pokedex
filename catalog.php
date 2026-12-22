<?php
// ==================================================
// ÉTAPE 4 : UNE PREMIÈRE PAGE PHP
// ==================================================

// Définition du titre de la page
$pageTitle = 'Catalogue';

// Étape 5 : les 151 Pokémon viennent maintenant de la base, plus d'un tableau écrit à la main.
require __DIR__ . '/src/db.php';      // getDb() : la connexion à MySQL
require __DIR__ . '/src/pokemon.php'; // findAllPokemons() : lit la table pokemon
$pokemons = findAllPokemons(getDb());

// TODO 4 : Inclusion de l'en-tête
// require permet d'inclure un fichier PHP.
// __DIR__ représente le dossier actuel.
require __DIR__ . '/partials/header.php';

?>

<!-- TODO 1 : Compter les Pokémon -->
<!-- count() compte le nombre d'éléments du tableau -->
<p class="status">
    <?= count($pokemons) ?> Pokémon
</p>

<!-- TODO 2 : Afficher une carte pour chaque Pokémon -->
<ul class="grid">

    <?php
    // foreach parcourt chaque Pokémon du tableau.
    // $pokemon représente le Pokémon actuel.
    foreach ($pokemons as $pokemon) {
    ?>

        <li>
            <div class="card">

                <!-- TODO 3 : Afficher le numéro sur 3 chiffres -->
                <!-- str_pad ajoute des zéros à gauche -->
                <span class="card-number">
                    #<?= str_pad((string) $pokemon['id'], 3, '0', STR_PAD_LEFT) ?>
                </span>

                <!-- Afficher automatiquement l'image du Pokémon -->
                <img
                    class="card-image"
                    src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/<?= $pokemon['id'] ?>.png"
                    alt="<?= htmlspecialchars($pokemon['name']) ?>"
                    width="72"
                    height="72"
                >

                <!-- Afficher le nom du Pokémon -->
                <span class="card-name">
                    <?= htmlspecialchars($pokemon['name']) ?>
                </span>

            </div>
        </li>

    <?php
    // Fin de la boucle foreach
    }
    ?>

</ul>

<?php
// TODO 5 : Inclusion du pied de page
require __DIR__ . '/partials/footer.php';
?>
