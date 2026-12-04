<?php
echo "<h3>strlen dan huruf</h3>";
$kalimat = "  Belajar PHP Itu Seru  ";

echo strlen($kalimat), "<br>";            // 24
echo strlen(trim($kalimat)), "<br>";      // 20
echo strtoupper($kalimat), "<br>";        // BELAJAR PHP ITU SERU
echo strtolower(trim($kalimat)), "<br>";  // belajar php itu seru

echo "<h3>substr</h3>";
$kode = "INF-2026-0042";

echo substr($kode, 0, 3), "<br>";   // INF
echo substr($kode, 4, 4), "<br>";   // 2026
echo substr($kode, -4), "<br>";     // 0042
echo substr($kode, 4), "<br>";      // 2026-0042

echo "<h3>Byte vs karakter</h3>";
echo "strlen('Café') = " . strlen("Café") . "<br>";        // 5
echo "mb_strlen('Café') = " . mb_strlen("Café") . "<br>";  // 4
