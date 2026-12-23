<?php

require_once "auth.php";

requireRole("librarian");

?>

<!DOCTYPE html>
<html lang="el">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Διαχείριση κρατήσεων</title>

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

            <h2>Διαχείριση κρατήσεων</h2>

            <p>
                Εδώ ο βιβλιοθηκονόμος θα μπορεί
                να διαχειρίζεται τις κρατήσεις των μελών.
            </p>

            <div class="services">

                <div class="service">
                    <h3>Προβολή κρατήσεων</h3>
                    <p>Προβολή όλων των κρατήσεων.</p>
                </div>

                <div class="service">
                    <h3>Έγκριση κρατήσεων</h3>
                    <p>Έγκριση αιτημάτων των μελών.</p>
                </div>

                <div class="service">
                    <h3>Ακύρωση κρατήσεων</h3>
                    <p>Ακύρωση και ενημέρωση κρατήσεων.</p>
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