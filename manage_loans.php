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

    <title>Διαχείριση δανεισμών</title>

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

            <h2>Διαχείριση δανεισμών</h2>

            <p>
                Εδώ ο βιβλιοθηκονόμος θα μπορεί
                να διαχειρίζεται τους δανεισμούς βιβλίων.
            </p>

            <div class="services">

                <div class="service">
                    <h3>Νέος δανεισμός</h3>
                    <p>Καταχώριση νέων δανεισμών.</p>
                </div>

                <div class="service">
                    <h3>Ενεργοί δανεισμοί</h3>
                    <p>Προβολή ενεργών δανεισμών.</p>
                </div>

                <div class="service">
                    <h3>Επιστροφή βιβλίων</h3>
                    <p>Καταχώριση επιστροφών βιβλίων.</p>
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