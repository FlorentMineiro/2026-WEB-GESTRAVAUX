<?php

namespace App\Tests\Repository;

use App\Entity\Utilisateur;
use App\Repository\UtilisateurRepository;
use App\Tests\DatabaseTestTrait;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;

class UtilisateurRepositoryTest extends KernelTestCase
{
    use DatabaseTestTrait;
    
    private EntityManagerInterface $entityManager;
    private UtilisateurRepository $repository;
    private static bool $schemaCreated = false;

    protected function setUp(): void
    {
        $kernel = self::bootKernel();

        $this->entityManager = $kernel->getContainer()
            ->get('doctrine')
            ->getManager();

        $this->repository = $this->entityManager->getRepository(Utilisateur::class);

        // Create schema once for all tests
        if (!self::$schemaCreated) {
            $this->initDatabase();
            self::$schemaCreated = true;
        }
        
        // Clean up the database before each test
        $this->cleanDatabase();
    }

    protected function tearDown(): void
    {
        // Clean up after each test
        $this->cleanDatabase();
        
        parent::tearDown();
        
        $this->entityManager->close();
    }

    private function cleanDatabase(): void
    {
        $connection = $this->entityManager->getConnection();
        
        // Delete all users
        $connection->executeStatement('DELETE FROM utilisateur');
    }

    /**
     * Test that the upgradePassword method correctly updates a user's password.
     */
    public function testUpgradePasswordUpdatesUserPassword(): void
    {
        // Arrange
        $utilisateur = new Utilisateur();
        $utilisateur->setEmail('test@example.com');
        $utilisateur->setPassword('oldHashedPassword');

        $this->entityManager->persist($utilisateur);
        $this->entityManager->flush();

        $oldPassword = $utilisateur->getPassword();
        $newHashedPassword = '$2y$13$newHashedPassword123';

        // Act
        $this->repository->upgradePassword($utilisateur, $newHashedPassword);

        // Clear the entity manager to ensure we're getting fresh data from the database
        $this->entityManager->clear();

        // Retrieve the user again from database
        $updatedUtilisateur = $this->repository->find($utilisateur->getId());

        // Assert
        $this->assertNotNull($updatedUtilisateur);
        $this->assertNotSame($oldPassword, $updatedUtilisateur->getPassword());
        $this->assertSame($newHashedPassword, $updatedUtilisateur->getPassword());
    }

    /**
     * Test that upgradePassword persists the changes to the database.
     */
    public function testUpgradePasswordPersistsChangesToDatabase(): void
    {
        // Arrange
        $utilisateur = new Utilisateur();
        $utilisateur->setEmail('persist@example.com');
        $utilisateur->setPassword('initialPassword');

        $this->entityManager->persist($utilisateur);
        $this->entityManager->flush();

        $userId = $utilisateur->getId();
        $newHashedPassword = '$2y$13$persistedHashedPassword';

        // Act
        $this->repository->upgradePassword($utilisateur, $newHashedPassword);

        // Clear entity manager to force a fresh database query
        $this->entityManager->clear();

        // Retrieve the user from database
        $freshUtilisateur = $this->repository->find($userId);

        // Assert
        $this->assertNotNull($freshUtilisateur);
        $this->assertSame($newHashedPassword, $freshUtilisateur->getPassword());
    }

    /**
     * Test that upgradePassword throws exception for unsupported user types.
     */
    public function testUpgradePasswordThrowsExceptionForUnsupportedUserType(): void
    {
        // Arrange
        $unsupportedUser = new class implements \Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface {
            public function getPassword(): ?string
            {
                return 'somePassword';
            }
        };

        // Assert
        $this->expectException(UnsupportedUserException::class);
        $this->expectExceptionMessageMatches('/Instances of .* are not supported/');

        // Act
        $this->repository->upgradePassword($unsupportedUser, 'newPassword');
    }

    /**
     * Test that a user can be created and retrieved from the database.
     */
    public function testUtilisateurCanBeCreatedAndRetrievedFromDatabase(): void
    {
        // Arrange
        $email = 'database@example.com';
        $hashedPassword = '$2y$13$databaseHashedPassword';

        $utilisateur = new Utilisateur();
        $utilisateur->setEmail($email);
        $utilisateur->setPassword($hashedPassword);

        // Act
        $this->entityManager->persist($utilisateur);
        $this->entityManager->flush();

        $userId = $utilisateur->getId();

        // Clear entity manager to force a fresh query
        $this->entityManager->clear();

        // Retrieve from database
        $retrievedUtilisateur = $this->repository->find($userId);

        // Assert
        $this->assertNotNull($retrievedUtilisateur);
        $this->assertSame($email, $retrievedUtilisateur->getEmail());
        $this->assertSame($hashedPassword, $retrievedUtilisateur->getPassword());
        $this->assertSame($userId, $retrievedUtilisateur->getId());
    }

    /**
     * Test that a user can be found by email.
     */
    public function testUtilisateurCanBeFoundByEmail(): void
    {
        // Arrange
        $email = 'findbylemail@example.com';
        $utilisateur = new Utilisateur();
        $utilisateur->setEmail($email);
        $utilisateur->setPassword('password123');

        $this->entityManager->persist($utilisateur);
        $this->entityManager->flush();
        $this->entityManager->clear();

        // Act
        $foundUtilisateur = $this->repository->findOneBy(['email' => $email]);

        // Assert
        $this->assertNotNull($foundUtilisateur);
        $this->assertSame($email, $foundUtilisateur->getEmail());
    }
}
