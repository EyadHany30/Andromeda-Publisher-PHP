<?php
// $pageTitle   - set before including this file
// $pageCSS     - page-specific <link> tag(s) (string)
// $extraHead   - any additional <head> content e.g. extra font weights (optional)
// $metaDesc    - page meta description for SEO (optional)
if (!isset($pageTitle))    $pageTitle    = "Andromeda Publisher";
if (!isset($pageCSS))      $pageCSS      = "";
if (!isset($extraHead))    $extraHead    = "";
if (!isset($metaDesc))     $metaDesc     = "Andromeda Publishing and Academic Services — open access journals, academic books, conferences and editorial services for scientists worldwide.";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($metaDesc); ?>" />

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/logos/andromeda.png" />
    <link rel="shortcut icon" type="image/png" href="assets/logos/andromeda.png" />

    <!-- Icons & Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />

    <!-- Shared styles -->
    <link rel="stylesheet" href="style/footer&nav.css" />

    <!-- Page-specific styles -->
    <?php echo $pageCSS; ?>

    <!-- Any extra head content (additional fonts, meta tags, etc.) -->
    <?php echo $extraHead; ?>
  </head>
  <body>
