<?php

session_start();

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit();

}

$username = $_SESSION["username"];
$role = $_SESSION["role"];

?>

<!DOCTYPE html>
<html lang="el">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>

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

            <h2>
                Καλώς ήρθες,
                <?php echo htmlspecialchars($username); ?>!
            </h2>

            <?php if ($role == "member") { ?>

                <p>Ρόλος: Μέλος βιβλιοθήκης</p>

                <div class="services">

                    <div class="service">
                        <h3>Κατάλογος βιβλίων</h3>

                        <a class="button" href="books.php">
                            Προβολή βιβλίων
                        </a>
                    </div>

                    <div class="service">
                        <h3>Οι κρατήσεις μου</h3>

                        <a class="button" href="reservations.php">
                            Προβολή κρατήσεων
                        </a>
                    </div>

                    <div class="service">
                        <h3>Οι δανεισμοί μου</h3>

                        <a class="button" href="loans.php">
                            Προβολή δανεισμών
                        </a>
                    </div>

                </div>

            <?php } elseif ($role == "librarian") { ?>

                <p>Ρόλος: Βιβλιοθηκονόμος</p>

                <div class="services">

                    <div class="service">
                        <h3>Διαχείριση βιβλίων</h3>

                        <a class="button" href="manage_books.php">
                            Διαχείριση
                        </a>
                    </div>

                    <div class="service">
                        <h3>Διαχείριση κρατήσεων</h3>

                        <a class="button" href="manage_reservations.php">
                            Διαχείριση
                        </a>
                    </div>

                    <div class="service">
                        <h3>Διαχείριση δανεισμών</h3>

                        <a class="button" href="manage_loans.php">
                            Διαχείριση
                        </a>
                    </div>

                </div>

            <?php } else { ?>

                <p>Forbidden Action</p>

            <?php } ?>

        </section>

    </main>

    <footer>

        <p>Δημοτική Βιβλιοθήκη Λάρισας - 2026</p>

    </footer>

</body>
</html>