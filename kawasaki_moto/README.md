# Kawasaki Moto – PHP & MySQL

Website demonstrues për katalogun dhe rezervimin e motorëve, me role `admin`, `client` dhe `employee`.

## Kërkesat
- PHP 8.1+ (PDO MySQL aktiv)
- MySQL 5.7+ ose MariaDB
- Apache (XAMPP/WAMP/LAMP)

## Instalimi në XAMPP
1. Kopjo folderin `kawasaki-moto` në `C:\xampp\htdocs\`.
2. Nise Apache dhe MySQL nga XAMPP Control Panel.
3. Hape `http://localhost/phpmyadmin` dhe importo `database.sql`.
4. Kontrollo kredencialet në `config/config.php` (si parazgjedhje `root` pa fjalëkalim).
5. Hape `http://localhost/kawasaki_moto/`.
6. Kyçu si administrator me kredencialet më poshtë dhe ndrysho fjalëkalimin para përdorimit real.

## Llogaria demo e administratorit
- Email: `admin@kawasakimoto.test`
- Password: `password`

Hash-i në SQL është hash-i standard i PHP për fjalëkalimin `password`. Ndryshoje menjëherë në ambient real.

## Funksionet
- Home, About Us, katalog, kërkim dhe filtrim sipas kategorisë.
- Detaje për secilin motor: kubikazha, kuaj-fuqi, shpejtësi maksimale, frena, transmision, vit dhe çmim.
- Regjistrim klienti dhe login/logout me `password_hash()` / `password_verify()`.
- Klienti dërgon kërkesë rezervimi dhe sheh statusin në dashboard.
- Administratori menaxhon motorët (shto/ndrysho/hiq nga katalogu), rezervimet dhe klientët.
- Administratori shton punëtorë me rol `employee`; punëtori mund të shohë rezervimet, por vetëm admini mund të ndryshojë statuset.
- Query parametrike PDO, escaping HTML dhe token CSRF për format POST.

## Shënime të rëndësishme
- Të dhënat teknike dhe çmimet e motorëve të futur si demo janë shembullore. Verifikoi me specifikimet zyrtare të modelit dhe tregut para se të publikosh ofertë reale.
- Fotot e motorëve ngarkohen nga URL të jashtme; admini mund të vendosë URL të fotografisë gjatë shtimit/editimit.
- Për publikim real nevojiten HTTPS, fjalëkalim unik për administratorin, politika privatësie, kushte shitjeje, validim shtesë, backup dhe konfigurim i sigurt i serverit.
- Ndrysho `BASE_URL` në `config/config.php` nëse projekti instalohet në nënfolder tjetër.
