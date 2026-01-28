<?php
$db = mysqli_connect("localhost", "root", "", "todolist_php")
    or
    die("Connection failed: " . mysqli_connect_error());
    echo "waouw i'm connected!";
?>