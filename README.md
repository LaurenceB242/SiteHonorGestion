# Site Honor

## Introduction

Site Honor est une application web simple pour gérer le stock et les finances d’un club ou d’une association. Elle permet :

- d’ajouter, modifier et supprimer des objets dans le stock ;
- d’afficher l’état du stock selon la quantité disponible ;
- de suivre les finances avec un solde initial et des mises à jour de dépenses/bénéfices ;
- de proposer un mode lecture seule pour les visiteurs.

## Arbre généalogique du code

```text
V3_SiteHonor/
├── api.php
├── config.php
├── index.html
├── style.css
├── README.md
└── image/
    └── logo.png
```

## Description des fichiers

- index.html : interface principale du site, formulaire de connexion, tableau du stock et gestion des finances.
- style.css : styles CSS de l’interface.
- api.php : point d’entrée PHP qui reçoit les actions depuis le navigateur et communique avec la base de données.
- config.php : configuration de la connexion à la base MySQL.
- image/ : images utilisées par le site, notamment le logo.

## Connexion et test

### Accès administrateur
Pour se connecter en mode administrateur, saisir le mot de passe suivant :

```text
HonorHG
```

Une fois connecté, vous pouvez :
- mettre à jour le stock ;
- supprimer un objet ;
- modifier les finances ;
- définir un solde initial.

### Accès visiteur en lecture seule
Pour tester le mode visiteur, il suffit de laisser le champ de mot de passe vide et de valider. Le site affichera alors les informations en lecture seule sans permettre les modifications.

## Pré-requis

Avant de lancer l’application, il faut disposer de :

- un serveur web local (Apache, XAMPP, WAMP, etc.) ;
- PHP ;
- MySQL.

## Fonctionnement détaillé

### Gestion du stock
Le tableau du stock affiche :
- le nom de l’objet ;
- la quantité disponible ;
- l’état du stock selon un seuil simple.

### Gestion des finances
L’application permet de :
- définir un avoir initial ;
- ajouter une dépense ;
- ajouter un bénéfice ;
- afficher le solde actuel.

## Utilisation rapide

1. Ouvrir le projet dans un serveur local.
2. Accéder à la page index.html.
3. Tester l’accès administrateur avec le mot de passe HonorHG.
4. Tester le mode visiteur en laissant le mot de passe vide.

## Notes

Ce projet est pensé comme une solution légère et pédagogique pour gérer un petit stock et un suivi financier simple.
