
<?php

session_start();

require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // Έλεγχος στοιχείων στον server
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Παρακαλώ εισάγετε έγκυρο email.";

    } elseif (empty($password)) {

        $message = "Παρακαλώ εισάγετε τον κωδικό σας.";

    } else {

        $stmt = $conn->prepare(
            "SELECT users.user_id, users.username,
                    users.password, users.role_id,
                    roles.role_name
             FROM users
             INNER JOIN roles
             ON users.role_id = roles.role_id
             WHERE users.email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        $stmt->close();

        if ($user && password_verify($password, $user["password"])) {

            session_regenerate_id(true);

            // Αποθήκευση στοιχείων στο session
            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role_id"] = $user["role_id"];
            $_SESSION["role"] = $user["role_name"];

            header("Location: dashboard.php");
            exit();

        } else {

            $message = "Λάθος email ή κωδικός πρόσβασης.";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="el">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Σύνδεση χρήστη</title>

    <link rel="stylesheet" href="style.css">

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

            <h2>Σύνδεση λογαριασμού</h2>

            <?php if ($message != "") { ?>

                <p style="color: red;">
                    <?php echo htmlspecialchars($message); ?>
                </p>

            <?php } ?>

            <form method="POST"
                  onsubmit="return validateLogin()"
                  novalidate>

                <label for="email">Email</label>

                <input type="email"
                       id="email"
                       name="email"
                       required>

                <label for="password">Password</label>

                <input type="password"
                       id="password"
                       name="password"
                       required>

                <p id="formError"
                   style="color: red;"
                   role="alert"></p>

                <button type="submit">
                    Σύνδεση
                </button>

            </form>

            <p>
                Δεν έχετε λογαριασμό;
                <a href="register.php">Εγγραφείτε</a>
            </p>

        </section>

    </main>

    <footer>

        <p>Δημοτική Βιβλιοθήκη Λάρισας - 2026</p>

    </footer>

    <script>

        // Έλεγχος φόρμας με JavaScript
        function validateLogin() {

            const emailInput = document.getElementById("email");
            const password = document.getElementById("password").value;
            const error = document.getElementById("formError");

            error.textContent = "";

            emailInput.value = emailInput.value.trim();

            if (emailInput.value === "") {

                error.textContent = "Παρακαλώ εισάγετε το email σας.";
                return false;

            }

            if (!emailInput.validity.valid) {

                error.textContent = "Το email δεν είναι έγκυρο.";
                return false;

            }

            if (password === "") {

                error.textContent = "Παρακαλώ εισάγετε τον κωδικό σας.";
                return false;

            }

            return true;
        }

    </script>

</body>
</html>
