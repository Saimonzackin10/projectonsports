<?php
session_start();
session_unset();
session_destroy();

header("Location: sports_booking/login.html");
exit;
?>
