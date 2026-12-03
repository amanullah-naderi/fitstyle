<?php
/*
FitStyle
*/
namespace app\views;
class ImprintView
{
    function show(): void
    {
        require 'HeaderContentView.php';

        $view = new HeaderContentView();
        $view->show();

        $title = "Imprint";

        require "HeaderView.php";

        $headerView = new HeaderView();
        $headerView->show($title);

        echo <<<IMPRINT
        <body>
        <section style="margin: 13px; text-align: center;">
            <h3 style="font-family: GOOD, ui-serif !important; font-size: 24px; text-align: center">Imprint</h3>
            <p><strong>Dokumentation für FitStyle</strong></p>
            <p>Die FitStyle-Webanwendung ist eine E-Commerce-Plattform, die sich auf den Verkauf von Sportbekleidung für Männer und 
            Frauen spezialisiert hat. Sie ist in PHP geschrieben und verwendet eine MySQL-Datenbank zur Speicherung von 
            Benutzerkonten, Produktdaten und Feedback. Die Anwendung ist nach dem MVC (Model-View-Controller)-Architekturmuster 
            strukturiert, um eine klare Trennung zwischen Datenmodell, Benutzeroberfläche und Anwendungslogik zu gewährleisten.
                Die Benutzer können über die benutzerfreundliche Oberfläche Produkte durchsuchen, detaillierte Informationen 
                anzeigen, Artikel zum Warenkorb hinzufügen und den Checkout-Prozess abschließen. Die verschiedenen Ansichten, 
                darunter die Startseite, Seiten für Männer und Frauen sowie eine Verkaufsseite, bieten eine ansprechende 
                Präsentation der Sportbekleidung. Darüber hinaus sind Funktionen wie Anmeldung, Abmeldung und Benutzerverwaltung 
                integriert, um eine umfassende Erfahrung für Fitness- und Sportbekleidungseinkäufe zu bieten.
            </p><br>

            <p>
            FitStyle Teamorganisation
            </p>
            <p>
            Lukas Hackl: Design, Bildern
            </p>
            <p>
            Amanullah Naderi: Logik,PHP,MVC,HTML
            </p>
            <p>
            Maximilian Lanzl: PHP,Dokumentation,HTML
            </p>
            <p>
            Dokumentation für die Controllers:

            <p>
                <strong>AboutController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verarbeitet Anfragen im Zusammenhang mit der About-Seite.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ actionShow(): Instanziiert eine AboutView und zeigt die About-Seite an.</span>
            </p>

            <p>
                <strong>AdminController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verwaltet administrative Aufgaben, Benutzerverwaltung und Anzeige von Feedback.</span>
                <br>
                <span>&#8195; Eigenschaften:</span>
                <br>
                <span>&#8195;&#8195; ▪ model: Eine Instanz von AdminModel für Datenbankinteraktionen.</span>
                <br>
                <span>&#8195;&#8195; ▪ view: Eine Instanz von AdminView für die Anzeige der Admin-Benutzeroberfläche.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ __construct(conn): Konstruktor, der das Modell und die Ansicht initialisiert.</span>
                <br>
                <span>&#8195;&#8195; ▪ actionShow(): Zeigt die Admin-Benutzeroberfläche an und verarbeitet verschiedene 
                Admin-Aktionen.</span>
                <br>
                <span>&#8195;&#8195; ▪ getConnection(): Gibt die Datenbankverbindung aus dem Modell zurück.</span>
            </p>

            <p>
                <strong>CartController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verarbeitet Anfragen im Zusammenhang mit der Cart-Seite.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ actionShow(): Instanziiert eine CartView und zeigt die Cart-Seite an.</span>
            </p>

            <p>
                <strong>ContactController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verarbeitet Anfragen im Zusammenhang mit der Contact-Seite.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ actionShow(): Instanziiert eine ContactView und zeigt die Contact-Seite an.</span>
            </p>

            <p>
                <strong>DetailsController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verarbeitet Anfragen im Zusammenhang mit der Anzeige von Produktinformationen.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ actionShow(): Instanziiert eine DetailsView und zeigt die Produktdetails an.</span>
            </p>

            <p>
                <strong>FooterContentController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verarbeitet Anfragen im Zusammenhang mit der Anzeige von Footer-Inhalten.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ actionShow(): Instanziiert eine FooterContentView und zeigt Footer-Inhalte an.</span>
            </p>

            <p>
                <strong>HeaderContentController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verarbeitet Anfragen im Zusammenhang mit der Anzeige von Header-Inhalten.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ actionShow(): Instanziiert eine HeaderContentView und zeigt Header-Inhalte an.</span>
            </p>

            <p>
                <strong>HeaderController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verarbeitet Anfragen im Zusammenhang mit der Anzeige des Headers.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ actionShow(): Instanziiert eine HeaderView und zeigt den Header an.</span>
            </p>

            <p>
                <strong>HeaderIndexController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verarbeitet Anfragen im Zusammenhang mit der Anzeige des Headers auf der Index-Seite.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ actionShow(): Instanziiert eine HeaderIndexView und zeigt den Header an.</span>
            </p>

            <p>
                <strong>ImprintController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verarbeitet Anfragen im Zusammenhang mit der Anzeige der Impressum-Seite.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ actionShow(): Instanziiert eine ImprintView und zeigt die Impressum-Seite an.</span>
            </p>

            <p>
                <strong>IndexController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verarbeitet Anfragen im Zusammenhang mit der Anzeige der Index-Seite.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ actionShow(): Instanziiert eine IndexView und zeigt die Index-Seite an.</span>
            </p>

            <p>
                <strong>jsHeaderController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verarbeitet Anfragen im Zusammenhang mit der Anzeige von JavaScript im Header.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ actionShow(): Instanziiert eine jsHeaderView und zeigt JavaScript im Header an.</span>
            </p>

            <p>
                <strong>LoginController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verarbeitet Anfragen im Zusammenhang mit der Anmeldeseite.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ actionShow(): Instanziiert eine LoginView und zeigt die Anmeldeseite an.</span>
            </p>

            <p>
                <strong>LogoutController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verarbeitet Anfragen im Zusammenhang mit der Abmeldung-Funktionalität.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ actionShow(): Instanziiert eine LogoutView und behandelt den Abmeldevorgang.</span>
            </p>

            <p>
                <strong>MenController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verarbeitet Anfragen im Zusammenhang mit der Anzeige von Herrenprodukten.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ actionShow(): Instanziiert eine MenView und zeigt Herrenprodukte an.</span>
            </p>

            <p>
                <strong>PagesController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verarbeitet allgemeine seitenbezogene Aktionen.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ actionError(): Behandelt Fehler und setzt den Fehlercode.</span>
            </p>

            <p>
                <strong>PasswordController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verarbeitet Anfragen im Zusammenhang mit der Passwortänderungsseite.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ actionShow(): Instanziiert eine PasswordView und zeigt die Passwortänderungsseite an.</span>
            </p>

            <p>
                <strong>PaymentController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verarbeitet Anfragen im Zusammenhang mit der Zahlungsseite.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ actionShow(): Instanziiert eine PaymentView und zeigt die Zahlungsseite an.</span>
            </p>

            <p>
                <strong>PrivacyController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verarbeitet Anfragen im Zusammenhang mit der Anzeige der Datenschutz-Seite.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ actionShow(): Instanziiert eine PrivacyView und zeigt die Datenschutz-Seite an.</span>
            </p>

            <p>
                <strong>ProductDownController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verarbeitet Anfragen im Zusammenhang mit der Anzeige von Produkten in einem abwärtsgerichteten 
                Layout.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ actionShow(): Instanziiert eine ProductDownView und zeigt Produkte in einem 
                abwärtsgerichteten Layout an.</span>
            </p>

            <p>
                <strong>ProductUpController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verarbeitet Anfragen im Zusammenhang mit der Anzeige von Produkten in einem aufwärts gerichteten 
                Layout.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ actionShow(): Instanziiert eine ProductUpView und zeigt Produkte in einem aufwärts gerichteten 
                Layout an.</span>
            </p>

            <p>
                <strong>SaleController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verarbeitet Anfragen im Zusammenhang mit der Anzeige von Sale-Produkten.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ actionShow(): Instanziiert eine SaleView und zeigt Sale-Produkte an.</span>
            </p>

            <p>
                <strong>SearchController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verarbeitet Anfragen im Zusammenhang mit der Suchfunktionalität.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ actionShow(): Instanziiert eine SearchView und zeigt Suchergebnisse an.</span>
            </p>

            <p>
                <strong>SignUpController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verarbeitet Anfragen im Zusammenhang mit dem Benutzeranmeldeprozess.</span>
                <br>
                <span>&#8195; Eigenschaften:</span>
                <br>
                <span>&#8195;&#8195; ▪ model: Eine Instanz von SignUpModel für die Benutzeranmeldung.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ __construct(conn): Konstruktor, der das Modell initialisiert.</span>
                <br>
                <span>&#8195;&#8195; ▪ actionShow(): Instanziiert eine SignUpView und behandelt die Benutzeranmeldung.</span>
            </p>

            <p>
                <strong>SlideShowController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verarbeitet Anfragen im Zusammenhang mit der Anzeige einer Diashow.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ actionShow(): Instanziiert eine SlideShowView und zeigt eine Diashow an.</span>
            </p>

            <p>
                <strong>UpdateQuantityController</strong>
                <br>
                <span>&#8195; Namespace: app\controllers</span>
                <br>
                <span>&#8195; Zweck: Verarbeitet Anfragen im Zusammenhang mit der Aktualisierung von Produktmengen.</span>
                <br>
                <span>&#8195; Eigenschaften:</span>
                <br>
                <span>&#8195;&#8195; ▪ model: Eine Instanz von UpdateQuantityModel für die Aktualisierung von Mengen.</span>
                <br>
                <span>&#8195; Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ __construct(conn): Konstruktor, der das Modell initialisiert.</span>
                <br>
                <span>&#8195;&#8195; ▪ actionShow(): Instanziiert eine UpdateQuantityView und aktualisiert Produktmengen.</span>
            </p>

            <p>
                <strong>Init Dokumentation</strong>
                <br>
                <span>&#8195; <strong>Kernkomponenten:</strong></span>
                <br>
                <span>&#8195;&#8195; ◦ database.php: Skript zur Konfiguration der Datenbankverbindung.</span>
                <br>
                <span>&#8195;&#8195; ◦ controller.php: Basisklasse für Controller.</span>
                <br>
                <span>&#8195;&#8195; ◦ view.php: Basisklasse für Ansichten.</span>
                <br>
                <span>&#8195;&#8195; ◦ model.php: Basisklasse für Modelle.</span>
            </p>

            <p>
                <strong>Benutzermodul:</strong>
                <br>
                <span>&#8195;&#8195; ◦ UserModel.php: Modell für benutzerbezogene Funktionalitäten.</span>
                <br>
                <span>&#8195;&#8195; ◦ UserController.php: Controller für benutzerbezogene Aktionen.</span>
                <br>
                <span>&#8195;&#8195; ◦ UserView.php: Ansicht zur Anzeige benutzerbezogener Inhalte.</span>
            </p>

            <p>
                <strong>Admin-Modul:</strong>
                <br>
                <span>&#8195;&#8195; ◦ AdminModel.php: Modell für broadmindedness Funktionalitäten.</span>
                <br>
                <span>&#8195;&#8195; ◦ AdminController.php: Controller für die Verwaltung von Admin-Aktionen.</span>
                <br>
                <span>&#8195;&#8195; ◦ AdminView.php: Ansicht zur Anzeige der Admin-Benutzeroberfläche.</span>
            </p>

            <p>
                <strong>Kontaktmodul:</strong>
                <br>
                <span>&#8195;&#8195; ◦ ContactModel.php: Modell für kontaktbezogene Funktionalitäten.</span>
                <br>
                <span>&#8195;&#8195; ◦ ContactController.php: Controller für Kontaktaktionen.</span>
                <br>
                <span>&#8195;&#8195; ◦ ContactView.php: Ansicht zur Anzeige kontaktbezogener Inhalte.</span>
            </p>

            <p>
                <strong>Herrenmodul:</strong>
                <br>
                <span>&#8195;&#8195; ◦ MenModel.php: Modell für Funktionalitäten von Herrenprodukten.</span>
                <br>
                <span>&#8195;&#8195; ◦ MenController.php: Controller für Aktionen im Zusammenhang mit Herrenprodukten.</span>
                <br>
                <span>&#8195;&#8195; ◦ MenView.php: Ansicht zur Anzeige von Herrenprodukten.</span>
            </p>

            <p>
                <strong>Damenmodul:</strong>
                <br>
                <span>&#8195;&#8195; ◦ WomenModel.php: Modell für Funktionalitäten von Damenprodukten.</span>
                <br>
                <span>&#8195;&#8195; ◦ WomenController.php: Controller für Aktionen im Zusammenhang mit Damenprodukten.</span>
                <br>
                <span>&#8195;&#8195; ◦ WomenView.php: Ansicht zur Anzeige von Damenprodukten.</span>
            </p>

            <p>
                <strong>Sale-Modul:</strong>
                <br>
                <span>&#8195;&#8195; ◦ SaleModel.php: Modell für sachbezogene Funktionalitäten.</span>
                <br>
                <span>&#8195;&#8195; ◦ SaleController.php: Controller für Aktionen im Zusammenhang mit Sale.</span>
                <br>
                <span>&#8195;&#8195; ◦ SaleView.php: Ansicht zur Anzeige von sachbezogenen Inhalten.</span>
            </p>

            <p>
                <strong>Details modul:</strong>
                <br>
                <span>&#8195;&#8195; ◦ DetailsModel.php: Modell für Funktionalitäten von Produktdetails.</span>
                <br>
                <span>&#8195;&#8195; ◦ DetailsController.php: Controller für Aktionen im Zusammenhang mit Produktinformationen.</
                span>
                <br>
                <span>&#8195;&#8195; ◦ DetailsView.php: Ansicht zur Anzeige von Produktdetails.</span>
            </p>

            <p>
                <strong>Login-Modul:</strong>
                <br>
                <span>&#8195;&#8195; ◦ LoginModel.php: Modell für Anmeldefunktionalitäten.</span>
                <br>
                <span>&#8195;&#8195; ◦ LoginController.php: Controller für Anmeldeaktionen.</span>
                <br>
                <span>&#8195;&#8195; ◦ LoginView.php: Ansicht zur Anzeige von Inhalten im Zusammenhang mit der Anmeldung.</span>
            </p>

            <p>
                <strong>Logout-Modul:</strong>
                <br>
                <span>&#8195;&#8195; ◦ LogoutModel.php: Modell für Abmeldung-Funktionalitäten.</span>
                <br>
                <span>&#8195;&#8195; ◦ LogoutController.php: Controller für Abmeldeaktionen.</span>
                <br>
                <span>&#8195;&#8195; ◦ LogoutView.php: Ansicht zur Anzeige von Inhalten im Zusammenhang mit der Abmeldung.</span>
            </p>

            <p>
                <strong>Passwort-Modul:</strong>
                <br>
                <span>&#8195;&#8195; ◦ PasswordModel.php: Modell für passwortbezogene Funktionalitäten.</span>
                <br>
                <span>&#8195;&#8195; ◦ PasswordController.php: Controller für Passwortaktionen.</span>
                <br>
                <span>&#8195;&#8195; ◦ PasswordView.php: Ansicht zur Anzeige von Inhalten im Zusammenhang mit dem Passwort.</span>
            </p>

            <p>
                <strong>Suchmodul:</strong>
                <br>
                <span>&#8195;&#8195; ◦ SearchModel.php: Modell für Suchfunktionalitäten.</span>
                <br>
                <span>&#8195;&#8195; ◦ SearchController.php: Controller für Suchaktionen.</span>
                <br>
                <span>&#8195;&#8195; ◦ SearchView.php: Ansicht zur Anzeige von Suchergebnissen.</span>
            </p>

            <p>
                <strong>SignUp-Modul:</strong>
                <br>
                <span>&#8195;&#8195; ◦ SignUpModel.php: Modell für Benutzeranmeldung-Funktionalitäten.</span>
                <br>
                <span>&#8195;&#8195; ◦ SignUpController.php: Controller für Aktionen im Zusammenhang mit der Benutzeranmeldung.</
                span>
                <br>
                <span>&#8195;&#8195; ◦ SignUpView.php: Ansicht zur Anzeige von Inhalten im Zusammenhang mit der Benutzeranmeldung.</
                span>
            </p>

            <p>
                <strong>UpdateQuantity-Modul:</strong>
                <br>
                <span>&#8195;&#8195; ◦ UpdateQuantityModel.php: Modell für die Aktualisierung von Produktmengen.</span>
                <br>
                <span>&#8195;&#8195; ◦ UpdateQuantityController.php: Controller für Aktionen im Zusammenhang mit der 
                Mengenaktualisierung.</span>
                <br>
                <span>&#8195;&#8195; ◦ UpdateQuantityView.php: Ansicht zur Anzeige von Inhalten im Zusammenhang mit der 
                Mengenaktualisierung.</span>
            </p>

            <p>
                <strong>AboutView</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die AboutView-Klasse ist für die Darstellung der "Über uns" Seite auf der FitStyle-Website 
                verantwortlich. Sie enthält Methoden zum Anzeigen des Headers, Inhalts und Footers der Seite.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ show(): Rendert die gesamte "Über uns" Seite.</span>
            </p>

            <p>
                <strong>AdminView</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die AdminView-Klasse verwaltet die administrativen Ansichten auf der FitStyle-Website. Sie 
                enthält Methoden zum Anzeigen von Benutzerverwaltungsformularen, vorhandenen Benutzern und Feedback.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ show(array users, array feedback): Rendert die Administratoren seite mit 
                Benutzerverwaltungsformularen, vorhandenen Benutzern und Feedback.</span>
                <br>
                <span>&#8195;&#8195; ▪ showAddUserForm(): Zeigt das Formular zum Hinzufügen eines neuen Benutzers an.</span>
                <br>
                <span>&#8195;&#8195; ▪ showExistingUsers(array users): Zeigt vorhandene Benutzer in tabellarischer Form an.</span>
                <br>
                <span>&#8195;&#8195; ▪ showFeedback(array feedback): Zeigt Benutzerfeedback in tabellarischer Form an.</span>
            </p>

            <p>
                <strong>CartView</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die CartView-Klasse ist für die Darstellung der Einkaufswagen-Seite auf der FitStyle-Website 
                verantwortlich. Sie enthält Methoden zum Anzeigen des Headers, des Einkaufswageninhalts und des Footers.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ show(): Rendert die gesamte Einkaufswagen-Seite.</span>
            </p>

            <p>
                <strong>ContactView</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die ContactView-Klasse handhabt das Kontaktformular und die Übermittlung auf der 
                FitStyle-Website. Sie enthält Methoden zum Anzeigen des Kontaktformulars, zum Verarbeiten von Formularübermittlungen 
                und zum Anzeigen von Erfolgs- oder Fehlermeldungen.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ show(): Rendert die Kontaktseite mit einem Kontaktformular.</span>
            </p>

            <p>
                <strong>DetailsView</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die DetailsView-Klasse ist für die Darstellung von Produktinformationen auf der 
                FitStyle-Website verantwortlich. Sie enthält Methoden zum Abrufen von Produktinformationen und deren Anzeige auf der 
                Seite.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ show(): Rendert die Seite mit den Produktinformationen.</span>
                <br>
                <span>&#8195;&#8195; ▪ renderProductDetails(array products): Zeigt Produktinformationen, einschließlich Bilder, 
                Beschreibungen und Optionen.</span>
            </p>

            <p>
                <strong>FooterContentView</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die FooterContentView-Klasse ist für die Darstellung von Fußzeileninhalten auf verschiedenen 
                Seiten der FitStyle-Website verantwortlich. Sie enthält Methoden zum Anzeigen verfügbarer Zahlungsmethoden und Links 
                zu Datenschutz- und Impressums seiten.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ show(): Rendert den Fußzeileninhalt.</span>
            </p>

            <p>
                <strong>HeaderContentView</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die HeaderContentView-Klasse ist für die Darstellung des Header inhalts auf verschiedenen 
                Seiten der FitStyle-Website verantwortlich. Sie enthält Methoden zum Anzeigen des Navigationsmenüs, der Suchleiste 
                und der Benutzerinformationen.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ show(): Rendert den Header inhalt.</span>
            </p>

            <p>
                <strong>HeaderIndexView</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die HeaderIndexView-Klasse ist eine spezialisierte Header ansicht für die Homepage der 
                FitStyle-Website. Sie enthält Methoden zum Rendern eines einzigartigen Headerdesigns.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ show(): Rendert den Header für die Homepage.</span>
            </p>

            <p>
                <strong>HeaderView</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die HeaderView-Klasse ist eine generische Header ansicht, die von anderen Ansichten verwendet 
                wird. Sie enthält Methoden zum Setzen des Seitentitels und zum Rendern des HTML-Head-Bereichs.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ show(string $title): Rendert den HTML-Head-Bereich mit dem angegebenen Titel.</span>
            </p>

            <p>
                <strong>jsHeaderView-Klasse (jsHeaderView.php)</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die jsHeaderView-Klasse generiert JavaScript-Code, der in den Header der Seite eingefügt 
                wird. Dieser Code bezieht verschiedene JavaScript-Dateien ein, die für die Funktionalität der Seite benötigt werden.
                </span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ show(): Rendert den JavaScript-Code für den Header, der verschiedene erforderliche 
                JavaScript-Dateien einbindet.</span>
            </p>

            <p>
                <strong>LoginView-Klasse (LoginView.php)</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die LoginView-Klasse ist für die Darstellung der Anmeldeseite verantwortlich. Sie verwendet 
                das LoginModel zur Überprüfung der Anmeldeinformationen und zeigt entsprechende Nachrichten an.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ show(): Rendert die Anmeldeseite und zeigt mögliche Nachrichten basierend auf dem 
                Anmeldestatus an.</span>
            </p>

            <p>
                <strong>LogoutView-Klasse (LogoutView.php)</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die LogoutView-Klasse führt den Logout-Vorgang durch und schließt eventuelle Ressourcen.</
                span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ show(): Rendert die Logout-Seite und führt den Logout-Vorgang durch.</span>
            </p>

            <p>
                <strong>MenView-Klasse (MenView.php)</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die MenView-Klasse zeigt Produkte aus der Kategorie "Men" an und verwendet das MenModel zur 
                Datenbeschaffung.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ show(): Rendert die Produkte der Kategorie "Men" auf der Benutzeroberfläche.</span>
            </p>

            <p>
                <strong>PasswordView-Klasse (PasswordView.php)</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die PasswordView-Klasse verschlüsselt Benutzerpasswörter mithilfe des PasswordModel.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ show(): Rendert die Passwortänderungsseite und ermöglicht die Verschlüsselung von 
                Benutzerpasswörtern.</span>
            </p>

            <p>
                <strong>PaymentView-Klasse (PaymentView.php)</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die PaymentView-Klasse ist für die Darstellung der Transaktionsseite verantwortlich und 
                integriert das PayPal SDK.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ show(): Rendert die Transaktionsseite und integriert das PayPal SDK für Zahlungsvorgänge.</
                span>
            </p>

            <p>
                <strong>PrivacyView-Klasse (PrivacyView.php)</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die PrivacyView-Klasse zeigt die Datenschutzerklärung an.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ show(): Rendert die Datenschutzerklärungsseite auf der Benutzeroberfläche.</span>
            </p>

            <p>
                <strong>ProductDownView-Klasse (ProductDownView.php)</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die ProductDownView-Klasse zeigt Produkte aus den Kategorien "NEW-STYLE" und "BESTSELLER" an.
                </span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ show(): Rendert die Produkte der Kategorien "NEW-STYLE" und "BESTSELLER" auf der 
                Benutzeroberfläche.</span>
            </p>

            <p>
                <strong>ProductUpView-Klasse (ProductUpView.php)</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die ProductUpView-Klasse zeigt Produkte aus verschiedenen Kategorien an.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ show(): Rendert Produkte aus verschiedenen Kategorien auf der Benutzeroberfläche.</span>
            </p>

            <p>
                <strong>SaleView-Klasse (SaleView.php)</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die SaleView-Klasse zeigt Produkte im Sale an und verwendet das SaleModel zur 
                Datenbeschaffung.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ show(): Rendert Produkte im Sale auf der Benutzeroberfläche.</span>
            </p>

            <p>
                <strong>SearchView-Klasse (SearchView.php)</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die SearchView-Klasse ermöglicht die Produktsuche und verwendet das SearchModel für die 
                Datenbeschaffung.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ show(): Rendert die Benutzeroberfläche für die Produktsuche.</span>
            </p>

            <p>
                <strong>SignUpView-Klasse (SignUpView.php)</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die SignUpView-Klasse ist für die Darstellung der Anmeldeseite verantwortlich und ermöglicht 
                das Hinzufügen neuer Benutzer.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ show(): Rendert die Anmeldeseite und ermöglicht die Registrierung neuer Benutzer.</span>
            </p>

            <p>
                <strong>SlideShowView-Klasse (SlideShowView.php)</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die SlideShowView-Klasse generiert eine Bildershow für die Startseite.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ show(): Rendert die Bildershow auf der Startseite.</span>
            </p>

            <p>
                <strong>UpdateQuantityView-Klasse (UpdateQuantityView.php)</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die UpdateQuantityView-Klasse ermöglicht das Aktualisieren der Produktmenge und richtet sich 
                wahrscheinlich an Administratoren.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ show(): Rendert die Benutzeroberfläche für die Aktualisierung der Produktmenge.</span>
            </p>

            <p>
                <strong>UserView Klasse</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die UserView-Klasse ist für die Darstellung von Benutzerdaten zuständig.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ show(userData): Zeigt die Benutzerdaten auf der Benutzeroberfläche an.</span>
            </p>

            <p>
                <strong>WomenView Klasse</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die WomenView-Klasse ist für die Darstellung von Damenprodukten zuständig.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ show(): Zeigt Damenprodukte auf der Benutzeroberfläche an.</span>
            </p>

            <p>
                <strong>Verwendung von HTML und CSS:</strong>
                <br>
                <span>&#8195; ◦ Die Methoden verwenden HTML und CSS, um die verschiedenen Seiten und Produktansichten auf der 
                Benutzeroberfläche darzustellen. Beachten Sie, dass die Anwendung auch MySQL für die Datenbankkommunikation 
                verwendet (z.B., mysqli).</span>
            </p>

            <p>
                <strong>Einführung</strong>
                <br>
                <span>&#8195; ◦ Zweck: Der vorliegende JavaScript-Code ist speziell für die FitStyle-Website entwickelt worden und 
                deckt eine Vielzahl von Funktionen ab. Dazu gehören unter anderem ein Einkaufswagen, Produktseiten-Detailansichten, 
                Zahlungsfunktionalitäten, ein Menü, eine Suche sowie eine Bildergalerie/Slideshow.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ Keine spezifischen Methoden in der Einführung.</span>
            </p>

            <p>
                <strong>Einkaufswagen (Shopping-Cart)</strong>
                <br>
                <span>&#8195; ◦ Zweck: Der Einkaufswagen ermöglicht das Hinzufügen von Produkten, Anzeigen des Warenkorbinhalts und 
                Entfernen von Produkten.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ addToCart(event): Funktion zum Hinzufügen von Produkten zum Warenkorb. Informiert den Server 
                über eine AJAX-Anfrage, dass ein Produkt hinzugefügt wurde. Das Produkt wird auch dem lokalen Speicher hinzugefügt, 
                um es zwischen den Seitenbesuchen zu speichern.</span>
                <br>
                <span>&#8195;&#8195; ▪ removeFromCart(index): Funktion zum Entfernen eines Produkts aus dem Warenkorb. Entfernt das 
                Produkt aus dem lokalen Speicher und aktualisiert die UI.</span>
                <br>
                <span>&#8195;&#8195; ▪ updateCartUI(): Funktion zum Aktualisieren der Anzeige des Warenkorbs. Zeigt die Liste der 
                ausgewählten Produkte an, ermöglicht das Entfernen und leitet zum Checkout weiter.</span>
                <br>
                <span>&#8195;&#8195; ▪ updateCartCount(): Funktion zum Aktualisieren der Warenkorbzählanzeige.</span>
            </p>

            <p>
                <strong>Produktseiten-Detailansichten (Details)</strong>
                <br>
                <span>&#8195; ◦ Zweck: Diese Funktion zeigt ein bestimmtes Bild auf der Produktseite an, basierend auf dem 
                Fragment-Identifier in der URL.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ Keine spezifischen Methoden in der Detailansichten-Erklärung.</span>
            </p>

            <p>
                <strong>Zahlung</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die Zahlungsfunktionalität nutzt PayPal Express Checkout. Der Benutzer kann ein Produkt 
                auswählen, und der "Checkout"-Button wird dynamisch für dieses Produkt aktualisiert.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ updatePayPalButton(selectedProduct): Funktion zum Aktualisieren des PayPal-Checkout-Buttons 
                für das ausgewählte Produkt.</span>
            </p>

            <p>
                <strong>Menü (Menu)</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die Funktionen openNav und closeNav steuern das Öffnen und Schließen des Navigationsmenüs.</
                span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ openNav(): Funktion zum Öffnen des Navigationsmenüs.</span>
                <br>
                <span>&#8195;&#8195; ▪ closeNav(): Funktion zum Schließen des Navigationsmenüs.</span>
            </p>

            <p>
                <strong>Suche (Search)</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die Funktionen validateSearchForm und clearSearchSuggestions validieren und handhaben die 
                Suchformularaktionen.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ validateSearchForm(): Funktion zur Validierung des Suchformulars.</span>
                <br>
                <span>&#8195;&#8195; ▪ clearSearchSuggestions(): Funktion zum Löschen von Suchvorschlägen.</span>
            </p>

            <p>
                <strong>Passwort (Password)</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die Funktionen toggleLoginPasswordVisibility, toggleSignUpPasswordVisibility und 
                toggleConfirmPasswordVisibility ermöglichen das Umschalten der Sichtbarkeit von Passwörtern in den entsprechenden 
                Formularen.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ toggleLoginPasswordVisibility(): Funktion zum Umschalten der Sichtbarkeit des Passworts im 
                Anmeldeformular.</span>
                <br>
                <span>&#8195;&#8195; ▪ toggleSignUpPasswordVisibility(): Funktion zum Umschalten der Sichtbarkeit des Passworts im 
                Registrierungsformular.</span>
                <br>
                <span>&#8195;&#8195; ▪ toggleConfirmPasswordVisibility(): Funktion zum Umschalten der Sichtbarkeit des 
                Bestätigungspassworts im Registrierungsformular.</span>
            </p>

            <p>
                <strong>Bildergalerie/Slideshow (SlideShow)</strong>
                <br>
                <span>&#8195; ◦ Zweck: Die Funktion showSlides implementiert eine automatische Bildergalerie/Slideshow auf der 
                Website.</span>
                <br>
                <span>&#8195; ◦ Methoden:</span>
                <br>
                <span>&#8195;&#8195; ▪ showSlides(): Funktion zur Implementierung der automatischen Bildergalerie/Slideshow.</span>
            </p>

            <p><strong>FitStyle-Anwendung-Dokumentation</strong></p>
            
            <p><strong>Zweck:</strong></p>
            <p>Die FitStyle-Anwendung ist darauf ausgelegt, das dynamische Seitenrendering zu handhaben und den Anwendungsfluss basierend auf dem angegebenen Controller und der Aktion zu steuern.</p>
            
            <p><strong>Dateistruktur:</strong></p>
            <ul>
              <li>/init/imports.php: Enthält notwendige Importe für die Anwendung.</li>
              <li>/core/database.php: Verwaltet die Datenbankverbindung unter Verwendung der mysqli-Erweiterung.</li>
              <li>/controllers/: Verzeichnis mit Controller-Klassen.</li>
              <li>/models/: Verzeichnis mit PDO-Model-Klassen.</li>
            </ul>
            
            <p><strong>Konfiguration:</strong></p>
            <ul>
              <li><strong>Datenbankverbindung:</strong> Die Datei verwendet die mysqli-Erweiterung, um eine Verbindung zur MySQL-Datenbank herzustellen.</li>
              <li><strong>Fehlerprotokollierung:</strong> Alle Fehler werden angezeigt, um eine effektive Fehlerbehandlung zu ermöglichen.</li>
            </ul>
            
            <p><strong>URL-Parameterverarbeitung:</strong></p>
            <ul>
              <li>Die URL-Parameter 'page' und 'view' werden verwendet, um den Controller und die Aktion zu bestimmen.</li>
              <li>Standardwerte für 'page' und 'view' sind 'pages' bzw. 'index', wenn sie nicht angegeben sind.</li>
            </ul>
            
            <p><strong>Ablaufsteuerung:</strong></p>
            <ol>
              <li>Initialisierung der Sitzung (session_start()).</li>
              <li>Einrichtung der Fehlerprotokollierung und Anzeige von Fehlern während der Entwicklung.</li>
              <li>Verbindung zur Datenbank mit den festgelegten Zugangsdaten.</li>
              <li>Bestimmung von Controller und Aktion basierend auf den URL-Parametern.</li>
              <li>Überprüfung, ob die entsprechenden Controller- und Model-Dateien existieren.</li>
              <li>Instanziierung des Controller-Objekts und Ausführung der angeforderten Aktion.</li>
              <li>Weiterleitung zu einer Standardseite, falls der Controller, die Aktion oder die Dateien nicht gefunden werden.</li>
            </ol>

                        <p>CSS Dokumentation</p>

                        <p>
                <strong>1. Global Styles</strong>
                <br>
                <span>&#8195; • <strong>body:</strong> Stellt den Grundstil für den gesamten Seitenkörper ein.</span>
                <br>
                <span>&#8195; • <strong>h1:</strong> Definiert den Stil für Hauptüberschriften, die positioniert und gestaltet sind.
                </span>
            </p>

            <p>
                <strong>2. Header Styles</strong>
                <br>
                <span>&#8195; • <strong>.header-image und .header-image_1:</strong> Einstellungen für die Header-Bilder, die auf der 
                Webseite angezeigt werden.</span>
                <br>
                <span>&#8195; • <strong>.header-logo:</strong> Stilregeln für das Positionieren des Logos im Header.</span>
                <br>
                <span>&#8195; • <strong>.header-style und .header-style-color:</strong> Stilregeln für den rechten Bereich des 
                Headers, der den Hauptmenüstil enthält.</span>
            </p>

            <p>
                <strong>3. Navigation Styles</strong>
                <br>
                <span>&#8195; • <strong>.drop_button, .dropdown, .dropdown-content, und .dropdown-content a:</strong> Stil für das 
                Dropdown-Menü in der Navigation.</span>
                <br>
                <span>&#8195; • <strong>.overlay, .overlay-content, und .overlay a:</strong> Stil für ein Overlay-Menü, das bei 
                Bedarf erscheint.</span>
            </p>

            <p>
                <strong>4. Slideshow Styles</strong>
                <br>
                <span>&#8195; • <strong>.slideshow-container, .mySlides, .dot, .fade, und .number_text:</strong> Stil für die 
                Bildershow (Slideshow) auf der Webseite.</span>
            </p>

            <p>
                <strong>5. Homepage Styles</strong>
                <br>
                <span>&#8195; • <strong>.homepage-content:</strong> Stilregeln für den Inhaltsbereich der Homepage.</span>
            </p>

            <p>
                <strong>6. Show Gallery Styles</strong>
                <br>
                <span>&#8195; • <strong>.show, .show-item, .show-link, und .text-link:</strong> Stil für die Galerieansicht von 
                Produkten auf der Webseite.</span>
            </p>

            <p>
                <strong>7. Search Styles</strong>
                <br>
                <span>&#8195; • <strong>#search:</strong> Stilregeln für das Suchfeld.</span>
            </p>

            <p>
                <strong>8. Gallery Styles</strong>
                <br>
                <span>&#8195; • <strong>div.gallery:</strong> Stil für die Galeriebilder auf der Webseite.</span>
            </p>

            <p>
                <strong>9. Contact, Login, Sign-up Styles</strong>
                <br>
                <span>&#8195; • <strong>#contact, #login, und #sign-up:</strong> Stil für die Kontakt-, Anmelde- und 
                Registrierungsformulare.</span>
            </p>

            <p>
                <strong>10. Add to Cart Styles</strong>
                <br>
                <span>&#8195; • <strong>.button-container, div .cart-item button, .details-button, .cart-button, #clear-cart-button, 
                und #cart-count:</strong> Stilregeln für den Warenkorb und die Schaltflächen.</span>
            </p>

            <p>
                <strong>11. Shopping Cart Design Styles</strong>
                <br>
                <span>&#8195; • <strong>#cart-container:</strong> Stil für den Warenkorb-Behälter.</span>
            </p>

            <p>
                <strong>12. Details Styles</strong>
                <br>
                <span>&#8195; • <strong>details, .product-details, .size-details, und .color-details:</strong> Stil für die 
                Produktdetails auf der Webseite.</span>
            </p>

            <p>
                <strong>13. Account Styles</strong>
                <br>
                <span>&#8195; • <strong>#user-info, #username-display, und #admin-symbol:</strong> Stilregeln für den 
                Benutzerbereich und das Admin-Symbol.</span>
            </p>

            <p>
                <strong>14. Admin Styles</strong>
                <br>
                <span>&#8195; • <strong>#AddUser, .AddUserForm, .form-group, .radio-label, .existingUsers, und .existingContacts:</
                strong> Stil für die Admin-Seite, Benutzer hinzufügen und vorhandene Benutzer anzeigen.</span>
            </p>

                        <p>
                <strong>Liste von konkreten Beispielfragen für effiziente Antworten:</strong>
                <br>
                <span>&#8195; • "Was sind die Hauptmerkmale von Online-Shops?"</span>
                <br>
                <span>&#8195; • "Kannst du mir den Begriff 'Rollenkonzept' in einem Online-Shop erklären?"</span>
                <br>
                <span>&#8195; • "Was ist der Unterschied zwischen einer statischen Website und einer dynamischen Website?"</span>
                <br>
                <span>&#8195; • "Ist es wahr, dass HTML in PHP umgewandelt werden kann?"</span>
                <br>
                <span>&#8195; • "Kannst du mir erklären, wie man einen Warenkorb Schritt für Schritt erstellt?"</span>
                <br>
                <span>&#8195; • "Was sind die grundlegenden Schritte, um eine dynamische Website zu erstellen?"</span>
                <br>
                <span>&#8195; • "Kannst du eine statische Seite mit einer dynamischen Seite vergleichen?"</span>
                <br>
                <span>&#8195; • "Was sind die Hauptursachen von statischen Websites?"</span>
                <br>
                <span>&#8195; • "Kannst du die Auswirkungen einer Admin-Seite auf Admin-User erklären?"</span>
                <br>
                <span>&#8195; • "Wie wird sich PHP bzw. WordPress voraussichtlich in den nächsten Jahren entwickeln?"</span>
                <br>
                <span>&#8195; • "Was sind die aktuellen Trends im Bereich von Websites?"</span>
                <br>
                <span>&#8195; • "Welche Strategien empfiehlst du für eine einfache dynamische Website?"</span>
                <br>
                <span>&#8195; • "Hast du Tipps zum Löschen von Sessions?"</span>
                <br>
                <span>&#8195; • "Was sind die wichtigsten Meilensteine in der Entwicklung eines Online-Shops?"</span>
                <br>
                <span>&#8195; • "Könntest du Beispiele für die Anwendung der Entwicklung einer Website geben?"</span>
                <br>
                <span>&#8195; • "Welche Vor- und Nachteile gibt es bei der Verwendung von dynamischen Websites?"</span>
                <br>
                <span>&#8195; • "Könntest du diesen Satz in korrektes Hochdeutsch umformulieren?"</span>
                <br>
                <span>&#8195; • "Gibt es Möglichkeiten, die Struktur dieses Abschnitts zu verbessern, um die Lesbarkeit zu erhöhen?
                "</span>
                <br>
                <span>&#8195; • "Könntest du diesen Satz kürzen, ohne die Bedeutung zu verlieren?"</span>
            </p>
            
        </section>
        </body>
        IMPRINT;

        require 'FooterContentView.php';

        $view = new FooterContentView();
        $view->show();

        require 'jsHeaderView.php';

        $view = new jsHeaderView();
        $view->show();
    }
}
//
