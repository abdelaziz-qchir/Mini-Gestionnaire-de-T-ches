<?php
require_once "includes/auth.php";
require_once "config/database.php";

$errors = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titre = trim($_POST["titre"] ?? "");
    $matiere = trim($_POST["matiere"] ?? "");
    $description = trim($_POST["description"] ?? "");

    // Vérification des champs obligatoires
    if (empty($titre) || empty($matiere)) {
        $errors = "Veuillez remplir le titre et la matière.";
    } else {

        // Insertion de la tâche liée à l'utilisateur connecté
        $stmt = $pdo->prepare("
            INSERT INTO tasks (titre, matiere, description, user_id)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([
            $titre,
            $matiere,
            $description,
            $_SESSION["user_id"]
        ]);

        header("Location: index.php");
        exit;
    }
}

require_once "includes/header.php";
?>

<section class="auth-container">
    <h2>Ajouter une tâche</h2>
    <p class="auth-subtitle">Remplissez les informations de votre tâche</p>

    <?php if (!empty($errors)): ?>
        <p class="error-message">
            <?= htmlspecialchars($errors) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="create.php" class="auth-form">

        <div class="form-group">
            <label for="titre">Titre :</label>
            <input type="text" id="titre" name="titre" placeholder="Exemple : Réviser PHP"
                value="<?= htmlspecialchars($_POST["titre"] ?? "") ?>" required>
        </div>

        <div class="form-group">
            <label for="matiere">Matière :</label>
            <input type="text" id="matiere" name="matiere" placeholder="Exemple : Développement Web"
                value="<?= htmlspecialchars($_POST["matiere"] ?? "") ?>" required>
        </div>

        <div class="form-group">
            <label for="description">Description (optionnelle) :</label>
            <textarea id="description" name="description" rows="4"
                placeholder="Description de la tâche..."><?= htmlspecialchars($_POST["description"] ?? "") ?></textarea>
        </div>

        <button type="submit" class="auth-btn">
            Ajouter la tâche
        </button>

    </form>
</section>

<?php require_once "includes/footer.php"; ?>