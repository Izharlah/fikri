<?php
    include("sambungan.php");

    $iddoktor  = $_POST['iddoktor'];
    $idpesakit = $_POST['idpesakit'];
    $tarikh    = $_POST['tarikh'];
    $status    = $_POST['status'];

    $sql = "UPDATE janjitemu
        SET status = '$status'
        WHERE iddoktor = '$iddoktor'
        AND idpesakit = '$idpesakit'
        AND tarikh = '$tarikh'";

    $result = mysqli_query($sambungan, $sql);

    echo "<script>window.location='pengesahan_tempahan.php'</script>";
?>
