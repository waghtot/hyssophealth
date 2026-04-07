<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">


<meta name="description" content="Trusted Occupational Health provider in London offering SME-focused OH services, workplace health support, health surveillance, case management, and employee wellbeing solutions.">
<meta name="keywords" content="Occupational Health London, OH services SMEs, workplace health support, employee wellbeing services, health and safety support, workplace risk management, sickness absence management, return to work support, health surveillance London, ergonomic assessments, mental health support at work, outsourced occupational health, HSE compliant health surveillance">
<meta name="author" content="Hyssop Health">
<meta name="robots" content="index, follow">

<!-- Viewport -->
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Open Graph (Facebook / LinkedIn) -->
<meta property="og:title" content="Occupational Health Services London | SME Workplace Health Support">
<meta property="og:description" content="Proactive and tailored Occupational Health services for SMEs in London. Reduce absence, improve wellbeing, and stay HSE compliant.">
<meta property="og:type" content="website">
<meta property="og:url" content="https://hyssophealth.co.uk/">
<meta property="og:image" content="https://hyssophealth.co.uk/wp-content/uploads/2023/05/logo.png">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Occupational Health Services London for SMEs">
<meta name="twitter:description" content="Affordable, flexible Occupational Health services including health surveillance, case management, and workplace wellbeing programmes.">
<meta name="twitter:image" content="https://hyssophealth.co.uk/wp-content/uploads/2023/05/logo.png">

<!-- Geo Targeting -->
<meta name="geo.region" content="GB-LND">
<meta name="geo.placename" content="London">
<meta name="geo.position" content="51.5074;-0.1278">
<meta name="ICBM" content="51.5074, -0.1278">
<link rel="canonical" href="https://hyssophealth.co.uk/">


    <title>Hyssop Health</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="view/hh.css?v=<?php echo time(); ?>">
    <script src="js/sweetalert.min.js"></script>
  </head>
  <body>
    <div class="container">
    <?php
      require_once('view/navbar.php');
      switch($_SERVER['REQUEST_URI']){
      case '/':
        require_once('view/introduction.php');
      require_once('view/carousel.php');
      break;
      case '/services':
        require_once('view/services.php');
        break;
        case '/aboutus':
          require_once('view/aboutus.php');
        break;
        case '/contactus':
          require_once('view/contactus.php');
        break;
        case '/resources':
          require_once('view/resources.php');
        break;
        case '/clients':
          require_once('view/clients.php');
          break;
        default:
        require_once('view/introduction.php');
          require_once('view/carousel.php');
      break;
      }
    ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.9/jquery.validate.js"></script>
    <script src="js/email.js?v=<?php echo time(); ?>"></script>


<script async src="https://www.googletagmanager.com/gtag/js?id=G-WGZZN2PSCW"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-WGZZN2PSCW');
</script>


  </body>
</html>