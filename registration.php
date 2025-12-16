<?php
$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm = $_POST["confirm_password"];

    if ($name === "") {
        $errors["name"] = "Name is required";
    }

    if ($email === "") {
        $errors["email"] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format";
    }

    if ($password === "") {
        $errors["password"] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors["password"] = "Password must be at least 6 characters";
    }

    if ($password !== $confirm) {
        $errors["confirm"] = "Passwords do not match";
    }

    if (empty($errors)) {
        $file = "users.json";
        if (!file_exists($file)) {
            file_put_contents($file, json_encode([]));
        }

        $data = file_get_contents($file);
        if ($data !== false) {
            $users = json_decode($data, true);
            $users[] = [
                "name" => $name,
                "email" => $email,
                "password" => password_hash($password, PASSWORD_DEFAULT)
            ];

            if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT))) {
                $success = "Registration successful";
            } else {
                $errors["file"] = "Unable to save data";
            }
        } else {
            $errors["file"] = "Unable to read data";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>
    <style>
        body { font-family: Arial; }
        .error { color: red; }
        .success { color: green; }
        form { width: 300px; }
        input { width: 100%; margin-bottom: 10px; padding: 6px; }
    </style>
</head>
<body>

<h2>User Registration</h2>

<?php if ($success): ?>
<div class="success"><?= $success ?></div>
<?php endif; ?>

<form method="post">
    <input type="text" name="name" placeholder="Name">
    <div class="error"><?= $errors["name"] ?? "" ?></div>

    <input type="text" name="email" placeholder="Email">
    <div class="error"><?= $errors["email"] ?? "" ?></div>

    <input type="password" name="password" placeholder="Password">
    <div class="error"><?= $errors["password"] ?? "" ?></div>

    <input type="password" name="confirm_password" placeholder="Confirm Password">
    <div class="error"><?= $errors["confirm"] ?? "" ?></div>

    <button type="submit">Register</button>
</form>

</body>
</html>
