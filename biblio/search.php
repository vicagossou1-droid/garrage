<?php
include __DIR__ . '/includes/auth.php';
include __DIR__ . '/config/db.php';

// Vérifier si c'est une requête AJAX pour les suggestions
if (!empty($_GET['suggest'])) {
    header('Content-Type: application/json');
    
    $query = trim($_GET['q'] ?? '');
    
    if (strlen($query) < 3) {
        echo json_encode([]);
        exit;
    }
    
    // Recherche avec LIKE sur les 3 premiers caractères
    $search_term = $query . '%';
    
    $sql = "SELECT DISTINCT l.livre_id, l.titre, a.prenom AS auteur_prenom, a.nom AS auteur_nom, c.nom AS categorie_nom, l.exemplaires_disponibles
            FROM livres l
            LEFT JOIN auteurs a ON l.auteur_id = a.auteur_id
            LEFT JOIN categories c ON l.categorie_id = c.categorie_id
            WHERE l.titre LIKE ? OR a.prenom LIKE ? OR a.nom LIKE ? OR c.nom LIKE ?
            ORDER BY l.titre
            LIMIT 8";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'ssss', $search_term, $search_term, $search_term, $search_term);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    
    $suggestions = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $suggestions[] = [
            'livre_id' => (int)$row['livre_id'],
            'titre' => $row['titre'],
            'auteur' => trim($row['auteur_prenom'] . ' ' . $row['auteur_nom']),
            'categorie' => $row['categorie_nom'],
            'disponible' => (int)$row['exemplaires_disponibles'] > 0
        ];
    }
    
    echo json_encode($suggestions);
    exit;
}

// Recherche normale (avec formulaire soumis)
include __DIR__ . '/includes/header.php';

$q = trim($_GET['q'] ?? '');
$search_results = [];
$search_count = 0;

if ($q !== '') {
    $like = '%' . $q . '%';
    $sql = "SELECT l.livre_id, l.titre, l.url_image_couverture, a.prenom AS auteur_prenom, a.nom AS auteur_nom, c.nom AS categorie_nom, l.exemplaires_disponibles
            FROM livres l
            LEFT JOIN auteurs a ON l.auteur_id = a.auteur_id
            LEFT JOIN categories c ON l.categorie_id = c.categorie_id
            WHERE l.titre LIKE ? OR a.prenom LIKE ? OR a.nom LIKE ? OR c.nom LIKE ?
            ORDER BY l.titre";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'ssss', $like, $like, $like, $like);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    
    while ($r = mysqli_fetch_assoc($res)) {
        $search_results[] = $r;
    }
    $search_count = count($search_results);
}

?>

<h1>Résultats de recherche pour "<?php echo esc($q); ?>"</h1>

<?php if ($search_count === 0 && $q !== ''): ?>
    <p>Aucun livre trouvé correspondant à votre recherche.</p>
<?php elseif ($search_count > 0): ?>
    <section class="featured container" aria-label="Résultats de recherche">
        <div class="featured-grid all-books">
            <?php foreach ($search_results as $livre): ?>
                <a href="<?php echo BASE_URL; ?>livre.php?id=<?php echo (int)$livre['livre_id']; ?>" target="_blank" class="book-card book-link">
                    <div class="cover">
                        <?php if (!empty($livre['url_image_couverture'])): ?>
                            <img src="<?php echo esc($livre['url_image_couverture']); ?>" alt="<?php echo esc($livre['titre']); ?>" />
                        <?php else: ?>
                            <div class="cover-placeholder">N/A</div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h3><?php echo esc($livre['titre']); ?></h3>
                        <p><?php echo esc(trim($livre['auteur_prenom'] . ' ' . $livre['auteur_nom'])); ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
