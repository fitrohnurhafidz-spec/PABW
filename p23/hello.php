<h1>My first PHP page</h1> 
<?php 
$nama = "fitroh";
echo "Hello, $nama!<br>"; 
echo "<hr>";

$x = 5;
$y = 4;
echo $x + $y;
echo "<br>";

$t = "Hai"; echo "$t Dunia"; echo '$t Dunia';
echo "<br>";

$n = 78; 
if ($n >= 85) echo "A"; 
elseif ($n >= 70) echo "B"; 
else echo "C";
echo "<br>";
for ($i = 1; $i <= 3; $i++) echo $i;
echo "<br>";
$a = ["x", "y", "z"]; echo count($a);
echo "<br>";
function dua($v) { return $v * 2; } echo dua(21);
echo "<br>";
$s = "ditolak"; echo match ($s) { "diterima" => "A", "ditolak" => "B", default => "C" };
echo "<br>";
declare(strict_types=1); 
function dua(int $v): int { return $v * 2; } 
echo dua("5");

echo "<br>";
echo "<hr>";
echo phpversion();
?>