# FitStyle-php

Dynamischer Webshop für Sportkleidung für Männer und Frauen auf Basis einer eigenen PHP-MVC-Architektur (Model-View-Controller) im Rahmen der Lehrveranstaltung **DWP (WS 2023/24)** (Repository: `dwp_ws2324_ln`).

## Über das Projekt & Anforderungen

Der Großteil der Zielgruppe treibt regelmäßig Sport und sucht nach passender Sportbekleidung für Männer und Frauen. Die Anwendung basiert auf einem von bestehenden Online-Shops inspirierten Design mit kontraststarken Akzenten und Produktbildern aus anderen Shops. Durch die Umstellung auf PHP und eine MVC-Struktur werden Inhalte, Produkte, Kategorien sowie Benutzer- und Bestandsprozesse dynamisch aus der Datenbank gesteuert.

Wesentliche Funktionsanforderungen & Module:
* **Startseite (`IndexController` / `IndexView`):** Dynamische Übersicht ausgewählter Produkte (Slideshow, New-Style, Bestseller) mit Warenkorb-Anbindung.
* **Kategorien (`WomenController` / `MenController`):** Dynamische Auflistung aller Produkte der jeweiligen Kategorie aus der Datenbank.
* **Sale (`SaleController` / `SaleView`):** Dynamische Übersicht der aktuellen Sale-Produkte.
* **Produktdetails & Checkout (`DetailsController`, `PaymentController`):** Detailansicht mit Auswahl von Größe und Farbe, Bestandsaktualisierung (`UpdateQuantityController`) sowie Checkout-Anbindung.
* **Warenkorb (`CartController` / `CartView`):** Verwaltung hinzugefügter Produkte (zugleich Merk-/Wunschliste), Entfernen von Artikeln und Übergang zum Kauf.
* **Benutzerkonto, Admin & Suche (`LoginController`, `LogoutController`, `SignUpController`, `UserController`, `AdminController`, `ProductUpController`, `ProductDownController`, `SearchController`, `ContactController`):** Registrierung, Login/Logout, Profilverwaltung, Produktverwaltung (Anlegen/Entfernen), Produktsuche sowie Kontaktformular.

## Projektstruktur (MVC)

```text
FitStyle-php/
├── index.php                  # Zentraler Einstiegspunkt (Front-Controller / Routing)
├── core/                      # Basis-Klassen des MVC-Frameworks
│   ├── Controller.php
│   ├── database.php
│   ├── model.php
│   └── view.php
├── init/                      # Initialisierung & Auto-Imports
│   └── imports.php
├── controllers/               # Steuerungslogik (Pages, Shop, Auth, Admin, Cart, Search)
│   ├── AboutController.php
│   ├── AdminController.php
│   ├── CartController.php
│   ├── ContactController.php
│   ├── DetailsController.php
│   ├── FooterContentController.php
│   ├── HeaderContentController.php
│   ├── HeaderController.php
│   ├── HeaderIndexController.php
│   ├── ImprintController.php
│   ├── IndexController.php
│   ├── jsHeaderController.php
│   ├── LoginController.php
│   ├── LogoutController.php
│   ├── MenController.php
│   ├── PagesController.php
│   ├── PasswordController.php
│   ├── PaymentController.php
│   ├── PrivacyController.php
│   ├── ProductDownController.php
│   ├── ProductUpController.php
│   ├── SaleController.php
│   ├── SearchController.php
│   ├── SignUpController.php
│   ├── SlideShowController.php
│   ├── UpdateQuantityController.php
│   ├── UserController.php
│   └── WomenController.php
├── models/                    # Datenbankzugriffe & Geschäftslogik
│   ├── AdminModel.php
│   ├── CartModel.php
│   ├── ContactModel.php
│   ├── DetailsModel.php
│   ├── LoginModel.php
│   ├── LogoutModel.php
│   ├── MenModel.php
│   ├── PasswordModel.php
│   ├── SaleModel.php
│   ├── SearchModel.php
│   ├── SignUpModel.php
│   ├── UpdateQuantityModel.php
│   ├── UserModel.php
│   └── WomenModel.php
├── views/                     # Templates, Layout-Partials & Assets
│   ├── css/                   # Stylesheets
│   ├── img/                   # Produkt- & Layoutbilder
│   ├── js/                    # Clientseitige Logik (Warenkorb, Slideshow, UI)
│   ├── pages/                 # Unterseiten-Views
│   └── *View.php              # Einzelne View-Komponenten (Header, Footer, Shop-Seiten, Auth, Admin)
└── database/                  # Datenbank-Dump
    └── FitStyle.sql           # Tabellenstruktur & Initialdaten (Account, Contact, Product)
    
```bash
cd existing_repo
git remote add origin [https://git.ai.fh-erfurt.de/ma4163sp1/dwp/dwp_ws2324/dwp_ws2324_ln.git](https://git.ai.fh-erfurt.de/ma4163sp1/dwp/dwp_ws2324/dwp_ws2324_ln.git)
git branch -M main
git push -uf origin main