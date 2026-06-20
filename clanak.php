<?php
include 'connect.php';
define('UPLPATH', 'img/');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$redak = null;

$upit = "SELECT * FROM vijesti WHERE id = ?";
$naredba = mysqli_stmt_init($konekcija);

if (mysqli_stmt_prepare($naredba, $upit)) {
    mysqli_stmt_bind_param($naredba, 'i', $id);
    mysqli_stmt_execute($naredba);
    $rezultat = mysqli_stmt_get_result($naredba);
    $redak = mysqli_fetch_array($rezultat);
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $redak ? htmlspecialchars($redak['naslov']) : 'Članak nije pronađen'; ?> - Le Parisien</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="container article-page">
    <a href="index.php" class="back-link">&larr; Natrag na početnu</a>

    <?php if ($redak) { ?>

        <p class="article-category"><?php echo strtoupper(htmlspecialchars($redak['kategorija'])); ?></p>
        <h1 class="article-title"><?php echo htmlspecialchars($redak['naslov']); ?></h1>
        <p class="article-meta">Objavljeno: <?php echo htmlspecialchars($redak['datum']); ?></p>

        <div class="article-image">
            <img src="<?php echo UPLPATH . htmlspecialchars($redak['slika']); ?>" alt="<?php echo htmlspecialchars($redak['naslov']); ?>">
        </div>

        <p class="article-caption"><?php echo htmlspecialchars($redak['sazetak']); ?></p>

        <div class="article-content">
            <?php
            $odlomci = preg_split('/\r\n\r\n|\n\n|\r\r/', trim($redak['tekst']));
            foreach ($odlomci as $odlomak) {
                echo '<p>' . nl2br(htmlspecialchars(trim($odlomak))) . '</p>';
            }
            ?>
        </div>

    <?php } else { ?>
        <p class="poruka-greska">Traženi članak ne postoji.</p>
    <?php } ?>

</main>

<?php include 'footer.php'; ?>

</body>
</html>
<?php mysqli_close($konekcija); ?>
