<?php
$pageTitle = "Journals — Andromeda Publisher";
$metaDesc  = "Explore Andromeda Publisher's open access journals: SEAS, JAIS, JMLFS, PHEP, AWL and TTP — covering science, linguistics, physics and more.";
$pageCSS   = '<link rel="stylesheet" href="style/journals.css" />';
require_once 'includes/header.php';
require_once 'includes/nav.php';
?>

<!-- =========================
       سكشن المجلات
  ========================== -->
    <section class="projects-grid-section">
      <div class="container">
        <div class="projects-grid">
          <!-- Card 1 -->
          <div
            class="project-card"
            data-href="https://awl.andromedapublisher.org/index.php/AWL"
          >
            <div class="project-image">
              <img src="assets/logos/awl-removebg-preview.png" alt="AWL" />
            </div>
            <div class="project-info">
              <h3 class="project-title">AWL</h3>
              <p class="project-location">Arabic & World Literature Jornal</p>
              <p class="project-description">2020</p>
            </div>
          </div>

          <!-- Card 2 -->
          <div
            class="project-card"
            data-href="https://jais.andromedapublisher.org/index.php/JAIS"
          >
            <div class="project-image">
              <img src="assets/logos/jais-removebg-preview.png" alt="JAIS" />
            </div>
            <div class="project-info">
              <h3 class="project-title">JAIS</h3>
              <p class="project-location">
                Journal of Advanced Instrumentation in Science
              </p>
              <p class="project-description">2022</p>
            </div>
          </div>

          <!-- Card 3 -->
          <div
            class="project-card"
            data-href="https://mlfs.andromedapublisher.org/index.php/JMLFS"
          >
            <div class="project-image">
              <img src="assets/logos/JMLFS-removebg-preview.png" alt="JMLFS" />
            </div>
            <div class="project-info">
              <h3 class="project-title">JMLFS</h3>
              <p class="project-location">
                Journal of Machine Learning in Fundamental Science
              </p>
              <p class="project-description">2022</p>
            </div>
          </div>

          <!-- Card 4 -->
          <div
            class="project-card"
            data-href="https://phep.andromedapublisher.org/index.php/PHEP"
          >
            <div class="project-image">
              <img src="assets/logos/phep-removebg-preview.png" alt="PHEP" />
            </div>
            <div class="project-info">
              <h3 class="project-title">Phep</h3>
              <p class="project-location">Progress in High Energy Physics</p>
              <p class="project-description">2024</p>
            </div>
          </div>

          <!-- Card 5 -->
          <div
            class="project-card"
            data-href="https://seas.andromedapublisher.org/index.php/SEAS"
          >
            <div class="project-image">
              <img src="assets/logos/seas-removebg-preview.png" alt="SEAS" />
            </div>
            <div class="project-info">
              <h3 class="project-title">SEAS</h3>
              <p class="project-location">
                Studies in Egyptian Archaeology & Science
              </p>
              <p class="project-description">2024</p>
            </div>
          </div>

          <!-- Card 6 -->
          <div
            class="project-card"
            data-href="https://ttp.andromedapublisher.org/index.php/ttpjournal"
          >
            <div class="project-image">
              <img src="assets/logos/ttp-removebg-preview.png" alt="TTP" />
            </div>
            <div class="project-info">
              <h3 class="project-title">TTP</h3>
              <p class="project-location">Trends in Theoretical Physics</p>
              <p class="project-description">2024</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =========================
       الفوتر
  ========================== -->

<?php require_once 'includes/footer.php'; ?>

    <script src="js/journals.js"></script>
    <script src="js/nav.js"></script>
  </body>
</html>
