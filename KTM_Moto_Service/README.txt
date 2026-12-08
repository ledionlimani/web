KTM MOTO SERVICE - VERSIONI I ZGJERUAR
PHP + MySQL + PDO | Gjuha: Shqip

INSTALIMI
1. Ekstrakto KTM_Moto_Service_PRO_PLUS.zip.
2. Kopjo folderin KTM_Moto_Service në C:\xampp\htdocs\
3. Starto Apache dhe MySQL në XAMPP.
4. Hape http://localhost/phpmyadmin dhe importo database/ktm_moto_service.sql.
5. Kontrollo config/database.php (XAMPP standard: root, password bosh).
6. Hape http://localhost/KTM_Moto_Service/setup_admin.php dhe krijo administratorin.
7. Fshije setup_admin.php pas krijimit të administratorit.
8. Hape http://localhost/KTM_Moto_Service/

LLOGARITË DHE ROLET
- Admin krijohet nga setup_admin.php.
- Klienti regjistrohet nga register.php.
- Admin: dashboard, ndryshim statusi i termineve, menaxhim i shërbimeve.
- Client: rezervim, shikim dhe anulim të termineve në pritje.

KËRKESAT E LËNDËS - KU PËRDOREN
1. Loops (for, foreach)
   - index.php: for për indikatorët e slider-it dhe kartelat e veçorive.
   - index.php, services.php, admin/services.php: foreach për listat dinamike.
2. Events
   - assets/js/main.js: click, input, submit dhe slid.bs.carousel events.
3. Sliders
   - index.php: Bootstrap Carousel me tri slajde, indikatorë dhe kontrolle.
4. Conditionals
   - login.php, register.php, dashboards dhe faqet admin/client: if/else për role, validim dhe gjendje.
5. Functions
   - includes/functions.php: e(), isLoggedIn(), isAdmin(), requireLogin(), requireAdmin(), redirect(), flash(), showFlash().
6. Variables
   - Variabla PHP në të gjitha faqet për të dhëna, sesione, rezultate dhe forma.
7. Parameters
   - Funksionet në includes/functions.php marrin parametra; PDO query-t përdorin parametra të lidhur.
8. CRUD Forms
   - admin/services.php: Create, Read, Update, Delete (çaktivizim i sigurt dhe riaktivizim).
   - client/new-appointment.php dhe admin/update-appointment.php: krijim dhe përditësim i termineve.
9. Project Design
   - assets/css/style.css: dizajn responsive, background, cards, slider, forma dhe dashboard.
10. PHP Data Objects (PDO)
   - config/database.php: lidhja me MySQL përmes PDO dhe prepared statements.
11. Dashboard
   - client/dashboard.php dhe admin/dashboard.php.

STATUSI I TERMINEVE
pending = Në pritje
approved = E aprovuar
completed = E përfunduar
cancelled = E anuluar

SHËNIME
- Çaktivizimi i shërbimit është soft delete në mënyrë që rezervimet e kaluara të mbeten të lidhura.
- Për imazhet e jashtme dhe Google Fonts kërkohet internet.
- Ky projekt është përgatitur për përdorim lokal dhe demonstrim në kurs.
- Për publikim online nevojiten HTTPS, CSRF tokens, kufizim i tentimeve të kyçjes dhe konfigurim i sigurt i serverit.
