<?php
include_once 'commonParts.php';
$str = '';

$_SESSION['page'] = 1;

if ($_SESSION["language"] == 'greek') {
    $titlePage = "Αρχική";
    $heroTitle = 'Η φροντίδα δεν έχει σύνορα – έχει ανθρώπους που πιστεύουν στα θαύματα';
    $heroText = 'Στις Σπέτσες δημιουργούμε ένα μοναδικό κτηνιατρικό κέντρο που επενδύει τα έσοδα και τις δωρεές στη φροντίδα των αδέσποτων ζώων του νησιού. Με σεβασμό, επιστημονική γνώση και αγάπη, αλλάζουμε ζωές καθημερινά.';
    $heroText2 = 'Κάνε Δωρεά – Υιοθέτησε';
    $aboutTitle = 'Ποιοι είμαστε';
    $aboutText = 'Spetses Care For Animals Α.Μ.Κ.Ε. – Ένα κτηνιατρείο, μία αποστολή. Η ύπαρξη του κτηνιατρείου οφείλεται στην οικογένεια του Ιδρυτικού Ευεργέτη κ. Φωκίων Φίλων Ποταμιάνου, που με τη γενναιόδωρη δωρεά του έκανε πραγματικότητα το όραμά μας. Το όραμα ξεκίνησε από την Κατερίνα Βογιατζή, ως δομή φροντίδας, διαφάνειας και ανθρωπιάς, που προσφέρει υπηρεσίες υψηλής ποιότητας και στηρίζει τα αδέσποτα ζώα του νησιού.';
    $aboutText2Extra = 'Όλα τα πλεονάζοντα έσοδα και οι δωρεές επενδύονται αποκλειστικά στα αδέσποτα.';
    $aboutTitle2 = 'Αξίες';
    $aboutText2 = 'Σεβασμός στη Ζωή – Διαφάνεια – Επιστημονικότητα – Συνεργασία – Εκπαίδευση';
    
    $strayWorkTitle = 'Έργο για τις αδέσποτες γάτες του νησιού μας';
    $strayWorkSubtitle = 'Αλλάζουμε τη ζωή των αδέσποτων γατών – κάθε μέρα';
    $strayWork1 = 'Στειρώσεις & προγράμματα Δήμου Σπετσών';
    $strayWork2 = 'Cat\'s Hotels & Restaurants (σίτιση & καταφύγιο)';
    $strayWork3 = 'Νοσηλείες, θεραπείες και περίθαλψη τραυματισμένων';
    $strayWork4 = 'Υιοθεσίες';
    $strayWork5 = 'Εκπαιδευτικά προγράμματα';
    
    $supportTitle = 'Στήριξέ μας';
    $supportSubtitle = 'Γίνε μέρος της αλλαγής – η στήριξή σου σώζει ζωές';
    $supportCategory1 = 'Φίλοι των Γατών (έως 100€)';
    $supportCategory2 = 'Προστάτες των Γατών (101€ – 500€)';
    $supportCategory3 = 'Χορηγοί Ευζωίας (501€ – 1.000€)';
    $supportCategory4 = 'Κύριοι Δωρητές (1.001€ – 5.000€)';
    $supportCategory5 = 'Μεγάλοι Ευεργέτες (5.001€ – 10.000€)';
    $supportCategory6 = 'Χρυσοί Χορηγοί (10.001€+)';
    $volunteerBtn = 'Γίνε Εθελοντής';
    
    $foundersTitle = 'Ιδρυτικά Μέλη';
    $teamTitle = 'Η Ομάδα Μας';
    $fokionName = 'Φωκίων Φίλων <br> Ποταμιανός';
    $fokionTitle = 'Ιδρυτικό μέλος και χορηγός <br>  του SCFA Α.Μ.Κ.Ε.';
    $katerinaName = 'Κατερίνα <br> Βογιατζή';
    $katerinaTitle = 'Ιδρυτικό μέλος και υπεύθυνη του <br> κτηνιατρείου SCFA Α.Μ.Κ.Ε.';
    $kostasName = 'Κουτσόπουλος <br> Κωνσταντίνος';
    $kostasTitle = 'Κτηνίατρος <br> επιστημονικά υπεύθυνος';
    $mirantaName = 'Μιράντα <br> Γιάμμαλη';
    $mirantaTitle = 'Βοηθός κτηνιάτρου';
    $antonisName = 'Αντώνης <br> Τερζάκης';
    $antonisTitle = 'Υπεύθυνος γραματείας';
    $fotiniName = 'Φωτεινή  <br> Εμίρη';
    $fotiniTitle = 'Ιππίατρος ';
    $thaleiaName = 'Θάλεια  <br> Λαζαρίδη';
    $thaleiaTitle = 'Κτηνίατρος <br> επιστημονικά υπεύθυνη';
    $sinanisName = 'Σινάνης  <br> Θεόδωρος';
    $sinanisTitle = 'Ειδικός κτηνίατρος <br> Καρδιολόγος';

    $donateBtn = "Κάνε Δωρεά";
    $adoptBtn = "Υιοθέτησε";

    $help_strays = "Βοηθήστε τα αδέσποτα των Σπετσών";
    $help_strays_info1 = "Η δωρεά σου σήμερα μπορεί να μετατρέψει μια δύσκολη μέρα σε μια τέλεια ημέρα. Στήριξε τις αδέσποτες γάτες των Σπετσών.";

    $help_strays_btn = "Κάνε Δωρεά";


}else{
    $titlePage = "Home";
    $heroTitle = 'Care knows no borders – it has people who believe in miracles';
    $heroText = 'In Spetses, we are creating a unique veterinary center that invests revenues and donations into caring for the island\'s stray animals. With respect, scientific knowledge, and love, we change lives every day.';
    $heroText2 = 'Donate – Adopt';
    $aboutTitle = 'Who We Are';
    $aboutText = "Spetses Care For Animals N.P.O. – One veterinary clinic, one mission. The clinic's existence is owed to the family of our Founding Benefactor, Mr. Fokion Filon Potamianos, whose generous donation made our vision a reality. The vision was initiated by Katerina Vogiatzis, as a structure of care, transparency, and humanity, offering high-quality services and supporting the island's stray animals.";
    $aboutText2Extra = 'All surplus revenues and donations are invested exclusively in stray animals.';
    $aboutTitle2 = 'Values';
    $aboutText2 = 'Respect for Life – Transparency – Scientific Excellence – Collaboration – Education';
    
    $strayWorkTitle = 'Our Work for the Island\'s Stray Cats';
    $strayWorkSubtitle = 'Changing the lives of stray cats – every day';
    $strayWork1 = 'Neutering & Municipality of Spetses Programs';
    $strayWork2 = 'Cat\'s Hotels & Restaurants (feeding & shelter)';
    $strayWork3 = 'Hospitalization, treatments, and care for injured animals';
    $strayWork4 = 'Adoptions';
    $strayWork5 = 'Educational programs';
    
    $supportTitle = 'Support Us';
    $supportSubtitle = 'Be part of the change – your support saves lives';
    $supportCategory1 = 'Cat Friends (up to €100)';
    $supportCategory2 = 'Cat Guardians (€101 – €500)';
    $supportCategory3 = 'Welfare Sponsors (€501 – €1,000)';
    $supportCategory4 = 'Major Donors (€1,001 – €5,000)';
    $supportCategory5 = 'Grand Benefactors (€5,001 – €10,000)';
    $supportCategory6 = 'Golden Sponsors (€10,001+)';
    $volunteerBtn = 'Become a Volunteer';
    
    $foundersTitle = 'Founding Members';
    $teamTitle = 'Our Team';
    $fokionName = 'Fokion Filon <br> Potamianos';
    $fokionTitle = 'Founding member and sponsor <br> of SCFA AMKE.';
    $katerinaName = 'Katerina <br> Bogiatzi';
    $katerinaTitle = 'Founding member and responsible <br> of the SCFA AMKE veterinary clinic.';
    $kostasName = 'Kostas <br> Koutsopoulos';
    $kostasTitle = 'Veterinarian <br> Scientific Director';
    $mirantaName = 'Miranta <br> Giammali';
    $mirantaTitle = 'Veterinary assistant';
    $antonisName = 'Antonis <br> Terzakis';
    $antonisTitle = 'Office Manager';
    $fotiniName = 'Fotini  <br> Emiri';
    $fotiniTitle = 'Hourse Doctor ';
    $thaleiaName = 'Thalia  <br> Lazaridi';
    $thaleiaTitle = 'Veterinarian <br> Scientific Director';
    $sinanisName = 'Sinanis  <br> Theodoros';
    $sinanisTitle = 'Specialist Veterinarian <br> Cardiologist';

    $donateBtn = "Donate";
    $adoptBtn = "Adopt";

    $help_strays = "Help the strays of Spetses";
    $help_strays_info1 = "Your donation today can turn a bad day into a perfect day. Support the stray cats of Spetses.";
    $help_strays_btn = "Make a Donation";

}
navbar($titlePage, $str);

?>
    <main id="body-content">
        <section id="new-hero">
            <div class="container-fluid  ">
                <div class="row ">
                    <div class="col-lg-8 col-md-12   slide-in-left ">
                        <div id="carouselHero" class="carousel  slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img src="assets/images/home/hero-slider1.png" class="d-block w-100" alt="cat Photo 2">
                                </div>
                                <div class="carousel-item">
                                    <img src="assets/images/home/hero-slider2.png" class="d-block w-100" alt="cat Photo 3">
                                </div>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselHero"
                                    data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselHero"
                                    data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12 heroInformation slide-in-right ">
                        <h3 style="color: #e42332; font-weight: 800;"><?=  $heroTitle?> </h3>
                        <p style="color: white;"><?=  $heroText?> </p>

                        <div class="d-flex justify-content-center gap-3 my-4 flex-wrap">
                            <a href="./donation#donation" class="btn btn-lg" style="background: linear-gradient(135deg, #e42332 0%, #c41e2a 100%); border: none; color: white; padding: 12px 30px; font-weight: 700; border-radius: 50px; box-shadow: 0 5px 15px rgba(228, 35, 50, 0.3);"><?= $donateBtn ?></a>
                            <a href="./adoption" class="btn btn-lg" style="background: linear-gradient(135deg, #e42332 0%, #c41e2a 100%); border: none; color: white; padding: 12px 30px; font-weight: 700; border-radius: 50px; box-shadow: 0 5px 15px rgba(228, 35, 50, 0.3);"><?= $adoptBtn ?></a>
                        </div>
                        
                        <div class="d-flex justify-content-center mb-4">
                            <a href="#about-section" class="btn btn-lg" style="background: linear-gradient(135deg, #e42332 0%, #c41e2a 100%); border: none; color: white; padding: 12px 30px; font-weight: 700; border-radius: 50px; box-shadow: 0 5px 15px rgba(228, 35, 50, 0.3);"><?= $aboutTitle ?></a>
                        </div>
                        
                        <div class="text-end">
                            <img class="img-fluid two-foots" src="assets/images/home/two-foots.png" alt="two foots image">
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <section class="container" id="custom-carousel" style="padding: 40px 0;">
            <div class="owl-carousel owl-theme owl-loaded owl-drag" id="home-shop-slider">
                <?php
                for ($i= 1; $i < 7; $i++){
                    ?>
                    <div class="item">
                        <div class="product-grid">
                            <div class="product-image" style="border-radius: 15px; overflow: hidden; box-shadow: 0 8px 25px rgba(0,0,0,0.12);">
                                <img class="pic-1" src="assets/images/home/slider<?= $i ?>.webp"
                                alt="slider image  <?= $i ?>" style="transition: transform 0.5s ease;">
                            </div>
                        </div>
                    </div>
                 <?php
                }
                ?>

            </div>
        </section>
        <section id="about-section" style="padding: 80px 0; background: linear-gradient(135deg, #2D358F 0%, #2DB2D2 100%); position: relative; overflow: hidden;">
            <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: url('assets/images/home/about.png') center/cover; opacity: 0.1;"></div>
            <div class="container" style="position: relative; z-index: 1;">
                <div class="row aboutContainer">
                    <div class="col-lg-10 mx-auto">
                        
                        <!-- Card: Ποιοι είμαστε -->
                        <div style="background: white; padding: 40px; border-radius: 20px; box-shadow: 0 15px 50px rgba(0, 0, 0, 0.2); margin-bottom: 30px; border-left: 6px solid #e42332;">
                            <div class="d-flex justify-content-start align-items-center mb-4">
                                <div style="background: linear-gradient(135deg, #e42332 0%, #c41e2a 100%); padding: 15px; border-radius: 50%; margin-right: 15px;">
                                    <img src="assets/images/home/footIcon.png" alt="foot List Icon 1" style="width: 35px; filter: brightness(0) invert(1);">
                                </div>
                                <div>
                                    <h5 style="color: #e42332; font-weight: 800; font-size: 1.8rem; margin: 0;"><?=  $aboutTitle?></h5>
                                </div>
                            </div>
                            <p style="color: #2D358F; font-size: 1.1rem; line-height: 1.8; margin-bottom: 20px;"><?=  $aboutText?></p>
                            <div style="background: linear-gradient(135deg, rgba(228, 35, 50, 0.05) 0%, rgba(45, 178, 210, 0.05) 100%); padding: 20px; border-radius: 15px; border-left: 4px solid #2DB2D2;">
                                <p style="color: #e42332; font-size: 1.15rem; font-weight: 700; margin: 0;"><strong><?=  $aboutText2Extra?></strong></p>
                            </div>
                        </div>
                        
                        <!-- Card: Αξίες -->
                        <div style="background: white; padding: 40px; border-radius: 20px; box-shadow: 0 15px 50px rgba(0, 0, 0, 0.2); border-left: 6px solid #2DB2D2;">
                            <div class="d-flex justify-content-start align-items-center mb-4">
                                <div style="background: linear-gradient(135deg, #2D358F 0%, #2DB2D2 100%); padding: 15px; border-radius: 50%; margin-right: 15px;">
                                    <img src="assets/images/home/footIcon.png" alt="foot List Icon 2" style="width: 35px; filter: brightness(0) invert(1);">
                                </div>
                                <div>
                                    <h5 style="color: #2D358F; font-weight: 800; font-size: 1.8rem; margin: 0;"><?=  $aboutTitle2?></h5>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center flex-wrap gap-3">
                                <?php 
                                $values = explode(' – ', $aboutText2);
                                foreach($values as $value): 
                                ?>
                                    <div style="background: linear-gradient(135deg, rgba(45, 53, 143, 0.08) 0%, rgba(45, 178, 210, 0.08) 100%); padding: 15px 25px; border-radius: 50px; border: 2px solid #2DB2D2;">
                                        <span style="color: #2D358F; font-weight: 700; font-size: 1rem;"><?= trim($value) ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                    </div>
                    
                    <div class="col-12 mobileAbout" style="display: none;">
                        <img class="img-fluid" alt="ksout kai oust photo" src="assets/images/home/aboutImg.png">
                    </div>

                </div>
            </div>
        </section>
        
        <section id="strayWorkSection" style="background-color: #f8f9fa; padding: 60px 0;">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center mb-4">
                        <h2 style="color: #dc3545; font-weight: bold; margin-bottom: 15px;"><?= $strayWorkTitle ?></h2>
                        <h4 style="color: #0d6efd;"><?= $strayWorkSubtitle ?></h4>
                    </div>
                    
                    <div class="col-12">
                        <div class="d-flex justify-content-center align-items-start flex-wrap" style="gap: 30px;">
                            
                            <a href="./actions" class="strayWorkCard" style="flex: 0 1 calc(33.333% - 30px); min-width: 280px; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center; text-decoration: none; transition: transform 0.3s, box-shadow 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 15px rgba(0,0,0,0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(0,0,0,0.1)';">
                                <div class="d-flex justify-content-center mb-3">
                                    <img src="assets/images/home/footIcon.png" alt="foot icon" style="width: 40px;">
                                </div>
                                <h5 style="color: #0d6efd; font-weight: 600; margin-bottom: 10px;"><?= $strayWork1 ?></h5>
                                <div style="margin-top: 10px;">
                                    <i class="fa-solid fa-arrow-right" style="color: #dc3545;"></i>
                                </div>
                            </a>
                            
                            <a href="./hotel-restaurant" class="strayWorkCard" style="flex: 0 1 calc(33.333% - 30px); min-width: 280px; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center; text-decoration: none; transition: transform 0.3s, box-shadow 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 15px rgba(0,0,0,0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(0,0,0,0.1)';">
                                <div class="d-flex justify-content-center mb-3">
                                    <img src="assets/images/home/footIcon.png" alt="foot icon" style="width: 40px;">
                                </div>
                                <h5 style="color: #0d6efd; font-weight: 600; margin-bottom: 10px;"><?= $strayWork2 ?></h5>
                                <div style="margin-top: 10px;">
                                    <i class="fa-solid fa-arrow-right" style="color: #dc3545;"></i>
                                </div>
                            </a>
                            
                            <a href="./clinic" class="strayWorkCard" style="flex: 0 1 calc(33.333% - 30px); min-width: 280px; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center; text-decoration: none; transition: transform 0.3s, box-shadow 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 15px rgba(0,0,0,0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(0,0,0,0.1)';">
                                <div class="d-flex justify-content-center mb-3">
                                    <img src="assets/images/home/footIcon.png" alt="foot icon" style="width: 40px;">
                                </div>
                                <h5 style="color: #0d6efd; font-weight: 600; margin-bottom: 10px;"><?= $strayWork3 ?></h5>
                                <div style="margin-top: 10px;">
                                    <i class="fa-solid fa-arrow-right" style="color: #dc3545;"></i>
                                </div>
                            </a>
                            
                            <a href="./adoption" class="strayWorkCard" style="flex: 0 1 calc(33.333% - 30px); min-width: 280px; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center; text-decoration: none; transition: transform 0.3s, box-shadow 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 15px rgba(0,0,0,0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(0,0,0,0.1)';">
                                <div class="d-flex justify-content-center mb-3">
                                    <img src="assets/images/home/footIcon.png" alt="foot icon" style="width: 40px;">
                                </div>
                                <h5 style="color: #0d6efd; font-weight: 600; margin-bottom: 10px;"><?= $strayWork4 ?></h5>
                                <div style="margin-top: 10px;">
                                    <i class="fa-solid fa-arrow-right" style="color: #dc3545;"></i>
                                </div>
                            </a>
                            
                            <a href="./education" class="strayWorkCard" style="flex: 0 1 calc(33.333% - 30px); min-width: 280px; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center; text-decoration: none; transition: transform 0.3s, box-shadow 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 15px rgba(0,0,0,0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(0,0,0,0.1)';">
                                <div class="d-flex justify-content-center mb-3">
                                    <img src="assets/images/home/footIcon.png" alt="foot icon" style="width: 40px;">
                                </div>
                                <h5 style="color: #0d6efd; font-weight: 600; margin-bottom: 10px;"><?= $strayWork5 ?></h5>
                                <div style="margin-top: 10px;">
                                    <i class="fa-solid fa-arrow-right" style="color: #dc3545;"></i>
                                </div>
                            </a>
                            
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <section id="teamSection" style="background: linear-gradient(180deg, #ffffff 0%, #f8f9fa 100%); padding: 60px 0;">
            <div class="container">
                <div class="row">
                    <div class="col-12 teamTitle" style="text-align: center; margin-bottom: 50px;">
                        <h2 style="color: #e42332; font-weight: 800; font-size: 2.5rem; position: relative; display: inline-block;">
                            <?=  $foundersTitle?>
                            <span style="position: absolute; bottom: -10px; left: 50%; transform: translateX(-50%); width: 80px; height: 4px; background: linear-gradient(90deg, #e42332 0%, #2DB2D2 100%); border-radius: 2px;"></span>
                        </h2>
                    </div>

                    <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 30px;">

                        <div class="teamCard">
                            <img src="assets/images/home/fokion2.jpg" alt="Ποταμιανός Φωκίων Φίλων">
                            <h4><?=  $fokionName?></h4>
                            <p><?=  $fokionTitle?></p>
                        </div>


                        <div class="teamCard">
                            <img src="assets/images/home/katerina-bogiatzi.png" alt="Κατερίνα Βογιατζή">
                            <h4><?=  $katerinaName?></h4>
                            <p><?=  $katerinaTitle?></p>
                        </div>
                    </div>

                    <div class="col-12 teamTitle" style="text-align: center; margin-bottom: 50px; margin-top: 40px;">
                        <h2 style="color: #e42332; font-weight: 800; font-size: 2.5rem; position: relative; display: inline-block;">
                            <?=  $teamTitle?>
                            <span style="position: absolute; bottom: -10px; left: 50%; transform: translateX(-50%); width: 80px; height: 4px; background: linear-gradient(90deg, #e42332 0%, #2DB2D2 100%); border-radius: 2px;"></span>
                        </h2>
                    </div>
                    <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 30px;">
                        <div class="teamCard">
                            <img src="assets/images/home/thalia.jpg" alt="Θάλεια Λαζαρίδη.">
                            <h4><?=  $thaleiaName?></h4>
                            <p><?=  $thaleiaTitle?></p>
                        </div>


                        <div class="teamCard">
                            <img src="assets/images/home/miranta-giammali.png" alt="Μιράντα Γιάμμαλη">
                            <h4><?=  $mirantaName?></h4>
                            <p><?=  $mirantaTitle?></p>
                        </div>




                    </div>

                    <div class="d-flex justify-content-center align-items-center flex-wrap" style="gap: 30px;">

                        <div class="teamCard">
                            <img src="assets/images/home/antonis-terzakis.png" alt="Αντώνης Τερζάκης">
                            <h4><?=  $antonisName?></h4>
                            <p><?=  $antonisTitle?></p>
                        </div>

                        <div class="teamCard">
                            <img src="assets/images/home/sinanis-theodoros.png" alt="Σινάνης Θεόδωρος">
                            <h4><?=  $sinanisName?></h4>
                            <p><?=  $sinanisTitle?></p>
                        </div>

                        <div class="teamCard">
                            <img src="assets/images/home/fotini-emiri.png" alt="Φωτεινή Εμίρη">
                            <h4><?=  $fotiniName?></h4>
                            <p><?=  $fotiniTitle?></p>
                        </div>





                    </div>

                </div>
            </div>
        </section>
        
        <section id="supportSection" style="background: linear-gradient(135deg, #2D358F 0%, #2DB2D2 100%); padding: 80px 0; position: relative; overflow: hidden;">
            <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: url('assets/images/home/two-foots.png') repeat; opacity: 0.05;"></div>
            <div class="container" style="position: relative; z-index: 1;">
                <div class="row">
                    <div class="col-12 text-center mb-5">
                        <h2 style="color: white; font-weight: 800; font-size: 2.8rem; margin-bottom: 15px;"><?= $supportTitle ?></h2>
                        <p style="color: rgba(255,255,255,0.95); font-size: 1.3rem; font-weight: 600;"><?= $supportSubtitle ?></p>
                    </div>
                    
                    <div class="col-lg-8 mx-auto">
                        <div class="row" style="gap: 15px 0;">
                            <div class="col-md-6 mb-3">
                                <a href="./ourDonor#category1" style="text-decoration: none; display: block;">
                                    <div style="background: white; padding: 25px; border-radius: 15px; height: 100%; box-shadow: 0 5px 20px rgba(0,0,0,0.15); transition: all 0.3s ease; cursor: pointer; border-left: 4px solid #e42332;" onmouseover="this.style.transform='translateY(-5px) scale(1.02)'; this.style.boxShadow='0 10px 30px rgba(228, 35, 50, 0.25)';" onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 5px 20px rgba(0,0,0,0.15)';">
                                        <p style="color: #e42332; font-weight: 700; font-size: 1.1rem; margin: 0;">1️⃣ <?= $supportCategory1 ?></p>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6 mb-3">
                                <a href="./ourDonor#category2" style="text-decoration: none; display: block;">
                                    <div style="background: white; padding: 25px; border-radius: 15px; height: 100%; box-shadow: 0 5px 20px rgba(0,0,0,0.15); transition: all 0.3s ease; cursor: pointer; border-left: 4px solid #2DB2D2;" onmouseover="this.style.transform='translateY(-5px) scale(1.02)'; this.style.boxShadow='0 10px 30px rgba(45, 178, 210, 0.25)';" onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 5px 20px rgba(0,0,0,0.15)';">
                                        <p style="color: #2D358F; font-weight: 700; font-size: 1.1rem; margin: 0;">2️⃣ <?= $supportCategory2 ?></p>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6 mb-3">
                                <a href="./ourDonor#category3" style="text-decoration: none; display: block;">
                                    <div style="background: white; padding: 25px; border-radius: 15px; height: 100%; box-shadow: 0 5px 20px rgba(0,0,0,0.15); transition: all 0.3s ease; cursor: pointer; border-left: 4px solid #e42332;" onmouseover="this.style.transform='translateY(-5px) scale(1.02)'; this.style.boxShadow='0 10px 30px rgba(228, 35, 50, 0.25)';" onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 5px 20px rgba(0,0,0,0.15)';">
                                        <p style="color: #e42332; font-weight: 700; font-size: 1.1rem; margin: 0;">3️⃣ <?= $supportCategory3 ?></p>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6 mb-3">
                                <a href="./ourDonor#category4" style="text-decoration: none; display: block;">
                                    <div style="background: white; padding: 25px; border-radius: 15px; height: 100%; box-shadow: 0 5px 20px rgba(0,0,0,0.15); transition: all 0.3s ease; cursor: pointer; border-left: 4px solid #2DB2D2;" onmouseover="this.style.transform='translateY(-5px) scale(1.02)'; this.style.boxShadow='0 10px 30px rgba(45, 178, 210, 0.25)';" onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 5px 20px rgba(0,0,0,0.15)';">
                                        <p style="color: #2D358F; font-weight: 700; font-size: 1.1rem; margin: 0;">4️⃣ <?= $supportCategory4 ?></p>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6 mb-3">
                                <a href="./ourDonor#category5" style="text-decoration: none; display: block;">
                                    <div style="background: white; padding: 25px; border-radius: 15px; height: 100%; box-shadow: 0 5px 20px rgba(0,0,0,0.15); transition: all 0.3s ease; cursor: pointer; border-left: 4px solid #e42332;" onmouseover="this.style.transform='translateY(-5px) scale(1.02)'; this.style.boxShadow='0 10px 30px rgba(228, 35, 50, 0.25)';" onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 5px 20px rgba(0,0,0,0.15)';">
                                        <p style="color: #e42332; font-weight: 700; font-size: 1.1rem; margin: 0;">5️⃣ <?= $supportCategory5 ?></p>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6 mb-3">
                                <a href="./ourDonor#category5" style="text-decoration: none; display: block;">
                                    <div style="background: white; padding: 25px; border-radius: 15px; height: 100%; box-shadow: 0 5px 20px rgba(0,0,0,0.15); transition: all 0.3s ease; cursor: pointer; border-left: 4px solid #2DB2D2;" onmouseover="this.style.transform='translateY(-5px) scale(1.02)'; this.style.boxShadow='0 10px 30px rgba(45, 178, 210, 0.25)';" onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 5px 20px rgba(0,0,0,0.15)';">
                                        <p style="color: #2D358F; font-weight: 700; font-size: 1.1rem; margin: 0;">6️⃣ <?= $supportCategory6 ?></p>
                                    </div>
                                </a>
                            </div>
                        </div>
                        
                        <div class="text-center mt-5">
                            <div class="d-flex justify-content-center gap-3 flex-wrap">
                                <a href="./donation#donation" class="btn btn-lg" style="background: white; color: #e42332; padding: 15px 40px; border-radius: 50px; font-weight: 700; box-shadow: 0 5px 20px rgba(0,0,0,0.2); border: none; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 30px rgba(0,0,0,0.3)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 20px rgba(0,0,0,0.2)';"><?= $donateBtn ?></a>
                                <a href="./volunteer" class="btn btn-lg" style="background: white; color: #2D358F; padding: 15px 40px; border-radius: 50px; font-weight: 700; box-shadow: 0 5px 20px rgba(0,0,0,0.2); border: none; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 30px rgba(0,0,0,0.3)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 20px rgba(0,0,0,0.2)';"><?= $volunteerBtn ?></a>
                                <a href="./adoption" class="btn btn-lg" style="background: white; color: #2DB2D2; padding: 15px 40px; border-radius: 50px; font-weight: 700; box-shadow: 0 5px 20px rgba(0,0,0,0.2); border: none; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 30px rgba(0,0,0,0.3)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 20px rgba(0,0,0,0.2)';"><?= $adoptBtn ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <section id="banner" class="enhanced-banner">
            <div class="bannerInfos">
                <h5><?= $help_strays?></h5>
                <p><?= $help_strays_info1?></p>
                <a target="_blank" href="https://www.every.org/spetses-care-for-animals-non-profit-organization?utm_campaign=donate-link#/donate" class="banner-cta">
                    <?= $help_strays_btn?>
                </a>
            </div>
            <div class="bannerImages">
                <img alt="Banner Spetses Care" class="img-fluid" src="assets/images/bannerImg.png">
            </div>
        </section>

        <div class="modal fade   " id="bannerModal" tabindex="-1"  aria-labelledby="bannerModalLabel" aria-hidden="false">
            <div class="modal-dialog modal-lg ">
                <div class="modal-content">
                    <div class="d-flex justify-content-end">
                        <i class="fa-solid fa-xmark" data-bs-dismiss="modal" aria-label="Close"></i>
                    </div>

                    <div class="popUpContainer" >

                    </div>

                    <a class="btn" target="_blank" href="./donation#donation">  <?= $help_strays_btn?></a>

                </div>
            </div>
        </div>

    </main>


<?php
footer($str);
?>
