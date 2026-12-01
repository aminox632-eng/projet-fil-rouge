# Modèle Logique de Données (MLD) — PlayMate (Projet Fil Rouge)

## 1. Tableau récapitulatif des tables

| Table | Clé Primaire (PK) | Attributs | Clés Étrangères (FK) & Relations |
| :--- | :--- | :--- | :--- |
| **UTILISATEUR** | `id_user` | `nom`, `email`, `mot_de_passe`, `photo_profil`, `date_inscription` | — |
| **VILLE** | `id_ville` | `nom_ville` | — |
| **CATEGORIE** | `id_categorie` | `nom_categorie`, `icone` | — |
| **ACTIVITE** | `id_activite` | `titre`, `lieu`, `date_heure`, `image_url`, `a_la_une` | `id_categorie` → `CATEGORIE(id_categorie)`<br>`id_ville` → `VILLE(id_ville)`<br>`id_createur` → `UTILISATEUR(id_user)` |
| **PARTICIPATION** | `(id_user, id_activite)` | `date_inscription`, `statut` | `id_user` → `UTILISATEUR(id_user)`<br>`id_activite` → `ACTIVITE(id_activite)` |
| **MESSAGE** | `id_message` | `contenu`, `date_envoi` | `id_expediteur` → `UTILISATEUR(id_user)`<br>`id_activite` → `ACTIVITE(id_activite)` |

## 2. Représentation textuelle du MLD

* **UTILISATEUR** (`#id_user`, nom, email, mot_de_passe, photo_profil, date_inscription)
* **VILLE** (`#id_ville`, nom_ville)
* **CATEGORIE** (`#id_categorie`, nom_categorie, icone)
* **ACTIVITE** (`#id_activite`, titre, lieu, date_heure, image_url, a_la_une, *#id_categorie*, *#id_ville*, *#id_createur*)
* **PARTICIPATION** (*#id_user*, *#id_activite*, date_inscription, statut)
* **MESSAGE** (`#id_message`, contenu, date_envoi, *#id_expediteur*, *#id_activite*)

## 3. Règles de gestion et cardinalités

* Une **CATEGORIE** et une **VILLE** peuvent contenir plusieurs **ACTIVITE**s (`1,N`).
* Un **UTILISATEUR** peut créer plusieurs **ACTIVITE**s (`1,N`).
* Un **UTILISATEUR** peut rejoindre plusieurs **ACTIVITE**s et une **ACTIVITE** regroupe plusieurs **UTILISATEUR**s (`N,M`), d'où la table d'association **PARTICIPATION**.
* Un **UTILISATEUR** peut envoyer plusieurs **MESSAGE**s liés à une **ACTIVITE** (`1,N`).
