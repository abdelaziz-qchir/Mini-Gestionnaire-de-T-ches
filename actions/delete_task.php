
<?php
require_once "../includes/auth.php";
require_once "../config/database.php";

// Vérifier que la requête est POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.php");
    exit;
}

// Récupérer l'identifiant
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: ../index.php");
    exit;
}

// Supprimer uniquement la tâche de l'utilisateur connecté
$stmt = $pdo->prepare("
    DELETE FROM tasks
    WHERE id = ? AND user_id = ?
");

$stmt->execute([
    $id,
    $_SESSION["user_id"]
]);

header("Location: ../index.php");
exit;
?>