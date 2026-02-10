<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Comment;
use App\Entity\Post;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\String\Slugger\AsciiSlugger;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher,
    ) {}

    public function load(ObjectManager $manager): void
    {
        $slugger = new AsciiSlugger();

        // Admin user
        $admin = new User();
        $admin->setUsername('admin');
        $admin->setEmail('admin@blog.com');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);

        // Regular users
        $users = [];
        for ($i = 1; $i <= 3; $i++) {
            $user = new User();
            $user->setUsername("user{$i}");
            $user->setEmail("user{$i}@blog.com");
            $user->setPassword($this->passwordHasher->hashPassword($user, 'password'));
            $manager->persist($user);
            $users[] = $user;
        }

        // Categories
        $categoryData = [
            ['Technologie', 'Articles sur la technologie et le développement web.'],
            ['Voyage', 'Articles sur les voyages et les destinations.'],
            ['Cuisine', 'Articles sur la cuisine et les recettes.'],
            ['Mode de vie', 'Articles sur le mode de vie et le bien-être.'],
        ];
        $categories = [];
        foreach ($categoryData as [$name, $description]) {
            $category = new Category();
            $category->setName($name);
            $category->setSlug(strtolower((string) $slugger->slug($name)));
            $category->setDescription($description);
            $manager->persist($category);
            $categories[] = $category;
        }

        // Posts
        $postData = [
            ['Débuter avec Symfony 8', 'Symfony 8 est la dernière version majeure du célèbre framework PHP. Elle apporte de nombreuses améliorations, notamment une meilleure expérience développeur, des performances accrues et de nouvelles fonctionnalités. Dans cet article, nous allons explorer les changements clés et comment démarrer votre premier projet Symfony 8. Le framework continue de repousser les limites du développement PHP moderne grâce à son architecture basée sur des composants.', true],
            ['Top 10 des destinations de voyage en 2026', 'Vous planifiez vos prochaines vacances ? Voici les 10 meilleures destinations de voyage à considérer en 2026. Des plages paradisiaques aux cités antiques, il y en a pour tous les types de voyageurs. Nous avons compilé cette liste en nous basant sur les tendances émergentes, l\'accessibilité financière et les expériences culturelles uniques qui attendent les voyageurs aventureux à travers le monde.', true],
            ['Recette facile de pâtes maison', 'Faire des pâtes fraîches maison est plus facile que vous ne le pensez ! Il vous suffit de farine, d\'œufs et d\'un peu de patience. Ce guide vous accompagnera tout au long du processus, étape par étape. Les pâtes fraîches maison ont une texture et une saveur que les pâtes du commerce ne peuvent tout simplement pas égaler. Une fois les bases maîtrisées, vous ne reviendrez plus jamais aux pâtes sèches.', true],
            ['Vie minimaliste : guide pour débutants', 'Le minimalisme ne se résume pas au désencombrement de votre maison. C\'est un mode de vie qui peut vous apporter plus de liberté, plus de temps et plus de joie. Dans cet article, nous explorons les principes de la vie minimaliste et comment vous pouvez commencer votre parcours dès aujourd\'hui. En vous concentrant sur ce qui compte vraiment, vous pouvez créer une vie plus intentionnelle et épanouissante.', true],
            ['Introduction à Docker pour les développeurs PHP', 'Docker est devenu un outil indispensable dans le développement PHP moderne. Il vous permet de créer des environnements de développement cohérents qui correspondent à la production. Apprenez à conteneuriser votre application Symfony avec Docker Compose, incluant PostgreSQL, Redis et d\'autres services dont votre application pourrait avoir besoin pour un flux de travail de développement robuste.', true],
            ['Escapade du week-end : montagne ou plage ?', 'Quand le week-end approche et que vous avez besoin d\'une échappée rapide de la routine quotidienne, l\'éternelle question se pose : montagne ou plage ? Les deux offrent des avantages uniques pour la détente et l\'aventure. Dans cet article, nous comparons les deux options en tenant compte de facteurs comme le coût, l\'accessibilité, les activités et l\'expérience globale que chaque destination offre.', true],
            ['Idées de meal prep santé', 'Le meal prep est un véritable atout pour quiconque souhaite manger plus sainement tout en gagnant du temps pendant la semaine de travail chargée. Dans cet article, nous partageons dix idées de repas délicieux et nutritifs que vous pouvez préparer le dimanche et savourer tout au long de la semaine. Des déjeuners riches en protéines aux dîners rassasiants, ces recettes sont simples et économiques.', true],
            ['Construire une routine matinale', 'Une bonne routine matinale peut donner le ton à toute votre journée. Les personnes qui réussissent dans différents domaines partagent un point commun : elles ont des habitudes matinales intentionnelles. Que ce soit la méditation, l\'exercice, l\'écriture d\'un journal ou simplement savourer un café tranquille, commencer votre journée avec un objectif peut améliorer considérablement votre productivité et votre bien-être.', true],
            ['Fonctionnalités avancées de PHP 8.4', 'PHP 8.4 introduit de nouvelles fonctionnalités passionnantes qui améliorent l\'expérience développeur. Cet article est une plongée approfondie dans les property hooks, la visibilité asymétrique et d\'autres fonctionnalités avancées encore en cours de révision. Restez à l\'écoute pour les notes de version finales. Ce brouillon couvre les changements les plus attendus dans l\'écosystème PHP.', false],
            ['Comparatif des frameworks à venir', 'Nous travaillons sur un comparatif complet des meilleurs frameworks PHP en 2026. Ce brouillon comparera Symfony, Laravel et d\'autres frameworks émergents sur les performances, l\'expérience développeur, l\'écosystème et la communauté. Restez à l\'écoute pour l\'analyse complète à venir avec des benchmarks et des exemples de projets concrets.', false],
        ];

        $allAuthors = array_merge([$admin], $users);
        $posts = [];

        foreach ($postData as $index => [$title, $content, $published]) {
            $post = new Post();
            $post->setTitle($title);
            $post->setSlug(strtolower((string) $slugger->slug($title)));
            $post->setContent($content);
            $post->setPublished($published);
            $post->setAuthor($allAuthors[$index % count($allAuthors)]);
            $post->setCategory($categories[$index % count($categories)]);
            $manager->persist($post);
            $posts[] = $post;
        }

        // Comments (mix of approved and pending)
        $commentTexts = [
            'Super article ! Très instructif.',
            'Merci pour ce partage, vraiment utile.',
            'Je ne suis pas d\'accord avec certains points, mais dans l\'ensemble une bonne lecture.',
            'Pourriez-vous écrire une suite sur ce sujet ?',
            'C\'est exactement ce que je cherchais !',
            'Bien rédigé, continuez comme ça.',
            'Perspective intéressante, j\'ai appris quelque chose de nouveau.',
            'Je cherchais ce type de contenu depuis un moment.',
        ];

        foreach ($posts as $postIndex => $post) {
            if (!$post->isPublished()) {
                continue;
            }

            $numComments = ($postIndex % 3) + 1;
            for ($c = 0; $c < $numComments; $c++) {
                $comment = new Comment();
                $comment->setContent($commentTexts[($postIndex + $c) % count($commentTexts)]);
                $comment->setAuthor($allAuthors[($postIndex + $c + 1) % count($allAuthors)]);
                $comment->setPost($post);
                $comment->setApproved($c % 2 === 0); // Alternate approved/pending
                $manager->persist($comment);
            }
        }

        $manager->flush();
    }
}
