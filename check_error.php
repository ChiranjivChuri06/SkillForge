<?php
session_start();

if (isset($_SESSION['login_error'])) {
    unset($_SESSION['login_error']);
    echo "1";
} else {
    echo "0";
}
?>
