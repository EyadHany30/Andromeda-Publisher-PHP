<?php
$pageTitle = "Andromeda Publisher — Open Access Publishing";
$metaDesc  = "Andromeda Publishing and Academic Services — open access journals, academic books, conferences and editorial services empowering scientists worldwide.";
$pageCSS   = '<link rel="stylesheet" href="style/index.css" />';
require_once 'includes/header.php';
require_once 'includes/nav.php';
?>

<!-- =========================
         القسم الرئيسي / Hero
    ========================== -->
    <section class="hero" id="home">
      <div class="hero-slider">
        <div class="hero-slide active">
          <div class="hero-img-wrapper">
            <img src="assets/i1.jpeg" alt="Hero Image" class="hero-slide-img" />
          </div>

          <!-- طبقة تغميق فوق الصورة -->
          <div class="hero-overlay"></div>

          <div class="container">
            <div class="hero-content">
              <h1 class="hero-title">Open Access Publishing</h1>
              <p class="hero-subtitle">Empowering Scientists through Science</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <div class="section-divider"></div>

    <!-- =========================
         قسم المجلات
    ========================== -->
    <section class="journals-carousel-section">
      <div class="journals-carousel-bg">
        <div class="container">
          <div class="section-header section-header-offset">
            <div class="section-title-wrapper">
              <h2 class="section-title">Journals</h2>
            </div>
          </div>

          <!-- الكاروسيل -->
          <div
            class="journals-carousel journals-carousel-offset"
            data-component="JournalsCarousel"
          >
            <div class="journals-carousel__collection">
              <div class="journals-carousel__list">
                <!-- Journal 1 -->
                <div
                  class="journals-carousel__item"
                  data-animation="fadeIn"
                  data-delay="0.0"
                  tabindex="0"
                >
                  <img
                    class="journals-carousel__image"
                    src="assets/journals/seas.png"
                    alt="SEAS Journal"
                  />
                  <div class="journals-carousel__content">
                    <a
                      class="journals-carousel__link"
                  target="_blank"
                      href="https://seas.andromedapublisher.org/index.php/SEAS"
                    >
                      <h4 class="journals-carousel__title">SEAS</h4>
                      <span class="journals-carousel__link-text">
                        View Details
                        <i class="fa-solid fa-arrow-right icon icon--right"></i>
                      </span>
                    </a>
                  </div>
                </div>

                <!-- Journal 2 -->
                <div
                  class="journals-carousel__item"
                  data-animation="fadeIn"
                  data-delay="0.1"
                  tabindex="0"
                >
                  <img
                    class="journals-carousel__image"
                    src="assets/journals/jais.png"
                    alt="JAIS Journal"
                  />
                  <div class="journals-carousel__content">
                    <a
                      class="journals-carousel__link"
                  target="_blank"
                      href="https://jais.andromedapublisher.org/index.php/JAIS"
                    >
                      <h4 class="journals-carousel__title">JAIS</h4>
                      <span class="journals-carousel__link-text">
                        View Details
                        <i class="fa-solid fa-arrow-right icon icon--right"></i>
                      </span>
                    </a>
                  </div>
                </div>

                <!-- Journal 3 -->
                <div
                  class="journals-carousel__item"
                  data-animation="fadeIn"
                  data-delay="0.2"
                  tabindex="0"
                >
                  <img
                    class="journals-carousel__image"
                    src="assets/journals/jmlfs.png"
                    alt="JMLFS Journal"
                  />
                  <div class="journals-carousel__content">
                    <a
                      class="journals-carousel__link"
                  target="_blank"
                      href="https://mlfs.andromedapublisher.org/index.php/JMLFS"
                    >
                      <h4 class="journals-carousel__title">JMLFS</h4>
                      <span class="journals-carousel__link-text">
                        View Details
                        <i class="fa-solid fa-arrow-right icon icon--right"></i>
                      </span>
                    </a>
                  </div>
                </div>
                <!-- Journal 4 -->
                <div
                  class="journals-carousel__item"
                  data-animation="fadeIn"
                  data-delay="0.3"
                  tabindex="0"
                >
                  <img
                    class="journals-carousel__image"
                    src="assets/journals/phep.png"
                    alt="PHEP Journal"
                  />
                  <div class="journals-carousel__content">
                    <a
                      class="journals-carousel__link"
                  target="_blank"
                      href="https://phep.andromedapublisher.org/index.php/PHEP"
                    >
                      <h4 class="journals-carousel__title">PHEP</h4>
                      <span class="journals-carousel__link-text">
                        View Details
                        <i class="fa-solid fa-arrow-right icon icon--right"></i>
                      </span>
                    </a>
                  </div>
                </div>

                <!-- Journal 5 -->
                <div
                  class="journals-carousel__item"
                  data-animation="fadeIn"
                  data-delay="0.4"
                  tabindex="0"
                >
                  <img
                    class="journals-carousel__image"
                    src="assets/journals/awl.png"
                    alt="AWL Journal"
                  />
                  <div class="journals-carousel__content">
                    <a
                      class="journals-carousel__link"
                  target="_blank"
                      href="https://awl.andromedapublisher.org/index.php/AWL"
                    >
                      <h4 class="journals-carousel__title">AWL</h4>
                      <span class="journals-carousel__link-text">
                        View Details
                        <i class="fa-solid fa-arrow-right icon icon--right"></i>
                      </span>
                    </a>
                  </div>
                </div>

                <!-- Journal 6 -->
                <div
                  class="journals-carousel__item"
                  data-animation="fadeIn"
                  data-delay="0.5"
                  tabindex="0"
                >
                  <img
                    class="journals-carousel__image"
                    src="assets/journals/ttp.png"
                    alt="TTP Journal"
                  />
                  <div class="journals-carousel__content">
                    <a
                      class="journals-carousel__link"
                  target="_blank"
                      href="https://ttp.andromedapublisher.org/index.php/ttpjournal"
                    >
                      <h4 class="journals-carousel__title">TTP</h4>
                      <span class="journals-carousel__link-text">
                        View Details
                        <i class="fa-solid fa-arrow-right icon icon--right"></i>
                      </span>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- زر عرض كل المجلات -->
          <div class="section-footer section-footer-center">
            <a href="journals.php" class="btn-primary">View all journals</a>
          </div>
        </div>
      </div>
    </section>

    <div class="section-divider"></div>

    <!-- =========================
         قسم الأخبار
    ========================== -->
    <section class="section-header">
      <div class="container">
        <div class="section-title-wrapper">
          <h2 class="section-title">News</h2>
        </div>

        <div class="hero-slider-box">
          <div class="news-slider">
            <!-- Slide 1 -->
            <div class="slide active">
              <div class="slide-content">
                <span class="slide-badge">Conference</span>
                <h3 class="slide-title">
                  NuDM-2026: Neutrinos and Dark Matter
                </h3>
                <p class="slide-description">
                  International conference on neutrino physics and dark matter,
                  featuring talks, presentations, and discussions. it will be
                  held on Dec 14-17,2026 in Aswan , Egypt
                </p>
                <a
                  href="https://indico.cern.ch/event/1609263/"
                  class="slide-link"
                  target="_blank"
                >
                  Read More <i class="fas fa-arrow-right"></i>
                </a>
              </div>

              <div class="slide-image">
                <img src="assets/c1.jpeg" alt="Research Paper" />
              </div>
            </div>

            <!-- Slide 2 -->
            <div class="slide">
              <div class="slide-content">
                <span class="slide-badge">Special Issue</span>
                <h3 class="slide-title">
                  Fundamental & Applied Physics Workshop
                </h3>
                <p class="slide-description">
                  Peer-reviewed physics research from the Fourth African
                  Conference, promoting advances and collaboration.
                </p>
                <a
                  href="https://jais.andromedapublisher.org/index.php/JAIS"
                  class="slide-link"
                  target="_blank"
                >
                  Learn More <i class="fas fa-arrow-right"></i>
                </a>
              </div>

              <div class="slide-image">
                <img src="assets/s1.jpeg" alt="Conference" />
              </div>
            </div>
          </div>

          <!-- أزرار ونقاط السلايدر -->
          <div class="slider-nav">
            <button
              class="nav-btn prev-btn"
              type="button"
              aria-label="Previous slide"
            >
              <i class="fas fa-chevron-left"></i>
            </button>

            <div class="slider-dots">
              <span class="dot active"></span>
              <span class="dot"></span>
            </div>

            <button
              class="nav-btn next-btn"
              type="button"
              aria-label="Next slide"
            >
              <i class="fas fa-chevron-right"></i>
            </button>
          </div>
        </div>
      </div>
    </section>

    <div class="section-divider"></div>

    <!-- =========================
         قسم الكتب
    ========================== -->
    <section class="section-block">
      <div class="section-header">
        <div class="container">
          <div class="section-title-wrapper">
            <h2 class="section-title">Books</h2>
          </div>
        </div>
      </div>

      <div class="book-section-content">
        <div class="container">
          <div class="book-shadow-wrapper">
            <div class="book-frame">
              <div class="book-content-layout">
                <div class="book-text-section">
                  <p class="book-description">
                    We publish high-quality academic and professional books,
                    including monographs, edited volumes, conference
                    proceedings, and reference works, across a wide range of
                    disciplines.
                  </p>

                  <a href="books.php" class="slidee-link">
                    Read More <i class="fas fa-arrow-right"></i>
                  </a>
                </div>

                <div class="book-image-section">
                  <img
                    src="assets/b4.jpeg"
                    alt="Books Collection"
                    class="book-image"
                  />
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <div class="section-divider"></div>

    <!-- =========================
         الخدمات الأكاديمية
    ========================== -->
    <section class="section-block" id="academic-service">
      <div class="section-header">
        <div class="container">
          <div class="section-title-wrapper">
            <h2 class="section-title">Academic Services</h2>
          </div>
        </div>
      </div>

      <div class="services-container">
        <div class="services-grid">
          <div class="service-card">
            <h3 class="service-title">Language Editing</h3>
            <p class="service-description">
              Editing and refining text for clarity, style, and structure.
            </p>
            <a href="contact.php" class="btn-primary">Get quotation</a>
          </div>

          <div class="service-card">
            <h3 class="service-title">Manuscript Formatting</h3>
            <p class="service-description">
              Formatting text, references, and visuals.
            </p>
            <a href="contact.php" class="btn-primary">Get quotation</a>
          </div>

          <div class="service-card">
            <h3 class="service-title">Academic Translation</h3>
            <p class="service-description">Text proofreading and correction</p>
            <a href="contact.php" class="btn-primary">Get quotation</a>
          </div>
        </div>
      </div>
    </section>

    <div class="section-divider"></div>

    <!-- =========================
         المؤتمرات والفعاليات
    ========================== -->
    <section class="section-block">
      <div class="section-header">
        <div class="container">
          <div class="section-title-wrapper">
            <h2 class="section-title">Conference & Events</h2>
          </div>
        </div>
      </div>

      <div class="org-section-content">
        <div class="container">
          <div class="org-grid">
            <a
              href="https://indico.cern.ch/event/1507517/"
                  target="_blank"
              class="conference-card large"
            >
              <div class="conference-image">
                <img src="assets/conferences/c5.jpg" alt="Conference 5" />
              </div>
              <div class="conference-info">
                <div class="conference-date">
                  <span class="day">6</span>
                  <span class="month">Oct</span>
                </div>
                <h3 class="conference-title"">
                  Beyond Standard Model: From Theory to Experiment - Istanbul
                </h3>
              </div>
            </a>

            <a
              href="https://indico.cern.ch/event/1368274/"
                  target="_blank"
              class="conference-card large"
            >
              <div class="conference-image">
                <img src="assets/conferences/c1 .jpeg" alt="Conference 1" />
              </div>
              <div class="conference-info">
                <div class="conference-date">
                  <span class="day">11</span>
                  <span class="month">Dec</span>
                </div>
                <h3 class="conference-title" ">
                  International Conference on Neutrinos and Dark Matter - Giza
                </h3>
              </div>
            </a>

            <a
              href="https://indico.cern.ch/event/1488071/"
                  target="_blank"
              class="conference-card small"
            >
              <div class="conference-image">
                <img src="assets/conferences/c8.jpeg" alt="Conference 8" />
              </div>
              <div class="conference-info">
                <div class="conference-date">
                  <span class="day">20</span>
                  <span class="month">Oct</span>
                </div>
                <h3 class="conference-title" ">
                  Physics in Collision - Gatherings
                </h3>
              </div>
            </a>
          </div>
        </div>
      </div>
    </section>

    <div class="section-divider"></div>

    <!-- =========================
         الإحصائيات
    ========================== -->
    <section class="stats">
      <div class="container">
        <div class="stats-grid">
          <div class="stat-item">
            <div class="stat-number" data-target="200">0</div>
            <div class="stat-label">No Of Submissions</div>
          </div>

          <div class="stat-item">
            <div class="stat-number" data-target="6">0</div>
            <div class="stat-label">Journals</div>
          </div>

          <div class="stat-item">
            <div class="stat-number" data-target="8">0</div>
            <div class="stat-label">Books</div>
          </div>

          <div class="stat-item">
            <div class="stat-number" data-target="10">0</div>
            <div class="stat-label">Conferences</div>
          </div>

          <div class="stat-item">
            <div class="stat-number" data-target="10">0</div>
            <div class="stat-label">Years Of Experience</div>
          </div>
        </div>
      </div>
    </section>

    <!-- =========================
         الفوتر
    ========================== -->

<?php require_once 'includes/footer.php'; ?>

    <script src="js/index.js"></script>
    <script src="js/nav.js"></script>
  </body>
</html>
