🟢 Projet : Apache Security App – Sécurité et tests d’attaques web

Description :
Ce projet a pour objectif de détecter, simuler et sécuriser des attaques web courantes sur un serveur Apache/PHP.
Il sert d’atelier pratique pour apprendre :

la sécurisation des applications web,

la prévention des vulnérabilités SQLi, XSS, brute force, Slowloris,

la mise en place de règles de sécurité ModSecurity.

Le projet est structuré de manière professionnelle et comprend le code source, les scripts d’attaque, les pages web, et les fichiers SQL.

📂 Structure du projet
apache-security-app/
│
├── apache_security.sql      → Script de création/initialisation de la base SQL
├── index.html               → Page d’accueil
├── index2.html              → Page d’accueil alternative
├── login.php                → Formulaire de login
├── nav.php                  → Navigation
├── README.md                → Ce fichier
│
├── admin/                   → Interface et scripts administrateur
│   ├── config.php
│   ├── dashboard.php
│   ├── logs.php
│   └── modsecurity.php
│
├── attacks/                 → Scripts de tests d’attaques
│   ├── brute_force.php
│   ├── brute_force_secure.php
│   ├── sqli/                → Tests SQLi
│   │   ├── db.php
│   │   ├── index.php
│   │   ├── index-secure.php
│   │   └── test.php
│   └── xss/                 → Tests XSS
│       ├── index.php
│       ├── index-secure.php
│       ├── style.css
│       └── test.php
│
└── slowloris/               → Script Slowloris (DoS)
    ├── dos.sh
    ├── slowloris.py
    ├── setup.py
    ├── LICENSE
    ├── MANIFEST.in
    └── README.md

🎯 Objectifs et fonctionnalités
1️⃣ Administration

Gestion et configuration via admin/

Dashboard avec logs d’activité

Gestion des règles ModSecurity

2️⃣ Attaques simulées

Brute Force : test de sécurité login

SQL Injection (SQLi) : vulnérabilités et protection

Cross-Site Scripting (XSS) : exemples sécurisés et non sécurisés

Slowloris : test DoS sur serveur Apache

3️⃣ Sécurisation

Utilisation de ModSecurity (modsecurity.php)

Pages sécurisées pour login et formulaires

Bonnes pratiques PHP et validation côté serveur

🛠️ Technologies et outils

Serveur web : Apache HTTP Server

Langage : PHP 7+

Base de données : MySQL / MariaDB

Scripts d’attaque : PHP et Bash

Sécurité : ModSecurity (WAF)

⚙️ Installation et exécution

Déployer le projet sur un serveur Apache/PHP (ex : XAMPP, WAMP, LAMP).

Importer le fichier apache_security.sql dans MySQL pour créer la base de données.

Vérifier les permissions sur les dossiers admin/ et attacks/.

Ouvrir index.html ou login.php dans le navigateur.

Pour tester Slowloris : exécuter dos.sh ou slowloris.py depuis un terminal.

🔄 Workflow

Déploiement : Serveur Apache + base SQL

Simulation d’attaques : scripts attacks/ et slowloris/

Observation : logs et dashboard admin

Sécurisation : application de règles ModSecurity + validation PHP
