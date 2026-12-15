<?php
// Étape 5 ★★★ (bonus) : GET api/pokemon.php?id=25 donne un seul Pokémon propre, en JSON.
//   Réponses : 400 si l'id manque ou n'est pas un nombre entier, 404 si aucun Pokémon n'a cet id.

require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/json.php';
require __DIR__ . '/../src/pokemon.php';

// TODO 5 ★★★ À toi de jouer. Pourquoi, découpage et indices : page de l'étape 5, section « TODO 5 ».
// 1. Vérifier que l'identifiant est présent et qu'il s'agit d'un entier.
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// 2. Si l'identifiant est absent ou invalide, renvoyer une erreur 400.
if ($id === null || $id === false) {
    sendJson(['error' => 'Identifiant manquant ou invalide.'], 400);
}

// 3. Récupérer le Pokémon dans la base de données.
$pokemon = findPokemon(getDb(), $id);

// 4. Si le Pokémon n'existe pas, renvoyer une erreur 404.
if ($pokemon === null) {
    sendJson(['error' => 'Pokémon introuvable.'], 404);
}

// 5. Renvoyer le Pokémon au format JSON.
sendJson($pokemon);
