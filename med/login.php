<?php
session_start();
require __DIR__ . "/db.php";

$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = $_POST["email"] ?? "";
  $password = $_POST["password"] ?? "";

  if ($email && $password) {

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && $password === $user["password_hash"]) {

      $_SESSION["user_id"] = $user["id"];
      $_SESSION["role"] = $user["role"];

      if ($user["role"] === "etudiant") {
        header("Location: student.php");
      } elseif ($user["role"] === "enseignant") {
        header("Location: teacher.php");
      } else {
        header("Location: company.php");
      }
      exit;

    } else {
      $errorMessage = "Email ou mot de passe incorrect";
    }

  } else {
    $errorMessage = "Remplissez tous les champs";
  }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Connexion - MedLink</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="styles.css" />
</head>
<body class="auth-page">
  <header class="topbar">
    <div class="container topbar-inner">
      <a class="brand" href="index.html" aria-label="Retour a l'accueil">
        <img
          class="brand-logo"
          src="logo.png"
          alt="MedLink logo"
        />
        <span class="brand-text">MedLink - Learning Medicine Visually</span>
      </a>
      <a class="btn btn-small" href="index.html">Accueil</a>
    </div>
  </header>

  <main class="auth-main">
    <section class="auth-card card">
      <h1 class="auth-title">Connexion</h1>
      <p class="auth-subtitle">Accedez a votre espace MedLink</p>

      <?php if ($errorMessage !== ""): ?>
        <p class="auth-alert"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, "UTF-8"); ?></p>
      <?php endif; ?>

      <form action="login.php" method="post" class="auth-form">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" placeholder="exemple@email.com" required />

        <label for="password">Mot de passe</label>
        <input id="password" name="password" type="password" placeholder="********" required />

        <label>Type de compte</label>
        <div class="account-type">
          <label class="type-option">
            <input type="radio" name="role" value="etudiant" checked />
            <span>Etudiant</span>
          </label>
          <label class="type-option">
            <input type="radio" name="role" value="enseignant" />
            <span>Enseignant</span>
          </label>
          <label class="type-option">
            <input type="radio" name="role" value="entreprise" />
            <span>Entreprise</span>
          </label>
        </div>

        <button type="submit" class="btn btn-large auth-submit">Se connecter</button>
      </form>
    </section>
  </main>
</body>
</html>
