<?php
    $serveur="localhost";
    $login="root";
    $password="";
    $conn = new mysqli($serveur,$login,$password,"tawsila");
    if($conn->connect_errno){die("connect failed". $conn->connect_error);}
?>