<?php
include 'connect.php';

$registriranKorisnik = false;
$porukaGreske = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $ime = $_POST['ime'];
    $prezime = $_POST['prezime'];
    $korisnickoIme = $_POST['username'];
    $lozinka = $_POST['pass'];
    $lozinkaPonovno = $_POST['passRep'];
    $razina = 0;

    if ($lozinka !== $lozinkaPonovno) {

        $porukaGreske = 'Unesene lozinke se ne podudaraju.';

    } else {

        $upit = "SELECT korisnicko_ime FROM korisnik WHERE korisnicko_ime = ?";
        $naredba = mysqli_stmt_init($konekcija);

        if (mysqli_stmt_prepare($naredba, $upit)) {
            mysqli_stmt_bind_param($naredba, 's', $korisnickoIme);
            mysqli_stmt_execute($naredba);
            mysqli_stmt_store_result($naredba);
        }

        if (mysqli_stmt_num_rows($naredba) > 0) {

            $porukaGreske = 'Korisničko ime već postoji. Odaberite drugo.';

        } else {

            $hashLozinke = password_hash($lozinka, PASSWORD_DEFAULT);

            $upitUnos = "INSERT INTO korisnik (ime, prezime, korisnicko_ime, lozinka, razina)
                          VALUES (?, ?, ?, ?, ?)";
            $naredbaUnos = mysqli_stmt_init($konekcija);

            if (mysqli_stmt_prepare($naredbaUnos, $upitUnos)) {
                mysqli_stmt_bind_param($naredbaUnos, 'ssssi', $ime, $prezime, $korisnickoIme, $hashLozinke, $razina);
                mysqli_stmt_execute($naredbaUnos);
                $registriranKorisnik = true;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registracija - Le Parisien</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="container">
    <h2 class="section-title">Registracija korisnika</h2>

    <?php if ($registriranKorisnik) { ?>

        <p class="poruka-info">Korisnik je uspješno registriran! Sada se možete <a href="administracija.php">prijaviti</a>.</p>

    <?php } else { ?>

        <?php if ($porukaGreske) { ?>
            <p class="poruka-greska"><?php echo $porukaGreske; ?></p>
        <?php } ?>

        <form action="registracija.php" method="POST">

            <div class="form-item">
                <label for="ime">Ime</label>
                <input type="text" name="ime" id="ime" class="form-field-textual" required>
            </div>

            <div class="form-item">
                <label for="prezime">Prezime</label>
                <input type="text" name="prezime" id="prezime" class="form-field-textual" required>
            </div>

            <div class="form-item">
                <label for="username">Korisničko ime</label>
                <input type="text" name="username" id="username" class="form-field-textual" required>
            </div>

            <div class="form-item">
                <label for="pass">Lozinka</label>
                <input type="password" name="pass" id="pass" class="form-field-textual" required>
            </div>

            <div class="form-item">
                <label for="passRep">Ponovite lozinku</label>
                <input type="password" name="passRep" id="passRep" class="form-field-textual" required>
            </div>

            <div class="form-item">
                <button type="submit">Registriraj se</button>
            </div>

        </form>

    <?php } ?>

</main>

<?php include 'footer.php'; ?>

</body>
</html>
<?php mysqli_close($konekcija); ?>
