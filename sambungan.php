<?php
    $nama_database = "fikri";

    $sambungan = mysqli_connect("localhost", "root", "", $nama_database);
    if ( !$sambungan ) {
        die("sambungan gagal");
    }
?>
