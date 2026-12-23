<?php

http_response_code(403);

?>

<!DOCTYPE html>
<html lang="el">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Forbidden Action</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <header>
        <h1>Δημοτική Βιβλιοθήκη Λάρισας</h1>
    </header>

    <main>

        <section>

            <h2 style="color: red;">
                403 - Forbidden Action
            </h2>

            <p>
                Δεν έχετε δικαίωμα πρόσβασης
                σε αυτή τη σελίδα.
            </p>

            <a class="button" href="dashboard.php">
                Επιστροφή στο Dashboard
            </a>

        </section>

    </main>

    <footer>
        <p>Δημοτική Βιβλιοθήκη Λάρισας - 2026</p>
    </footer>

</body>
</html>