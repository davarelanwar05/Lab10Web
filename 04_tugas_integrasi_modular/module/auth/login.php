<?php
$config = require __DIR__ . "/../../config.php";
$errors = [];
$values = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifyCsrfToken($_POST["csrf_token"] ?? null)) {
        setFlashMessage("error", "Token keamanan tidak valid.");
        redirect("auth/login");
    }

    $username = trim($_POST["username"] ?? "");
    $password = (string)($_POST["password"] ?? "");

    if (hash_equals($config["admin_user"], $username)
        && password_verify($password, $config["admin_hash"])) {
        session_regenerate_id(true);
        $_SESSION["user_login"] = $username;
        setFlashMessage("success", "Login berhasil. Selamat datang, " . $username . "!");
        redirect("artikel/index");
    }

    $errors["password"] = "Username atau password salah.";
    $values["username"] = $username;
}

$form = new Form(url("auth/login"), "Masuk");
$form->addHidden("csrf_token", getCsrfToken())
     ->addField("username", "Username", "text", [], ["required" => true])
     ->addField("password", "Password", "password", [], ["required" => true])
     ->setValues($values)
     ->setErrors($errors);
?>
<section class="content">
    <h2>Login Sistem</h2>
    <?php $form->displayForm(); ?>
</section>
