<?php
// --- DATABASE CONNECTION ---
$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "projet2";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli($servername, $username, $password, $database);
$conn->set_charset("utf8mb4");

// Whitelists exactes d'après le SQL (SET)
$SERVICES = [
  'ESTHETIQUE DENTAIRE',
  'IMPLANTOLOGIE',
  'CHIRURGIE',
  'ORTHODONTIE',
  'TRAITEMENT INVISALIGN',
  'PROTHESE',
  'PARODONTIE',
  'PEDODONTIE',
  'BLANCHIMENT DENTAIRE',
  'RADIOLOGIE PANORAMIQUE'
];

$SLOTS = ['09:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00','17:00','18:00'];

$SOURCES = ['Google','Instagram','Facebook','Autre'];

// Normalise un libellé venant du formulaire vers la valeur SET attendue
function normalize_label($label) {
  $map = [
    'ESTHÉTIQUE DENTAIRE' => 'ESTHETIQUE DENTAIRE',
    'PROTHÈSE' => 'PROTHESE',
    'PÉDODONTIE' => 'PEDODONTIE',
  ];
  $t = trim($label);
  return $map[$t] ?? $t;
}

// --- FORM HANDLING ---
$success_message = $error_message = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  // Champs du formulaire
  $name    = trim($_POST['name']   ?? '');
  $phone   = trim($_POST['phone']  ?? '');
  $email   = trim($_POST['email']  ?? '');
  $objet   = normalize_label($_POST['objet'] ?? '');
  $time    = trim($_POST['time']   ?? '');
  $message = trim($_POST['message']?? '');
  $source  = trim($_POST['source'] ?? '');

  // Validations minimales
  if ($name === '' || $phone === '' || $email === '' || $objet === '' || $time === '' || $source === '') {
    $error_message = "Veuillez remplir tous les champs obligatoires.";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error_message = "Email invalide.";
  } elseif (!in_array($objet, $SERVICES, true)) {
    $error_message = "Service invalide.";
  } elseif (!in_array($time, $SLOTS, true)) {
    $error_message = "Heure invalide.";
  } elseif (!in_array($source, $SOURCES, true)) {
    $error_message = "Source invalide.";
  } else {
    try {
      $stmt = $conn->prepare("
        INSERT INTO rendezvous
        (nom_et_prenom, telephone, email, choisir_un_service, le_temps_de_rendez, message, comment_nous_avez_trouve)
        VALUES (?, ?, ?, ?, ?, ?, ?)
      ");
      $stmt->bind_param("sssssss", $name, $phone, $email, $objet, $time, $message, $source);
      $stmt->execute();
      $success_message = "Votre rendez-vous a été enregistré avec succès.";
      $stmt->close();
    } catch (mysqli_sql_exception $e) {
      $error_message = "Erreur lors de l'enregistrement: " . $e->getMessage();
    }
  }
}
?>
<!doctype html>
<html lang="en" class="scroll-smooth">
  <head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Clinique Dentaire</title>
    <link
      rel="shortcut icon"
      href="images/logo01.png"
      type="image/x-icon"
    />
<!-- ====================================================== whatsapp icon ============================================================ -->

        <!-- CSS FILES -->        
        <link href="css/bootstrap.min.css" rel="stylesheet">

        <link href="css/bootstrap-icons.css" rel="stylesheet">

        <link href="css/templatemo-kind-heart-charity.css" rel="stylesheet">

<div class="whatsapp-container">
    <div class="whatsapp-popover">
        <div class="popover-message-bubble">
            Comment puis-je vous aider ?
        </div>
    </div>
    
    <a href="https://wa.me/212697888580" 
       target="_blank" 
       class="whatsapp-button">
        <i class="fab fa-whatsapp"></i> 
    </a>
</div>
<!-- ====================================================== phone icon ============================================================ -->
 <div class="phone-container">
    
    <a href="tel:+212697888580" 
       class="phone-button">
        <i class="fas fa-phone-alt"></i> 
    </a>
    
    <div class="phone-popover">
        </div>
    </div>
</div>
<!-- ====================================================== header ============================================================ -->

</head>
    
<body id="section_1">

<header class="site-header">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-12 d-flex flex-wrap">
                <p class="d-flex me-4 mb-0">
                    <i class="bi-geo-alt me-2"></i>
                    Casa Anoual
                </p>
                <p class="d-flex mb-0">
                    <i class="bi-envelope me-2"></i>
                    <a href="https://mail.google.com/mail/?view=cm&fs=1&to=Drzniber@gmail.com" target="_blank">
                       
                    </a>
                </p>
            </div>

            <div class="col-lg-3 col-12 ms-auto d-lg-block d-none">
                <ul class="social-icon">
                    <li class="social-icon-item"><a href="#" class="social-icon-link bi-geo-alt"></a></li>
                    <li class="social-icon-item"><a href="https://www.instagram.com/cd.casaanoual/" class="social-icon-link bi-instagram"></a></li>
                    <li class="social-icon-item"><a href="#" class="social-icon-link bi-whatsapp"></a></li>
                    <li class="social-icon-item"><a href="#" class="social-icon-link bi-telephone"></a></li>
                </ul>
            </div>
        </div>
    </div>
</header>
<!-- ====== HOME -->
        <nav class="navbar navbar-expand-lg bg-light shadow-lg">
            <div class="container">
                <a class="navbar-brand" href="index.html">
                    <img src="images/logo01.png" class="logo img-fluid" alt="Kind Heart Charity">
                    <span>
                        Clinique Dentaire Casa Anoual
                        <small>Dr ZNIBER Mounir</small>
                    </span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link click-scroll" href="#top">Accueil</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link click-scroll" href="#section_2">clinique</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link click-scroll" href="#section_3">Causes</a>
                        </li>

                          <li class="nav-item dropdown">
                            <a class="nav-link click-scroll dropdown-toggle" href="#section_5" id="navbarLightDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">Services</a>

                            <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="navbarLightDropdownMenuLink">

                                <li><a class="dropdown-item" href="Servises.html">ESTHETIQUE DENTAIRE</a></li>
                                <li><a class="dropdown-item" href="Servises.html">IMPLANTOLOGIE</a></li>
                                <li><a class="dropdown-item" href="Servises.html">CHIRURGIE</a></li>
                                <li><a class="dropdown-item" href="Servises.html">ORTHODONTIE </a></li>
                                <li><a class="dropdown-item" href="Servises.html">TRAITEMENT INVISALIGN</a></li>
                                <li><a class="dropdown-item" href="Servises.html">PROTHESE</a></li>
                                <li><a class="dropdown-item" href="Servises.html">PARODONTIE</a></li>
                                <li><a class="dropdown-item" href="Servises.html">PEDODONTIE</a></li>
                                <li><a class="dropdown-item" href="Servises.html">BLANCHIMENT DENTAIRE</a></li>
                                <li><a class="dropdown-item" href="Servises.html">RADIOLOGIE PANORAMIQUE</a></li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link click-scroll" href="#section_6">Avis</a>

                    
                        </li>

                        <li class="nav-item">
            <li class="nav-item"><a class="nav-link" href="index.html#section_7">MÉDIAS</a></li>
                        </li>
                        <li class="nav-item ms-3">
                            <a class="nav-link clickable" href="FAQ.html">F.A.Q</a>
                        </li>           

                        <li class="nav-item ms-3">
                            <a class="nav-link custom-btn custom-border-btn btn" href="rendezvous.php">RDV+</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Clinique Dentaire - Rendez-vous</title>
  <link rel="shortcut icon" href="images/logo01.png" type="image/x-icon" />
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="css/bootstrap-icons.css" rel="stylesheet">
  <link href="css/templatemo-kind-heart-charity.css" rel="stylesheet">
</head>
<body>

<main>
<section class="appointment-section">
  <div class="container">
    <div class="row">
      <div class="col-lg-8 col-12 mx-auto">
        <div class="appointment-form">
          <h2>Prendre Rendez-vous</h2>

          <!-- ✅ Feedback messages -->
          <?php if (!empty($success_message)): ?>
              <div class="alert alert-success"><?= $success_message ?></div>
          <?php elseif (!empty($error_message)): ?>
              <div class="alert alert-danger"><?= $error_message ?></div>
          <?php endif; ?>

          <form action="" method="post">
            <div class="form-group">
              <input type="text" id="name" name="name" required />
              <label for="name">Nom et Prénom *</label>
            </div>

            <div class="form-row">
              <div class="form-group">
                <input type="tel" id="phone" name="phone" required />
                <label for="phone">Téléphone *</label>
              </div>
              <div class="form-group">
                <input type="email" id="email" name="email" required />
                <label for="email">Email *</label>
              </div>
            </div>

            <div class="form-group">
              <select id="objet" name="objet" required>
                <option value="">Choisir un service</option>
                <option>ESTHÉTIQUE DENTAIRE</option>
                <option>IMPLANTOLOGIE</option>
                <option>CHIRURGIE</option>
                <option>ORTHODONTIE</option>
                <option>TRAITEMENT INVISALIGN</option>
                <option>PROTHÈSE</option>
                <option>PARODONTIE</option>
                <option>PÉDODONTIE</option>
                <option>BLANCHIMENT DENTAIRE</option>
                <option>RADIOLOGIE PANORAMIQUE</option>
              </select>
            </div>

            <div class="form-row">
              <div class="form-group">
                <select id="time" name="time" required>
                  <option value="">Choisir l’heure</option>
                  <option>09:00</option>
                  <option>10:00</option>
                  <option>11:00</option>
                  <option>12:00</option>
                  <option>13:00</option>
                  <option>14:00</option>
                  <option>15:00</option>
                  <option>16:00</option>
                  <option>17:00</option>
                  <option>18:00</option>
                </select>
              </div>
            </div>

            <div class="form-group">
              <textarea id="message" name="message" rows="4"></textarea>
              <label for="message">Message</label>
            </div>

            <div class="form-group">
              <select id="source" name="source" required>
                <option value="">Sélectionnez une option</option>
                <option>Google</option>
                <option>Instagram</option>
                <option>Facebook</option>
                <option>Autre</option>
              </select>
              <label for="source">Comment nous avez-vous trouvé ?</label>
            </div>

            <button type="submit" class="submit-btn">ENVOYER</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
</main>
<!-- ====================================================== FOOTER ============================================================ -->

        <footer class="site-footer">
  <div class="container">
    <div class="row">

      <!-- About Section -->
      <div class="col-lg-3 col-md-6 footer-about">
        <img src="images/logo01.png" alt="Centre Dentaire Dr ABBASSI Kamal" class="footer-logo">
        <p>
          Le Cabinet Dr. ZNIBER vous accueille dans un environnement moderne et raffiné, dédié à l’excellence en soins dentaires : parodontologie, orthodontie, implantologie et chirurgie esthétique.
        </p>
        <div class="footer-social">
        </div>
      </div>

      <!-- Useful Links -->
      <div class="col-lg-3 col-md-6 footer-links">
        <h5>Liens Utiles</h5>
        <ul>
          <li><a href="#top">Accueil</a></li>
          <li><a href="#section_2">clinique</a></li>
          <li><a href="news-detail.html">Services</a></li>
          <li><a href="#section_6">Avis</a></li>
          <li><a href="#section_7">Galerie</a></li>
          <li><a href="rendezvous.php">RDV+</a></li>
        </ul>
      </div>

      <!-- Services -->
      <div class="col-lg-3 col-md-6 footer-links">
        <h5>Soins & Services</h5>
        <ul>
          <li><a href="news-detail.html">ESTHETIQUE DENTAIRE</a></li>
          <li><a href="news-detail.html">IMPLANTOLOGIE</a></li>
          <li><a href="news-detail.html">CHIRURGIE</a></li>
          <li><a href="news-detail.html">ORTHODONTIE</a></li>
          <li><a href="news-detail.html">TRAITEMENT INVISALIGN</a></li>
          <li><a href="news-detail.html">PROTHESE</a></li>
          <li><a href="news-detail.html">PARODONTIE</a></li>
          <li><a href="news-detail.html">PEDODONTIE</a></li>
          <li><a href="news-detail.html">BLANCHIMENT DENTAIRE</a></li>
          <li><a href="news-detail.html">RADIOLOGIE PANORAMIQUE</a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div class="col-lg-3 col-md-6 footer-contact">
        <h5>Trouvez-Nous</h5>
        <ul class="contact-list">
          <li><i class="bi bi-telephone"></i>0697888580</li>
          <li><i class="bi bi-envelope"></i> Drzniber@gmail.com</li>
          <li><i class="bi bi-geo-alt"></i> 2e etage, en face de la station de tramway Anoual, V office, Bd Anoual, Casablanca 20160</li>
        </ul>
      </div>

<a href="https://www.google.com/maps/place/Clinique+Dentaire+Casa+Anoual+-+Dr+ZNIBER/@33.5692163,-7.624533,649m/data=!3m2!1e3!4b1!4m6!3m5!1s0xda7d3b69d7dd455:0xc9315810361d4a8e!8m2!3d33.5692163!4d-7.624533!16s%2Fg%2F11x_pl2vf9?entry=ttu&g_ep=EgoyMDI1MTAwNC4wIKXMDSoASAFQAw%3D%3D" class="custom-btn btn mt-3">Itinéraires</a>
                    </div>
                </div>
            </div>
                        <div class="col-lg-6 col-md-5 col-12 d-flex justify-content-center align-items-center mx-auto">
                            <ul class="social-icon">
                                <li class="social-icon-item">
                                    <a href="#" class="social-icon-link bi-whatsapp"></a>
                                </li>

                                <li class="social-icon-item">
                                    <a href="#" class="social-icon-link bi-telephone"></a>
                                </li>

                                <li class="social-icon-item">
                                    <a href="https://www.instagram.com/cd.casaanoual" class="social-icon-link bi-instagram"></a>
                                </li>

                                <li class="social-icon-item">
                                    <a href="#" class="social-icon-link bi-geo-alt"></a>
                                </li>

                                <li class="social-icon-item">

                                </li>
                               </div>
            </div>
          </div>
        </div>
        <div class="col-lg-12">
          <div class="sub-footer">
            <p>Copyright © 2025 Dr. Zniber
            <br>
			<a rel="nofollow" href="" title="CSS Templates"></a></p>
          </div>
        </div>
      </div>
    </div>
  </footer>
                            </ul>
                        </div>
                        
                    </div>
                </div>
            </div>
        </footer>
        <!-- JAVASCRIPT FILES -->
        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script src="js/jquery.sticky.js"></script>
        <script src="js/click-scroll.js"></script>
        <script src="js/counter.js"></script>
        <script src="js/custom.js"></script>
        

    </body>
</html>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
