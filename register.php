<?php

require_once 'config/database.php';

$errors = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validation des champs
    if (empty($nom) || empty($email) || empty($password)) {

        $errors = "Veuillez remplir tous les champs.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $errors = "Veuillez entrer un email valide.";

    } elseif (strlen($password) < 6) {

        $errors = "Le mot de passe doit contenir au moins 6 caractères.";

    } else {

        // Vérifier si l'email existe déjà
        $stmt = $pdo->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $stmt->execute([$email]);

        if ($stmt->fetch()) {

            $errors = "Cet email est déjà utilisé.";

        } else {

            // Hash du mot de passe
            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Insérer le nouvel utilisateur
            $stmt = $pdo->prepare(
                "INSERT INTO users (nom, email, password)
                 VALUES (?, ?, ?)"
            );

            if ($stmt->execute([$nom, $email, $hashedPassword])) {

                header("Location: login.php");
                exit;

            }
        }
    }
}

require_once 'includes/header.php';

?>

<section class="auth-container">

    <h2>Créer un compte</h2>

    <p class="auth-subtitle">
        Inscrivez-vous pour gérer vos tâches facilement
    </p>

    <?php if ($errors): ?>

        <div class="error-message">
            <?= htmlspecialchars($errors) ?>
        </div>

    <?php endif; ?>

    <form action="register.php" method="POST" class="auth-form">

        <div class="form-group">

            <label for="nom">Nom :</label>

            <input type="text" name="nom" id="nom" placeholder="Entrez votre nom"
                value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" required>

        </div>

        <div class="form-group">

            <label for="email">Email :</label>

            <input type="email" name="email" id="email" placeholder="exemple@email.com"
                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>

        </div>

        <div class="form-group">

            <label for="password">Mot de passe :</label>

            <input type="password" name="password" id="password" placeholder="Minimum 6 caractères" minlength="6"
                required>

        </div>

        <button type="submit" class="auth-btn">
            S'inscrire
        </button>

    </form>

    <p class="auth-link">
        Vous avez déjà un compte ?
        <a href="login.php">Se connecter</a>
    </p>

</section>

<?php

require_once 'includes/footer.php';

?>