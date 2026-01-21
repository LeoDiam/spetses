<?php
include_once '../commonParts.php';
$str = '../';

$_SESSION['page'] = 13;

if ($_SESSION["language"] == 'greek') {
    $t = [
        'titlePage' => "Κατηγορίες Δωρητών",
        'donorPageTitle' => "Τιμητικοί Τίτλοι Δωρητών SCFA",
        'donorSubtitle' => "Γιατί κάθε δωρεά είναι μια ιστορία αγάπης",
        'donationSectionTitle' => "Γίνε Χορηγός Σίτισης & Στέγης",
        'catsHotel' => "Cat’s Hotel 🏠",
        'catsHotelDesc' => "Μόνιμη αναφορά του ονόματός σας επάνω στο σπίτι.",
        'catsRestaurant' => "Cat’s Restaurant 🍽️",
        'catsRestaurantDesc' => "Χορηγία ταΐστρας με το όνομά σας και δέσμευση συντήρησης.",
        'donationBtn' => "Κάνε Δωρεά",
        'supportText' => "Στήριξε τη Δομή μας 💙🐾",
        'supportParagraph' => "Η καθημερινή λειτουργία του SCFA απαιτεί συνεχή προσπάθεια, χρόνο και πόρους.\n\nΚάθε μέρα, το κτηνιατρείο μας ανοίγει τις πόρτες του για να προσφέρει ιατρική φροντίδα, σίτιση και προστασία στα αδέσποτα του νησιού — αλλά και να καλύψει ανάγκες δεσποζόμενων ζώων με υπευθύνοτητα και επαγγελματικότητα.",
        'donationOptions' => ["Μηνιαία Δωρεά", "Ετήσια Στήριξη", "Μοναδική Δωρεά"],
        'donorTableHeadings' => ["Κατηγορία / Category", "Ποσό / Amount", "Περιγραφή / Description"],
        'donorCategoryTable' => [
            ["1️⃣ Φίλοι των Γατών", "έως 100€", "Μικρές αλλά ουσιαστικές δωρεές που μας δίνουν καθημερινή δύναμη."],
            ["2️⃣ Προστάτες των Γατών 🛡️", "101€ – 500€", "Στηρίζουν σταθερά τη σίτιση και την περίθαλψη αδέσποτων."],
            ["3️⃣ Χορηγοί Ευζωίας 🌿", "501€ – 1.000€", "Καλύπτουν σημαντικά ιατρικά έξοδα, στειρώσεις και εμβολιασμούς."],
            ["4️⃣ Κύριοι Δωρητές 🌟", "1.001€ – 5.000€", "Χρηματοδοτούν ολοκληρωμένα προγράμματα φροντίδας."],
            ["5️⃣ Χρυσοί Χορηγοί ✨", "10.001€+", "Οι πιο ισχυροί υποστηρικτές μας, που καθορίζουν με τη γενναιοδωρία τους το μέλλον της δομής."],
            ["7️⃣ Ιδρυτικός Ευεργέτης 🏛️", "30.000€+ (μοναδική κατηγορία)", "Ο τίτλος που αποδίδεται μόνο μία φορά, σε έναν άνθρωπο που άλλαξε για πάντα την ιστορία μας."]
        ],
        'founderTitle' => "Ιδρυτικός Ευεργέτης 🏛️",
        'founderText1' => "Η οικογένεια κ. Φωκίων Φίλων Ποταμιάνου, χάρη στην οποία το κτηνιατρείο Spetses Care For Animals πέρασε από όνειρο σε πραγματικότητα. Με μια γενναιόδωρη δωρεά, χρηματοδότησε εξολοκλήρου την ίδρυση και εξοπλισμό του κτηνιατρείου μας, δημιουργώντας έναν σύγχρονο χώρο φροντίδας, αγάπης και ελπίδας για κάθε ζώο που το έχει ανάγκη.",
        'founderText2' => "Η προσφορά του δεν σταμάτησε εκεί. Με σταθερή μηνιαία στήριξη, συνεχίζει να εξασφαλίζει ότι οι πόρτες μας θα παραμένουν πάντα ανοιχτές. Για εμάς, δεν είναι απλά ένας δωρητής. Είναι ο Πυλώνας πάνω στον οποίο στηρίχθηκε η δομή μας. Είναι ο Ιδρυτικός Ευεργέτης μας.",
        'founderText3' => "Η συμβολή του αποτελεί παράδειγμα ανιδιοτελούς προσφοράς και θα μείνει για πάντα χαραγμένη στην ιστορία του SCFA."
    ];
} else {
    $t = [
        'titlePage' => "Donor Categories",
        'donorPageTitle' => "SCFA Donor Honor Titles",
        'donorSubtitle' => "Because every donation tells a story of love",
        'donationSectionTitle' => "Become a Sponsor of Food & Shelter",
        'catsHotel' => "Cat’s Hotel 🏠",
        'catsHotelDesc' => "Your name will be permanently displayed on the shelter house.",
        'catsRestaurant' => "Cat’s Restaurant 🍽️",
        'catsRestaurantDesc' => "Sponsor a feeding station with your name and commit to its upkeep.",
        'donationBtn' => "Donate Now",
        'supportText' => "Support Our Shelter 💙🐾",
        'supportParagraph' => "The daily operation of SCFA requires continuous effort, time, and resources.\n\nEach day, our clinic opens its doors to provide medical care, food, and protection to the island’s stray animals — and responsibly support owned pets as well.",
        'donationOptions' => ["Monthly Donation", "Annual Support", "One-Time Contribution"],
        'donorTableHeadings' => ["Category", "Amount", "Description"],
        'donorCategoryTable' => [
            ["1️⃣ Cat Friends", "up to €100", "Small yet meaningful donations that keep us going every day."],
            ["2️⃣ Cat Guardians 🛡️", "€101 – €500", "Consistent supporters of feeding and basic care for strays."],
            ["3️⃣ Welfare Sponsors 🌿", "€501 – €1,000", "Covering major medical expenses, neutering and vaccinations."],
            ["4️⃣ Major Donors 🌟", "€1,001 – €5,000", "Funding complete animal welfare programs."],
            ["5️⃣ Golden Sponsors ✨", "€10,001+", "Our most impactful supporters, shaping the future of our shelter through their generosity."],
            ["7️⃣ Founding Benefactor 🏛️", "€30,000+ (unique title)", "Awarded only once to the person who transformed our story forever."]
        ],
        'founderTitle' => "Founding Benefactor 🏛️",
        'founderText1' => "The family of Mr. Fokion Filon Potamianos made the dream of Spetses Care For Animals a reality. With a generous donation, they fully funded the establishment and equipment of our veterinary clinic, creating a modern space of care, love, and hope for every animal in need.",
        'founderText2' => "Their support didn’t stop there. With a steady monthly contribution, they continue to keep our doors open. To us, they are not just donors. They are the foundation upon which our structure was built.",
        'founderText3' => "Their contribution stands as a shining example of selfless giving and will forever be etched in the history of SCFA."
    ];
}

$metaArray['title'] = $t['titlePage'] . ' | scfa.gr';
$metaArray['description'] = "Κατηγορίες τιμητικών τίτλων για τους δωρητές του SCFA. Στήριξε τη δομή μας και άφησε το αποτύπωμά σου στην προστασία των ζώων.";
$metaArray['image'] = "https://scfa.gr/assets/images/scfa_logo.png";
$metaArray['url'] = "donors";

navbar($t['titlePage'], $str, $metaArray);
?>

<main id="body-content">
    <section id="actionsHeader" page="donors"></section>
    <div class="sectionDivider"></div>

    <section id="donorSection" style="padding: 60px 0; background: linear-gradient(180deg, #ffffff 0%, #f8f9fa 100%);">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 style="color: #e42332; font-weight: 800; font-size: 2.8rem; margin-bottom: 15px;"><?= $t['donorPageTitle'] ?></h2>
                    <p style="color: #2D358F; font-size: 1.3rem; font-weight: 600;"><?= $t['donorSubtitle'] ?></p>
                </div>
                </div>
            </div>
    </section>

    <div class="sectionDivider"></div>
    
    <!-- Category 1: Φίλοι των Γατών -->
    <section id="category1" style="background: white; padding: 60px 0;">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-4">
                    <h2 style="color: #e42332; font-weight: 800; font-size: 2.2rem;">1️⃣ Φίλοι των Γατών</h2>
                    <p style="color: #707070; max-width: 700px; margin: 20px auto;">Μικρές αλλά ουσιαστικές δωρεές που μας δίνουν καθημερινή δύναμη.</p>
                    </div>
                <div class="col-12" style="padding: 40px; background: rgba(45, 178, 210, 0.05); border-radius: 15px;">
                    <div class="row g-3">
                        <?php 
                        $donors1 = ["Serra Di Cassano", "Nikci Alexandra", "Petros Pavlos", "Ζήκας Ι.", "Λουκοπούλου Λ.", "Bavoille S.", "Jonsen D.", "Baalbergen M.", "Zoran D", "Δανάη", "Roy Deas A.", "Fetta M.", "Στούπη Α.", "Damasos E", "Στεφανίδου Θ.", "Ματαρά Τ.", "Σύλλογος Γονέων και Κηδεμόνων Δημοτικού Σχολείου Σπετσών", "Capkanis M.", "Σκλιά Ι.", "Adamikova L.", "Thompson J.", "Μεθενίτη Α.", "Katsis D."];
                        foreach ($donors1 as $donor): ?>
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div style="background: white; padding: 15px; border-radius: 10px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.08); transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 5px 15px rgba(228, 35, 50, 0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.08)';">
                                    <p style="color: #2D358F; font-weight: 600; margin: 0; font-size: 0.95rem;">❤️ <?= htmlspecialchars($donor) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-12 text-center mt-4">
                    <a href="../donation#donation" class="btn btn-lg" style="background: linear-gradient(135deg, #e42332 0%, #c41e2a 100%); color: white; padding: 12px 35px; border-radius: 50px; font-weight: 700; border: none; box-shadow: 0 5px 15px rgba(228, 35, 50, 0.3);"><?= $t['donationBtn'] ?></a>
                </div>
            </div>
        </div>
    </section>

    <div class="sectionDivider"></div>

    <!-- Category 2: Προστάτες των Γατών -->
    <section id="category2" style="background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%); padding: 60px 0;">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-4">
                    <h2 style="color: #2D358F; font-weight: 800; font-size: 2.2rem;">2️⃣ Προστάτες των Γατών 🛡️</h2>
                    <p style="color: #707070; max-width: 700px; margin: 20px auto;">Στηρίζουν σταθερά τη σίτιση και την περίθαλψη αδέσποτων.</p>
                </div>
                <div class="col-12" style="padding: 40px; background: white; border-radius: 15px; border: 2px solid #2DB2D2;">
                    <div class="row g-3">
                        <?php 
                        $donors2 = ["Swerts N.", "Bezuidenhout K.", "Moove R.", "De Jongh J.", "Μπελιμπασάκης Ι.", "Rousse L.", "Berti J.", "Ayling D.", "Kempf L.", "Psychoyos T.", "Spring L.", "Κάλτσου Β.", "Μώρου Κ.", "Δημητριάδης Ι.", "Debe B.", "Leuthold A.", "Karin J.", "Morrell K.", "Kinken S.", "Kocher R."];
                        foreach ($donors2 as $donor): ?>
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div style="background: linear-gradient(135deg, rgba(45, 178, 210, 0.08) 0%, rgba(45, 53, 143, 0.08) 100%); padding: 15px; border-radius: 10px; text-align: center; border: 1px solid #2DB2D2; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 5px 15px rgba(45, 178, 210, 0.3)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                                    <p style="color: #2D358F; font-weight: 600; margin: 0; font-size: 0.95rem;">🛡️ <?= htmlspecialchars($donor) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-12 text-center mt-4">
                    <a href="../donation#donation" class="btn btn-lg" style="background: linear-gradient(135deg, #2D358F 0%, #2DB2D2 100%); color: white; padding: 12px 35px; border-radius: 50px; font-weight: 700; border: none; box-shadow: 0 5px 15px rgba(45, 53, 143, 0.3);"><?= $t['donationBtn'] ?></a>
                </div>
            </div>
        </div>
    </section>

    <div class="sectionDivider"></div>

    <!-- Category 3: Χορηγοί Ευζωίας -->
    <section id="category3" style="background: white; padding: 60px 0;">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-4">
                    <h2 style="color: #e42332; font-weight: 800; font-size: 2.2rem;">3️⃣ Χορηγοί Ευζωίας 🌿</h2>
                    <p style="color: #707070; max-width: 700px; margin: 20px auto;">Καλύπτουν σημαντικά ιατρικά έξοδα, στειρώσεις και εμβολιασμούς.</p>
                </div>
                <div class="col-12" style="padding: 40px; background: rgba(228, 35, 50, 0.05); border-radius: 15px;">
                    <div class="row g-4 justify-content-center">
                        <?php 
                        $donors3 = ["Burgat C.", "De Rossi Cavalletti"];
                        foreach ($donors3 as $donor): ?>
                            <div class="col-lg-4 col-md-6">
                                <div style="background: white; padding: 25px; border-radius: 15px; text-align: center; box-shadow: 0 5px 20px rgba(228, 35, 50, 0.15); border: 2px solid #e42332; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 10px 30px rgba(228, 35, 50, 0.25)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 20px rgba(228, 35, 50, 0.15)';">
                                    <div style="font-size: 2rem; margin-bottom: 10px;">🌿</div>
                                    <p style="color: #e42332; font-weight: 700; margin: 0; font-size: 1.1rem;"><?= htmlspecialchars($donor) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-12 text-center mt-4">
                    <a href="../donation#donation" class="btn btn-lg" style="background: linear-gradient(135deg, #e42332 0%, #c41e2a 100%); color: white; padding: 12px 35px; border-radius: 50px; font-weight: 700; border: none; box-shadow: 0 5px 15px rgba(228, 35, 50, 0.3);"><?= $t['donationBtn'] ?></a>
                </div>
            </div>
        </div>
    </section>

    <div class="sectionDivider"></div>

    <!-- Category 4: Κύριοι Δωρητές -->
    <section id="category4" style="background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%); padding: 60px 0;">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-4">
                    <h2 style="color: #2D358F; font-weight: 800; font-size: 2.2rem;">4️⃣ Κύριοι Δωρητές 🌟</h2>
                    <p style="color: #707070; max-width: 700px; margin: 20px auto;">Χρηματοδοτούν ολοκληρωμένα προγράμματα φροντίδας.</p>
                </div>
                <div class="col-12" style="padding: 40px; background: white; border-radius: 15px; border: 2px solid #2D358F;">
                    <div class="row g-4 justify-content-center">
                        <?php 
                        $donors4 = ["Fisher M.", "Alm E.", "Bender K.", "Broddesson S.", "Δημήτρης", "Gorlan C."];
                        foreach ($donors4 as $donor): ?>
                            <div class="col-lg-4 col-md-6">
                                <div style="background: linear-gradient(135deg, rgba(45, 53, 143, 0.05) 0%, rgba(45, 178, 210, 0.05) 100%); padding: 30px; border-radius: 15px; text-align: center; box-shadow: 0 8px 25px rgba(45, 53, 143, 0.15); border: 2px solid #2D358F; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-10px) scale(1.02)'; this.style.boxShadow='0 15px 35px rgba(45, 53, 143, 0.25)';" onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 8px 25px rgba(45, 53, 143, 0.15)';">
                                    <div style="font-size: 2.5rem; margin-bottom: 15px;">⭐</div>
                                    <p style="color: #2D358F; font-weight: 800; margin: 0; font-size: 1.2rem;"><?= htmlspecialchars($donor) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-12 text-center mt-4">
                    <a href="../donation#donation" class="btn btn-lg" style="background: linear-gradient(135deg, #2D358F 0%, #2DB2D2 100%); color: white; padding: 12px 35px; border-radius: 50px; font-weight: 700; border: none; box-shadow: 0 5px 15px rgba(45, 53, 143, 0.3);"><?= $t['donationBtn'] ?></a>
                </div>
            </div>
        </div>
    </section>

    <div class="sectionDivider"></div>

    <!-- Category 5: Χρυσοί Χορηγοί -->
    <section id="category5" style="background: linear-gradient(135deg, #2D358F 0%, #2DB2D2 100%); padding: 80px 0; position: relative; overflow: hidden;">
        <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: url('../assets/images/home/two-foots.png') repeat; opacity: 0.05;"></div>
        <div class="container" style="position: relative; z-index: 1;">
            <div class="row">
                <div class="col-12 text-center mb-4">
                    <h2 style="color: white; font-weight: 800; font-size: 2.5rem;">5️⃣ Χρυσοί Χορηγοί ✨</h2>
                    <p style="color: rgba(255,255,255,0.9); max-width: 700px; margin: 20px auto; font-size: 1.1rem;">Οι πιο ισχυροί υποστηρικτές μας, που καθορίζουν με τη γενναιοδωρία τους το μέλλον της δομής.</p>
                </div>
                <div class="col-12" style="padding: 50px; background: white; border-radius: 25px; box-shadow: 0 15px 50px rgba(0,0,0,0.2);">
                    <div class="text-center mb-5">
                        <div style="font-size: 3rem; margin-bottom: 20px;">🏆</div>
                        <h3 style="color: #e42332; font-size: 1.8rem; font-weight: 800; margin-bottom: 15px;">Τοίχος Τιμής</h3>
                    </div>
                    <div class="row g-5 justify-content-center">
                        <!-- Stelios Philanthropic Foundation -->
                        <div class="col-lg-5 col-md-6">
                            <div style="background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%); padding: 40px 30px; border-radius: 20px; text-align: center; border: 4px double #FFD700; box-shadow: 0 10px 40px rgba(255, 215, 0, 0.4); transition: all 0.4s ease; min-height: 350px; display: flex; flex-direction: column; justify-content: space-between;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 20px 50px rgba(255, 215, 0, 0.6)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 40px rgba(255, 215, 0, 0.4)';">
                                <div style="flex: 1; display: flex; align-items: center; justify-content: center; padding: 20px; background: white; border-radius: 15px; margin-bottom: 20px; box-shadow: 0 3px 10px rgba(0,0,0,0.1);">
                                    <img src="../assets/images/donors/stelios.png" alt="Stelios Philanthropic Foundation" style="max-width: 100%; max-height: 180px; width: auto; height: auto; object-fit: contain;">
                                </div>
                                <div>
                                    <div style="display: inline-block; background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%); padding: 8px 20px; border-radius: 20px; margin-bottom: 10px;">
                                        <span style="color: white; font-weight: 700; font-size: 0.85rem; letter-spacing: 1px;">✨ ΧΡΥΣΟΣ ΧΟΡΗΓΟΣ ✨</span>
                                    </div>
                                    <h4 style="color: #2D358F; font-weight: 800; font-size: 1.3rem; margin: 10px 0 0 0;">Σερ Στέλιος</h4>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Kalkantera Family -->
                        <div class="col-lg-5 col-md-6">
                            <div style="background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%); padding: 40px 30px; border-radius: 20px; text-align: center; border: 4px double #FFD700; box-shadow: 0 10px 40px rgba(255, 215, 0, 0.4); transition: all 0.4s ease; min-height: 350px; display: flex; flex-direction: column; justify-content: space-between;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 20px 50px rgba(255, 215, 0, 0.6)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 40px rgba(255, 215, 0, 0.4)';">
                                <div style="flex: 1; display: flex; align-items: center; justify-content: center; padding: 20px; background: white; border-radius: 15px; margin-bottom: 20px; box-shadow: 0 3px 10px rgba(0,0,0,0.1);">
                                    <img src="../assets/images/donors/theodorou.png" alt="Οικογένεια Καλκαντέρα" style="max-width: 100%; max-height: 180px; width: auto; height: auto; object-fit: contain;">
                                </div>
                                <div>
                                    <div style="display: inline-block; background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%); padding: 8px 20px; border-radius: 20px; margin-bottom: 10px;">
                                        <span style="color: white; font-weight: 700; font-size: 0.85rem; letter-spacing: 1px;">👑 ΧΡΥΣΟΣ ΧΟΡΗΓΟΣ 👑</span>
                                    </div>
                                    <h4 style="color: #2D358F; font-weight: 800; font-size: 1.3rem; margin: 10px 0 0 0;">Οικογένεια κ. Καλκαντέρα Θεόδωρου</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 text-center mt-4">
                    <a href="../donation#donation" class="btn btn-lg" style="background: white; color: #e42332; padding: 15px 45px; border-radius: 50px; font-weight: 700; border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.2);"><?= $t['donationBtn'] ?></a>
                </div>
            </div>
        </div>
    </section>

    <div class="sectionDivider"></div>
    
    <!-- Founding Benefactor Section -->
    <section style="background: linear-gradient(135deg, #e42332 0%, #c41e2a 100%); padding: 80px 0; position: relative;">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-4">
                    <h2 style="color: white; font-weight: 800; font-size: 2.8rem;">🏛️ <?= $t['founderTitle'] ?></h2>
                </div>
                <div class="col-lg-10 mx-auto" style="background: white; padding: 50px; border-radius: 25px; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
                    <h3 style="color: #e42332; font-weight: 700; text-align: center; margin-bottom: 30px;">Οικογένεια κ. Φωκίων Φίλων Ποταμιάνου</h3>
                    <p style="color: #2D358F; font-size: 1.1rem; line-height: 1.8;"><?= $t['founderText1'] ?></p>
                    <p style="color: #2D358F; font-size: 1.1rem; line-height: 1.8;"><?= $t['founderText2'] ?></p>
                    <p style="color: #e42332; font-size: 1.15rem; font-weight: 700; text-align: center; margin-top: 30px;"><?= $t['founderText3'] ?></p>
                </div>
            </div>
        </div>
    </section>
    
    <div class="sectionDivider"></div>
    
    <!-- Call to Action Section -->
    <section id="shelterSupport" style="background: linear-gradient(180deg, #ffffff 0%, #f8f9fa 100%); padding: 60px 0;">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <h3 style="color: #e42332; font-weight: 700; margin-bottom: 20px;"><?= $t['donationSectionTitle'] ?></h3>
                    <div style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.08);">
                        <ul style="list-style: none; padding: 0;">
                            <li style="padding: 15px; margin: 10px 0; background: rgba(45, 178, 210, 0.05); border-radius: 10px; border-left: 4px solid #2DB2D2;">
                                <strong style="color: #e42332;"><?= $t['catsHotel'] ?></strong> <span style="color: #2D358F;">&mdash; <?= $t['catsHotelDesc'] ?></span>
                            </li>
                            <li style="padding: 15px; margin: 10px 0; background: rgba(228, 35, 50, 0.05); border-radius: 10px; border-left: 4px solid #e42332;">
                                <strong style="color: #2D358F;"><?= $t['catsRestaurant'] ?></strong> <span style="color: #707070;">&mdash; <?= $t['catsRestaurantDesc'] ?></span>
                            </li>
                    </ul>
                        <a href="../donation#donation" class="btn btn-lg mt-3" style="background: linear-gradient(135deg, #e42332 0%, #c41e2a 100%); color: white; padding: 12px 35px; border-radius: 50px; font-weight: 700; border: none; width: 100%;"><?= $t['donationBtn'] ?></a>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <h4 style="color: #2D358F; font-weight: 700; margin-bottom: 20px;"><?= $t['supportText'] ?></h4>
                    <div style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.08);">
                        <p style="color: #707070; line-height: 1.8;"><?= nl2br($t['supportParagraph']) ?></p>
                        <ul style="color: #2D358F; font-weight: 600;">
                        <?php foreach ($t['donationOptions'] as $opt): ?>
                                <li style="margin: 8px 0;"><?= $opt ?></li>
                        <?php endforeach; ?>
                    </ul>
                        <a href="../donation#donation" class="btn btn-lg mt-3" style="background: linear-gradient(135deg, #2D358F 0%, #2DB2D2 100%); color: white; padding: 12px 35px; border-radius: 50px; font-weight: 700; border: none; width: 100%;"><?= $t['donationBtn'] ?></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
footer($str);
?>
