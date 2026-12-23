<?php

require_once "auth.php";

requireRole("member");

?>

<!DOCTYPE html>
<html lang="el">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Οι κρατήσεις μου</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <header>

        <h1>Δημοτική Βιβλιοθήκη Λάρισας</h1>

        <nav>
            <a href="index.php">Αρχική</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Αποσύνδεση</a>
        </nav>

    </header>

    <main>

        <section>

            <h2>Οι κρατήσεις μου</h2>

            <p>
                Εδώ θα μπορείτε να παρακολουθείτε
                τις κρατήσεις των βιβλίων σας.
            </p>

            <div class="services">

                <div class="service">
                    <h3>Ενεργές κρατήσεις</h3>
                    <p>Προβολή ενεργών κρατήσεων.</p>
                </div>

                <div class="service">
                    <h3>Ιστορικό κρατήσεων</h3>
                    <p>Προβολή προηγούμενων κρατήσεων.</p>
                </div>

                <div class="service">
                    <h3>Ακύρωση κράτησης</h3>
                    <p>Διαχείριση των κρατήσεών σας.</p>
                </div>

            </div>

            <a class="button" href="dashboard.php">
                Επιστροφή
            </a>

        </section>

    </main>

    <footer>
        <p>Δημοτική Βιβλιοθήκη Λάρισας - 2026</p>
    </footer>

</body>
</html>