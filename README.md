# FitStyle

Webshop-Projekt für Sportkleidung für Männer und Frauen im Rahmen der Lehrveranstaltung **DWP (WS 2023/24)** (Repository: `dwp_ws2324_ln`)[cite: 1, 21].  
Das Repository umfasst zwei Entwicklungsstufen des Shops: eine statische/klassische Version (`FitStyle-html`) sowie die dynamische Weiterentwicklung auf Basis einer eigenen PHP-MVC-Architektur (`FitStyle-php`)[cite: 28, 34, 35].

## Projektübersicht & Anforderungen

Der Großteil der Zielgruppe treibt regelmäßig Sport und sucht nach passender Sportbekleidung für Männer und Frauen[cite: 1]. Das Design orientiert sich an bestehenden Online-Shops mit kontraststarken Akzenten und Produktbildern aus anderen Shops[cite: 1].

Wesentliche Funktionsanforderungen:
* **Startseite:** Übersicht ausgewählter Produkte (Slideshow, New-Style, Bestseller) mit Möglichkeit zum Hinzufügen in den Warenkorb
* **Kategorien (Women / Men):** Auflistung der Produkte der jeweiligen Kategorie mit Warenkorb-Funktion
* **Sale-Seite:** Übersicht der aktuellen Sale-Produkte mit Warenkorb-Funktion
* **Produktdetails & Checkout:** Detailansicht mit Auswahl von Größe und Farbe, Bestandsaktualisierung sowie PayPal-Checkout
* **Warenkorb:** Liste aller hinzugefügten Produkte (fungiert zugleich als Wunschliste) mit Möglichkeit zum Entfernen oder Kaufen
* **Benutzerkonto, Suche & Kontakt:** Registrierung, Login/Logout, Produktsuche sowie Kontaktformular (in `FitStyle-php` zusätzlich mit Nutzer- und Admin-Produktverwaltung)[cite: 1, 6, 17, 28, 32]

## Projektstruktur

```text
FitStyle/
├── FitStyle-html/             # Erste Version (HTML, CSS, JavaScript, einzelne PHP-Skripte & SQL)
│   ├── index.html
│   ├── women.html / men.html / sale.html
│   ├── details.html / cart.html / payment.html
│   ├── login.html / sign-up.html / contact.html / about.html / imprint.html / privacy.html
│   ├── style.css / cart.js / logic.js / slideshow.js
│   ├── login.php / logout.php / sign-up.php / password.php / contact.php / search.php / update_quantity.php
│   └── FitStyle.sql
└── FitStyle-php/              # Dynamische Version mit eigener PHP-MVC-Architektur
    ├── index.php              # Zentraler Einstiegspunkt
    ├── core/                  # Basis-Klassen (Controller.php, database.php, model.php, view.php)
    ├── init/                  # Initialisierung & Imports (imports.php)
    ├── controllers/           # Controller für Shop, Seiten, Auth, Warenkorb, Suche & Admin
    ├── models/                # Models für Datenbankzugriffe und Geschäftslogik
    ├── views/                 # Views sowie Assets (css/, img/, js/, pages/)
    └── database/              # Datenbank-Dump (FitStyle.sql)

```bash
cd existing_repo
git remote add origin [https://git.ai.fh-erfurt.de/ma4163sp1/dwp/dwp_ws2324/dwp_ws2324_ln.git](https://git.ai.fh-erfurt.de/ma4163sp1/dwp/dwp_ws2324/dwp_ws2324_ln.git)
git branch -M main
git push -uf origin main