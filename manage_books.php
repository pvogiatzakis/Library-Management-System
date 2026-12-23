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

    <title>Διαχείριση βιβλίων</title>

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

            <h2>Διαχείριση βιβλίων</h2>

            <p>
                Καλώς ήρθες,
                <?php echo htmlspecialchars($_SESSION["username"]); ?>
            </p>

            <p>
                Η σελίδα είναι διαθέσιμη μόνο
                στους βιβλιοθηκονόμους.
            </p>

            <div class="services">

                <div class="service">
                    <h3>Προσθήκη βιβλίων</h3>
                    <p>Καταχώριση νέων βιβλίων.</p>
                </div>

                <div class="service">
                    <h3>Επεξεργασία βιβλίων</h3>
                    <p>Ενημέρωση στοιχείων βιβλίων.</p>
                </div>

                <div class="service">
                    <h3>Διαγραφή βιβλίων</h3>
                    <p>Αφαίρεση βιβλίων από τον κατάλογο.</p>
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