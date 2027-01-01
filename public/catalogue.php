<?php
declare(strict_types=1);

// US-01 — Consulter le catalogue avec la session et la connexion existantes.
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../data/fonctions.php';

abstract class Ouvrage
{
    public function __construct(
        private int $id,
        private string $titre,
        private string $auteur,
        private ?int $annee,
        private int $nbExemplaires
    ) {
        if ($id < 1 || trim($titre) === '' || trim($auteur) === '' || $nbExemplaires < 0) {
            throw new InvalidArgumentException('Fiche ouvrage invalide.');
        }
    }

    public function getId(): int { return $this->id; }
    public function getTitre(): string { return $this->titre; }
    public function getAuteur(): string { return $this->auteur; }
    public function getAnnee(): ?int { return $this->annee; }
    public function getNbExemplaires(): int { return $this->nbExemplaires; }

    abstract public function getType(): string;
    abstract public function getDetail(): string;
    abstract public function getDureePret(): int;
}

final class Livre extends Ouvrage
{
    public function __construct(
        int $id, string $titre, string $auteur, ?int $annee, int $nbExemplaires,
        private string $isbn
    ) {
        parent::__construct($id, $titre, $auteur, $annee, $nbExemplaires);
        // La base de démonstration contient encore les références TEST001 à TEST020.
        if (trim($isbn) === '') {
            throw new InvalidArgumentException('Référence du livre manquante.');
        }
    }

    public function getType(): string { return 'Livre'; }
    public function getDetail(): string
    {
        $prefixe = str_starts_with($this->isbn, 'TEST') ? 'Réf. ' : 'ISBN ';
        return $prefixe . $this->isbn;
    }
    public function getDureePret(): int { return 21; }
}

final class Dvd extends Ouvrage
{
    public function __construct(
        int $id, string $titre, string $auteur, ?int $annee, int $nbExemplaires,
        private int $dureeMinutes
    ) {
        parent::__construct($id, $titre, $auteur, $annee, $nbExemplaires);
        if ($dureeMinutes <= 0) {
            throw new InvalidArgumentException('Durée du DVD invalide.');
        }
    }

    public function getType(): string { return 'DVD'; }
    public function getDetail(): string { return $this->dureeMinutes . ' min'; }
    public function getDureePret(): int { return 7; }
}

final class OuvrageRepository
{
    private int $fichesInvalides = 0;

    public function __construct(private PDO $pdo) {}

    public function getFichesInvalides(): int { return $this->fichesInvalides; }

    /** @return Ouvrage[] */
    public function rechercher(string $recherche): array
    {
        // Réutiliser la requête préparée du projet. Les caractères % et _ sont recherchés tels quels.
        $motif = addcslashes($recherche, '%_\\');
        $lignes = getOuvrages($this->pdo, $motif);
        $ouvrages = [];
        $this->fichesInvalides = 0;

        foreach ($lignes as $ligne) {
            try {
                $ouvrage = $this->hydrater($ligne);
            } catch (InvalidArgumentException $erreur) {
                $this->fichesInvalides++;
                error_log('Ouvrage ' . $ligne['id_ouvrage'] . ' — ' . $erreur->getMessage());
                continue;
            }
            if ($ouvrage !== null) {
                $ouvrages[] = $ouvrage;
            }
        }

        usort($ouvrages, static function (Ouvrage $a, Ouvrage $b): int {
            $ordre = strnatcmp(mb_strtolower($a->getTitre()), mb_strtolower($b->getTitre()));
            return $ordre ?: $a->getId() <=> $b->getId();
        });
        return $ouvrages;
    }

    private function hydrater(array $ligne): ?Ouvrage
    {
        // Le schéma initial ne contient que des livres.
        $type = strtolower($ligne['type_ouvrage'] ?? 'livre');
        $commun = [
            (int) $ligne['id_ouvrage'],
            $ligne['titre'],
            $ligne['auteur'],
            $ligne['annee_publication'] === null ? null : (int) $ligne['annee_publication'],
            (int) $ligne['nb_exemplaires'],
        ];

        return match ($type) {
            'livre' => new Livre(...$commun, isbn: $ligne['isbn'] ?? ''),
            'dvd' => new Dvd(...$commun, dureeMinutes: (int) ($ligne['duree_minutes'] ?? 0)),
            default => null,
        };
    }
}

// Échapper chaque fragment avant d'ajouter le balisage de surlignage.
function surligner(string $texte, string $mot): string
{
    if ($mot === '') {
        return h($texte);
    }
    $motif = '/(' . preg_quote($mot, '/') . ')/iu';
    $parties = preg_split($motif, $texte, -1, PREG_SPLIT_DELIM_CAPTURE);
    if ($parties === false) {
        return h($texte);
    }

    $html = '';
    foreach ($parties as $index => $partie) {
        $html .= $index % 2 === 1 ? '<mark>' . h($partie) . '</mark>' : h($partie);
    }
    return $html;
}

$saisie = filter_input(INPUT_GET, 'recherche') ?? '';
$recherche = is_string($saisie) ? trim((string) preg_replace('/\s+/u', ' ', $saisie)) : '';
$repository = new OuvrageRepository($pdo);
$erreur = '';
$ouvrages = [];

if (!is_string($saisie) || !mb_check_encoding($saisie, 'UTF-8') || str_contains($saisie, "\0")
    || mb_strlen($recherche) > 200) {
    $erreur = 'Saisissez un titre ou un auteur de 200 caractères maximum.';
} else {
    try {
        $ouvrages = $repository->rechercher($recherche);
    } catch (PDOException $exception) {
        error_log('Recherche dans le catalogue — code ' . $exception->getCode());
        http_response_code(503);
        $erreur = 'Le catalogue est temporairement indisponible. Réessayez dans un instant.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue - BiblioTech</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .catalogue { overflow-x: auto; }
        .catalogue table { min-width: 850px; }
        .catalogue td { overflow-wrap: anywhere; }
        .catalogue mark { background: #ffe3a6; color: #143d33; }
        .search-form input { min-width: 0; }
    </style>
</head>
<body class="dashboard-page">
<?php require __DIR__ . '/header.php'; ?>
<main class="dashboard">
    <h1>Catalogue des ouvrages</h1>

    <form method="get" action="catalogue.php" class="search-form" role="search">
        <input type="search" maxlength="200" name="recherche" value="<?= h($recherche) ?>"
               placeholder="Rechercher par titre ou auteur" aria-label="Titre ou auteur">
        <button type="submit">Rechercher</button>
        <a href="catalogue.php">Réinitialiser</a>
    </form>

    <?php if ($repository->getFichesInvalides() > 0): ?>
        <p class="erreurs" role="alert">Certaines fiches sont incomplètes et ne peuvent pas être affichées.</p>
    <?php endif; ?>

    <?php if ($erreur !== ''): ?>
        <p class="erreurs" role="alert"><?= h($erreur) ?></p>
    <?php elseif (!$ouvrages && !$repository->getFichesInvalides()): ?>
        <p class="no-result" role="status">Aucun ouvrage trouvé.
            <?php if ($recherche !== ''): ?>Essayez un autre titre ou un autre auteur.<?php endif; ?>
        </p>
    <?php elseif ($ouvrages): ?>
        <p id="resultats" role="status">
            <?= count($ouvrages) ?> <?= count($ouvrages) === 1 ? 'ouvrage trouvé' : 'ouvrages trouvés' ?>
            <?php if ($recherche !== ''): ?>pour « <?= h($recherche) ?> »<?php endif; ?>
        </p>
        <div class="catalogue" role="region" aria-label="Résultats du catalogue" tabindex="0">
            <table aria-describedby="resultats">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Titre</th>
                        <th scope="col">Auteur</th>
                        <th scope="col">Type</th>
                        <th scope="col">Référence ou durée</th>
                        <th scope="col">Année</th>
                        <th scope="col">Exemplaires au total</th>
                        <th scope="col">Durée du prêt</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($ouvrages as $ouvrage): ?>
                    <tr>
                        <td><?= h($ouvrage->getId()) ?></td>
                        <td><?= surligner($ouvrage->getTitre(), $recherche) ?></td>
                        <td><?= surligner($ouvrage->getAuteur(), $recherche) ?></td>
                        <td><?= h($ouvrage->getType()) ?></td>
                        <td><?= h($ouvrage->getDetail()) ?></td>
                        <td><?= h($ouvrage->getAnnee() ?? '—') ?></td>
                        <td><?= h($ouvrage->getNbExemplaires()) ?></td>
                        <td><?= h($ouvrage->getDureePret()) ?> jours</td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
