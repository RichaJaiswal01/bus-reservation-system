<?php

include 'connection.php';

$ID = $_GET['id'];
$sql = " DELETE FROM `users` WHERE user_id = $ID " ;
$query = mysqli_query($conn,$sql);


  echo ("<script>
    window.alert('Succesfully your profile Deleted');
    window.location.href='user-Login.php';
    </script>");

?>