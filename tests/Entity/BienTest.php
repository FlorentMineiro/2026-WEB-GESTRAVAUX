<?php

namespace App\Tests\Entity;

use App\Entity\Bien;
use App\Entity\Proprietaire;
use App\Tests\DatabaseTestTrait;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class BienTest extends KernelTestCase
{
    use DatabaseTestTrait;
    
    private EntityManagerInterface $entityManager;
    private static bool $schemaCreated = false;

    protected function setUp(): void
    {
        $kernel = self::bootKernel();

        $this->entityManager = $kernel->getContainer()
            ->get('doctrine')
            ->getManager();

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
        
        // Delete in order to respect foreign key constraints
        $connection->executeStatement('DELETE FROM bien');
        $connection->executeStatement('DELETE FROM proprietaire');
    }

    /**
     * Test CREATE: A Bien entity can be created and persisted to database.
     */
    public function testCreateBien(): void
    {
        // Arrange
        $proprietaire = new Proprietaire();
        $proprietaire->setNomP('Dupont');
        $proprietaire->setPrenomP('Jean');
        $proprietaire->setEmailP('jean.dupont@example.com');
        $proprietaire->setTelP(123456789);

        $this->entityManager->persist($proprietaire);
        $this->entityManager->flush();

        $bien = new Bien();
        $bien->setSurface('85.50');
        $bien->setAdresseB('123 Rue de la Paix');
        $bien->setVilleB('Paris');
        $bien->setCodePostalB(75001);
        $bien->setProprietaire($proprietaire);

        // Act
        $this->entityManager->persist($bien);
        $this->entityManager->flush();

        // Assert
        $this->assertNotNull($bien->getIdBien());
        $this->assertIsInt($bien->getIdBien());
    }

    /**
     * Test READ: A Bien entity can be retrieved from database.
     */
    public function testReadBien(): void
    {
        // Arrange
        $proprietaire = new Proprietaire();
        $proprietaire->setNomP('Martin');
        $proprietaire->setPrenomP('Sophie');
        $proprietaire->setEmailP('sophie.martin@example.com');
        $proprietaire->setTelP(987654321);

        $this->entityManager->persist($proprietaire);
        $this->entityManager->flush();

        $bien = new Bien();
        $bien->setSurface('120.00');
        $bien->setAdresseB('456 Avenue des Champs');
        $bien->setVilleB('Lyon');
        $bien->setCodePostalB(69001);
        $bien->setProprietaire($proprietaire);

        $this->entityManager->persist($bien);
        $this->entityManager->flush();

        $bienId = $bien->getIdBien();

        // Clear entity manager to force fresh query
        $this->entityManager->clear();

        // Act
        $retrievedBien = $this->entityManager->getRepository(Bien::class)->find($bienId);

        // Assert
        $this->assertNotNull($retrievedBien);
        $this->assertEquals(120.00, (float) $retrievedBien->getSurface());
        $this->assertSame('456 Avenue des Champs', $retrievedBien->getAdresseB());
        $this->assertSame('Lyon', $retrievedBien->getVilleB());
        $this->assertSame(69001, $retrievedBien->getCodePostalB());
        $this->assertNotNull($retrievedBien->getProprietaire());
        $this->assertSame('Martin', $retrievedBien->getProprietaire()->getNomP());
    }

    /**
     * Test UPDATE: A Bien entity can be updated.
     */
    public function testUpdateBien(): void
    {
        // Arrange
        $proprietaire = new Proprietaire();
        $proprietaire->setNomP('Bernard');
        $proprietaire->setPrenomP('Marie');
        $proprietaire->setEmailP('marie.bernard@example.com');
        $proprietaire->setTelP(555123456);

        $this->entityManager->persist($proprietaire);
        $this->entityManager->flush();

        $bien = new Bien();
        $bien->setSurface('75.00');
        $bien->setAdresseB('789 Boulevard Saint-Michel');
        $bien->setVilleB('Marseille');
        $bien->setCodePostalB(13001);
        $bien->setProprietaire($proprietaire);

        $this->entityManager->persist($bien);
        $this->entityManager->flush();

        $bienId = $bien->getIdBien();

        // Act - Update the bien
        $bien->setSurface('95.50');
        $bien->setVilleB('Nice');
        $bien->setCodePostalB(6000);

        $this->entityManager->flush();
        $this->entityManager->clear();

        // Retrieve updated bien
        $updatedBien = $this->entityManager->getRepository(Bien::class)->find($bienId);

        // Assert
        $this->assertNotNull($updatedBien);
        $this->assertEquals(95.50, (float) $updatedBien->getSurface());
        $this->assertSame('Nice', $updatedBien->getVilleB());
        $this->assertSame(6000, $updatedBien->getCodePostalB());
        // Address should remain unchanged
        $this->assertSame('789 Boulevard Saint-Michel', $updatedBien->getAdresseB());
    }

    /**
     * Test DELETE: A Bien entity can be deleted from database.
     */
    public function testDeleteBien(): void
    {
        // Arrange
        $proprietaire = new Proprietaire();
        $proprietaire->setNomP('Dubois');
        $proprietaire->setPrenomP('Pierre');
        $proprietaire->setEmailP('pierre.dubois@example.com');
        $proprietaire->setTelP(111222333);

        $this->entityManager->persist($proprietaire);
        $this->entityManager->flush();

        $bien = new Bien();
        $bien->setSurface('60.00');
        $bien->setAdresseB('321 Rue Victor Hugo');
        $bien->setVilleB('Toulouse');
        $bien->setCodePostalB(31000);
        $bien->setProprietaire($proprietaire);

        $this->entityManager->persist($bien);
        $this->entityManager->flush();

        $bienId = $bien->getIdBien();

        // Act - Delete the bien
        $this->entityManager->remove($bien);
        $this->entityManager->flush();
        $this->entityManager->clear();

        // Try to retrieve deleted bien
        $deletedBien = $this->entityManager->getRepository(Bien::class)->find($bienId);

        // Assert
        $this->assertNull($deletedBien);
    }

    /**
     * Test that Bien properties are correctly set and retrieved.
     */
    public function testBienPropertiesGettersAndSetters(): void
    {
        // Arrange
        $proprietaire = new Proprietaire();
        $proprietaire->setNomP('Leroy');
        $proprietaire->setPrenomP('Claire');
        $proprietaire->setEmailP('claire.leroy@example.com');
        $proprietaire->setTelP(444555666);

        $bien = new Bien();

        // Act
        $resultSurface = $bien->setSurface('150.75');
        $resultAdresse = $bien->setAdresseB('999 Place de la République');
        $resultVille = $bien->setVilleB('Bordeaux');
        $resultCodePostal = $bien->setCodePostalB(33000);
        $resultProprietaire = $bien->setProprietaire($proprietaire);

        // Assert - Test fluent interface
        $this->assertSame($bien, $resultSurface);
        $this->assertSame($bien, $resultAdresse);
        $this->assertSame($bien, $resultVille);
        $this->assertSame($bien, $resultCodePostal);
        $this->assertSame($bien, $resultProprietaire);

        // Assert - Test getters
        $this->assertSame('150.75', $bien->getSurface());
        $this->assertSame('999 Place de la République', $bien->getAdresseB());
        $this->assertSame('Bordeaux', $bien->getVilleB());
        $this->assertSame(33000, $bien->getCodePostalB());
        $this->assertSame($proprietaire, $bien->getProprietaire());
    }

    /**
     * Test that a Bien can be found by city.
     */
    public function testFindBienByCity(): void
    {
        // Arrange
        $proprietaire = new Proprietaire();
        $proprietaire->setNomP('Moreau');
        $proprietaire->setPrenomP('Luc');
        $proprietaire->setEmailP('luc.moreau@example.com');
        $proprietaire->setTelP(777888999);

        $this->entityManager->persist($proprietaire);
        $this->entityManager->flush();

        $bien1 = new Bien();
        $bien1->setSurface('80.00');
        $bien1->setAdresseB('10 Rue A');
        $bien1->setVilleB('Nantes');
        $bien1->setCodePostalB(44000);
        $bien1->setProprietaire($proprietaire);

        $bien2 = new Bien();
        $bien2->setSurface('90.00');
        $bien2->setAdresseB('20 Rue B');
        $bien2->setVilleB('Nantes');
        $bien2->setCodePostalB(44100);
        $bien2->setProprietaire($proprietaire);

        $this->entityManager->persist($bien1);
        $this->entityManager->persist($bien2);
        $this->entityManager->flush();
        $this->entityManager->clear();

        // Act
        $biensInNantes = $this->entityManager->getRepository(Bien::class)
            ->findBy(['villeB' => 'Nantes']);

        // Assert
        $this->assertCount(2, $biensInNantes);
        foreach ($biensInNantes as $bien) {
            $this->assertSame('Nantes', $bien->getVilleB());
        }
    }
}
