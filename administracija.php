<?php

session_start();
include 'connect.php';
define('UPLPATH', 'img/');

$uspjesnaPrijava = false;
$prijavaNeuspjela = false;
$imeKorisnika = '';

if (isset($_GET['odjava'])) {
    session_unset();
    session_destroy();
    header('Location: administracija.php');
    exit;
}

if (isset($_POST['prijava'])) {

    $unesenoKorisnickoIme = $_POST['username'];
    $unesenaLozinka = $_POST['lozinka'];

    $upit = "SELECT ime, korisnicko_ime, lozinka, razina FROM korisnik WHERE korisnicko_ime = ?";
    $naredba = mysqli_stmt_init($konekcija);

    if (mysqli_stmt_prepare($naredba, $upit)) {
        mysqli_stmt_bind_param($naredba, 's', $unesenoKorisnickoIme);
        mysqli_stmt_execute($naredba);
        mysqli_stmt_store_result($naredba);
        mysqli_stmt_bind_result($naredba, $ime, $korisnickoImeBaza, $lozinkaBaza, $razinaBaza);
        mysqli_stmt_fetch($naredba);
    }

    if (mysqli_stmt_num_rows($naredba) > 0 && password_verify($unesenaLozinka, $lozinkaBaza)) {

        $uspjesnaPrijava = true;
        $_SESSION['korisnicko_ime'] = $korisnickoImeBaza;
        $_SESSION['ime'] = $ime;
        $_SESSION['razina'] = $razinaBaza;

    } else {
        $prijavaNeuspjela = true;
    }
}

$prijavljen = isset($_SESSION['korisnicko_ime']);
$jeAdmin = $prijavljen && $_SESSION['razina'] == 1;

if ($jeAdmin && isset($_POST['obrisi'])) {
    $idZaBrisanje = intval($_POST['id']);
    $upitBrisanje = "DELETE FROM vijesti WHERE id = ?";
    $naredbaBrisanje = mysqli_stmt_init($konekcija);
    if (mysqli_stmt_prepare($naredbaBrisanje, $upitBrisanje)) {
        mysqli_stmt_bind_param($naredbaBrisanje, 'i', $idZaBrisanje);
        mysqli_stmt_execute($naredbaBrisanje);
    }
}

if ($jeAdmin && isset($_POST['azuriraj'])) {

    $idZaIzmjenu = intval($_POST['id']);
    $naslov = $_POST['naslov'];
    $sazetak = $_POST['sazetak'];
    $tekst = $_POST['tekst'];
    $kategorija = $_POST['kategorija'];
    $arhiva = isset($_POST['arhiva']) ? 1 : 0;

    $upitIzmjena = "UPDATE vijesti SET naslov=?, sazetak=?, tekst=?, kategorija=?, arhiva=? WHERE id=?";
    $naredbaIzmjena = mysqli_stmt_init($konekcija);
    if (mysqli_stmt_prepare($naredbaIzmjena, $upitIzmjena)) {
        mysqli_stmt_bind_param($naredbaIzmjena, 'ssssii', $naslov, $sazetak, $tekst, $kategorija, $arhiva, $idZaIzmjenu);
        mysqli_stmt_execute($naredbaIzmjena);
    }
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administracija - Le Parisien</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="container">
    <h2 class="section-title">Administracija</h2>

    <?php if ($jeAdmin) { ?>

        <p class="poruka-info">
            Bok, <?php echo htmlspecialchars($_SESSION['ime']); ?>! Prijavljeni ste kao administrator.
            &nbsp;|&nbsp; <a href="unos.php">+ Dodaj novi članak</a>
            &nbsp;|&nbsp; <a href="administracija.php?odjava=1">Odjava</a>
        </p>

        <?php
        $upitClanci = "SELECT * FROM vijesti ORDER BY id DESC";
        $rezultatClanci = mysqli_query($konekcija, $upitClanci);

        while ($redak = mysqli_fetch_array($rezultatClanci)) {
            ?>
            <div class="admin-clanak">
                <form action="administracija.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $redak['id']; ?>">

                    <div class="form-item">
                        <label>Naslov</label>
                        <input type="text" name="naslov" class="form-field-textual" value="<?php echo htmlspecialchars($redak['naslov']); ?>">
                    </div>

                    <div class="form-item">
                        <label>Sažetak</label>
                        <textarea name="sazetak" rows="2" class="form-field-textual"><?php echo htmlspecialchars($redak['sazetak']); ?></textarea>
                    </div>

                    <div class="form-item">
                        <label>Sadržaj</label>
                        <textarea name="tekst" rows="4" class="form-field-textual"><?php echo htmlspecialchars($redak['tekst']); ?></textarea>
                    </div>

                    <div class="form-item">
                        <label>Slika</label>
                        <img src="<?php echo UPLPATH . htmlspecialchars($redak['slika']); ?>" alt="">
                    </div>

                    <div class="form-item">
                        <label>Kategorija</label>
                        <select name="kategorija" class="form-field-textual">
                            <option value="parisien" <?php echo $redak['kategorija'] === 'parisien' ? 'selected' : ''; ?>>Parisien</option>
                            <option value="vivre" <?php echo $redak['kategorija'] === 'vivre' ? 'selected' : ''; ?>>Vivre Mieux</option>
                        </select>
                    </div>

                    <div class="form-item">
                        <label>
                            <input type="checkbox" name="arhiva" style="width:auto; display:inline-block;" <?php echo $redak['arhiva'] == 1 ? 'checked' : ''; ?>>
                            Arhivirano (sakriveno na naslovnici)
                        </label>
                    </div>

                    <div class="form-item">
                        <button type="submit" name="azuriraj">Spremi izmjene</button>
                        <button type="submit" name="obrisi" onclick="return confirm('Sigurno želite obrisati ovaj članak?');">Izbriši</button>
                    </div>
                </form>
            </div>
            <?php
        }
        ?>

    <?php } elseif ($prijavljen && !$jeAdmin) { ?>

        <p class="poruka-greska">
            Bok, <?php echo htmlspecialchars($_SESSION['ime']); ?>! Uspješno ste prijavljeni, ali nemate administratorska prava za pristup ovoj stranici.
        </p>
        <p><a href="administracija.php?odjava=1">Odjava</a></p>

    <?php } else { ?>

        <?php if ($prijavaNeuspjela) { ?>
            <p class="poruka-greska">
                Pogrešno korisničko ime ili lozinka. Ako se još niste registrirali,
                <a href="registracija.php">registrirajte se ovdje</a>.
            </p>
        <?php } ?>

        <form action="administracija.php" method="POST">

            <div class="form-item">
                <label for="username">Korisničko ime</label>
                <input type="text" name="username" id="username" class="form-field-textual" required>
            </div>

            <div class="form-item">
                <label for="lozinka">Lozinka</label>
                <input type="password" name="lozinka" id="lozinka" class="form-field-textual" required>
            </div>

            <div class="form-item">
                <button type="submit" name="prijava">Prijava</button>
            </div>

        </form>

        <p>Nemate račun? <a href="registracija.php">Registrirajte se</a>.</p>

    <?php } ?>

</main>

<?php include 'footer.php'; ?>

</body>
</html>
<?php mysqli_close($konekcija); ?>
