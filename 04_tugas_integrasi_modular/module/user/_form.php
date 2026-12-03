<?php
function buildUserForm(string $action, string $submit, array $values = [], array $errors = []): Form
{
    $form = new Form($action, $submit);
    $form->addHidden("csrf_token", getCsrfToken())
         ->addField("nama", "Nama Lengkap", "text", [], ["required" => true])
         ->addField("email", "Email", "email", [], ["required" => true])
         ->setValues($values)
         ->setErrors($errors)
         ->setCancel(url("user/index"));
    return $form;
}

/** @return array [data bersih, daftar error] */
function validateUser(array $post): array
{
    $errors = [];
    $nama = trim((string)($post["nama"] ?? ""));
    $email = trim((string)($post["email"] ?? ""));

    if ($nama === "") {
        $errors["nama"] = "Nama wajib diisi.";
    } elseif (mb_strlen($nama) > 100) {
        $errors["nama"] = "Nama maksimal 100 karakter.";
    }
    if (!validasiEmail($email)) {
        $errors["email"] = "Email harus berformat valid.";
    }
    return [["nama" => $nama, "email" => $email], $errors];
}
