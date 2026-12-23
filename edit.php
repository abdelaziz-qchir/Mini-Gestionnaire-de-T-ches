
<?php
require_once "includes/auth.php";
require_once "config/database.php";

$errors = "";

// Vérifier l'identifiant
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: index.php");
    exit;
}

// Récupérer la tâche appartenant à l'utilisateur connecté
$stmt = $pdo->prepare("
    SELECT *
    FROM tasks
    WHERE id = ? AND user_id = ?
");

$stmt->execute([$id, $_SESSION["user_id"]]);

$task = $stmt->fetch(PDO::FETCH_ASSOC);

// Vérifier si la tâche existe
if (!$task) {
    header("Location: index.php");
    exit;
}

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titre = trim($_POST["titre"] ?? "");
    $matiere = trim($_POST["matiere"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if (empty($titre) || empty($matiere)) {
        $errors = "Le titre et la matière sont obligatoires.";
    } else {

        $stmt = $pdo->prepare("
            UPDATE tasks
            SET titre = ?, matiere = ?, description = ?
            WHERE id = ? AND user_id = ?
        ");

        $stmt->execute([
            $titre,
            $matiere,
            $description,
            $id,
            $_SESSION["user_id"]
        ]);

        header("Location: index.php");
        exit;
    }

    // Garder les valeurs saisies en cas d'erreur
    $task["titre"] = $titre;
    $task["matiere"] = $matiere;
    $task["description"] = $description;
}

require_once "includes/header.php";
?>

<section class="auth-container">

    <h2>Modifier une tâche</h2>

    <p class="auth-subtitle">
        Modifiez les informations de votre tâche
    </p>

    <?php if (!empty($errors)): ?>
        <p class="error-message">
            <?= htmlspecialchars($errors) ?>
        </p>
    <?php endif; ?>

    <form method="POST" class="auth-form">

        <div class="form-group">
            <label for="titre">Titre :</label>

            <input
                type="text"
                id="titre"
                name="titre"
                value="<?= htmlspecialchars($task["titre"]) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="matiere">Matière :</label>

            <input
                type="text"
                id="matiere"
                name="matiere"
                value="<?= htmlspecialchars($task["matiere"]) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="description">Description :</label>

            <textarea
                id="description"
                name="description"
                rows="4"
            ><?= htmlspecialchars($task["description"] ?? "") ?></textarea>
        </div>

        <button type="submit" class="auth-btn">
            Enregistrer les modifications
        </button>

        <a href="index.php" class="cancel-btn">
            Annuler
        </a>

    </form>

</section>

<?php require_once "includes/footer.php"; ?>
