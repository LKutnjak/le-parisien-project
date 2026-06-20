<?php
include 'connect.php';
define('UPLPATH', 'img/');
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Le Parisien - Početna</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="container">

    <h2 class="section-title">Parisien</h2>
    <div class="articles-grid">
        <?php
        $upit = "SELECT * FROM vijesti WHERE arhiva = 0 AND kategorija = 'parisien' ORDER BY id DESC LIMIT 3";
        $rezultat = mysqli_query($konekcija, $upit);

        if (mysqli_num_rows($rezultat) > 0) {
            while ($redak = mysqli_fetch_array($rezultat)) {
                echo '<article class="article-card">';
                echo '<a href="clanak.php?id=' . $redak['id'] . '">';
                echo '<img src="' . UPLPATH . htmlspecialchars($redak['slika']) . '" alt="' . htmlspecialchars($redak['naslov']) . '">';
                echo '<h3>' . htmlspecialchars($redak['naslov']) . '</h3>';
                echo '</a>';
                echo '</article>';
            }
        } else {
            echo '<p class="no-articles">Trenutno nema vijesti u ovoj kategoriji.</p>';
        }
        ?>
    </div>

    <h2 class="section-title">Vivre Mieux</h2>
    <div class="articles-grid">
        <?php
        $upit2 = "SELECT * FROM vijesti WHERE arhiva = 0 AND kategorija = 'vivre' ORDER BY id DESC LIMIT 3";
        $rezultat2 = mysqli_query($konekcija, $upit2);

        if (mysqli_num_rows($rezultat2) > 0) {
            while ($redak = mysqli_fetch_array($rezultat2)) {
                echo '<article class="article-card">';
                echo '<a href="clanak.php?id=' . $redak['id'] . '">';
                echo '<img src="' . UPLPATH . htmlspecialchars($redak['slika']) . '" alt="' . htmlspecialchars($redak['naslov']) . '">';
                echo '<h3>' . htmlspecialchars($redak['naslov']) . '</h3>';
                echo '</a>';
                echo '</article>';
            }
        } else {
            echo '<p class="no-articles">Trenutno nema vijesti u ovoj kategoriji.</p>';
        }
        ?>
    </div>

</main>

<?php include 'footer.php'; ?>

</body>
</html>
<?php mysqli_close($konekcija); ?>
