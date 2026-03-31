<?php
$pageTitle = "Proceedings — Andromeda Publisher";
$metaDesc  = "Access conference proceedings published by Andromeda Publisher, featuring peer-reviewed research from international academic conferences.";
$pageCSS   = '<link rel="stylesheet" href="style/proceeding.css" />';
require_once 'includes/header.php';
require_once 'includes/nav.php';
?>

<!-- ==================== عنوان الصفحة ==================== -->
    <section class="section-title-wrapper">
      <h2 class="section-title">Published Proceedings</h2>
    </section>

    <!-- ==================== محتوى الصفحة ==================== -->
    <main class="proceedings-layout">
      <!-- المحتوى الرئيسي -->
      <section class="proceedings-main">
        <!-- عنصر واحد من عناصر الـ proceedings -->
        <div class="proceedings-row">
          <img src="assets/proceeding/p1.png" alt="Proceedings Image" />
          <div class="proceedings-info">
            <a href="bsm2025.php" class="proceedings-link">
              <h3>
                Beyond Standard Model: From Theory to Experiment (BSM-2025)
              </h3>
            </a>
            <p>
              Sabanci University Karaköy Communication Center, Turkey. Start
              Date: Oct. 6, 2025, End Date: Oct. 9, 2025
            </p>
          </div>
        </div>

        <div class="proceedings-row">
          <img src="assets/proceeding/p2.jpeg" alt="Proceedings Image" />
          <div class="proceedings-info">
            <a href="bsm2023.php" class="proceedings-link">
              <h3>
                Beyond Standard Model: From Theory to Experiment (BSM-2023)
              </h3>
            </a>
            <p>
              Hurghada - Egypt, Start Date: Nov. 6, 2023, End Date: Nov. 9, 2023
            </p>
          </div>
        </div>

        <div class="proceedings-row">
          <img src="assets/proceeding/p3.jpeg" alt="Proceedings Image" />
          <div class="proceedings-info">
            <a href="bsm2021.php" class="proceedings-link">
              <h3>
                The International Conference on Beyond Standard Model: From
                Theory To Experiment (BSM-2021)
              </h3>
            </a>
            <p>
              Online conference hosted by Zewail City of Science and Technology,
              Egypt and Sabancı University, Turkey, Start Date: March 29, 2021,
              End Date: April 2, 2021
            </p>
          </div>
        </div>

        <div class="proceedings-row">
          <img src="assets/proceeding/p4.png" alt="Proceedings Image" />
          <div class="proceedings-info">
            <a href="nudm2020.php" class="proceedings-link">
              <h3>
                The International Conference on Neutrinos and Dark Matter
                (NDM-2020)
              </h3>
            </a>
            <p>
              Hurghada, Egypt, Start Date: Jan. 11, 2020, End Date: Jan. 14,
              2020
            </p>
          </div>
        </div>

        <div class="proceedings-row">
          <img src="assets/proceeding/p5.png" alt="Proceedings Image" />
          <div class="proceedings-info">
            <a href="bsm2017.php" class="proceedings-link">
              <h3>
                Beyond Standard Model: From Theory To Experiment (BSM-2017)
              </h3>
            </a>
            <p>
              Hurghada, Egypt, Start Date: Dec. 17, 2017, End Date: Dec. 21,
              2017
            </p>
          </div>
        </div>
      </section>

      <!-- القائمة الجانبية -->
      <aside class="proceedings-sidebar">
        <div class="sidebar-box">
          <a href="proceeding.php" class="sidebar-item active">Proceedings</a>
          <a href="p&a.php" class="sidebar-item">For Authors</a>
        </div>
      </aside>
    </main>

    <!-- ==================== الفوتر ==================== -->

<?php require_once 'includes/footer.php'; ?>

    <script src="js/nav.js"></script>
  </body>
</html>
