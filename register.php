
<?php

require_once "db.php";

$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $role = $_POST["role"] ?? "";
    $code = $_POST["registration_code"] ?? "";

    // Έλεγχος ρόλου και κωδικού εγγραφής
    $validRole = false;

    if ($role == "member" && $code == "MEMB2026") {
        $validRole = true;
    }

    if ($role == "librarian" && $code == "LIBR2026") {
        $validRole = true;
    }

    // Έλεγχος στοιχείων στον server
    if ($username === "" || $email === "" ||
        $password === "" || $role === "" || $code === "") {

        $message = "Συμπληρώστε όλα τα πεδία.";

    } elseif (mb_strlen($username) > 50) {

        $message = "Το username δεν μπορεί να ξεπερνά τους 50 χαρακτήρες.";

    } elseif (strlen($email) > 100 ||
              !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Μη έγκυρο email.";

    } elseif (mb_strlen($password) < 8) {

        $message = "Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες.";

    } elseif (strlen($password) > 72) {

        $message = "Ο κωδικός πρόσβασης είναι πολύ μεγάλος.";

    } elseif (!$validRole) {

        $message = "Λάθος κωδικός εγγραφής ή ρόλος.";

    } else {

        // Έλεγχος για υπάρχοντα λογαριασμό
        $stmt = $conn->prepare(
            "SELECT user_id FROM users
             WHERE email = ? OR username = ?"
        );

        $stmt->bind_param("ss", $email, $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {

            $message = "Το email ή το username χρησιμοποιείται ήδη.";

        } else {

            $roleStmt = $conn->prepare(
                "SELECT role_id FROM roles WHERE role_name = ?"
            );

            $roleStmt->bind_param("s", $role);
            $roleStmt->execute();
            $roleStmt->bind_result($role_id);

            if ($roleStmt->fetch()) {

                $roleStmt->close();

                // Ασφαλής αποθήκευση κωδικού
                $hashedPassword = password_hash(
                    $password, PASSWORD_DEFAULT
                );

                $insert = $conn->prepare(
                    "INSERT INTO users
                    (username, email, password, role_id)
                    VALUES (?, ?, ?, ?)"
                );

                $insert->bind_param(
                    "sssi",
                    $username,
                    $email,
                    $hashedPassword,
                    $role_id
                );

                try {

                    if ($insert->execute()) {

                        $message = "Η εγγραφή ολοκληρώθηκε επιτυχώς!";
                        $success = true;

                    } else {

                        $message = "Η εγγραφή απέτυχε.";

                    }

                } catch (mysqli_sql_exception $e) {

                    $message = "Δεν ήταν δυνατή η εγγραφή.";

                }

                $insert->close();

            } else {

                $roleStmt->close();
                $message = "Ο ρόλος δεν βρέθηκε.";

            }
        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="el">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Εγγραφή χρήστη</title>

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

            <h2>Δημιουργία λογαριασμού</h2>

            <?php if ($message != "") { ?>

                <p style="color: <?php echo $success ? 'green' : 'red'; ?>;">
                    <?php echo htmlspecialchars($message); ?>
                </p>

            <?php } ?>

            <form method="POST"
                  onsubmit="return validateRegister()"
                  novalidate>

                <label for="username">Username</label>

                <input type="text"
                       id="username"
                       name="username"
                       maxlength="50"
                       required>

                <label for="email">Email</label>

                <input type="email"
                       id="email"
                       name="email"
                       maxlength="100"
                       required>

                <label for="password">Password</label>

                <input type="password"
                       id="password"
                       name="password"
                       minlength="8"
                       required>

                <label for="role">Ρόλος</label>

                <select id="role" name="role" required>

                    <option value="">Επιλέξτε ρόλο</option>

                    <option value="member">
                        Μέλος
                    </option>

                    <option value="librarian">
                        Βιβλιοθηκονόμος
                    </option>

                </select>

                <label for="registration_code">
                    Κωδικός εγγραφής
                </label>

                <input type="password"
                       id="registration_code"
                       name="registration_code"
                       required>

                <p id="formError"
                   style="color: red;"
                   role="alert"></p>

                <button type="submit">
                    Εγγραφή
                </button>

            </form>

            <p>
                Έχετε ήδη λογαριασμό;
                <a href="login.php">Συνδεθείτε</a>
            </p>

        </section>

    </main>

    <footer>

        <p>Δημοτική Βιβλιοθήκη Λάρισας - 2026</p>

    </footer>

    <script>

        // Έλεγχος φόρμας με JavaScript
        function validateRegister() {

            const username = document.getElementById("username").value.trim();
            const emailInput = document.getElementById("email");
            const password = document.getElementById("password").value;
            const role = document.getElementById("role").value;
            const code = document.getElementById("registration_code").value;
            const error = document.getElementById("formError");

            error.textContent = "";

            emailInput.value = emailInput.value.trim();

            if (username === "") {

                error.textContent = "Παρακαλώ εισάγετε username.";
                return false;

            }

            if (username.length > 50) {

                error.textContent = "Το username είναι πολύ μεγάλο.";
                return false;

            }

            if (emailInput.value === "" ||
                !emailInput.validity.valid ||
                emailInput.value.length > 100) {

                error.textContent = "Παρακαλώ εισάγετε έγκυρο email.";
                return false;

            }

            if ([...password].length < 8) {

                error.textContent = "Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες.";
                return false;

            }

            if (new TextEncoder().encode(password).length > 72) {

                error.textContent = "Ο κωδικός πρόσβασης είναι πολύ μεγάλος.";
                return false;

            }

            if (role !== "member" && role !== "librarian") {

                error.textContent = "Παρακαλώ επιλέξτε ρόλο.";
                return false;

            }

            if (code.trim() === "") {

                error.textContent = "Παρακαλώ εισάγετε τον κωδικό εγγραφής.";
                return false;

            }

            return true;
        }

    </script>

</body>
</html>
