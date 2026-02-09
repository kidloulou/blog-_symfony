# Portfolio de Louis Davin
# Solutions des Mini-Exos Symfony (Modules 1 à 4)

## Module 1 : Bases & Portfolio
(Voir implémentation précédente)

---

## Module 2, 3, 4 : Blog Avancé & Architecture

### Routage & Contrôleurs (Exos 10, 11)
L'application a été restructurée en contrôleurs dédiés :
* `HomeController` : Gère `/home` (et redirection `/`).
* `BlogController` : Gère `/blog` (liste) et `/blog/{id}` (détail).
* `ContactController` : Gère `/contact`.

### Twig & Design (Exos 12, 13, 14, 16, 17, 18)
* **Layout Globlal** : `base.html.twig` centralise le header, footer et la navigation.
* **Navigation Dynamique** : Utilisation de `path()` et de `app.request.attributes.get('_route')` pour les classes actives.
* **Composants** :
    * `partials/post_card.html.twig` : Carte article réutilisable avec logique de badge "Nouveau".
    * `partials/alert.html.twig` : Alertes configurables (Info, Success, Error).
* **Filtres** : Utilisation de `upper`, `date`, `slice` pour formater les données.

### Page Détail & 404 (Exo 15)
* La route `/blog/{id}` n'accepte que des chiffres (`\d+`).
* Si l'ID n'est pas trouvé dans le tableau, une exception `createNotFoundException` est lancée (Page 404 Symfony).

### API REST (Exo 19)
Un `ApiController` expose les données au format JSON :
* `GET /api/posts` : Liste complète.
* `GET /api/posts/{id}` : Détail d'un article.

## Module 5 : Base de Données & Doctrine ORM
(Mini-Exos 21 à 33)

### Configuration & Entités
* **Base de données** : SQLite configuré dans `.env`.
* **Entités** : `Article`, `User`, `Category`.
* **Relations** : 
    * User (1) -> (*) Articles
    * Category (1) -> (*) Articles

### Backend & Administration
* **CRUD (Exo 24)** : Interface d'administration disponible sur `/admin/article`.
    * Création, modification et suppression d'articles.
    * Formulaire Symfony avec gestion des relations.
* **Fixtures (Exo 29)** : Jeu de données généré avec `Faker` (50 articles, 10 users, 5 catégories). Commandes :
    ```bash
    php bin/console doctrine:fixtures:load
    ```

### Fonctionnalités Avancées
* **Pagination (Exo 30)** : Utilisation de `KnpPaginatorBundle` sur la liste des articles (9 par page).
* **Recherche (Exo 31)** : Barre de recherche par titre avec `QueryBuilder` optimisé.
* **Performance (Exo 32)** :
    * Index sur `created_at` et `published`.
    * Jointures `leftJoin` et `addSelect` pour éviter le problème N+1.

---
### Tests Rapides
* Blog : [http://127.0.0.1:8000/blog](http://127.0.0.1:8000/blog)
* Admin Articles : [http://127.0.0.1:8000/admin/article](http://127.0.0.1:8000/admin/article)
* Admin Users : [http://127.0.0.1:8000/admin/user](http://127.0.0.1:8000/admin/user)
* Admin Categories : [http://127.0.0.1:8000/admin/category](http://127.0.0.1:8000/admin/category)
