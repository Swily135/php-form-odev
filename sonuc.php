<!DOCTYPE html>
<html>
<head>
    <title>Sonuç</title>
</head>
<body>

<h2>Gelen Veriler</h2>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<h3>POST ile gelen veriler:</h3>";

    echo "Ad: " . $_POST["ad"] . "<br>";
    echo "Soyad: " . $_POST["soyad"] . "<br>";
}

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    echo "<h3>GET ile gelen veriler:</h3>";

    echo "Ad: " . $_GET["ad"] . "<br>";
    echo "Soyad: " . $_GET["soyad"] . "<br>";
}

?>

</body>
</html>