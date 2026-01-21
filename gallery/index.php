<?php
include_once '../commonParts.php';
$str = '../';
$_SESSION['page'] = 3 ;
if ($_SESSION["language"] == 'greek') {
    $titlePage = "Gallery";
    $clinic = "Το κτηνιατρείο μας";
    $hotel = "Cats Hotel and Restaurant";
    $education = "Εκπαιδευτικά Προγράμματα";
    $adoption = "Υιοθεσία/Αναδοχή";
    $adoptionText = "Κάποιες από τις υιοθεσίες...";
    $volunteer = "Εθελοντές";
    $volunteerText = "Κάποιοι από τους εθελοντές...";
    $hourse = "Πρόγραμμα αλόγων";
    $forum = "Forum";
}else{
    $titlePage = "Gallery";
    $clinic = "Our Veterinary Clinic";
    $hotel = "Cats Hotel and Restaurant";
    $education = "Educational Programs";
    $adoption = "Adoption";
    $adoptionText = "Some of the adoptions...";
    $volunteer = "Volunteers";
    $volunteerText = "Some of the volunteers...";
    $hourse = "Horse program";
    $forum = "Forum";
}
$metaArray['title'] = $titlePage.'| scfa.gr';
$metaArray['description'] =  "Η υιοθεσία αλλάζει ζωές! Στην ομάδα μας, συνδέουμε ανθρώπους με νέα μέλη της οικογένειάς τους, δίνοντας σε ζώα ένα δεύτερο και πιο αγαπημένο σπίτι. Ανακαλύψτε τη χαρά της υιοθεσίας σήμερα!";
$metaArray['image'] = "https://scfa.gr/assets/images/scfa_logo.png";
$metaArray['url'] =  "gallery";
navbar($titlePage,$str,$metaArray);


?>
    <main id="body-content">
        <section id="actionsHeader" page="gallery" style="background: linear-gradient(135deg, #2D358F 0%, #2DB2D2 100%); padding: 40px 0;">
            <div class="container-fluid">
                <div class="row">
                    <div class="owl-carousel owl-theme owl-loaded owl-drag" id="gallery-single">
                        <?php
                        // Mix of images from different categories
                        $gallerySlides = [
                            ['path' => 'hotel/hotel.webp', 'alt' => 'Cat\'s Hotel & Restaurant'],
                            ['path' => 'actions/carousel/carousel1.png', 'alt' => 'Δράσεις SCFA'],
                            ['path' => 'clinic/clinic1.webp', 'alt' => 'Κτηνιατρείο SCFA'],
                            ['path' => 'hotel/cat2.webp', 'alt' => 'Cat\'s Hotel'],
                            ['path' => 'actions/carousel/carousel2.jpg', 'alt' => 'Δράσεις SCFA'],
                            ['path' => 'gallery/adoption1.png', 'alt' => 'Υιοθεσίες'],
                            ['path' => 'hotel/hotel-scfa2.webp', 'alt' => 'Cat\'s Restaurant'],
                            ['path' => 'actions/carousel/carousel3.jpg', 'alt' => 'Δράσεις SCFA'],
                            ['path' => 'gallery/volunteer1.png', 'alt' => 'Εθελοντές'],
                            ['path' => 'hotel/20250225_123148.jpg', 'alt' => 'Cat\'s Hotel']
                        ];
                        
                        foreach ($gallerySlides as $slide):
                            if (file_exists("../assets/images/{$slide['path']}")):
                        ?>
                            <div class="item">
                                <div class="product-grid">
                                    <div class="product-image" style="border-radius: 15px; overflow: hidden; box-shadow: 0 8px 25px rgba(0,0,0,0.2);">
                                        <img class="pic-1" 
                                             src="../assets/images/<?= $slide['path'] ?>"
                                             alt="<?= $slide['alt'] ?>"
                                             style="width: 100%; height: 400px; object-fit: cover;">
                                    </div>
                                </div>
                            </div>
                        <?php 
                            endif;
                        endforeach; 
                        ?>
                    </div>
                </div>
            </div>
        </section>
        <div class="sectionDivider"></div>
        <section id="educationPhotos">
            <div class="container">
                <h3 class="donationTitle"><?= $titlePage?></h3>
                <div class="row gallerySection">
                    <div class="col-12 my-2 ">
                        <a href="../clinic" class="galleryTitleSection">
                            <div><img alt="foot for title" src="../assets/images/gallery/foot.png"> </div>
                            <div> <h3>  <?= $clinic?> </h3></div>
                        </a>
                    </div>

                    <?php
                    for ($i= 1; $i<21;$i++){
                        ?>
                        <div class="col-lg-3 col-md-12 my-2 ">
                            <a href="../assets/images/gallery/clinic<?=$i?>.png" class="image-link" data-toggle="lightbox"  >
                                <img src="../assets/images/gallery/clinic<?=$i?>.png" alt="Φωτογραφία απο το κτηνιατρείο μας <?=$i?> ">
                                <div class="portfolio-overlay">
                                </div>
                            </a>
                        </div>

                        <?php
                    }
                    ?>

                </div>
                <div class="row gallerySection">
                    <div class="col-12 my-2 ">
                        <a href="../hotel-restaurant" class="galleryTitleSection">
                            <div><img alt="foot for title" src="../assets/images/gallery/foot.png"> </div>
                            <div> <h3>  <?= $hotel?></h3></div>
                        </a>
                    </div>
                    <?php
                    // Display images from both gallery/hotel and hotel folders
                    $hotelGalleryImages = [
                        'hotel/hotel.webp',
                        'hotel/cat2.webp',
                        'hotel/cat.webp',
                        'hotel/hotel-scfa.webp',
                        'hotel/hotel-scfa2.webp',
                        'hotel/potistres.webp',
                        'hotel/20250225_123148.jpg',
                        'hotel/FB_IMG_1727975491845.jpg',
                        'hotel/IMG-0a68cf22a7c066a7bacd41cad8151144-V.jpg',
                        'hotel/IMG-292d6e53d9f979b74ccce8dbbb7a8a3c-V.jpg',
                        'hotel/IMG-2a7baef222a30f53493d26b72b7fb9de-V.jpg',
                        'hotel/IMG-42f1569a61ddfdbdbbaf6c4081e0925f-V.jpg',
                        'hotel/IMG-82c523d10f4fe964934bfd5ffac28345-V.jpg',
                        'hotel/IMG-b3c28f3bbb8cf1d4154eab51214ec8f4-V.jpg',
                        'hotel/IMG-bfb8f7ae20c0f7721def387d2ba14ff5-V.jpg',
                        'hotel/IMG-cce3d6790be6080003f73b716701c017-V.jpg',
                        'hotel/IMG-ff1c8a7c7ec28e6aafaa283e0f86f975-V.jpg'
                    ];
                    
                    $counter = 1;
                    foreach ($hotelGalleryImages as $img):
                        if (file_exists("../assets/images/$img")):
                    ?>
                        <div class="col-lg-3 col-md-12 my-2">
                            <a href="../assets/images/<?= $img ?>" class="image-link" data-toggle="lightbox">
                                <img src="../assets/images/<?= $img ?>" alt="Cat's Hotel and Restaurant <?= $counter ?>">
                                <div class="portfolio-overlay"></div>
                            </a>
                        </div>
                    <?php 
                        $counter++;
                        endif;
                    endforeach; 
                    ?>

                </div>
                <div class="row gallerySection">
                    <div class="col-12 my-2 ">
                        <a href="../education" class="galleryTitleSection">
                        <div><img alt="foot for title" src="../assets/images/gallery/foot.png"> </div>
                            <div> <h3> <?= $education?></h3></div>
                        </a>
                    </div>
                    <?php
                    for ($i= 1; $i<16;$i++){
                        ?>
                        <div class="col-lg-3 col-md-12 my-2 ">
                            <a href="../assets/images/gallery/education<?=$i?>.png" class="image-link" data-toggle="lightbox"  >
                                <img src="../assets/images/gallery/education<?=$i?>.png" alt="Φωτογραφία απο Εκπαιδευτικά προγράμματα <?=$i?> ">
                                <div class="portfolio-overlay">
                                </div>
                            </a>
                        </div>

                            <?php
                    }
                    ?>

                </div>
                <div class="row gallerySection">
                    <div class="col-12 my-2 ">
                        <a href="../adoption" class="galleryTitleSection">
                            <div><img alt="foot for title" src="../assets/images/gallery/foot.png"> </div>
                            <div> <h3> <?= $adoption ?></h3> <small><?= $adoptionText ?></small>
                            </div>
                        </a>
                    </div>

                    <?php
                    for ($i= 1; $i<17;$i++){
                        ?>
                        <div class="col-lg-3 col-md-12 my-2 ">
                            <a href="../assets/images/gallery/adoption<?=$i?>.png" class="image-link" data-toggle="lightbox"  >
                                <img src="../assets/images/gallery/adoption<?=$i?>.png" alt="Φωτογραφία απο το Υιοθεσία / Αναδοχή <?=$i?> ">
                                <div class="portfolio-overlay">
                                </div>
                            </a>
                        </div>

                        <?php
                    }
                    ?>

                </div>
                <div class="row gallerySection">
                    <div class="col-12 my-2 ">
                        <a href="../volunteer" class="galleryTitleSection">
                            <div><img alt="foot for title" src="../assets/images/gallery/foot.png"> </div>
                            <div> <h3>  <?= $volunteer ?></h3> <small><?= $volunteerText ?></small></div>
                        </a>
                    </div>

                    <?php
                    for ($i= 1; $i<7;$i++){
                        ?>
                        <div class="col-lg-3 col-md-12 my-2 ">
                            <a href="../assets/images/gallery/volunteer<?=$i?>.png" class="image-link" data-toggle="lightbox"  >
                                <img src="../assets/images/gallery/volunteer<?=$i?>.png" alt="Φωτογραφία απο Εθελοντές <?=$i?> ">
                                <div class="portfolio-overlay">
                                </div>
                            </a>
                        </div>

                        <?php
                    }
                    ?>

                </div>
                
                <!-- Actions Section with NEW carousel images -->
                <div class="row gallerySection">
                    <div class="col-12 my-2 ">
                        <a href="../actions" class="galleryTitleSection">
                            <div><img alt="foot for title" src="../assets/images/gallery/foot.png"> </div>
                            <div> <h3>Δράσεις SCFA</h3></div>
                        </a>
                    </div>
                    <?php
                    for ($i = 1; $i <= 10; $i++) {
                        $file = '';
                        if (file_exists("../assets/images/actions/carousel/carousel$i.jpg")) {
                            $file = "actions/carousel/carousel$i.jpg";
                        } elseif (file_exists("../assets/images/actions/carousel/carousel$i.png")) {
                            $file = "actions/carousel/carousel$i.png";
                        }
                        
                        if ($file):
                    ?>
                        <div class="col-lg-3 col-md-12 my-2 ">
                            <a href="../assets/images/<?= $file ?>" class="image-link" data-toggle="lightbox">
                                <img src="../assets/images/<?= $file ?>" alt="Δράσεις SCFA <?= $i ?>">
                                <div class="portfolio-overlay"></div>
                            </a>
                        </div>
                    <?php 
                        endif;
                    } 
                    ?>
                </div>
                
                <div class="row gallerySection">
                    <div class="col-12 my-2 ">
                        <a class="galleryTitleSection">
                            <div><img alt="foot for title" src="../assets/images/gallery/foot.png"> </div>
                            <div> <h3>  <?= $hourse ?> </h3></div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-12 my-2 ">
                        <div class="videoBox" style="background-image: url('../assets/images/gallery/videoBg.jpg')">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal"><i class="fa-solid fa-play"></i></a>
                        </div>
                    </div>

                    <?php
                    for ($i= 1; $i<13;$i++){
                        ?>
                        <div class="col-lg-3 col-md-12 my-2 ">
                            <a href="../assets/images/gallery/hourse<?=$i?>.png" class="image-link" data-toggle="lightbox"  >
                                <img src="../assets/images/gallery/hourse<?=$i?>.png" alt="Φωτογραφία απο Πρόγραμμα αλόγων <?=$i?> ">
                                <div class="portfolio-overlay">
                                </div>
                            </a>
                        </div>

                        <?php
                    }
                    ?>

                </div>
                <div class="row gallerySection">
                    <div class="col-12 my-2 ">
                        <a href="../forum" class="galleryTitleSection">
                            <div><img alt="foot for title" src="../assets/images/gallery/foot.png"> </div>
                            <div> <h3> <?= $forum ?></h3></div>
                        </a>
                    </div>

                    <?php
                    for ($i= 1; $i<12;$i++){
                        ?>
                        <div class="col-lg-3 col-md-12 my-2 ">
                            <a href="../assets/images/gallery/forum<?=$i?>.png" class="image-link" data-toggle="lightbox"  >
                                <img src="../assets/images/gallery/forum<?=$i?>.png" alt="Φωτογραφία απο το forum <?=$i?> ">
                                <div class="portfolio-overlay">
                                </div>
                            </a>
                        </div>

                        <?php
                    }
                    ?>

                </div>
            </div>
        </section>



        <div class="modal fade podcastModal" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
            <div class="modal-dialog  modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="ratio ratio-16x9">
                            <iframe  src="https://www.youtube.com/embed/gHKGvrzerr8?si=_rF56ykNR0CqLbMi" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </main>
<?php
footer($str);
?>