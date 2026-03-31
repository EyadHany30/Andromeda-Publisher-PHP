<?php
$pageTitle = "BSM 2025 Conference — Andromeda Publisher";
$metaDesc  = "Beyond Standard Model 2025 conference proceedings and details, published by Andromeda Publisher.";
$pageCSS   = '<link rel="stylesheet" href="style/bsm2025.css" />';
require_once 'includes/header.php';
require_once 'includes/nav.php';
?>

<div class="proceedings-page">
      <div class="proceedings-header">
        <h2 class="proceedings-title">
          Beyond Standard Model: From Theory to Experiment (BSM-2025)
        </h2>
      </div>
      <div class="proceedings-layout">
        <aside class="proceedings-sidebar">
          <div class="sidebar-box">
            <a href="bsm2025.php" class="sidebar-item active"> BSM(2025) </a>
            <a href="bsm2023.php" class="sidebar-item"> BSM(2023) </a>
            <a href="bsm2021.php" class="sidebar-item"> BSM(2021) </a>
            <a href="nudm2020.php" class="sidebar-item"> NDM(2020) </a>
            <a href="bsm2017.php" class="sidebar-item"> BSM(2017) </a>
          </div>
        </aside>

        <div class="proceedings-content">
          <!-- 1 -->
          <div class="paper-item">
            <h2 class="paper-title">
              Texture Zero in the Neutrino Mass Matrix through a Bottom-up
              Approach
            </h2>
            <p class="paper-authors">
              Iffat Ara Mazumder <sup>1</sup>, Rupak Dutta <sup>1</sup>
            </p>
            <p class="paper-affiliation">
              <sup>1</sup> National Institute of Technology Silchar - 788010,
              India
            </p>
            <button class="abstract-btn" onclick="toggleAbstract('abstract1')">
              Show Abstract
            </button>
            <div id="abstract1" class="abstract-content">
              We explore the possibility of texture zero in neutrino mass matrix
              through a bottom-up approach. We study all the six possible
              elements in the neutrino mass matrix using current experimental
              data. We find that ee element can vanish only for normal
              hierarchy, whereas, five elements — eµ, eτ, µµ, µτ and ττ — vanish
              for normal and inverted hierarchy. Moreover, we predict range of
              the lowest neutrino mass, Dirac CP violating phase and Majorana CP
              violating phases for which the elements of the neutrino mass
              matrix can be zero.
            </div>

            <a
              class="pdf-btn"
              href="proceedings/Beyond Standard Model From Theory To Experiment (BSM-2025)/p1.pdf"
            >
              Download PDF
            </a>
          </div>

          <!-- 2 -->
          <div class="paper-item">
            <h2 class="paper-title">
              Probing the Sterile Neutrino Dipole Portal via Low-Energy Electron
              Recoils
            </h2>

            <p class="paper-authors">
              M F Mustamin <sup>2</sup>, M Demirci <sup>1</sup>
            </p>

            <p class="paper-affiliation">
              Department of Physics, Karadeniz Technical University, Türkiye
            </p>

            <button class="abstract-btn" onclick="toggleAbstract('abstract2')">
              Show Abstract
            </button>

            <div id="abstract2" class="abstract-content">
              We probe the sterile neutrino dipole portal via low-energy
              electronic recoil data from rent direct detec- tion experiments.
              We provide limits on the active-sterile neutrino transition
              magnetic moments from the PandaX-4T and XENONnT dataset.
              Performing detailed statistical analyses, we derive the one degree
              of freedom limits of the dipole portal. Direct detections offer a
              unique framework for studying all possible neutrino flavors. This
              is achieved by using different neutrino flavors from the solar
              neutrino probability.
            </div>
            <a
              class="pdf-btn"
              href="proceedings/Beyond Standard Model From Theory To Experiment (BSM-2025)/p2.pdf"
            >
              Download PDF
            </a>
          </div>
        </div>
      </div>
    </div>

<?php require_once 'includes/footer.php'; ?>

    <script src="js/abstract.js"></script>
    <script src="js/nav.js"></script>
  </body>
</html>
