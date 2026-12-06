<?php

namespace App\Tests\Service;

use App\Entity\BoardGame;
use App\Entity\Category;
use App\Entity\PartyGame;
use App\Entity\Reservation;
use App\Entity\User;
use App\Service\ReservationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;


class ReservationServiceTest extends KernelTestCase
{
    private EntityManagerInterface $em;
    private ReservationService $reservationService;

    // Fonction qui s'exécute avant le test (et qui est dans TestCase, qui est lui-même appelé par KernelTestCase)
    protected function setUp(): void
    {
        parent::setUp();

        //Démarrer le noyau de Symfony
        self::bootKernel();

        //Récupérer le container des services
        $container = static::getContainer();

        $this->em = $container->get(EntityManagerInterface::class);
        $this->reservationService = $container->get(ReservationService::class);

        //Démarrer une transaction SQL (pour ne pas garder les données du test)
        $this->em->getConnection()->beginTransaction();
    }

    //S'exécute après chaque test
    protected function tearDown(): void
    {
        //Annuler les modifications effectuées pendant le test
        if ($this->em->getConnection()->isTransactionActive()) {
            $this->em->getConnection()->rollBack();
        }

        parent::tearDown();
    }

    //Créer les données nécessaires aux tests
    private function creerDonneesReservation(): array
    {
        //Créer un utilisateur
        $user = new User();

        $user->setLastName('Dupont');
        $user->setFirstName('Alice');
        $user->setEmail('alice.d@mail.com');
        $user->setPassword('Azerty123!');
        $user->setCreatedAt(new \DateTimeImmutable());
        $user->setRoles(['ROLE_USER']);

        //Créer une catégorie
        $category = new Category();

        $category->setCategoryName('Stratégie');

        //Créer un jeu de société
        $boardGame = new BoardGame();

        $boardGame->setGameName('Catan');
        $boardGame->setGameDescription('Jeu de test');
        $boardGame->setMinPlayers(3);
        $boardGame->setMaxPlayers(4);
        $boardGame->setAverageDuration(90);
        $boardGame->setMinAge(10);
        $boardGame->setCategory($category);

        //Créer une soirée jeu de société
        $party = new PartyGame();

        $party->setPartyName('Soirée de test');
        $party->setPartyDescription('Description de test');
        $party->setPartyDate(new \DateTime('+7 days'));
        $party->setCapacity(10);
        $party->setBoardGame($boardGame);

        //Demander à Doctrine d'enregistrer les objets qu'on vient de créer
        $this->em->persist($user);
        $this->em->persist($category);
        $this->em->persist($boardGame);
        $this->em->persist($party);

        $this->em->flush();

        return [$user, $party];
    }

    public function testReservationSoiree(): void
    {
        //Préparer les données
        [$user, $party] = $this->creerDonneesReservation();

        //Appeler le service de réservation
        $erreur = $this->reservationService->reserver($party, $user);

        //Vérifier que le service ne renvoie pas d'erreur
        self::assertNull($erreur);

        //Récupérer les identifiants des objets créés
        $idUser = $user->getId();
        $idParty = $party->getId();

        //Vider le contexte de Doctrine pour relire vraiment la base
        $this->em->clear();

        //Chercher la réservation dans la base de données
        $reservationEnBase = $this->em
            ->getRepository(Reservation::class)
            ->findOneBy(['user' => $idUser, 'partyGame' => $idParty]);

        self::assertNotNull($reservationEnBase);

        //Vérifier l'utilisateur et la soirée associés à la réservation
        self::assertSame($idUser, $reservationEnBase->getUser()->getId());
        self::assertSame($idParty, $reservationEnBase->getPartyGame()->getId());
    }

    public function testReservationDejaFaite(): void
    {
        //Préparer les données
        [$user, $party] = $this->creerDonneesReservation();

        //Première réservation : elle fonctionne
        $this->reservationService->reserver($party, $user);

        //Compter les réservations avant la deuxième tentative
        $nbAvant = $this->em
            ->getRepository(Reservation::class)
            ->count([]);

        //Deuxième réservation : elle doit être refusée
        $erreur = $this->reservationService->reserver($party, $user);

        //Vérifier le message d'erreur
        self::assertSame(
            'Vous avez déjà une réservation pour cette soirée.',
            $erreur
        );

        //Compter les réservations après
        $nbApres = $this->em
            ->getRepository(Reservation::class)
            ->count([]);

        //Vérifier qu'aucune nouvelle réservation n'a été créée
        self::assertSame($nbAvant, $nbApres);
    }
}
