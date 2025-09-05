<?php
echo "ljadfhvbaiuebhf jk";
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: ../autenticacion/views/contacts/index.php");
} else {
    header("Location: ../autenticacion/views/auth/login.php");
}
exit;
