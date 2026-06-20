<?php
include 'connect.php';

$porukaUspjeh = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $naslov   = $_POST['naslov'];
    $sazetak  = $_POST['sazetak'];
    $tekst    = $_POST['tekst'];
    $kategorija = $_POST['kategorija'];
    $datum    = date('d.m.Y.');
    $arhiva   = isset($_POST['arhiva']) ? 1 : 0;

    $slika = 'placeholder.jpg';
    if (isset($_FILES['slika']) && $_FILES['slika']['name'] !== '') {
        $slika = time() . '_' . basename($_FILES['slika']['name']);
        $odrediste = 'img/' . $slika;
        move_uploaded_file($_FILES['slika']['tmp_name'], $odrediste);
    }

    $upit = "INSERT INTO vijesti (datum, naslov, sazetak, tekst, slika, kategorija, arhiva)
              VALUES (?, ?, ?, ?, ?, ?, ?)";
    $naredba = mysqli_stmt_init($konekcija);

    if (mysqli_stmt_prepare($naredba, $upit)) {
        mysqli_stmt_bind_param($naredba, 'ssssssi', $datum, $naslov, $sazetak, $tekst, $slika, $kategorija, $arhiva);
        mysqli_stmt_execute($naredba);
        $porukaUspjeh = 'Članak je uspješno spremljen!';
    }
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unos novog članka - Le Parisien</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="container">
    <h2 class="section-title">Unos novog članka</h2>

    <?php if ($porukaUspjeh) { ?>
        <p class="poruka-info"><?php echo $porukaUspjeh; ?></p>
    <?php } ?>

    <form action="unos.php" method="POST" enctype="multipart/form-data">

        <div class="form-item">
            <label for="naslov">Naslov vijesti</label>
            <input type="text" name="naslov" id="naslov" class="form-field-textual" required>
        </div>

        <div class="form-item">
            <label for="sazetak">Kratki sažetak vijesti (do 150 znakova)</label>
            <textarea name="sazetak" id="sazetak" rows="3" maxlength="150" class="form-field-textual" required></textarea>
        </div>

        <div class="form-item">
            <label for="tekst">Sadržaj vijesti</label>
            <textarea name="tekst" id="tekst" rows="8" class="form-field-textual" required></textarea>
        </div>

        <div class="form-item">
            <label for="slika">Slika</label>
            <input type="file" name="slika" id="slika" accept="image/jpeg,image/png,image/gif">
        </div>

        <div class="form-item">
            <label for="kategorija">Kategorija vijesti</label>
            <select name="kategorija" id="kategorija" class="form-field-textual">
                <option value="parisien">Parisien</option>
                <option value="vivre">Vivre Mieux</option>
            </select>
        </div>

        <div class="form-item">
            <label>
                <input type="checkbox" name="arhiva" style="width:auto; display:inline-block;">
                Sakrij vijest (arhiviraj)
            </label>
        </div>

        <div class="form-item">
            <button type="reset">Poništi</button>
            <button type="submit">Spremi</button>
        </div>

    </form>
</main>

<?php include 'footer.php'; ?>

</body>
</html>
<?php mysqli_close($konekcija); ?>
