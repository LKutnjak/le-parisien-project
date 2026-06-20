<?php
header('Content-Type: text/html; charset=utf-8');

$adresaServera = "localhost";
$korisnickoIme = "root";
$lozinka = "";
$nazivBaze = "parisien";

$konekcija = mysqli_connect($adresaServera, $korisnickoIme, $lozinka, $nazivBaze)
    or die('Greška prilikom spajanja na bazu podataka: ' . mysqli_connect_error());

mysqli_set_charset($konekcija, "utf8");
?>
