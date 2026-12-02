<?php
$nama = htmlspecialchars($_GET["nama"] ?? "tamu", ENT_QUOTES, "UTF-8");
echo "Halo, {$nama}!";
