
// Étape 1 : récupérer les Pokémon et transformer les données brutes en objets propres.

// L'adresse du jeu de données.
const DATA_URL = 'https://mickaellambert-training.github.io/pokedex-data/';

// Les libellés français des statistiques.
const STAT_LABELS = {
  hp: 'PV',
  attack: 'ATQ',
  defense: 'DÉF',
  'special-attack': 'ATQ SPÉ',
  'special-defense': 'DÉF SPÉ',
  speed: 'VIT',
};

// ---------- ★ Les petites transformations ----------

// Le numéro du Pokémon sur trois chiffres.
function formatNumber(id) {
  return String(id).padStart(3, "0");
}

// Le nom français du Pokémon.
function getFrenchName(names) {
  const frenchName = names.find(item => item.language === "fr");
  return frenchName ? frenchName.name : "";
}

// L'adresse de l'illustration officielle.
function getImage(sprites) {
  return sprites.other["official-artwork"].front_default;
}

// ---------- ★★ Une fonction par champ ----------

// La taille en mètres.
function formatHeight(decimeters) {
  return (decimeters / 10).toFixed(1).replace(".", ",") + " m";
}

// Le poids en kilos.
function formatWeight(hectograms) {
  return (hectograms / 10).toFixed(1).replace(".", ",") + " kg";
}

// La description française la plus récente.
function getDescription(descriptions) {
  const frenchDescriptions = descriptions.filter(
    item => item.language === "fr"
  );

  if (frenchDescriptions.length === 0) return "";

  const latestDescription =
    frenchDescriptions[frenchDescriptions.length - 1];

  return latestDescription.flavor_text
    .replace(/[\n\f]/g, " ")
    .replace(/\s+/g, " ")
    .trim();
}

// Les types du Pokémon avec leur nom français.
function getTypes(rawTypes, typesList) {
  return rawTypes.map(item => {
    const type = typesList.find(type => type.name === item.type);

    return {
      key: item.type,
      label: type ? type.names.fr : item.type
    };
  });
}

// Les capacités du Pokémon avec leur nom français.
function getAbilities(rawAbilities, abilitiesList) {
  return rawAbilities.map(item => {
    const ability = abilitiesList.find(
      ability => ability.name === item.ability
    );

    return ability ? ability.names.fr : item.ability;
  });
}

// Les six statistiques du Pokémon.
function getStats(rawStats) {
  return rawStats.map(item => ({
    key: item.stat,
    label: STAT_LABELS[item.stat],
    value: item.base_stat
  }));
}

// ---------- ★★ Assemblage du Pokémon ----------

function toPokemon(rawPokemon, typesList, abilitiesList) {
  return {
    id: rawPokemon.id,
    number: formatNumber(rawPokemon.id),
    name: getFrenchName(rawPokemon.names),
    image: getImage(rawPokemon.sprites),
    height: formatHeight(rawPokemon.height),
    weight: formatWeight(rawPokemon.weight),
    description: getDescription(rawPokemon.flavor_text_entries),
    types: getTypes(rawPokemon.types, typesList),
    abilities: getAbilities(rawPokemon.abilities, abilitiesList),
    stats: getStats(rawPokemon.stats)
  };
}

// ---------- ★★★ Le chargement ----------

// Télécharger un fichier JSON.
async function fetchJson(fileName) {
  const response = await fetch(DATA_URL + fileName);

  if (!response.ok) {
    throw new Error(`Impossible de charger ${fileName}`);
  }

  return await response.json();
}

// Charger les trois fichiers et transformer les Pokémon.
async function loadPokedex() {
  const [rawPokemons, typesList, abilitiesList] = await Promise.all([
    fetchJson("pokemons.json"),
    fetchJson("types.json"),
    fetchJson("abilities.json")
  ]);

  return rawPokemons.map(rawPokemon =>
    toPokemon(rawPokemon, typesList, abilitiesList)
  );
}
