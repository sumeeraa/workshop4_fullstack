<?php
$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = trim($_POST["name"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm  = $_POST["confirm_password"] ?? "";
if (empty($name)) {
    $errors["name"] = "Name is required.";
} elseif (!preg_match("/^[a-zA-Z\s]+$/", $name)) {
    $errors["name"] = "Name must contain only letters and spaces.";
}

    if (empty($email)) {
        $errors["email"] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format.";
    }

    if (empty($password)) {
        $errors["password"] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors["password"] = "Password must be at least 6 characters.";
    }

    if ($password !== $confirm) {
        $errors["confirm"] = "Passwords do not match.";
    }

    if (empty($errors)) {

        $file = "users.json";

        if (!file_exists($file)) {
            $errors["file"] = "User data file not found.";
        } else {
            $jsonData = file_get_contents($file);
            if ($jsonData === false) {
                $errors["file"] = "Failed to read user data file.";
            } else {
                $users = json_decode($jsonData, true);
                if (!is_array($users)) {
                    $errors["file"] = "Invalid JSON format.";
                } else {
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $newUser = [
                        "name"     => $name,
                        "email"    => $email,
                        "password" => $hashedPassword
                    ];
                    $users[] = $newUser;
                    
                    if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT))) {
                        $success = "Registration successful!";
                    } else {
                        $errors["file"] = "Failed to write data to file.";
                    }
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        body { font-family: Arial; }
        .error { color: red; font-size: 14px; }
        .success { color: green; font-size: 16px; }
        label { display: block; margin-top: 10px; }
    </style>
</head>
<body>

<h2>User Registration</h2>

<?php if ($success): ?>
    <div class="success"><?= $success ?></div>
<?php endif; ?>

<form method="post">

    <label>Name:
        <input 
    type="text" 
    name="name" 
    pattern="[A-Za-z\s]+" 
    title="Only letters and spaces allowed"
    value="<?= htmlspecialchars($_POST["name"] ?? "") ?>"
>

        <span class="error"><?= $errors["name"] ?? "" ?></span>
    </label>

    <label>Email:
        <input type="text" name="email" value="<?= htmlspecialchars($_POST["email"] ?? "") ?>">
        <span class="error"><?= $errors["email"] ?? "" ?></span>
    </label>

    <label>Password:
        <input type="password" name="password">
        <span class="error"><?= $errors["password"] ?? "" ?></span>
    </label>

    <label>Confirm Password:
        <input type="password" name="confirm_password">
        <span class="error"><?= $errors["confirm"] ?? "" ?></span>
    </label>

    <br><br>
    <button type="submit">Register</button>

    <div class="error"><?= $errors["file"] ?? "" ?></div>

</form>

</body>
</html>