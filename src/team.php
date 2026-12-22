<?php
// Étape 6 : les règles de l'équipe, vérifiées par le serveur. Ce sont les règles de lundi, en PHP.
// Niveaux : ★ facile, ★★ moyen. Fais les TODO dans l'ordre de leurs numéros (les TODO 1 et 2 sont dans api/team.php).

const TEAM_MAX = 6;

/**
 * Fourni : l'équipe rangée dans la session, les id dans l'ordre où ils ont été ajoutés.
 * Une session vide donne une équipe vide.
 *   [7, 25, 133]
 *
 * @return int[]
 */
function getTeam(): array
{
    return $_SESSION['team'] ?? [];
}

/**
 * ★ findPokemonName : le nom français d'un Pokémon, ou null si cet id n'existe pas.
 *
 * Reçoit : la connexion PDO et l'id d'un Pokémon.
 *   25
 * Renvoie : son nom, ou null.
 *   findPokemonName($db, 25) renvoie "Pikachu", findPokemonName($db, 999) renvoie null.
 * Règles :
 *   - l'id vient de l'utilisateur : une requête préparée, l'id ne va jamais dans le texte du SQL.
 */
function findPokemonName(PDO $db, int $id): ?string
{
    // Requête préparée : :id est une case à remplir, l'id de l'utilisateur ne touche jamais le texte du SQL.
    $statement = $db->prepare('SELECT name FROM pokemon WHERE id = :id');
    $statement->execute(['id' => $id]);
    // fetchColumn lit une seule valeur (le nom), ou false si aucune ligne ne correspond.
    $name = $statement->fetchColumn();
    return $name === false ? null : $name;
}

/**
 * ★ et ★★ addToTeam : ajoute un Pokémon à l'équipe de la session, si les règles le permettent.
 *
 * Reçoit : la connexion PDO et l'id d'un Pokémon.
 *   7
 * Renvoie : un résultat ['ok' => …, 'message' => …], avec les messages de lundi.
 *   ★  id inconnu : ['ok' => false, 'message' => "Ce Pokémon n'existe pas."] ;
 *   ★★ déjà dans l'équipe : ['ok' => false, 'message' => "Carapuce est déjà dans votre équipe."] ;
 *   ★★ équipe pleine (TEAM_MAX) : ['ok' => false, 'message' => "Équipe complète (6/6) : retirez un Pokémon depuis Mon équipe."] ;
 *   ★  sinon : ajoute l'id à la fin de l'équipe, dans $_SESSION['team'], et renvoie
 *      ['ok' => true, 'message' => "Carapuce rejoint votre équipe !"].
 * Règles :
 *   - l'équipe de la session ne change que si l'ajout réussit.
 *
 * @return array{ok: bool, message: string}
 */
function addToTeam(PDO $db, int $id): array
{
    // ★ 1. Le Pokémon doit exister (et on a besoin de son nom pour les messages).
    $name = findPokemonName($db, $id);
    if ($name === null) {
        return ['ok' => false, 'message' => "Ce Pokémon n'existe pas."];
    }

    // ★★ 2. Les deux règles de lundi. Chaque return arrête la fonction : l'équipe ne change pas.
    $team = getTeam();
    if (in_array($id, $team, true)) { // true : comparaison stricte, 25 n'est pas égal à "25"
        return ['ok' => false, 'message' => "$name est déjà dans votre équipe."];
    }
    if (count($team) >= TEAM_MAX) {
        return ['ok' => false, 'message' => 'Équipe complète (' . TEAM_MAX . '/' . TEAM_MAX . ') : retirez un Pokémon depuis Mon équipe.'];
    }

    // ★ 3. Tout est bon : on ajoute à la fin et on range l'équipe dans la session.
    $team[] = $id;
    $_SESSION['team'] = $team;
    return ['ok' => true, 'message' => "$name rejoint votre équipe !"]; // guillemets doubles : $name est remplacé par le nom
}

/**
 * ★ removeFromTeam : retire un Pokémon de l'équipe de la session.
 *
 * Reçoit : l'id d'un Pokémon.
 *   25
 * Fait : retire cet id de $_SESSION['team'], sans changer l'ordre des autres.
 *   [7, 25, 133] devient [7, 133].
 * Règles :
 *   - un Pokémon absent de l'équipe ne change rien ;
 *   - le tableau rangé dans la session reste une vraie liste (0, 1, 2…), sans trou dans les index.
 */
function removeFromTeam(int $id): void
{
    // array_filter garde tous les id sauf celui-ci, mais laisse des trous dans les index ([0 => 7, 2 => 133]).
    // array_values renumérote (0, 1, 2…) : sinon json_encode enverrait un objet {"0":7,"2":133} au lieu d'une liste.
    $_SESSION['team'] = array_values(array_filter(getTeam(), fn (int $teamId) => $teamId !== $id));
}
