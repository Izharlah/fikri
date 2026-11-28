<?php
    include("sambungan.php");
    include("doktor_menu.php");
?>

<link rel="stylesheet" href="aborang.css">
<link rel="stylesheet" href="abutton.css">

<h3>CARIAN PESAKIT</h3>
<form action="pesakit_maklumat.php" method="post">
    <table>
        <tr>
            <td>pesakit</td>
            <td>
                <select name="idpesakit">
                <?php
                    $sql = "select * from pesakit";
                    $data = mysqli_query($sambungan, $sql);
                    while($pesakit = mysqli_fetch_array($data)) {
                        echo "<option value='$pesakit[idpesakit]'>
                        $pesakit[namapesakit]</option>";
                    }
                ?>
                </select>
            </td>
        </tr>
    </table>
    <button class="cari" type="submit" name="submit">Cari</button>
</form>
