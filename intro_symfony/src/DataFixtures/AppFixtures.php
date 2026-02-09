<?php

namespace App\DataFixtures;

use App\Entity\Article;
use App\Entity\Category;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class AppFixtures extends Fixture
{
    private const TITLES = [
        "L'importance de Symfony pour le Web Moderne",
        "Découvrir Doctrine ORM en profondeur",
        "Les Services et l'injection de dépendances",
        "Twig : Un moteur de template puissant et flexible",
        "Pourquoi choisir PHP 8.3 en 2026 ?",
        "Le modèle MVC expliqué simplement",
        "Optimiser vos requêtes SQL avec QueryBuilder",
        "Comprendre le composant Security de Symfony",
        "Créer une API REST performante avec API Platform",
        "Les bonnes pratiques de développement Symfony",
        "Déployer son application sur un VPS",
        "Gérer les formulaires complexes facilement"
    ];

    private const CONTENTS = [
        "Symfony est un framework PHP open-source, doté d'une architecture MVC. Il est reconnu pour sa robustesse, sa modularité et sa communauté active. Utiliser Symfony garantit un code maintenable et évolutif.",
        "Doctrine est l'ORM par défaut de Symfony. Il permet de mapper vos objets PHP vers tables de base de données. Grâce au DQL et au QueryBuilder, vous pouvez écrire des requêtes complexes sans toucher au SQL brut.",
        "L'injection de dépendances est un design pattern clé dans Symfony. Le conteneur de services gère l'instanciation de vos classes, permettant un code plus modulaire et facile à tester.",
        "Twig sécurise vos vues en échappant automatiquement les variables. Sa syntaxe concise et ses fonctionnalités d'héritage de template en font un outil indispensable pour le frontend.",
        "PHP a énormément évolué. Avec le typage fort, les attributs, et le JIT compiler, il rivalise désormais avec d'autres langages en termes de performance et de rigueur tout en restant facile à apprendre."
    ];

    private $hasher;

    public function __construct(\Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface $hasher)
    {
        $this->hasher = $hasher;
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        // Create Admin User
        $admin = new User();
        $admin->setUsername('admin');
        $admin->setEmail('admin@example.com');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->hasher->hashPassword($admin, 'password'));
        $manager->persist($admin);

        // Create Regular User
        $userRegular = new User();
        $userRegular->setUsername('user');
        $userRegular->setEmail('user@example.com');
        $userRegular->setRoles(['ROLE_USER']);
        $userRegular->setPassword($this->hasher->hashPassword($userRegular, 'password'));
        $manager->persist($userRegular);

        $users = [$admin, $userRegular];

        // Create Extra Users
        for ($i = 0; $i < 8; $i++) {
            $user = new User();
            $user->setUsername($faker->userName());
            $user->setEmail($faker->email());
            $user->setPassword($this->hasher->hashPassword($user, 'password'));
            $manager->persist($user);
            $users[] = $user;
        }

        // Create Categories
        $categories = [];
        $categoryNames = ['Tech', 'Dev', 'Culture', 'Symfony', 'Vie Perso'];
        foreach ($categoryNames as $name) {
            $category = new Category();
            $category->setName($name);
            $manager->persist($category);
            $categories[] = $category;
        }

        // Create Articles
        for ($i = 0; $i < 50; $i++) {
            $article = new Article();
            
            // Generate pseudo-random french content
            $title = self::TITLES[$i % count(self::TITLES)] . ' ' . $faker->numberBetween(1, 100); 
            $contentKey = $faker->numberBetween(0, count(self::CONTENTS) - 1);
            $content = self::CONTENTS[$contentKey] . "\n\n" . self::CONTENTS[($contentKey + 1) % count(self::CONTENTS)];
            
            $article->setTitle($title);
            $article->setContent($content);
            $article->setCreatedAt($faker->dateTimeBetween('-6 months'));
            
            // Status: 80% published, 10% draft, 10% archived
            $rand = $faker->numberBetween(1, 10);
            if ($rand <= 8) {
                $article->setStatus('published');
            } elseif ($rand == 9) {
                $article->setStatus('draft');
            } else {
                $article->setStatus('archived');
            }
            
            // Random Author
            $article->setAuthor($faker->randomElement($users));
            
            // Random Category
            $article->setCategory($faker->randomElement($categories));

            // No Image setup

            $manager->persist($article);
        }

        $manager->flush();
    }
}
