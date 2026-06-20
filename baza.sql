CREATE DATABASE IF NOT EXISTS parisien
    CHARACTER SET utf8 COLLATE utf8_croatian_ci;

USE parisien;

CREATE TABLE IF NOT EXISTS vijesti (
    id          INT(11) NOT NULL AUTO_INCREMENT,
    datum       VARCHAR(32) NOT NULL,
    naslov      VARCHAR(150) NOT NULL,
    sazetak     TEXT NOT NULL,
    tekst       TEXT NOT NULL,
    slika       VARCHAR(150) NOT NULL,
    kategorija  VARCHAR(64) NOT NULL,
    arhiva      TINYINT(1) NOT NULL DEFAULT 0,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_croatian_ci;

CREATE TABLE IF NOT EXISTS korisnik (
    id              INT(11) NOT NULL AUTO_INCREMENT,
    ime             VARCHAR(32) NOT NULL,
    prezime         VARCHAR(32) NOT NULL,
    korisnicko_ime  VARCHAR(32) NOT NULL,
    lozinka         VARCHAR(255) NOT NULL,
    razina          TINYINT(1) NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    UNIQUE KEY korisnicko_ime (korisnicko_ime)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_croatian_ci;

INSERT INTO vijesti (datum, naslov, sazetak, tekst, slika, kategorija, arhiva) VALUES
('20.06.2026.', 'Prvi članak iz kategorije Parisien', 'Kratki sažetak prvog članka u kategoriji Parisien.', 'Ovo je uvodni odlomak prvog testnog članka u kategoriji Parisien. Tekst je ovdje samo placeholder i može se slobodno izmijeniti kroz administracijsku stranicu.

Drugi odlomak donosi dodatne pojedinosti o temi članka. Ovdje bi inače stajao stvarni sadržaj vijesti, podijeljen u nekoliko logičnih cjelina kako bi se tekst lakše čitao.

Posljednji odlomak zaokružuje priču kratkim zaključkom ili sažetkom najvažnijih informacija iz članka.', 'parisien1.jpg', 'parisien', 0),
('19.06.2026.', 'Drugi članak iz kategorije Parisien', 'Kratki sažetak drugog članka u kategoriji Parisien.', 'Ovo je uvodni odlomak drugog testnog članka u kategoriji Parisien. Sadržaj je placeholder teksta namijenjen prikazu izgleda stranice.

U nastavku slijedi drugi odlomak s dodatnim detaljima, kako bi se prikazao razmak između pojedinih cjelina teksta na stranici članka.', 'parisien2.jpg', 'parisien', 0),
('18.06.2026.', 'Treći članak iz kategorije Parisien', 'Kratki sažetak trećeg članka u kategoriji Parisien.', 'Do 26. svibnja, na dan izbora, ovaj portal predstavlja vaše prijedloge na temu Europe. Ovo je primjer dužeg placeholder teksta koji oponaša izgled stvarnog novinskog članka.

O čemu je riječ? U ovom dijelu članka obično se nalazi objašnjenje teme, pozadina priče i osnovne činjenice koje čitatelju pomažu razumjeti kontekst. Ovaj odlomak služi isključivo kao demonstracijski sadržaj.

Treći odlomak donosi dodatna stajališta i izjave dionika uključenih u temu. Ovakva struktura s više kraćih odlomaka uobičajena je za novinske članke jer olakšava čitanje na ekranu.

Posljednji odlomak zaokružuje tekst kratkim osvrtom na moguće daljnje korake ili otvorena pitanja vezana uz temu članka.', 'parisien3.jpg', 'parisien', 0),
('20.06.2026.', 'Prvi članak iz kategorije Vivre Mieux', 'Kratki sažetak prvog članka u kategoriji Vivre Mieux.', 'Ovo je uvodni odlomak prvog testnog članka u kategoriji Vivre Mieux. Tekst služi kao placeholder za prikaz izgleda stranice.

Drugi odlomak donosi dodatne, izmišljene pojedinosti vezane uz svakodnevni život, kako bi se demonstrirala dužina i format stvarnog članka.', 'vivre1.jpg', 'vivre', 0),
('19.06.2026.', 'Drugi članak iz kategorije Vivre Mieux', 'Kratki sažetak drugog članka u kategoriji Vivre Mieux.', 'Ovo je uvodni odlomak drugog testnog članka u kategoriji Vivre Mieux, namijenjen prikazu rasporeda teksta na stranici.

U drugom odlomku nalazi se dodatni placeholder tekst koji prikazuje kako izgleda članak podijeljen u više cjelina.', 'vivre2.jpg', 'vivre', 0),
('18.06.2026.', 'Treći članak iz kategorije Vivre Mieux', 'Kratki sažetak trećeg članka u kategoriji Vivre Mieux.', 'Ovo je uvodni odlomak trećeg testnog članka u kategoriji Vivre Mieux. Riječ je o demonstracijskom sadržaju koji se može slobodno zamijeniti stvarnim tekstom.

Drugi odlomak prikazuje kako se duži tekst raspoređuje u više pasusa radi bolje čitljivosti na stranici članka.

Treći, posljednji odlomak zaokružuje članak kratkim zaključkom.', 'vivre3.jpg', 'vivre', 0);

INSERT INTO korisnik (ime, prezime, korisnicko_ime, lozinka, razina) VALUES
('Ana', 'Administratorić', 'admin', '$2b$12$yFem7pQphNB150icNUhk2.UjNzHMinzkH9evDf62OOKdwkOBJoE.C', 1);
