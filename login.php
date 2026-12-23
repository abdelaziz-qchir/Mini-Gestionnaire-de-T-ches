<?php

session_start();
require_once 'config/database.php';

$errors = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';

    if (empty($email) || empty($password)) {

        $errors = "Veuillez remplir tous les champs.";

    } else {

        $stmt = $pdo->prepare(
            "SELECT * FROM users WHERE email = ?"
        );

        $stmt->execute([$email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];

            header("Location: index.php");
            exit;

        } else {

            $errors = "Email ou mot de passe incorrect.";

        }
    }
}

require_once 'includes/header.php';

?>

<section class="auth-container">

    <h2>Connexion</h2>

    <p class="auth-subtitle">
        Connectez-vous à votre compte
    </p>

    <?php if ($errors): ?>

        <p class="error-message">
            <?= htmlspecialchars($errors) ?>
        </p>

    <?php endif; ?>

    <form method="POST" class="auth-form">

        <div class="form-group">

            <label for="email">Email :</label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="exemple@email.com"
                required
            >

        </div>

        <div class="form-group">

            <label for="password">Mot de passe :</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Votre mot de passe"
                required
            >

        </div>

        <button type="submit" class="auth-btn">
            Se connecter
        </button>

    </form>

    <p class="auth-link">
        Pas encore de compte ?
        <a href="register.php">S'inscrire</a>
    </p>

</section>

<?php

require_once 'includes/footer.php';

?>