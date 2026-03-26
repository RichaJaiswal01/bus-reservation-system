 <?php
session_start();
?>

<script>
if (confirm("Do you want to logout?")) {
    <?php session_destroy(); ?>
    window.location.href = "user-login.php";
} else {
    window.history.back();
}
</script>