<!DOCTYPE html>

<html lang="en">
  <style>
    #a1{
      padding-left:20px ;
      margin-left:10px ;
    }
    .fs-2 {
        font-size: 24px; /* Taille de la police */
    }

    .comment-icon {
      position: relative;
      right: 60px;
        width: 80px; 
        height: 80px; 
        color: #87a8ae;
    }
    #commentForm {
    max-width: 600px;
    margin: 0 auto;
    }
  </style>

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Doctor</title>
  <meta content="" name="description">
  <meta content="" name="keywords">
  <!-- style for input comment -->
  
  <!-- end style for input comment -->
  <!-- Favicons -->

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('import/assets/vendor/fontawesome-free/css/all.min.css')}}" rel="stylesheet">
<link href="{{ asset('import/assets/vendor/animate.css/animate.min.css')}}" rel="stylesheet">
<link href="{{ asset('import/assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
<link href="{{ asset('import/assets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
<link href="{{ asset('import/assets/vendor/boxicons/css/boxicons.min.css')}}" rel="stylesheet">
<link href="{{ asset('import/assets/vendor/glightbox/css/glightbox.min.css')}}" rel="stylesheet">
<link href="{{ asset('import/assets/vendor/remixicon/remixicon.css')}}" rel="stylesheet">
<link href="{{ asset('import/assets/vendor/swiper/swiper-bundle.min.css')}}" rel="stylesheet">


  <!-- Template Main CSS File -->
  <link href="{{ asset('import/assets/css/style.css')}}" rel="stylesheet">







































































  <!-- =======================================================
  * Template Name: Medilab
  * Updated: Sep 18 2023 with Bootstrap v5.3.2
  * Template URL: https://bootstrapmade.com/medilab-free-medical-bootstrap-theme/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
 
 
</head>

<body>

  
  

  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top mb-lg-5">
    <div class="container d-flex align-items-center">
      
      <h1  class="logo me-auto"><a href="index.html">Hopital international</a></h1>
      <!-- Uncomment below if you prefer to use an image logo -->

      <nav id="navbar" class="navbar order-last order-lg-0">
        <ul>
          <li><a class="nav-link scrollto active" href="#hero">Accueil</a></li>
          <li><a class="nav-link scrollto" href="#about">Environ</a></li>
          
          <li><a class="nav-link scrollto" href="#doctors">Médecins</a></li>
       

        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->

      <!-- <a href="#appointment" class="appointment-btn scrollto"><span class="d-none d-md-inline">Make an</span> Appointment</a> -->
      <a  id="a1"  href="{{ route('login.show') }}" class="appointment-btn scrollto"><span class="d-none d-md-inline">Aire </span> Médecin
        <i class="fa fa-arrow-right ms-3"></i>
      </a>
      <a id="a2" href="{{ route('afficherdoctor') }}" class="appointment-btn scrollto"><span class="d-none d-md-inline">Aire </span> De Recherche
        <i class="fa fa-arrow-right ms-3"></i>
      </a>
      
    </div>
  </header><!-- End Header -->

  <!-- ======= Hero Section ======= -->
  <section id="hero" class="d-flex align-items-center">
    <div class="container">
      <h1 style="font-size: 30px;">Bienvenue chez Doctor Reservation</h1>
      <h2>Des rendez-vous médicaux sans tracas à tout moment, n’importe où</h2>
     
    </div>
  </section><!-- End Hero -->

  <main id="main">

    <!-- ======= Why Us Section ======= -->
    <section id="why-us" class="why-us">
      <div class="container">
        <div class="row">
          <div class="col-lg-4 d-flex align-items-stretch">
            <div class="content">
              <h3>Pourquoi choisir la réservation d’un médecin ?</h3>
              <p class="text-center">
              Choisissez notre plateforme de réservation de médecins pour une planification des soins de santé sans effort et efficace. Gagnez un temps précieux en Sécurisation des rendez-vous en ligne, garantissant un accès rapide aux professionnels de la santé. Notre système convivial offre commodité et contrôle, vous permettant de gérer facilement vos rendez-vous médicaux. Faites confiance à la fiabilité de notre plateforme et ayez l’esprit tranquille en sachant que vos réservations médicales sont entre de bonnes mains. Simplifiez votre parcours de soins de santé grâce à notre service de réservation de médecins sans tracas et digne de confiance.
              </p>
              <div class="text-center">
                <a href="#about" class="more-btn">Pour en savoir plus<i class="bx bx-chevron-right"></i></a>
              </div>
            </div>
          </div>
          <div class="col-lg-8 d-flex align-items-stretch">
            <div class="icon-boxes d-flex flex-column justify-content-center">
              <div class="row">
                <div class="col-xl-4 d-flex align-items-stretch">
                  <div class="icon-box mt-4 mt-xl-0">
                    <img src="img/online.png" alt="none" width="112px" height="92px">
                    <h4>Réservation sanitaire simple</h4>
                    <p>Choisissez-nous pour des rendez-vous médicaux faciles</p>
                  </div>
                </div>
                <div class="col-xl-4 d-flex align-items-stretch">
                  <div class="icon-box mt-4 mt-xl-0">
                    <img src="img/medical.png" alt="none" width="112px" height="92px" style="margin-bottom: 16px;">
                    <h4>Rendez-vous faciles chez le médecin</h4>
                    <p>Simplifiez la prise de rendez-vous pour vos soins de santé avec nous</p>
                  </div>
                </div>
                <div class="col-xl-4 d-flex align-items-stretch">
                  <div class="icon-box mt-4 mt-xl-0">
                    <img src="img/doctor.png" alt="none" width="112px" height="92px" style="margin-bottom: 16px;">
                    <h4>Rendez-vous médicaux pratiques</h4>
                    <p>Simplifiez les soins de santé avec nous</p>
                  </div>
                </div>
              </div>
            </div><!-- End .content-->
          </div>
        </div>
      </div>
    </section><!-- End Why Us Section -->
    
    <!-- ======= About Section ======= -->
    <section id="about" class="about">
      <div class="container-fluid">

        <div class="row">
          <div class="col-xl-5 col-lg-6 video-box d-flex justify-content-center align-items-stretch position-relative">
            <a href="https://www.youtube.com/watch?v=jDDaplaOz7Q" class="glightbox play-btn mb-4"></a>
          </div>

          <div class="col-xl-7 col-lg-6 icon-boxes d-flex flex-column align-items-stretch justify-content-center py-5 px-lg-5">
            <h3 style="text-align: center;">Votre santé, votre choix</h3>
            <p style="text-align: center;">Nous comprenons que les besoins de chacun en matière de soins de santé sont uniques. C’est pourquoi Doctor Reservation propose un large éventail de professionnels de la santé, vous permettant de choisir le médecin qui correspond le mieux à vos besoins.</p>
            <div class="icon-box">
              <div class="icon"><i class="fa-solid fa-bullseye"></i></div>
              <h4 class="title"><a href="">Notre mission</a></h4>
              <p class="description">Chez Doctor Reservation, notre mission est de transformer la façon dont les gens accèdent aux soins de santé. Nous croyons qu’il est important de rendre le processus de prise de rendez-vous avec les médecins transparent, pratique et convivial.</p>
            </div>

            <div class="icon-box">
              <div class="icon"><i class="fa-solid fa-shield-halved"></i></div>
              <h4 class="title"><a href="">Confidentialité et sécurité</a></h4>
              <p class="description">Notre vie privée est notre priorité. Doctor Reservation utilise des mesures de sécurité robustes pour garantir la confidentialité de vos informations personnelles et médicales. La confiance est le fondement de notre plateforme</p>
            </div>

            <div class="icon-box">
              <div class="icon"><i class="fa-solid fa-comment-dots"></i></div>
              <h4 class="title"><a href="">Rétroaction et amélioration</a></h4>
              <p class="description">Nous apprécions vos commentaires ! Doctor Reservation s’engage dans une démarche d’amélioration continue. Découvrez comment les suggestions des utilisateurs ont joué un rôle crucial dans l’amélioration de notre plateforme au profit de notre communauté.</p>
            </div>

          </div>
        </div>

      </div>
    </section><!-- End About Section -->

    <!-- ======= Counts Section ======= -->
    <section id="counts" class="counts">
      <div class="container">

        <div class="row">

          <div class="col-lg-3 col-md-6">
            <div class="count-box">
              <i class="fas fa-user-md"></i>
              <span data-purecounter-start="0" data-purecounter-end="85" data-purecounter-duration="1" class="purecounter"></span>
              <p>Médecins</p>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 mt-5 mt-md-0">
            <div class="count-box">
              <i class="far fa-hospital"></i>
              <span data-purecounter-start="0" data-purecounter-end="18" data-purecounter-duration="1" class="purecounter"></span>
              <p>Départements</p>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 mt-5 mt-lg-0">
            <div class="count-box">
              <i class="fas fa-flask"></i>
              <span data-purecounter-start="0" data-purecounter-end="12" data-purecounter-duration="1" class="purecounter"></span>
              <p>Laboratoires de recherche</p>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 mt-5 mt-lg-0">
            <div class="count-box">
              <i class="fas fa-award"></i>
              <span data-purecounter-start="0" data-purecounter-end="150" data-purecounter-duration="1" class="purecounter"></span>
              <p>Prix</p>
            </div>
          </div>

        </div>

      </div>
    </section><!-- End Counts Section -->

    <!-- ======= Services Section ======= -->
    
    <!-- ======= Appointment Section ======= -->
   

      

    <!-- ======= Departments Section ======= -->
    <section id="departments" class="departments">
      <div class="container">

        <div class="section-title">
          <h2>Départements</h2>
          
        </div>

        <div class="row gy-4">
          <div class="col-lg-3">
            <ul class="nav nav-tabs flex-column">
              <li class="nav-item">
                <a class="nav-link active show" data-bs-toggle="tab" href="#tab-1">Cardiologie</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#tab-2">Neurologie</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#tab-3">Hépatologie</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#tab-4">Pédiatrie</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#tab-5">Soin des yeux
</a>
              </li>
            </ul>
          </div>
          <div class="col-lg-9">
            <div class="tab-content">
              <div class="tab-pane active show" id="tab-1">
                <div class="row gy-4">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Cardiologie</h3>
                    <p class="fst-italic"> Branche de la médecine du thé qui se concentre sur l’étude, le diagnostic et le traitement des troubles liés au thé blessé et au système circulatoire.</p>
                    <p>Cardiologue, professions médicales spécialisées en cardiologie, fondateurs et gestionnaires de divers commutateurs d’état S Hurt Diziasis, Hurt Velore, Coronaire Arteri Desias, Valfollar Hurt Diziasis, et Arithmias (rythmes normaux blessés).</p>
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                  <img src="{{ asset('import/assets/img/departments-1.jpg')}}" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="tab-2">
                <div class="row gy-4">
                  <div class="col-lg-8 details order-2 order-lg-1">
                   
                    <p class="fst-italic">La neurologie est une spécialité médicale qui se concentre sur l’étude, le diagnostic et le traitement des troubles affectant le système nerveux. Le système nerveux comprend le cerveau, la moelle épinière, les nerfs et les muscles, et les neurologues sont des médecins spécialisés qui traitent des affections qui ont un impact sur ces composants.</p>
                    <p>Les troubles neurologiques peuvent aller d’affections courantes comme les maux de tête et les troubles du sommeil à des affections plus complexes et graves telles que l’épilepsie, les accidents vasculaires cérébraux, la sclérose en plaques et les maladies neurodégénératives comme la maladie d’Alzheimer et la maladie de Parkinson.</p>
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                  <img src="{{ asset('import/assets/img/departments-2.jpg')}}" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="tab-3">
                <div class="row gy-4">
                  <div class="col-lg-8 details order-2 order-lg-1">
                   
                    <p class="fst-italic">
                    L’hépatologie est la branche de la médecine qui se concentre sur l’étude, le diagnostic et le traitement des troubles liés au foie, à la vésicule biliaire, à l’arbre biliaire et au pancréas. Les hépatologues sont des professionnels de la santé spécialisés dans ce domaine et traitent un large éventail d’affections affectant le foie, notamment l’hépatite virale, la maladie alcoolique du foie, la stéatose hépatique, la cirrhose du foie et les tumeurs du foie.</p>
                    
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                  <img src="{{ asset('import/assets/img/departments-3.jpg')}}" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="tab-4">
                <div class="row gy-4">
                  <div class="col-lg-8 details order-2 order-lg-1">
                
                    <p class="fst-italic">La pédiatrie est la branche de la médecine spécialisée dans les soins aux nourrissons, aux enfants et aux adolescents. Les pédiatres sont des professionnels de la santé qui se concentrent sur le bien-être physique, émotionnel et social des jeunes, de la naissance à l’adolescence. Le domaine de la pédiatrie englobe un large éventail d’aspects de la santé, y compris les soins préventifs, le diagnostic et le traitement de diverses conditions médicales spécifiques aux enfants.</p>
                    <p>Les pédiatres traitent un large éventail de problèmes de santé, tels que les infections infantiles, les problèmes de croissance et de développement, les vaccinations et les problèmes de comportement. Ils jouent un rôle crucial dans le suivi et la promotion de la santé globale des enfants, en veillant à ce qu’ils atteignent les étapes de leur développement et qu’ils passent à l’âge adulte avec une santé optimale.</p>
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                  <img src="{{ asset('import/assets/img/departments-4.jpg')}}" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="tab-5">
                <div class="row gy-4">
                  <div class="col-lg-8 details order-2 order-lg-1">
                  
                    <p class="fst-italic">Les soins oculaires, également connus sous le nom de soins ophtalmiques ou optométriques, sont une branche des soins de santé qui se concentre sur le diagnostic, le traitement et la prévention des affections liées aux yeux et à la vision. Les professionnels de la vue comprennent les ophtalmologistes, les optométristes et les opticiens, chacun ayant un rôle spécifique dans le maintien et l’amélioration de la santé oculaire.</p>
                    <p>Les soins oculaires impliquent des examens de la vue de routine pour évaluer la vision et détecter les problèmes potentiels à un stade précoce. ainsi que la prise en charge de diverses affections oculaires telles que les erreurs de réfraction (myopie, hypermétropie, astigmatisme), la cataracte, le glaucome et la dégénérescence maculaire. De plus, les professionnels de la vue jouent un rôle crucial dans la promotion de la santé oculaire, en fournissant des conseils sur la protection oculaire appropriée et en abordant les problèmes liés à la fatigue oculaire, en particulier à l’ère des écrans numériques. Des soins oculaires réguliers sont essentiels pour maintenir une bonne vision et une bonne santé oculaire globale tout au long de la vie.</p>
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                  <img src="{{ asset('import/assets/img/departments-5.jpg') }}" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section><!-- End Départements Section -->

    <!-- ======= Doctors Section ======= -->
    <section id="doctors" class="doctors">
      <div class="container">

        <div class="section-title">
          <h2>Médecins</h2>
        
        </div>

        <div class="row">

          <div class="col-lg-6">
            <div class="member d-flex align-items-start">
            <div class="pic"><img src="{{ asset('import/assets/img/doctors/doctors-1.jpg') }}" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>Walter White</h4>
                <span>Chief Medical Officer</span>
                <p>Explicabo voluptatem mollitia et repellat qui dolorum quasi</p>
                <div class="social">
                  <a href=""><i class="ri-twitter-fill"></i></a>
                  <a href=""><i class="ri-facebook-fill"></i></a>
                  <a href=""><i class="ri-instagram-fill"></i></a>
                  <a href=""> <i class="ri-linkedin-box-fill"></i> </a>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-6 mt-4 mt-lg-0">
            <div class="member d-flex align-items-start">
            <div class="pic"><img src="{{ asset('import/assets/img/doctors/doctors-2.jpg') }}" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>Sarah Jhonson</h4>
                <span>Anesthesiologist</span>
                <p>Aut maiores voluptates amet et quis praesentium qui senda para</p>
                <div class="social">
                  <a href=""><i class="ri-twitter-fill"></i></a>
                  <a href=""><i class="ri-facebook-fill"></i></a>
                  <a href=""><i class="ri-instagram-fill"></i></a>
                  <a href=""> <i class="ri-linkedin-box-fill"></i> </a>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-6 mt-4">
            <div class="member d-flex align-items-start">
            <div class="pic"><img src="{{ asset('import/assets/img/doctors/doctors-3.jpg') }}" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>William Anderson</h4>
                <span>Cardiologie</span>
                <p>Quisquam facilis cum velit laborum corrupti fuga rerum quia</p>
                <div class="social">
                  <a href=""><i class="ri-twitter-fill"></i></a>
                  <a href=""><i class="ri-facebook-fill"></i></a>
                  <a href=""><i class="ri-instagram-fill"></i></a>
                  <a href=""> <i class="ri-linkedin-box-fill"></i> </a>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-6 mt-4">
            <div class="member d-flex align-items-start">
            <div class="pic"><img src="{{ asset('import/assets/img/doctors/doctors-4.jpg') }}" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>Amanda Jepson</h4>
                <span>Neurosurgeon</span>
                <p>Dolorum tempora officiis odit laborum officiis et et accusamus</p>
                <div class="social">
                  <a href=""><i class="ri-twitter-fill"></i></a>
                  <a href=""><i class="ri-facebook-fill"></i></a>
                  <a href=""><i class="ri-instagram-fill"></i></a>
                  <a href=""> <i class="ri-linkedin-box-fill"></i> </a>
                </div>
              </div>
            </div>
          </div>

        </div>

      </div>
    </section><!-- End Doctors Section -->

    <!-- ======= Frequently Asked Questions Section ======= -->
    

    <!-- ======= Testimonials Section ======= -->
   
  
             
      
    <section id="testimonials" class="testimonials">
      <div class="container">

        <div class="testimonials-slider swiper" data-aos="fade-up" data-aos-delay="100">
          <div class="swiper-wrapper">

          @foreach ($commentaires as $comment)
          <div class="swiper-slide">
              <div class="testimonial-wrap">
                <div class="testimonial-item">
                <div class="fs-2 mb-3">
    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-chat-fill comment-icon" viewBox="0 0 16 16">
        <path d="M8 15c4.418 0 8-3.134 8-7s-3.582-7-8-7-8 3.134-8 7c0 1.76.743 3.37 1.97 4.6-.097 1.016-.417 2.13-.771 2.966-.079.186.074.394.273.362 2.256-.37 3.597-.938 4.18-1.234A9 9 0 0 0 8 15"></path>
    </svg><h3>Date:{{ $comment->date }}</h3>
</div>

                  <h3>{{ $comment->nom_complet }}</h3>
                  <p>
                    <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                    {{ $comment->commentaire }}
                    <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                  </p>
                </div>
              </div>
            </div>
            @endforeach   

           

          </div>
          <div class="swiper-pagination"></div>
                  <!--commentaire-->
         <br><br>
         
   
    

   <div >
   
   <div class="container">
    <form action="{{ route('commentaires.store') }}" method="post">
      @csrf
      <div class="mb-3">
      <div class="input-group">
            <span class="input-group-text" id="basic-addon1">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                    <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6"></path>
                </svg>
            </span>
            <input type="text" class="form-control" placeholder="Entrer votre nom" aria-label="Input group example" aria-describedby="basic-addon1" name="nom" required>
        </div>
      </div>
      <div class="mb-3">
      <div class="input-group">
            <span class="input-group-text" id="basic-addon1">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope-at" viewBox="0 0 16 16">
                    <path d="M2 2a2 2 0 0 0-2 2v8.01A2 2 0 0 0 2 14h5.5a.5.5 0 0 0 0-1H2a1 1 0 0 1-.966-.741l5.64-3.471L8 9.583l7-4.2V8.5a.5.5 0 0 0 1 0V4a2 2 0 0 0-2-2zm3.708 6.208L1 11.105V5.383zM1 4.217V4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v.217l-7 4.2z"></path>
                    <path d="M14.247 14.269c1.01 0 1.587-.857 1.587-2.025v-.21C15.834 10.43 14.64 9 12.52 9h-.035C10.42 9 9 10.36 9 12.432v.214C9 14.82 10.438 16 12.358 16h.044c.594 0 1.018-.074 1.237-.175v-.73c-.245.11-.673.18-1.18.18h-.044c-1.334 0-2.571-.788-2.571-2.655v-.157c0-1.657 1.058-2.724 2.64-2.724h.04c1.535 0 2.484 1.05 2.484 2.326v.118c0 .975-.324 1.39-.639 1.39-.232 0-.41-.148-.41-.42v-2.19h-.906v.569h-.03c-.084-.298-.368-.63-.954-.63-.778 0-1.259.555-1.259 1.4v.528c0 .892.49 1.434 1.26 1.434.471 0 .896-.227 1.014-.643h.043c.118.42.617.648 1.12.648m-2.453-1.588v-.227c0-.546.227-.791.573-.791.297 0 .572.192.572.708v.367c0 .573-.253.744-.564.744-.354 0-.581-.215-.581-.8Z"></path>
                </svg>
            </span>
            <input type="email" class="form-control" placeholder="Entrer votre email" aria-label="Input group example" aria-describedby="basic-addon1" name="email" required>
        </div>
      </div>
      <div class="mb-3">
      <div class="input-group">
            <span class="input-group-text" id="basic-addon1">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chat-fill" viewBox="0 0 16 16">
                    <path d="M8 15c4.418 0 8-3.134 8-7s-3.582-7-8-7-8 3.134-8 7c0 1.76.743 3.37 1.97 4.6-.097 1.016-.417 2.13-.771 2.966-.079.186.074.394.273.362 2.256-.37 3.597-.938 4.18-1.234A9 9 0 0 0 8 15"></path>
                </svg>
            </span>
            <textarea class="form-control" placeholder="Entrer votre commentaire" name="comment" aria-label="Input group example" aria-describedby="basic-addon1" required></textarea>
        </div>
      </div>
      <button type="submit" class="btn btn-primary">Commenter</button>
    </form>
  </div>
</div>

        </div>

      </div>
    </section><!-- End Testimonials Section -->

    <!-- ======= Gallery Section ======= -->
    
    <!-- ======= Contact Section ======= -->
   

  </main><!-- End #main -->
 
 <!-- start footer  -->
 <footer>
 <div id="page-content">
    <div class="container text-center">
      <div class="row justify-content-center">
        
      </div>
    </div>
  </div>
  <footer id="sticky-footer" class="flex-shrink-0 py-4 bg-dark text-white-50">
    <div class="container text-center">
    
    <a class="btn btn-outline-light btn-floating m-1" href="#!" role="button"
        ><i class="fab fa-facebook-f"></i
      ></a>
      <!-- Twitter -->
      <a class="btn btn-outline-light btn-floating m-1" href="#!" role="button"
        ><i class="fab fa-twitter"></i
      ></a>
      <!-- Instagram -->
      <a class="btn btn-outline-light btn-floating m-1" href="#!" role="button"
        ><i class="fab fa-instagram"></i
      ></a>
    
      <small>Copyright &copy; Doctor reservation</small>
    </div>
  </footer>
 <!-- end footer  -->
 
  <div id="preloader"></div>
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="{{ asset('import/assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
<script src="{{ asset('import/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('import/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
<script src="{{ asset('import/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('import/assets/vendor/php-email-form/validate.js') }}"></script>


  <!-- Template Main JS File -->
<script src="{{ asset('import/assets/js/main.js') }}"></script>

</body>

</html>