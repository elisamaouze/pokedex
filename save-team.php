<?php
// Étape 7 : POST save-team.php (le formulaire « Enregistrer l'équipe ») enregistre l'équipe, puis redirige.
// Niveaux : ★ facile, ★★ moyen. Fais les TODO dans l'ordre de leurs numéros (les TODO 3 et 4 sont dans my-teams.php).

require __DIR__ . '/src/db.php';
require __DIR__ . '/src/team.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

$team = getTeam();

// TODO 1 ★ À toi de jouer. Pourquoi, découpage et indices : page de l'étape 7, section « TODO 1 ».
//   - le nom de l'équipe : $_POST['name'], sans les espaces autour ;
//   - si ce nom est vide ou fait plus de 40 caractères, ou si l'équipe est vide :
//     redirige vers my-teams.php?error=1, puis arrête le script.
$name = trim($_POST['name'] ?? ''); // trim enlève les espaces autour : "   " devient ""
// mb_strlen compte les lettres (« É » = 1), strlen compterait les octets (« É » = 2).
// === '' et pas empty() : empty('0') est vrai, une équipe nommée « 0 » serait refusée à tort.
if ($name === '' || mb_strlen($name) > 40 || count($team) === 0) {
    header('Location: my-teams.php?error=1');
    exit; // indispensable : sans exit, le script continuerait et enregistrerait quand même
}

// TODO 2 ★★ À toi de jouer. Pourquoi, découpage et indices : page de l'étape 7, section « TODO 2 ».
//   - avec des requêtes préparées : un INSERT dans team, puis un INSERT dans team_member par Pokémon
//     (team_id, pokemon_id et position, de 1 à 6) ;
//   - puis redirige vers my-teams.php?saved=<l'id de la nouvelle équipe>.
$db = getDb();

// 1. L'équipe elle-même (id et created_at sont remplis par MySQL).
$statement = $db->prepare('INSERT INTO team (name) VALUES (:name)');
$statement->execute(['name' => $name]);
$teamId = (int) $db->lastInsertId(); // l'id que MySQL vient de donner à cette équipe

// 2. Ses membres : une requête préparée UNE fois, exécutée une fois par Pokémon.
$member = $db->prepare('INSERT INTO team_member (team_id, pokemon_id, position) VALUES (:team_id, :pokemon_id, :position)');
foreach ($team as $index => $pokemonId) {
    $member->execute([
        'team_id' => $teamId,
        'pokemon_id' => $pokemonId,
        'position' => $index + 1, // $index commence à 0, la position à 1
    ]);
}

// 3. Post/Redirect/Get : on redirige, pour qu'un F5 sur la page suivante ne renvoie pas le formulaire.
header('Location: my-teams.php?saved=' . $teamId);
exit;
