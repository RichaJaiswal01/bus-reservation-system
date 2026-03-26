<?php
session_start();
?>

<script>
if (confirm("Do you want to logout?")) {
    <?php session_destroy(); ?>
    window.location.href = "adminLogin.php";
} else {
    window.history.back();
}
</script>