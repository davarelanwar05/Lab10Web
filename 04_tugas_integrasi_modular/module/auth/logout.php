<?php
unset($_SESSION["user_login"]);
session_regenerate_id(true);
setFlashMessage("success", "Anda telah keluar dari sesi.");
redirect("home/index");
