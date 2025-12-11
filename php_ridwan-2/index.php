<?php
$umur = 25;
$memilikiSIM = true;

if ($umur > 18 && $memilikiSIM) {
    echo "Selamat! Anda diizinkan mengemudi </br>";
} else {
    echo "maaf, Anda tidak memenuhi semua persyaratan untuk mengemudi </br>";
}    

$umurBocil = 16;
if ($umurBocil > 18 && $memilikiSIM) {
    echo "Selamat! Anda diizinkan mengemudi </br>";
} else {
    echo "Maaf, anda tidak tidak memenuhi semua persyaratan untuk mengemudi </br>";
}
?>

</br>
<?php

for($i = 0; $i < 10; $i++) {
    echo "<h2>Ini perulangan ke-$i</h2>";
}

?>

</br>
<?php

$ulangi = 0;
while($ulangi < 10) {
    echo "<p>Ini adalah perulangan ke-$ulangi</p>";
    $ulangi++;
}

?>

</br>
<?php
$books = [
    "Panduan Belajar PHP untuk Pemula",
    "Membangun Aplikasi Web dengan PHP",
    "Tutorial PHP dan MySQL",
    "Membuat Chat Bot dengan PHP",
];

echo "<h5>Judul Buku PHP:</h5>";
echo "<ul>";
foreach($books as $buku) {
    echo "<li>$buku</li>";
}
echo "</ul>";

?>