<html>
<body>
<?php
//Pemilihan Kondisi
    $d=date("D");
    if ($d=="Sat")
    echo "Selamat berakhir pekan!";
    elseif ($d=="Sun")
    echo "Semoga hari Minggu anda menyenangkan!";
    else
    echo "Semoga hari anda menyenangkan!";
?>
</body>
</html>