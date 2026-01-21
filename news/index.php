<?php
include_once '../commonParts.php';
$str = '../';

$_SESSION['page'] = 14;

if ($_SESSION["language"] == 'greek') {
    $titlePage = "Νέα & Δράσεις";
    $newsTitle = "Οι ιστορίες που γράφουμε κάθε μέρα";
    $newsSubtitle = "Η διαφάνεια και η ενημέρωση είναι κομμάτι της φροντίδας.";
    
    // Sample Posts - Placeholder content
    $post1Title = "Διετές Πρόγραμμα Φροντίδας για τα 120 Άλογα Εργασίας";
    $post1Date = "8 Νοεμβρίου 2025";
    $post1Content = "Χορηγήσαμε διετές πρόγραμμα για τα 120 άλογα εργασίας του νησιού μας, το οποίο περιλαμβάνει τη καταγραφή και σήμανση τους, τους εμβολιασμούς και τις αποπαρασιτώσεις, αλλά και την φαρμακευτική και κτηνιατρική υποστήριξη όταν και όπου χρειάζεται. Επίσης καταγράψαμε τις συντεταγμένες όλων των στάβλων.";
    
    $post2Title = "Προγράμματα στειρώσεων";
    $post2Date = "";
    $post2Content = "Έχουμε ολοκληρώσει μέχρι τώρα με προγράμματα του Δήμου Σπετσών αλλά και από δωρεές περισσότερες από 1800 αδέσποτες γάτες.";
    
    $post3Title = "Ευχαριστούμε τους Δωρητές μας";
    $post3Date = "10 Οκτωβρίου 2025";
    $post3Content = "Ευχαριστούμε θερμά όλους τους δωρητές που στήριξαν το έργο μας τον τελευταίο μήνα. Η γενναιοδωρία σας κάνει τη διαφορά στη ζωή των αδέσποτων!";
    
    $post4Title = "Νέο Cat's Hotel στην Παλιά Μαρίνα";
    $post4Date = "1 Οκτωβρίου 2025";
    $post4Content = "Με χαρά ανακοινώνουμε την τοποθέτηση νέου Cat's Hotel & Restaurant στην περιοχή της Παλιάς Μαρίνας, χάρη στη δωρεά της οικογένειας Παπαδόπουλου.";

    $post5Title = "Νέο cats hotel στην περιοχή ψηλά στο Καστέλι";
    $post5Date = "";
    $post5Content = "15 σταθμοί σίτισης και προστασίας για τις αδέσποτες γάτες του νησιού μας. Με την έγκριση του Δήμου Σπετσών.";
    
    $readMore = "Διαβάστε περισσότερα";
    
} else {
    $titlePage = "News & Actions";
    $newsTitle = "The stories we write every day";
    $newsSubtitle = "Transparency and information are part of care.";
    
    $post1Title = "Two-Year Care Program for 120 Working Horses";
    $post1Date = "November 8, 2025";
    $post1Content = "We are providing a two-year program for the 120 working horses of our island, which includes their registration and marking, vaccinations and deworming, as well as pharmaceutical and veterinary support when and where needed. We have also recorded the coordinates of all stables.";
    
    $post2Title = "Neutering Programs";
    $post2Date = "";
    $post2Content = "So far, through Municipality of Spetses programs as well as donations, we have completed more than 1,800 neuterings for stray cats.";
    
    $post3Title = "Thank You to Our Donors";
    $post3Date = "October 10, 2025";
    $post3Content = "We warmly thank all the donors who supported our work last month. Your generosity makes a difference in the lives of strays!";
    
    $post4Title = "New Cat's Hotel at Old Marina";
    $post4Date = "October 1, 2025";
    $post4Content = "We are pleased to announce the placement of a new Cat's Hotel & Restaurant in the Old Marina area, thanks to the donation of the Papadopoulos family.";

    $post5Title = "New cats hotel in the upper Kasteli area";
    $post5Date = "";
    $post5Content = "15 feeding and protection stations for the stray cats of our island, with the approval of the Municipality of Spetses.";
    
    $readMore = "Read more";
}

$metaArray['title'] = $titlePage . ' | scfa.gr';
$metaArray['description'] = "Ανακαλύψτε τις τελευταίες δράσεις μας, ιστορίες διάσωσης και ευχαριστήρια σε όσους μας στηρίζουν. Διαφάνεια και ενημέρωση είναι μέρος της φροντίδας μας.";
$metaArray['image'] = "https://scfa.gr/assets/images/scfa_logo.png";
$metaArray['url'] = "news";

navbar($titlePage, $str, $metaArray);
?>

<main id="body-content">
    <section id="actionsHeader" page="news"></section>
    <div class="sectionDivider"></div>

    <!-- Hero Section -->
    <section style="padding: 80px 0; background: linear-gradient(180deg, #ffffff 0%, #f8f9fa 100%);">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h1 style="color: #e42332; font-weight: 800; font-size: 3rem; margin-bottom: 15px;"><?= $newsTitle ?></h1>
                    <p style="color: #2D358F; font-size: 1.3rem; font-weight: 600; max-width: 800px; margin: 0 auto;"><?= $newsSubtitle ?></p>
                </div>
            </div>
        </div>
    </section>

    <div class="sectionDivider"></div>

    <!-- News Grid -->
    <section style="padding: 60px 0; background: white;">
        <div class="container">
            <div class="row g-4">
                
                <!-- Post 1 -->
                <div class="col-lg-6 col-md-12">
                    <div class="news-card" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); transition: all 0.3s ease; border: 3px solid #e42332; height: 100%;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 45px rgba(228, 35, 50, 0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0, 0, 0, 0.1)';">
                        <div style="background: linear-gradient(135deg, #e42332 0%, #c41e2a 100%); padding: 30px;">
                            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                                <div style="background: white; padding: 12px; border-radius: 50%;">
                                    <i class="fa-solid fa-horse" style="color: #e42332; font-size: 1.5rem;"></i>
                                </div>
                                <div>
                                    <h3 style="color: white; font-weight: 700; font-size: 1.5rem; margin: 0;"><?= $post1Title ?></h3>
                                    <?php if (!empty($post1Date)): ?>
                                        <p style="color: rgba(255,255,255,0.9); margin: 5px 0 0 0; font-size: 0.9rem;"><?= $post1Date ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div style="padding: 30px;">
                            <p style="color: #2D358F; font-size: 1.05rem; line-height: 1.7;"><?= $post1Content ?></p>
                        </div>
                    </div>
                </div>

                <!-- Post 2 -->
                <div class="col-lg-6 col-md-12">
                    <div class="news-card" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); transition: all 0.3s ease; border: 3px solid #2DB2D2; height: 100%;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 45px rgba(45, 178, 210, 0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0, 0, 0, 0.1)';">
                        <div style="background: linear-gradient(135deg, #2D358F 0%, #2DB2D2 100%); padding: 30px;">
                            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                                <div style="background: white; padding: 12px; border-radius: 50%;">
                                    <i class="fa-solid fa-syringe" style="color: #2DB2D2; font-size: 1.5rem;"></i>
                                </div>
                                <div>
                                    <h3 style="color: white; font-weight: 700; font-size: 1.5rem; margin: 0;"><?= $post2Title ?></h3>
                                    <?php if (!empty($post2Date)): ?>
                                        <p style="color: rgba(255,255,255,0.9); margin: 5px 0 0 0; font-size: 0.9rem;"><?= $post2Date ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div style="padding: 30px;">
                            <p style="color: #2D358F; font-size: 1.05rem; line-height: 1.7;"><?= $post2Content ?></p>
                        </div>
                    </div>
                </div>

                <!-- Post 3 -->
                <div class="col-lg-6 col-md-12">
                    <div class="news-card" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); transition: all 0.3s ease; border: 3px solid #2D358F; height: 100%;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 45px rgba(45, 53, 143, 0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0, 0, 0, 0.1)';">
                        <div style="background: linear-gradient(135deg, #2DB2D2 0%, #2D358F 100%); padding: 30px;">
                            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                                <div style="background: white; padding: 12px; border-radius: 50%;">
                                    <i class="fa-solid fa-heart" style="color: #2D358F; font-size: 1.5rem;"></i>
                                </div>
                                <div>
                                    <h3 style="color: white; font-weight: 700; font-size: 1.5rem; margin: 0;"><?= $post3Title ?></h3>
                                    <?php if (!empty($post3Date)): ?>
                                        <p style="color: rgba(255,255,255,0.9); margin: 5px 0 0 0; font-size: 0.9rem;"><?= $post3Date ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div style="padding: 30px;">
                            <p style="color: #2D358F; font-size: 1.05rem; line-height: 1.7;"><?= $post3Content ?></p>
                        </div>
                    </div>
                </div>

                <!-- Post 4 -->
                <div class="col-lg-6 col-md-12">
                    <div class="news-card" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); transition: all 0.3s ease; border: 3px solid #e42332; height: 100%;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 45px rgba(228, 35, 50, 0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0, 0, 0, 0.1)';">
                        <div style="background: linear-gradient(135deg, #c41e2a 0%, #e42332 100%); padding: 30px;">
                            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                                <div style="background: white; padding: 12px; border-radius: 50%;">
                                    <i class="fa-solid fa-home" style="color: #e42332; font-size: 1.5rem;"></i>
                                </div>
                                <div>
                                    <h3 style="color: white; font-weight: 700; font-size: 1.5rem; margin: 0;"><?= $post4Title ?></h3>
                                    <?php if (!empty($post4Date)): ?>
                                        <p style="color: rgba(255,255,255,0.9); margin: 5px 0 0 0; font-size: 0.9rem;"><?= $post4Date ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div style="padding: 30px;">
                            <p style="color: #2D358F; font-size: 1.05rem; line-height: 1.7;"><?= $post4Content ?></p>
                        </div>
                    </div>
                </div>

                <!-- Post 5 -->
                <div class="col-lg-6 col-md-12">
                    <div class="news-card" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); transition: all 0.3s ease; border: 3px solid #2DB2D2; height: 100%;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 45px rgba(45, 178, 210, 0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0, 0, 0, 0.1)';">
                        <div style="background: linear-gradient(135deg, #2DB2D2 0%, #2D358F 100%); padding: 30px;">
                            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                                <div style="background: white; padding: 12px; border-radius: 50%;">
                                    <i class="fa-solid fa-cat" style="color: #2D358F; font-size: 1.5rem;"></i>
                                </div>
                                <div>
                                    <h3 style="color: white; font-weight: 700; font-size: 1.5rem; margin: 0;"><?= $post5Title ?></h3>
                                    <?php if (!empty($post5Date)): ?>
                                        <p style="color: rgba(255,255,255,0.9); margin: 5px 0 0 0; font-size: 0.9rem;"><?= $post5Date ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div style="padding: 30px;">
                            <p style="color: #2D358F; font-size: 1.05rem; line-height: 1.7;"><?= $post5Content ?></p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <div class="sectionDivider"></div>

    <!-- Call to Action -->
    <section style="background: linear-gradient(135deg, #2D358F 0%, #2DB2D2 100%); padding: 60px 0;">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h3 style="color: white; font-weight: 700; font-size: 2rem; margin-bottom: 20px;">Θέλεις να μοιραστείς τη δική σου ιστορία;</h3>
                    <p style="color: rgba(255,255,255,0.9); font-size: 1.1rem; margin-bottom: 30px;">Επικοινώνησε μαζί μας και πες μας πώς το SCFA άλλαξε τη ζωή σου ή του κατοικιδίου σου!</p>
                    <a href="../contact" class="btn btn-lg" style="background: white; color: #e42332; padding: 15px 40px; border-radius: 50px; font-weight: 700; border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.2);">Επικοινωνία</a>
                </div>
            </div>
        </div>
    </section>

</main>

<?php
footer($str);
?>



