<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Δημοτική Βιβλιοθήκη Λάρισας</title>

    <link rel="stylesheet" href="style.css">

    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

</head>

<body>

    <header>
        <h1>Δημοτική Βιβλιοθήκη Λάρισας</h1>

        <nav>
            <a href="index.php">Αρχική</a>
            <a href="login.php">Σύνδεση</a>
            <a href="register.php">Εγγραφή</a>
        </nav>
    </header>

    <main>

        <section>
            <h2>Καλώς ήρθατε στη βιβλιοθήκη μας</h2>

            <p>Ανακαλύψτε τον κόσμο των βιβλίων,
            της γνώσης και της ανάγνωσης.</p>

            <img class="library-image"
                 src="pictures/library.jpg"
                 alt="Ενδεικτικός χώρος βιβλιοθήκης">

            <p class="image-caption">
                Ενδεικτική φωτογραφία βιβλιοθήκης
            </p>

            <a class="button" href="register.php">
                Γίνετε μέλος
            </a>
        </section>

        <section>
            <h2>Σχετικά με τη βιβλιοθήκη</h2>

            <p>Η Δημοτική Βιβλιοθήκη Λάρισας
            λειτουργεί από το 2005 στο
            Χατζηγιάννειο Πνευματικό Κέντρο.</p>

            <p>Διαθέτει αναγνωστήριο,
            παιδικό τμήμα και υπηρεσίες δανεισμού.</p>

            <img class="library-image"
                 src="pictures/books.jpeg"
                 alt="Βιβλία σε ράφια">

            <p class="image-caption">
                Ενδεικτική φωτογραφία βιβλίων
            </p>
        </section>

        <section>
            <h2>Υπηρεσίες βιβλιοθήκης</h2>

            <div class="services">

                <div class="service">
                    <h3>Εγγραφή μελών</h3>
                    <p>Δημιουργία προσωπικού λογαριασμού.</p>
                </div>

                <div class="service">
                    <h3>Αναζήτηση βιβλίων</h3>
                    <p>Περιήγηση στον κατάλογο βιβλίων.</p>
                </div>

                <div class="service">
                    <h3>Κρατήσεις</h3>
                    <p>Κράτηση διαθέσιμων βιβλίων.</p>
                </div>

                <div class="service">
                    <h3>Δανεισμοί</h3>
                    <p>Δανεισμός και επιστροφή βιβλίων.</p>
                </div>

            </div>

            <p>Οι λειτουργίες καταλόγου, κρατήσεων
            και δανεισμών θα είναι διαθέσιμες
            στην ολοκληρωμένη εφαρμογή.</p>
        </section>

        <section>
            <h2>Τοποθεσία και επικοινωνία</h2>

            <p>Ρούσβελτ 59, Λάρισα, 41222</p>
            <p>Χατζηγιάννειο Πνευματικό Κέντρο</p>
            <p>Τηλέφωνο: 2410671173</p>
            <p>Email: edimovivlio@larissa.gov.gr</p>

            <div id="map" style="height: 350px; border-radius: 10px;"></div>

            <p>
                <a href="https://www.larissa.gov.gr/dimotis/ekpaidefsi-dia-viou-mathisi/dimotiki-vivliothiki/">
                    Πηγή πληροφοριών: Δήμος Λαρισαίων
                </a>
            </p>
        </section>

    </main>

    <footer>
        <p>Δημοτική Βιβλιοθήκη Λάρισας - 2026</p>
        <p>Εκπαιδευτική εφαρμογή</p>
    </footer>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script src="map.js"></script>

</body>
</html>