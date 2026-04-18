<?php
session_start();

if (isset($_GET["logout"])) {
  session_destroy();
  header("Location: login.php");
  exit;
}

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "entreprise") {
  header("Location: login.php");
  exit;
}

$companyName = $_SESSION["fullname"] ?? "CHU";
$companyId = (int) ($_SESSION["user_id"] ?? 0);
$notice = "";
$errorNotice = "";
$offers = [];

require __DIR__ . "/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  if (!($pdo instanceof PDO)) {
    $errorNotice = "Connexion base de donnees impossible. Verifiez db.php.";
  } else {
  $offerTitle = trim($_POST["offer_title"] ?? "");
  $offerSpecialty = trim($_POST["offer_specialty"] ?? "");
  $offerDuration = trim($_POST["offer_duration"] ?? "");
  $offerLocation = trim($_POST["offer_location"] ?? "");

  if ($offerTitle === "" || $offerSpecialty === "" || $offerDuration === "" || $offerLocation === "") {
    $errorNotice = "Veuillez remplir tous les champs de l'offre.";
  } else {
    try {
      $createdAt = date("Y-m-d H:i:s");

      $insertStmt = $pdo->prepare(
        "INSERT INTO company_offers
         (company_id, title, specialty, location_label, duration_label, candidates_count, published_at)
         VALUES
         (:company_id, :title, :specialty, :location_label, :duration_label, :candidates_count, :published_at)"
      );
      $insertStmt->execute([
        ":company_id" => $companyId,
        ":title" => $offerTitle,
        ":specialty" => $offerSpecialty,
        ":location_label" => $offerLocation,
        ":duration_label" => $offerDuration,
        ":candidates_count" => 0,
        ":published_at" => $createdAt
      ]);

      $notice = "Offre publiee et enregistree en base de donnees.";
    } catch (Throwable $error) {
      $errorNotice = "Impossible d'enregistrer l'offre pour le moment.";
    }
  }
  }
}

try {
  if ($pdo instanceof PDO) {
    $stmt = $pdo->prepare(
      "SELECT title, specialty, location_label, duration_label, candidates_count, published_at
       FROM company_offers
       WHERE company_id = :company_id
       ORDER BY published_at DESC"
    );
    $stmt->execute([":company_id" => $companyId]);
    $offers = $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
} catch (Throwable $error) {
  
}

if (empty($offers)) {
  $offers = [
    [
      "title" => "Stage en Chirurgie Generale",
      "specialty" => "Chirurgie",
      "location_label" => "CHU Mustapha Pacha, Alger",
      "duration_label" => "3 mois",
      "candidates_count" => 12,
      "published_at" => "2025-04-10 10:00:00"
    ],
    [
      "title" => "Stage en Cardiologie",
      "specialty" => "Cardiologie",
      "location_label" => "CHU Oran, Oran",
      "duration_label" => "4 mois",
      "candidates_count" => 9,
      "published_at" => "2025-04-06 10:00:00"
    ]
  ];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Espace Entreprise - MedLink</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="styles.css" />
</head>
<body class="student-page">
  <header class="topbar">
    <div class="container topbar-inner student-nav">
      <a class="brand" href="index.html" aria-label="Retour a l'accueil">
        <img
          class="brand-logo student-brand-logo"
          src="logo.png"
          alt="MedLink logo"
        />
        <span class="brand-text">MedLink</span>
      </a>
      <div class="student-nav-right">
        <span class="student-user"><?php echo htmlspecialchars($companyName, ENT_QUOTES, "UTF-8"); ?></span>
        <a class="student-logout" href="company.php?logout=1">Deconnexion</a>
      </div>
    </div>
  </header>

  <main class="container student-main">
    <section class="student-banner student-animate">
      <h1>Espace Entreprise</h1>
      <p>Offrez des opportunites de stage aux etudiants en medecine</p>
    </section>

    <section class="company-actions student-animate" style="animation-delay: 80ms;">
      <button class="btn btn-small" id="open-offer-form" type="button">Publier une offre de stage</button>
    </section>

    <?php if ($errorNotice !== ""): ?>
      <p class="auth-alert"><?php echo htmlspecialchars($errorNotice, ENT_QUOTES, "UTF-8"); ?></p>
    <?php endif; ?>

    <?php if ($notice !== ""): ?>
      <p class="auth-alert auth-success"><?php echo htmlspecialchars($notice, ENT_QUOTES, "UTF-8"); ?></p>
    <?php endif; ?>

    <section class="student-modules student-animate" style="animation-delay: 140ms;">
      <h3>Mes offres publiees</h3>
      <div class="company-offers">
        <?php foreach ($offers as $i => $offer): ?>
          <article class="company-offer-card" style="animation-delay: <?php echo $i * 60; ?>ms;">
            <h4><?php echo htmlspecialchars($offer["title"], ENT_QUOTES, "UTF-8"); ?></h4>
            <p class="company-specialty"><?php echo htmlspecialchars($offer["specialty"], ENT_QUOTES, "UTF-8"); ?></p>
            <div class="company-meta">
              <span><?php echo htmlspecialchars($offer["location_label"], ENT_QUOTES, "UTF-8"); ?></span>
              <span><?php echo htmlspecialchars($offer["duration_label"], ENT_QUOTES, "UTF-8"); ?></span>
              <span><?php echo (int) $offer["candidates_count"]; ?> candidatures</span>
            </div>
            <small>Publie le <?php echo date("d M Y", strtotime((string) $offer["published_at"])); ?></small>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  </main>

  <dialog id="offer-dialog" class="company-dialog">
    <form method="post" action="company.php" class="auth-form">
      <h2>Publier une offre</h2>
      <label for="offer_title">Titre de l'offre</label>
      <input id="offer_title" name="offer_title" type="text" placeholder="Ex: Stage en Pneumologie" required />

      <label for="offer_specialty">Specialite</label>
      <input id="offer_specialty" name="offer_specialty" type="text" placeholder="Ex: Pneumologie" required />

      <label for="offer_duration">Duree</label>
      <input id="offer_duration" name="offer_duration" type="text" placeholder="Ex: 3 mois" required />

      <label for="offer_location">Localisation</label>
      <input id="offer_location" name="offer_location" type="text" placeholder="Ex: CHU Oran, Oran" required />

      <div class="company-dialog-actions">
        <button type="button" class="btn btn-small company-cancel" id="close-offer-form">Annuler</button>
        <button type="submit" class="btn btn-small">Publier</button>
      </div>
    </form>
  </dialog>

  <script>
    const openButton = document.getElementById("open-offer-form");
    const closeButton = document.getElementById("close-offer-form");
    const dialog = document.getElementById("offer-dialog");

    if (openButton && closeButton && dialog) {
      openButton.addEventListener("click", () => dialog.showModal());
      closeButton.addEventListener("click", () => dialog.close());
    }
  </script>
</body>
</html>
