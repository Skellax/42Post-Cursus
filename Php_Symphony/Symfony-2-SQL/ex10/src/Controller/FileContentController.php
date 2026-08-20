<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\PokemonOrm;

final class FileContentController extends AbstractController
{
    #[Route('/file/content', name: 'app_file_content')]
    public function index(): Response
    {
        return $this->render('file_content/index.html.twig', [
            'controller_name' => 'FileContentController',
        ]);
    }


    #[Route('ex10', name: 'app_file_content_ex10')]
    public function homepage(): Response
    {
        return $this->render('file_content/index.html.twig');
    }


    #[Route('/ex10/read/file/content', name: 'app_read_file_content')]
    public function redFileContentandInsertIntoDatabase(EntityManagerInterface $entityManager): Response
    {
        $host = $_ENV['DATABASE_HOST'] ?? '';
        $port = $_ENV['DATABASE_PORT'] ?? '';
        $user = $_ENV['DATABASE_USER'] ?? '';
        $password = $_ENV['DATABASE_PASSWORD'] ?? '';
        $dbname = $_ENV['DATABASE_NAME'] ?? '';

        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

        try{
            $pdo = new \PDO($dsn, $user, $password);
            $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

            //creer la table pokemonSql 
            $sql = "CREATE TABLE IF NOT EXISTS pokemon_sql (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nom VARCHAR(255) NOT NULL,
            type VARCHAR(255) NOT NULL,
            poids DECIMAL(10, 2) NOT NULL,
            taille DECIMAL(10, 2) NOT NULL,
            talents VARCHAR(255) NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
            $pdo->exec($sql);
            $pdo->exec("TRUNCATE TABLE pokemon_sql");

            // Vider aussi la table pokemon_orm
            $pdo->exec("TRUNCATE TABLE pokemon_orm");

            //lire le contenu pokemons.json dans le dossier json 
            $filePath = __DIR__ . '/../../json/pokemons.json';
            if (!file_exists($filePath)) {
                throw new \Exception("File not found: " . $filePath);
            }

            $jsonContent = file_get_contents($filePath);
            $data = json_decode($jsonContent, true);
            $pokemons = $data['pokemons']; // Extraire le tableau de pokemons
            //inserer les données dans la table pokemon_sql
            $stmt = $pdo->prepare("INSERT INTO pokemon_sql (nom, type, poids, taille, talents) VALUES (:nom, :type, :poids, :taille, :talents)");
            foreach ($pokemons as $pokemon) {
                $stmt->execute([
                    ':nom' => $pokemon['nom'],
                    ':type' => $pokemon['type'],
                    ':poids' => $pokemon['poids'],
                    ':taille' => $pokemon['taille'],
                    ':talents' => $pokemon['talents']
                ]);
            }


            //inserer les donnes via pokemonOrm
            foreach ($pokemons as $pokemon) {
                $pokemonEntity = new PokemonOrm();
                $pokemonEntity->setNom($pokemon['nom']);
                $pokemonEntity->setType($pokemon['type']);
                $pokemonEntity->setPoids($pokemon['poids']);
                $pokemonEntity->setTaille($pokemon['taille']);
                $pokemonEntity->setTalents($pokemon['talents']);

                $entityManager->persist($pokemonEntity);
            }
            $entityManager->flush();
            


            //affichage du contenu de la table pokemon_sql
            $stmt = $pdo->query("SELECT * FROM pokemon_sql");
            $pokemonData = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            //affichage de la table pokemonOrm
            $pokemonOrmData = $entityManager->getRepository(PokemonOrm::class)->findAll();
            return $this->render('file_content/index.html.twig', [
                'message' => 'File content read and inserted into database successfully.',
                'pokemonData' => $pokemonData,
                'pokemonOrmData' => $pokemonOrmData
            ]);
        } catch (\PDOException $e) {
            return $this->render('file_content/index.html.twig', [
                'message' => 'Database error: ' . $e->getMessage()
            ]);
        } catch (\Exception $e) {
            return $this->render('file_content/index.html.twig', [
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }
}
