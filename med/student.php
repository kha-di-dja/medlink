<?php
session_start();

if (isset($_GET["logout"])) {
  session_destroy();
  header("Location: login.php");
  exit;
}

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "etudiant") {
  header("Location: login.php");
  exit;
}

$studentName = $_SESSION["fullname"] ?? "Khadidja";
$studentEmail = $_SESSION["email"] ?? "etudiant@medlink.dz";
$studentId = (int) ($_SESSION["user_id"] ?? 0);

$years = [
  ["id" => 1, "name" => "Foundations"],
  ["id" => 2, "name" => "Integrated Basic Sciences"],
  ["id" => 3, "name" => "Transition to Clinical"],
  ["id" => 4, "name" => "Clinical Immersion"],
  ["id" => 5, "name" => "Advanced Clinical Rotations"],
  ["id" => 6, "name" => "Consolidation"],
  ["id" => 7, "name" => "Internship"]
];

$modulesByYear = [];

require __DIR__ . "/db.php";

try {
  if ($pdo instanceof PDO && $studentId > 0) {
    $moduleStmt = $pdo->prepare(
      "SELECT year_number, module_title, module_description
       FROM student_modules
       WHERE student_id = :student_id
       ORDER BY year_number ASC, module_title ASC"
    );
    $moduleStmt->execute([":student_id" => $studentId]);
    $dbModules = $moduleStmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($dbModules as $module) {
      $yearKey = (int) $module["year_number"];
      if (!isset($modulesByYear[$yearKey])) {
        $modulesByYear[$yearKey] = [];
      }
      $modulesByYear[$yearKey][] = [
        "title" => $module["module_title"],
        "description" => $module["module_description"]
      ];
    }
  }
} catch (Throwable $error) {
 
}

if (empty($modulesByYear)) {
  $modulesByYear = [
    1 => [
      ["title" => "Anatomy", "description" => "General and locomotor system"],
      ["title" => "Biochemistry", "description" => "Fundamental biochemical processes"],
      ["title" => "Histology & Cytology", "description" => "Cell and tissue structure"],
      ["title" => "Physiology", "description" => "Introductory human physiology"],
      ["title" => "Embryology", "description" => "Human development and embryogenesis"],
      ["title" => "Physics-Biophysics", "description" => "Physical principles in medicine"],
      ["title" => "Chemistry", "description" => "Medical chemistry fundamentals"],
      ["title" => "Biostatistics & Computer Science", "description" => "Statistical methods and computing"],
      ["title" => "French Language", "description" => "Medical terminology in French"],
      ["title" => "First Aid & Health, Society, Humanity", "description" => "Basic emergency care and medical humanities"]
    ],
    2 => [
      ["title" => "Microbiology", "description" => "Bacteria, viruses, fungi and parasites"],
      ["title" => "Immunology", "description" => "Immune response and immune disorders"]
    ],
    3 => [
      ["title" => "Semiology", "description" => "Clinical signs and patient examination"],
      ["title" => "Pathophysiology", "description" => "Disease mechanisms and progression"]
    ],
    4 => [
      ["title" => "Internal Medicine", "description" => "Core clinical practice and diagnostics"],
      ["title" => "Surgery Basics", "description" => "Surgical principles and patient management"]
    ],
    5 => [
      ["title" => "Cardiology Rotation", "description" => "Cardiovascular care and interventions"],
      ["title" => "Pediatrics Rotation", "description" => "Child health and development care"]
    ],
    6 => [
      ["title" => "Emergency Medicine", "description" => "Acute care and emergency protocols"],
      ["title" => "Neurology", "description" => "Nervous system disorders and care pathways"]
    ],
    7 => [
      ["title" => "Hospital Internship", "description" => "Supervised hospital practice and mentoring"],
      ["title" => "Professional Integration", "description" => "Career readiness and medical ethics"]
    ]
  ];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Espace Etudiant - MedLink</title>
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
        <span class="student-user"><?php echo htmlspecialchars($studentName, ENT_QUOTES, "UTF-8"); ?></span>
        <a class="student-logout" href="student.php?logout=1">Deconnexion</a>
      </div>
    </div>
  </header>

  <main class="container student-main">
    <section class="student-banner student-animate">
      <h1>Bienvenue, <?php echo htmlspecialchars($studentName, ENT_QUOTES, "UTF-8"); ?> !</h1>
      <p>Continuez votre parcours medical avec MedLink</p>
      <small><?php echo htmlspecialchars($studentEmail, ENT_QUOTES, "UTF-8"); ?></small>
    </section>

    <section class="student-community student-animate" style="animation-delay: 90ms;">
      <div>
        <h2>Rejoignez la Communaute MedLink</h2>
        <p>Connectez-vous avec d'autres etudiants en medecine, partagez des ressources et posez vos questions.</p>
      </div>
      <a class="btn student-telegram" href="https://t.me/" target="_blank" rel="noopener noreferrer">Rejoindre sur Telegram</a>
    </section>

    <nav class="student-tabs student-animate" style="animation-delay: 150ms;">
      <button class="tab-btn tab-active" type="button">Cours & Modules</button>
      <button class="tab-btn" type="button">Offres de Stage</button>
    </nav>

    <section class="student-years student-animate" style="animation-delay: 220ms;">
      <h3>Selectionnez votre annee</h3>
      <div class="year-grid">
        <?php foreach ($years as $index => $year): ?>
          <button
            type="button"
            class="year-card<?php echo $index === 0 ? " year-active" : ""; ?>"
            data-year="<?php echo (int) $year["id"]; ?>"
          >
            <strong><?php echo (int) $year["id"]; ?></strong>
            <span><?php echo htmlspecialchars($year["name"], ENT_QUOTES, "UTF-8"); ?></span>
          </button>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="student-modules student-animate" style="animation-delay: 280ms;">
      <h3 id="module-year-title">Annee 1 - Foundations</h3>
      <div class="module-grid" id="module-grid">
        <?php foreach (($modulesByYear[1] ?? []) as $module): ?>
          <article class="module-card">
            <div>
              <h4><?php echo htmlspecialchars($module["title"], ENT_QUOTES, "UTF-8"); ?></h4>
              <p><?php echo htmlspecialchars($module["description"], ENT_QUOTES, "UTF-8"); ?></p>
            </div>
            <span class="module-arrow">›</span>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  </main>

  <script>
    const yearButtons = document.querySelectorAll(".year-card");
    const moduleGrid = document.getElementById("module-grid");
    const moduleYearTitle = document.getElementById("module-year-title");

    const modulesByYear = <?php echo json_encode($modulesByYear, JSON_UNESCAPED_SLASHES); ?>;
    const yearLabels = <?php
      $labels = [];
      foreach ($years as $year) {
        $labels[(int) $year["id"]] = $year["name"];
      }
      echo json_encode($labels, JSON_UNESCAPED_SLASHES);
    ?>;

    function renderModules(yearId) {
      const modules = modulesByYear[yearId] || [];
      const yearLabel = yearLabels[yearId] || "";
      moduleYearTitle.textContent = "Annee " + yearId + " - " + yearLabel;

      moduleGrid.innerHTML = modules.map((module, i) => `
        <article class="module-card" style="animation-delay:${i * 45}ms">
          <div>
            <h4>${module.title}</h4>
            <p>${module.description}</p>
          </div>
          <span class="module-arrow">›</span>
        </article>
      `).join("");
    }

    yearButtons.forEach((button) => {
      button.addEventListener("click", () => {
        yearButtons.forEach((item) => item.classList.remove("year-active"));
        button.classList.add("year-active");
        renderModules(button.dataset.year);
      });
    });
  </script>
</body>
</html>
