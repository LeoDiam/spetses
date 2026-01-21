<?php
include_once '../commonParts.php';
$str = '../';

$_SESSION['page'] = 7 ;
if ($_SESSION["language"] == 'greek') {
    $titlePage = "Cats Hotel & Cats Restaurant";
    $hotelPar1 = "Τα Cat's Hotels & Restaurants είναι ειδικά διαμορφωμένοι σταθμοί σίτισης και φροντίδας:";
    $hotelBenefit1 = "Παρέχουν ασφαλές και σταθερό σημείο τροφής και νερού";
    $hotelBenefit2 = "Συμβάλλουν στην υγεία και ευζωία των αδέσποτων γατών";
    $hotelBenefit3 = "Δημιουργούνται με συνεργασία του Δήμου Σπετσών";
    $hotelBenefit4 = "Διασφαλίζουν καθαριότητα και τάξη στον δημόσιο χώρο";
    $hotelBenefit5 = "Μειώνουν την περιπλάνηση και τους κινδύνους";
    $hotelPar2 = "Με τη δωρεά σου, μπορεί να τοποθετηθεί ένα νέο Cat's Hotel & Restaurant στο νησί, με πλάκα αναγνώρισης στο όνομά σου ή στο όνομα της οικογένειας/επιχείρησής σου.";
    $hotelPar3 = "Κάθε σταθμός είναι μια παρακαταθήκη αγάπης και πολιτισμού. Δείχνει ότι νοιαζόμαστε πραγματικά για τα πλάσματα που μοιράζονται τον τόπο μας.";
    $hotelPar4 = "Γίνε μέρος της αλλαγής – χάρισε σήμερα ένα Cat's Hotel & Restaurant και πρόσφερε σε δεκάδες γατούλες μια καλύτερη ζωή.";
    $hotelCTA = "Κάνε σήμερα τη διαφορά!";
    $hotelCTADesc = "Δώρισε ένα Cat's Hotel & Restaurant και πρόσφερε σε δεκάδες αδέσποτες γάτες τροφή, νερό και φροντίδα.";
    $galleryLink = "Περισσότερα στο Gallery";
    $disclaimer = "Η πρωτοβουλία αυτή υλοποιείται με χορηγία της δομής μας, αλλά και με πολύτιμες δωρεές ανθρώπων που μας στηρίζουν.";
}else{

    $titlePage = "Cats Hotel & Cats Restaurant";
    $hotelPar1 = "Cat's Hotels & Restaurants are specially designed feeding and care stations:";
    $hotelBenefit1 = "Provide a safe and stable source of food and water";
    $hotelBenefit2 = "Contribute to the health and welfare of stray cats";
    $hotelBenefit3 = "Created in collaboration with the Municipality of Spetses";
    $hotelBenefit4 = "Ensure cleanliness and order in public spaces";
    $hotelBenefit5 = "Reduce wandering and risks";
    $hotelPar2 = "With your donation, a new Cat's Hotel & Restaurant can be placed on the island, with a recognition plaque in your name or in the name of your family/business.";
    $hotelPar3 = "Each station is a legacy of love and civilization. It shows that we truly care for the creatures who share our land.";
    $hotelPar4 = "Be part of the change – donate a Cat's Hotel & Restaurant today and provide dozens of cats with a better life.";
    $hotelCTA = "Make a difference today!";
    $hotelCTADesc = "Donate a Cat's Hotel & Restaurant and provide dozens of stray cats with food, water, and care.";
    $galleryLink = "More in Gallery";
    $disclaimer = "This initiative is carried out with the sponsorship of their organization and also through the valuable donations of people who support them.";
}
$metaArray['title'] = $titlePage.'| scfa.gr';
$metaArray['description'] =  "Στην προσπάθειά μας να βελτιώσουμε τις συνθήκες διαβίωσης των αδέσποτων γατών του νησιού μας, έχουμε δημιουργήσει σταθμούς σίτισης και ξεκούρασης, τα γνωστά πλέον Cats Restaurants and Hotels.";
$metaArray['image'] = "https://scfa.gr/assets/images/scfa_logo.png";
$metaArray['url'] =  "hotel-restaurant";
navbar($titlePage,$str,$metaArray);

?>
    <main id="body-content">
        <section id="actionsHeader" page="hotel">
        </section>
        <div class="sectionDivider"></div>

        <section id="hotel">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 hotelContainer ">
                        <div class="sectionTitle"> <?= $titlePage?></div>
                        <div>
                            <p class="sectionText" style="text-align: center; font-size: 1.3rem; margin-bottom: 30px;">
                                <?= $hotelPar1?>
                            </p>
                            <div class="d-flex justify-content-center align-items-start flex-column my-4 mx-auto" style="gap: 15px; max-width: 600px;">
                                <div class="d-flex justify-content-start align-items-center" style="background: white; padding: 15px; border-radius: 10px; width: 100%; box-shadow: 0 3px 10px rgba(0,0,0,0.08);">
                                    <div><img src="../assets/images/home/footIcon.png" alt="foot List Icon" style="width: 35px; margin-right: 15px;"></div>
                                    <div><p class="mb-0" style="color: #2D358F; font-weight: 600;"><?= $hotelBenefit1?></p></div>
                                </div>
                                <div class="d-flex justify-content-start align-items-center" style="background: white; padding: 15px; border-radius: 10px; width: 100%; box-shadow: 0 3px 10px rgba(0,0,0,0.08);">
                                    <div><img src="../assets/images/home/footIcon.png" alt="foot List Icon" style="width: 35px; margin-right: 15px;"></div>
                                    <div><p class="mb-0" style="color: #2D358F; font-weight: 600;"><?= $hotelBenefit2?></p></div>
                                </div>
                                <div class="d-flex justify-content-start align-items-center" style="background: white; padding: 15px; border-radius: 10px; width: 100%; box-shadow: 0 3px 10px rgba(0,0,0,0.08);">
                                    <div><img src="../assets/images/home/footIcon.png" alt="foot List Icon" style="width: 35px; margin-right: 15px;"></div>
                                    <div><p class="mb-0" style="color: #2D358F; font-weight: 600;"><?= $hotelBenefit3?></p></div>
                                </div>
                                <div class="d-flex justify-content-start align-items-center" style="background: white; padding: 15px; border-radius: 10px; width: 100%; box-shadow: 0 3px 10px rgba(0,0,0,0.08);">
                                    <div><img src="../assets/images/home/footIcon.png" alt="foot List Icon" style="width: 35px; margin-right: 15px;"></div>
                                    <div><p class="mb-0" style="color: #2D358F; font-weight: 600;"><?= $hotelBenefit4?></p></div>
                                </div>
                                <div class="d-flex justify-content-start align-items-center" style="background: white; padding: 15px; border-radius: 10px; width: 100%; box-shadow: 0 3px 10px rgba(0,0,0,0.08);">
                                    <div><img src="../assets/images/home/footIcon.png" alt="foot List Icon" style="width: 35px; margin-right: 15px;"></div>
                                    <div><p class="mb-0" style="color: #2D358F; font-weight: 600;"><?= $hotelBenefit5?></p></div>
                                </div>
                            </div>
                            <p class="sectionText" style="text-align: center; font-size: 1.2rem; margin-top: 30px;"><?= $hotelPar2?></p>
                        </div>

                        <div class="twoBoxesHotel " style="display: flex; gap: 20px; margin: 30px auto; flex-wrap: wrap; justify-content: center; max-width: 900px;">
                            <div class="box1" style="flex: 1; min-width: 280px; max-width: 420px;">
                                <p style="font-size: 1rem;">👉 <?= $hotelPar3?></p>
                            </div>

                            <div class="box1" style="flex: 1; min-width: 280px; max-width: 420px;">
                                <p style="font-size: 1rem;">⚡ <?= $hotelPar4?></p>
                            </div>
                        </div>

                        <div class="text-center my-4">
                            <h3 class="sectionTitle"><?= $hotelCTA?></h3>
                            <p class="sectionText"><?= $hotelCTADesc?></p>
                            <a href="../donation#donation" class="btn btn-primary btn-lg mt-2" style="background: linear-gradient(135deg, #e42332 0%, #c41e2a 100%); border: none; padding: 15px 40px; font-size: 1.1rem; border-radius: 50px; box-shadow: 0 5px 15px rgba(228, 35, 50, 0.3);">Κάνε Δωρεά</a>
                        </div>

                    </div>
                </div>
            </div>

            <section class="container-fluid" id="custom-carousel" style="padding: 60px 0;">
                <div class="owl-carousel owl-theme owl-loaded owl-drag custom-carousel">
                    <?php
                    // Get all images from hotel folder
                    $hotelImages = [
                        'hotel.webp',
                        'cat2.webp',
                        'cat.webp',
                        'hotel-scfa.webp',
                        'hotel-scfa2.webp',
                        'potistres.webp',
                        '20250225_123148.jpg',
                        'FB_IMG_1727975491845.jpg',
                        'IMG-0a68cf22a7c066a7bacd41cad8151144-V.jpg',
                        'IMG-292d6e53d9f979b74ccce8dbbb7a8a3c-V.jpg',
                        'IMG-2a7baef222a30f53493d26b72b7fb9de-V.jpg',
                        'IMG-42f1569a61ddfdbdbbaf6c4081e0925f-V.jpg',
                        'IMG-5abf37c8a52adcf56186912f2c172ab4-V.jpg',
                        'IMG-82c523d10f4fe964934bfd5ffac28345-V.jpg',
                        'IMG-b3c28f3bbb8cf1d4154eab51214ec8f4-V.jpg',
                        'IMG-bfb8f7ae20c0f7721def387d2ba14ff5-V.jpg',
                        'IMG-cce3d6790be6080003f73b716701c017-V.jpg',
                        'IMG-f90bb167a24f4c7ab2724b16091c5a8f-V.jpg',
                        'IMG-ff1c8a7c7ec28e6aafaa283e0f86f975-V.jpg'
                    ];
                    
                    $counter = 1;
                    foreach ($hotelImages as $image):
                        if (file_exists("../assets/images/hotel/$image")):
                    ?>
                        <div class="item">
                            <div class="product-grid">
                                <div class="product-image" style="border-radius: 20px; overflow: hidden; box-shadow: 0 10px 35px rgba(0,0,0,0.15); position: relative;">
                                    <img class="pic-1" 
                                         alt="Cat's Hotel & Restaurant <?= $counter ?>" 
                                         src="../assets/images/hotel/<?= $image ?>"
                                         style="width: 100%; height: 500px; object-fit: cover; transition: transform 0.5s ease;">
                                    <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(45, 178, 210, 0.85) 0%, transparent 100%); padding: 25px;">
                                        <p style="color: white; font-weight: 700; font-size: 1.2rem; margin: 0; text-align: center; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">Cat's Hotels & Restaurants</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php 
                        $counter++;
                        endif;
                    endforeach; 
                    ?>
                </div>

                <div class="text-center mt-4">
                    <a href="../gallery" class="galleryLink" style="color: #2D358F; font-weight: 700; font-size: 1.1rem; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                        <?= $galleryLink?> <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <p class="disclaimer" style="text-align: center; color: #707070; margin-top: 30px; font-style: italic;"> <?= $disclaimer?></p>
            </section>
        </section>

    </main>
<?php
footer($str);
?>