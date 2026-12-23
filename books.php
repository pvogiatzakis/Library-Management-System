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

    <title>Κατάλογος βιβλίων</title>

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

            <h2>Κατάλογος βιβλίων</h2>

            <p>
                Εδώ θα μπορείτε να αναζητάτε
                τα διαθέσιμα βιβλία της βιβλιοθήκης.
            </p>

            <div class="services">

                <div class="service">
                    <h3>Αναζήτηση βιβλίων</h3>
                    <p>Αναζήτηση με τίτλο ή συγγραφέα.</p>
                </div>

                <div class="service">
                    <h3>Κατηγορίες βιβλίων</h3>
                    <p>Περιήγηση στις κατηγορίες.</p>
                </div>

                <div class="service">
                    <h3>Κράτηση βιβλίων</h3>
                    <p>Κράτηση διαθέσιμων βιβλίων.</p>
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