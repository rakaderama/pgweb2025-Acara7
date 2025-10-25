<?php
$kecamatan = array(
    "Gamping",
    "Godean",
    "Moyudan",
    "Minggir",
    "Seyegan",
    "Mlati",
    "Depok",
    "Berbah",
    "Prambanan",
    "Kalasan",
    "Ngemplak",
    "Ngaglik",
    "Sleman",
    "Tempel",
    "Turi",
    "Pakem",
    "Cangkringan"
);
?>

<style>
        table {
            border-collapse: collapse; /* tabel menyatu */
            width: 10%;
            text-align: center;
            font-family: Arial, sans-serif;
            border: 4px double black; 
        }
        th, td {
            border: 2px solid black; 
            padding: 6px;
        }
        th {
            background-color: #f2f2f2;
        }
        th:nth-child(1), td:nth-child(1) {
            width: 1%;
        }
        th:nth-child(2), td:nth-child(2) {
            width: 15%;
        }
</style>

<table>
    <tr>
        <th>Nomor</th>
        <th>Nama Kecamatan</th>
    </tr>

    <?php
    $nomor = 1;
    foreach ($kecamatan as $nama) {
        echo "<tr>";
        echo "<td>$nomor</td>";
        echo "<td>$nama</td>";
        echo "</tr>";
        $nomor++;
    }
    ?>
</table>

</body>
</html>
