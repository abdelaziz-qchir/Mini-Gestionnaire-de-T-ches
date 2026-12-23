
<?php
require_once "includes/auth.php";
require_once "config/database.php";

// Récupérer les filtres depuis URL
$statut = $_GET["statut"] ?? "";
$matiere = trim($_GET["matiere"] ?? "");

// Vérifier que le statut est valide
if (!in_array($statut, ["", "a_faire", "terminee"], true)) {
    $statut = "";
}

// Construire la requête SQL dynamiquement
$sql = "SELECT * FROM tasks WHERE user_id = ?";
$params = [$_SESSION["user_id"]];

// Filtre par statut
if ($statut !== "") {
    $sql .= " AND statut = ?";
    $params[] = $statut;
}

// Filtre par matière
if ($matiere !== "") {
    $sql .= " AND matiere = ?";
    $params[] = $matiere;
}

// Trier du plus récent au plus ancien
$sql .= " ORDER BY id DESC";

// Exécuter la requête préparée
$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les matières de l'utilisateur connecté
$stmtMatieres = $pdo->prepare("
    SELECT DISTINCT matiere
    FROM tasks
    WHERE user_id = ?
    ORDER BY matiere ASC
");

$stmtMatieres->execute([$_SESSION["user_id"]]);
$matieres = $stmtMatieres->fetchAll(PDO::FETCH_COLUMN);

require_once "includes/header.php";
?>

<section class="dashboard">

    <h2>Mes tâches</h2>

    <a href="create.php" class="auth-btn add-task-btn">
        + Ajouter une tâche
    </a>

    <!-- FILTRES -->
    <div class="filters-container">

        <h3>Filtrer mes tâches</h3>

        <form action="index.php" method="GET" class="filters-form">

            <div class="filter-group">

                <label for="statut">Statut :</label>

                <select name="statut" id="statut">

                    <option value="">Tous les statuts</option>

                    <option value="a_faire"
                        <?= $statut === "a_faire" ? "selected" : "" ?>>
                        À faire
                    </option>

                    <option value="terminee"
                        <?= $statut === "terminee" ? "selected" : "" ?>>
                        Terminées
                    </option>

                </select>

            </div>

            <div class="filter-group">

                <label for="matiere">Matière :</label>

                <select name="matiere" id="matiere">

                    <option value="">Toutes les matières</option>

                    <?php foreach ($matieres as $m): ?>

                        <option
                            value="<?= htmlspecialchars($m) ?>"
                            <?= $matiere === $m ? "selected" : "" ?>
                        >
                            <?= htmlspecialchars($m) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <button type="submit" class="filter-btn">
                Filtrer
            </button>

            <a href="index.php" class="reset-btn">
                Réinitialiser
            </a>

        </form>

    </div>

    <!-- LISTE DES TÂCHES -->
    <?php if (count($tasks) > 0): ?>

        <div class="tasks-list">

            <?php foreach ($tasks as $tache): ?>

                <article class="task-card">

                    <h3>
                        <?= htmlspecialchars($tache["titre"]) ?>
                    </h3>

                    <p>
                        <strong>Matière :</strong>
                        <?= htmlspecialchars($tache["matiere"]) ?>
                    </p>

                    <p>
                        <strong>Description :</strong>
                        <?= htmlspecialchars($tache["description"] ?? "") ?>
                    </p>

                    <p>
                        <strong>Statut :</strong>

                        <?php if ($tache["statut"] === "terminee"): ?>
                            <span class="status-badge completed">
                                Terminée
                            </span>
                        <?php else: ?>
                            <span class="status-badge pending">
                                À faire
                            </span>
                        <?php endif; ?>

                    </p>

                    <div class="task-actions">

                        <a
                            href="edit.php?id=<?= (int) $tache['id'] ?>"
                            class="edit-btn"
                        >
                            Modifier
                        </a>

                        <form action="actions/toggle_task.php" method="POST">
                            <input
                                type="hidden"
                                name="id"
                                value="<?= (int) $tache['id'] ?>"
                            >

                            <button type="submit" class="toggle-btn">
                                <?= $tache["statut"] === "a_faire"
                                    ? "Terminer"
                                    : "À faire" ?>
                            </button>
                        </form>

                        <form
                            action="actions/delete_task.php"
                            method="POST"
                            onsubmit="return confirm('Voulez-vous vraiment supprimer cette tâche ?');"
                        >
                            <input
                                type="hidden"
                                name="id"
                                value="<?= (int) $tache['id'] ?>"
                            >

                            <button type="submit" class="delete-btn">
                                Supprimer
                            </button>
                        </form>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <p class="empty-message">
            Aucune tâche trouvée avec ces filtres.
        </p>

    <?php endif; ?>

</section>

<?php require_once "includes/footer.php"; ?>
