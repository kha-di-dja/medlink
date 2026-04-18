<?php
session_start();

if (isset($_GET["logout"])) {
  session_destroy();
  header("Location: login.php");
  exit;
}

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "enseignant") {
  header("Location: login.php");
  exit;
}

$teacherName = $_SESSION["fullname"] ?? "Khadidja";
$teacherId = (int) ($_SESSION["user_id"] ?? 0);
$uploadMessage = "";
$uploadError = "";
$uploadedFiles = [];

require __DIR__ . "/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  if (!($pdo instanceof PDO)) {
    $uploadError = "Connexion base de donnees impossible. Verifiez db.php.";
  } else {
  $title = trim($_POST["content_title"] ?? "");
  $subject = trim($_POST["subject"] ?? "");
  $contentType = $_POST["content_type"] ?? "document";
  $contentFile = $_FILES["content_file"] ?? null;

  if ($title === "" || $subject === "" || !is_array($contentFile) || ($contentFile["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
    $uploadError = "Veuillez remplir tous les champs et choisir un fichier valide.";
  } else {
    $uploadDir = __DIR__ . "/uploads/teacher";
    if (!is_dir($uploadDir)) {
      mkdir($uploadDir, 0775, true);
    }

    $safeFilename = preg_replace("/[^a-zA-Z0-9._-]/", "_", basename((string) $contentFile["name"]));
    $storedFilename = time() . "_" . $safeFilename;
    $storedPath = $uploadDir . "/" . $storedFilename;

    if (move_uploaded_file((string) $contentFile["tmp_name"], $storedPath)) {
      $fileSize = (int) $contentFile["size"];
      $sizeLabel = number_format($fileSize / (1024 * 1024), 1) . " MB";
      $yearLabel = "Annee " . (preg_match("/annee\s*([1-7])/i", $subject, $match) ? $match[1] : "1");
      $uploadedAt = date("Y-m-d H:i:s");

      $insertStmt = $pdo->prepare(
        "INSERT INTO teacher_uploads
         (teacher_id, title, subject, year_label, content_type, file_path, size_label, uploaded_at)
         VALUES
         (:teacher_id, :title, :subject, :year_label, :content_type, :file_path, :size_label, :uploaded_at)"
      );

      $insertStmt->execute([
        ":teacher_id" => $teacherId,
        ":title" => $title,
        ":subject" => $subject,
        ":year_label" => $yearLabel,
        ":content_type" => $contentType,
        ":file_path" => "uploads/teacher/" . $storedFilename,
        ":size_label" => $sizeLabel,
        ":uploaded_at" => $uploadedAt
      ]);

      $uploadMessage = "Fichier telecharge et enregistre en base avec succes.";
    } else {
      $uploadError = "Le telechargement a echoue. Veuillez reessayer.";
    }
  }
  }
}

try {
  if ($pdo instanceof PDO) {
    $stmt = $pdo->prepare(
      "SELECT title, subject, year_label, size_label, uploaded_at
       FROM teacher_uploads
       WHERE teacher_id = :teacher_id
       ORDER BY uploaded_at DESC"
    );
    $stmt->execute([":teacher_id" => $teacherId]);
    $uploadedFiles = $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
} catch (Throwable $error) {
  
}

if (empty($uploadedFiles)) {
  $uploadedFiles = [
    [
      "title" => "Anatomie du systeme locomoteur - Partie 1",
      "subject" => "Anatomie",
      "year_label" => "Annee 1",
      "uploaded_at" => "2025-05-15 10:00:00",
      "size_label" => "7.8 MB"
    ],
    [
      "title" => "Cours de Physiologie Cardiaque",
      "subject" => "Physiologie",
      "year_label" => "Annee 2",
      "uploaded_at" => "2025-05-13 10:00:00",
      "size_label" => "4.5 MB"
    ],
    [
      "title" => "Introduction a la Microbiologie",
      "subject" => "Microbiologie",
      "year_label" => "Annee 3",
      "uploaded_at" => "2025-05-07 10:00:00",
      "size_label" => "2.9 MB"
    ]
  ];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Espace Enseignant - MedLink</title>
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
        <span class="student-user"><?php echo htmlspecialchars($teacherName, ENT_QUOTES, "UTF-8"); ?></span>
        <a class="student-logout" href="teacher.php?logout=1">Deconnexion</a>
      </div>
    </div>
  </header>

  <main class="container student-main">
    <section class="student-banner student-animate">
      <h1>Espace Enseignant</h1>
      <p>Partagez vos connaissances avec la prochaine generation de medecins</p>
    </section>

    <section class="teacher-layout">
      <article class="teacher-panel student-animate" style="animation-delay: 80ms;">
        <h2>Telecharger du contenu</h2>

        <?php if ($uploadError !== ""): ?>
          <p class="auth-alert"><?php echo htmlspecialchars($uploadError, ENT_QUOTES, "UTF-8"); ?></p>
        <?php endif; ?>

        <?php if ($uploadMessage !== ""): ?>
          <p class="auth-alert auth-success"><?php echo htmlspecialchars($uploadMessage, ENT_QUOTES, "UTF-8"); ?></p>
        <?php endif; ?>

        <form action="teacher.php" method="post" enctype="multipart/form-data" class="auth-form">
          <label for="content_title">Titre du contenu</label>
          <input id="content_title" name="content_title" type="text" placeholder="Ex: Introduction a la Cardiologie" required />

          <label for="subject">Module / Matiere</label>
          <input id="subject" name="subject" type="text" placeholder="Ex: Anatomie - Annee 1" required />

          <label>Type de contenu</label>
          <div class="account-type teacher-type">
            <label class="type-option">
              <input type="radio" name="content_type" value="video" checked />
              <span>Video</span>
            </label>
            <label class="type-option">
              <input type="radio" name="content_type" value="document" />
              <span>Document</span>
            </label>
          </div>

          <label for="content_file">Fichier</label>
          <label class="upload-dropzone" for="content_file">
            <span class="upload-icon">📁</span>
            <strong>Cliquez pour selectionner un fichier</strong>
            <small>MP4, PDF, PPTX, DOCX</small>
          </label>
          <input id="content_file" name="content_file" type="file" class="upload-input" accept=".pdf,.doc,.docx,.ppt,.pptx,.mp4,.mkv,.avi" required />

          <button type="submit" class="btn btn-large auth-submit">Telecharger le fichier</button>
        </form>
      </article>

      <article class="teacher-panel student-animate" style="animation-delay: 140ms;">
        <h2>Mes fichiers telecharges</h2>
        <div class="teacher-files">
          <?php foreach ($uploadedFiles as $i => $file): ?>
            <div class="teacher-file-card" style="animation-delay: <?php echo $i * 55; ?>ms;">
              <div>
                <h3><?php echo htmlspecialchars($file["title"], ENT_QUOTES, "UTF-8"); ?></h3>
                <p><?php echo htmlspecialchars($file["subject"], ENT_QUOTES, "UTF-8"); ?> - <?php echo htmlspecialchars($file["year_label"], ENT_QUOTES, "UTF-8"); ?></p>
                <small>
                  <?php echo date("d M Y", strtotime((string) $file["uploaded_at"])); ?>
                  - <?php echo htmlspecialchars((string) $file["size_label"], ENT_QUOTES, "UTF-8"); ?>
                </small>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </article>
    </section>
  </main>
</body>
</html>
