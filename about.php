<?php
$pageTitle = "About Us — Andromeda Publisher";
$metaDesc  = "Learn about Andromeda Publishing and Academic Services, our mission to advance scientific research through high-quality open access publishing.";
$pageCSS   = '<link rel="stylesheet" href="style/about.css" />';
require_once 'includes/header.php';
require_once 'includes/nav.php';
?>

<!-- =========================
        سكشن About الرئيسي
    ========================== -->
    <section class="about-main">
      <div class="container">
        <div class="about-content-grid">
          <!-- صورة الصفحة -->
          <div class="about-image-wrapper">
            <img
              src="assets/about.jpeg"
              alt="Andromeda"
              class="about-main-image"
            />

            <!--
                    <div class="about-image-badge">
                        <span class="badge-number"></span>
                        <span class="badge-text">Years of Excellence</span>
                    </div>
                    -->
          </div>

          <!-- النص والمميزات -->
          <div class="about-text-content">
            <h2 class="about-main-title">Who We Are</h2>

            <p class="about-main-description">
              Andromeda is a leading academic publisher dedicated to the
              dissemination of high-quality, peer-reviewed, open-access journals
              across a broad spectrum of academic disciplines. Founded in
              December 2017 by a distinguished group of academics and scientists
              from the United Kingdom, the United States, and Egypt, Andromeda
              is committed to advancing global scholarly communication and
              supporting the academic community through excellence, integrity,
              and innovation.
            </p>

            <div class="about-features">
              <div class="about-feature-item">
                <div class="feature-icon">
                  <svg
                    width="32"
                    height="32"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                  >
                    <path d="M12 2L2 7l10 5 10-5-10-5z" />
                    <path d="M2 17l10 5 10-5" />
                    <path d="M2 12l10 5 10-5" />
                  </svg>
                </div>

                <div>
                  <h4>Exceptional Quality Standards</h4>
                </div>
              </div>

              <div class="about-feature-item">
                <div class="feature-icon">
                  <svg
                    width="32"
                    height="32"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                  >
                    <circle cx="12" cy="12" r="10" />
                    <path d="M12 6v6l4 2" />
                  </svg>
                </div>

                <div>
                  <h4>Efficient and Timely Delivery</h4>
                </div>
              </div>

              <div class="about-feature-item">
                <div class="feature-icon">
                  <svg
                    width="32"
                    height="32"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                  >
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                  </svg>
                </div>

                <div>
                  <h4>Highly Experienced Expert Team</h4>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =========================
        سكشن الرؤية والرسالة
    ========================== -->
    <section class="vision-mission">
      <div class="container">
        <div class="vm-grid">
          <div class="vm-card vision-card">
            <div class="vm-icon">
              <svg
                width="48"
                height="48"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
              >
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                <circle cx="12" cy="12" r="3" />
              </svg>
            </div>

            <h3 class="vm-title">Our Vision</h3>

            <p class="vm-description">
              Andromeda envisions becoming a globally recognized leader in
              academic publishing and research support, empowering scientists
              and scholars to share knowledge without barriers. We strive to
              shape the future of scholarly communication by promoting open
              science, ethical publishing practices, and impactful research that
              contributes to scientific advancement and societal development.
            </p>
          </div>

          <div class="vm-card mission-card">
            <div class="vm-icon">
              <svg
                width="48"
                height="48"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
              >
                <polygon
                  points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"
                />
              </svg>
            </div>

            <h3 class="vm-title">Our Mission</h3>

            <p class="vm-description">
              Andromeda's mission is to advance scholarly knowledge by providing
              high-quality, peer-reviewed, open-access publishing platforms that
              support researchers, academics, and professionals worldwide.
              Through journals, books, conferences, academic services, and
              capacity-building workshops, we are committed to upholding the
              highest standards of academic integrity, editorial excellence, and
              accessibility, while fostering innovation and interdisciplinary
              collaboration across the global research community.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- =========================
        الفوتر
    ========================== -->

<?php require_once 'includes/footer.php'; ?>

    <script src="js/nav.js"></script>
  </body>
</html>
