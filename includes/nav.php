    <!-- ========================= Header Top / Logo ========================== -->
    <div class="header-top">
      <div class="container">
        <button class="burger-btn" id="burgerBtn" aria-label="Toggle Menu">
          <span></span>
          <span></span>
          <span></span>
        </button>
        <div class="logo">
          <a href="index.php">
            <img src="assets/logos/andromeda.png" alt="Andromeda" class="logo-img" />
          </a>
        </div>

        <div class="mobile-overlay" id="mobileOverlay">
          <nav class="mobile-nav-links">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="journals.php">Journals</a>
            <a href="books.php">Books</a>
            <a href="conference.php">Conferences</a>
            <a href="proceeding.php">Proceedings</a>
            <a href="contact.php" class="nav-cta">Contact Us</a>
          </nav>
        </div>
      </div>
    </div>

    <!-- ========================= Main Navigation ========================== -->
    <nav class="main-nav" id="mainNav">
      <div class="container">
        <ul class="nav-list">
          <li><a href="index.php">Home</a></li>
          <li><a href="about.php">About</a></li>

          <!-- Dropdown: Journals -->
          <li class="dropdown">
            <a href="journals.php" class="dropdown-toggle">
              Journals
              <i class="fas fa-chevron-down dropdown-icon"></i>
            </a>
            <ul class="dropdown-menu">
              <li><a href="https://awl.andromedapublisher.org/index.php/AWL" target="_blank">AWL</a></li>
              <li><a href="https://jais.andromedapublisher.org/index.php/JAIS" target="_blank">JAIS</a></li>
              <li><a href="https://mlfs.andromedapublisher.org/index.php/JMLFS" target="_blank">JMLFS</a></li>
              <li><a href="https://seas.andromedapublisher.org/index.php/SEAS" target="_blank">SEAS</a></li>
              <li><a href="https://phep.andromedapublisher.org/index.php/PHEP" target="_blank">PHEP</a></li>
              <li><a href="https://ttp.andromedapublisher.org/index.php/ttpjournal" target="_blank">TTP</a></li>
            </ul>
          </li>

          <li><a href="books.php">Books</a></li>

          <!-- Dropdown: Academic Service -->
          <li class="dropdown">
            <a href="index.php#academic-service" class="dropdown-toggle">
              Academic Service
              <i class="fas fa-chevron-down dropdown-icon"></i>
            </a>
            <ul class="dropdown-menu">
              <li><a href="index.php#academic-service">Language Editing</a></li>
              <li><a href="index.php#academic-service">Manuscript Formatting</a></li>
              <li><a href="index.php#academic-service">Academic Translation</a></li>
            </ul>
          </li>

          <li><a href="conference.php">Conferences &amp; Events</a></li>
          <li><a href="proceeding.php">Proceedings</a></li>
          <li><a href="contact.php">Contact Us</a></li>
        </ul>
      </div>
    </nav>
