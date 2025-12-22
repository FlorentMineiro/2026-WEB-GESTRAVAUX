<?php

namespace App\Tests\Entity;

use App\Entity\Bien;
use App\Entity\Chantier;
use App\Entity\Documents;
use App\Entity\Inspecteur;
use App\Entity\Proprietaire;
use App\Tests\DatabaseTestTrait;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class ChantierTest extends KernelTestCase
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
        $connection->executeStatement('DELETE FROM chantier');
        $connection->executeStatement('DELETE FROM documents');
        $connection->executeStatement('DELETE FROM bien');
        $connection->executeStatement('DELETE FROM proprietaire');
        $connection->executeStatement('DELETE FROM inspecteur');
    }

    /**
     * Helper method to create required entities for Chantier tests.
     */
    private function createRequiredEntities(): array
    {
        $proprietaire = new Proprietaire();
        $proprietaire->setNomP('Dupont');
        $proprietaire->setPrenomP('Jean');
        $proprietaire->setEmailP('jean.dupont@example.com');
        $proprietaire->setTelP(123456789);

        $this->entityManager->persist($proprietaire);

        $bien = new Bien();
        $bien->setSurface('100.00');
        $bien->setAdresseB('10 Rue Test');
        $bien->setVilleB('Paris');
        $bien->setCodePostalB(75001);
        $bien->setProprietaire($proprietaire);

        $this->entityManager->persist($bien);

        $inspecteur = new Inspecteur();
        $inspecteur->setNomI('Martin');
        $inspecteur->setPrenomI('Sophie');
        $inspecteur->setEmailI('sophie.martin@example.com');
        $inspecteur->setTelI(987654321);

        $this->entityManager->persist($inspecteur);

        $documents = new Documents();
        $documents->setNomFichier('plan.pdf');
        $documents->setTypeFichier('PDF');
        $documents->setDateUpload(new \DateTime('2024-01-01'));
        $documents->setCheminStockage('/uploads/plan.pdf');
        $documents->setInspecteur($inspecteur);

        $this->entityManager->persist($documents);

        $this->entityManager->flush();

        return [
            'proprietaire' => $proprietaire,
            'bien' => $bien,
            'inspecteur' => $inspecteur,
            'documents' => $documents,
        ];
    }

    /**
     * Test CREATE: A Chantier entity can be created and persisted to database.
     */
    public function testCreateChantier(): void
    {
        // Arrange
        $entities = $this->createRequiredEntities();

        $chantier = new Chantier();
        $chantier->setDateCreation(new \DateTime('2024-06-15'));
        $chantier->setEstTermine(false);
        $chantier->setProprietaire($entities['proprietaire']);
        $chantier->setBien($entities['bien']);
        $chantier->setInspecteur($entities['inspecteur']);
        $chantier->setDocuments($entities['documents']);

        // Act
        $this->entityManager->persist($chantier);
        $this->entityManager->flush();

        // Assert
        $this->assertNotNull($chantier->getIdChantier());
        $this->assertIsInt($chantier->getIdChantier());
    }

    /**
     * Test READ: A Chantier entity can be retrieved from database.
     */
    public function testReadChantier(): void
    {
        // Arrange
        $entities = $this->createRequiredEntities();

        $dateCreation = new \DateTime('2024-03-20');
        $chantier = new Chantier();
        $chantier->setDateCreation($dateCreation);
        $chantier->setEstTermine(false);
        $chantier->setProprietaire($entities['proprietaire']);
        $chantier->setBien($entities['bien']);
        $chantier->setInspecteur($entities['inspecteur']);
        $chantier->setDocuments($entities['documents']);

        $this->entityManager->persist($chantier);
        $this->entityManager->flush();

        $chantierId = $chantier->getIdChantier();

        // Clear entity manager to force fresh query
        $this->entityManager->clear();

        // Act
        $retrievedChantier = $this->entityManager->getRepository(Chantier::class)->find($chantierId);

        // Assert
        $this->assertNotNull($retrievedChantier);
        $this->assertEquals($dateCreation->format('Y-m-d'), $retrievedChantier->getDateCreation()->format('Y-m-d'));
        $this->assertFalse($retrievedChantier->isEstTermine());
        $this->assertNotNull($retrievedChantier->getProprietaire());
        $this->assertSame('Dupont', $retrievedChantier->getProprietaire()->getNomP());
        $this->assertNotNull($retrievedChantier->getBien());
        $this->assertSame('Paris', $retrievedChantier->getBien()->getVilleB());
        $this->assertNotNull($retrievedChantier->getInspecteur());
        $this->assertSame('Martin', $retrievedChantier->getInspecteur()->getNomI());
        $this->assertNotNull($retrievedChantier->getDocuments());
        $this->assertInstanceOf(Documents::class, $retrievedChantier->getDocuments());
        $this->assertSame('plan.pdf', $retrievedChantier->getDocuments()->getNomFichier());
    }

    /**
     * Test UPDATE: A Chantier entity can be updated.
     */
    public function testUpdateChantier(): void
    {
        // Arrange
        $entities = $this->createRequiredEntities();

        $chantier = new Chantier();
        $chantier->setDateCreation(new \DateTime('2024-01-15'));
        $chantier->setEstTermine(false);
        $chantier->setProprietaire($entities['proprietaire']);
        $chantier->setBien($entities['bien']);
        $chantier->setInspecteur($entities['inspecteur']);
        $chantier->setDocuments($entities['documents']);

        $this->entityManager->persist($chantier);
        $this->entityManager->flush();

        $chantierId = $chantier->getIdChantier();

        // Act - Update the chantier
        $newDate = new \DateTime('2024-12-31');
        $chantier->setDateCreation($newDate);
        $chantier->setEstTermine(true);

        $this->entityManager->flush();
        $this->entityManager->clear();

        // Retrieve updated chantier
        $updatedChantier = $this->entityManager->getRepository(Chantier::class)->find($chantierId);

        // Assert
        $this->assertNotNull($updatedChantier);
        $this->assertEquals($newDate->format('Y-m-d'), $updatedChantier->getDateCreation()->format('Y-m-d'));
        $this->assertTrue($updatedChantier->isEstTermine());
    }

    /**
     * Test DELETE: A Chantier entity can be deleted from database.
     */
    public function testDeleteChantier(): void
    {
        // Arrange
        $entities = $this->createRequiredEntities();

        $chantier = new Chantier();
        $chantier->setDateCreation(new \DateTime('2024-05-10'));
        $chantier->setEstTermine(false);
        $chantier->setProprietaire($entities['proprietaire']);
        $chantier->setBien($entities['bien']);
        $chantier->setInspecteur($entities['inspecteur']);
        $chantier->setDocuments($entities['documents']);

        $this->entityManager->persist($chantier);
        $this->entityManager->flush();

        $chantierId = $chantier->getIdChantier();

        // Act - Delete the chantier
        $this->entityManager->remove($chantier);
        $this->entityManager->flush();
        $this->entityManager->clear();

        // Try to retrieve deleted chantier
        $deletedChantier = $this->entityManager->getRepository(Chantier::class)->find($chantierId);

        // Assert
        $this->assertNull($deletedChantier);
    }

    /**
     * Test that Chantier properties are correctly set and retrieved.
     */
    public function testChantierPropertiesGettersAndSetters(): void
    {
        // Arrange
        $entities = $this->createRequiredEntities();
        $chantier = new Chantier();
        $dateCreation = new \DateTime('2024-08-25');

        // Act
        $resultDateCreation = $chantier->setDateCreation($dateCreation);
        $resultEstTermine = $chantier->setEstTermine(true);
        $resultProprietaire = $chantier->setProprietaire($entities['proprietaire']);
        $resultBien = $chantier->setBien($entities['bien']);
        $resultInspecteur = $chantier->setInspecteur($entities['inspecteur']);
        $resultDocuments = $chantier->setDocuments($entities['documents']);

        // Assert - Test fluent interface
        $this->assertSame($chantier, $resultDateCreation);
        $this->assertSame($chantier, $resultEstTermine);
        $this->assertSame($chantier, $resultProprietaire);
        $this->assertSame($chantier, $resultBien);
        $this->assertSame($chantier, $resultInspecteur);
        $this->assertSame($chantier, $resultDocuments);

        // Assert - Test getters
        $this->assertEquals($dateCreation, $chantier->getDateCreation());
        $this->assertTrue($chantier->isEstTermine());
        $this->assertSame($entities['proprietaire'], $chantier->getProprietaire());
        $this->assertSame($entities['bien'], $chantier->getBien());
        $this->assertSame($entities['inspecteur'], $chantier->getInspecteur());
        $this->assertInstanceOf(Documents::class, $chantier->getDocuments());
        $this->assertSame($entities['documents'], $chantier->getDocuments());
    }

    /**
     * Test that Chantier can be queried by status (estTermine).
     */
    public function testFindChantierByStatus(): void
    {
        // Arrange
        $entities = $this->createRequiredEntities();

        $chantier1 = new Chantier();
        $chantier1->setDateCreation(new \DateTime('2024-01-01'));
        $chantier1->setEstTermine(false);
        $chantier1->setProprietaire($entities['proprietaire']);
        $chantier1->setBien($entities['bien']);
        $chantier1->setInspecteur($entities['inspecteur']);
        $chantier1->setDocuments($entities['documents']);

        $chantier2 = new Chantier();
        $chantier2->setDateCreation(new \DateTime('2024-02-01'));
        $chantier2->setEstTermine(true);
        $chantier2->setProprietaire($entities['proprietaire']);
        $chantier2->setBien($entities['bien']);
        $chantier2->setInspecteur($entities['inspecteur']);
        $chantier2->setDocuments($entities['documents']);

        $this->entityManager->persist($chantier1);
        $this->entityManager->persist($chantier2);
        $this->entityManager->flush();
        $this->entityManager->clear();

        // Act - Find ongoing chantiers
        $ongoingChantiers = $this->entityManager->getRepository(Chantier::class)
            ->findBy(['estTermine' => false]);

        // Assert
        $this->assertCount(1, $ongoingChantiers);
        $this->assertFalse($ongoingChantiers[0]->isEstTermine());
    }

    /**
     * Test that multiple chantiers can be associated with the same bien.
     */
    public function testMultipleChantiersForSameBien(): void
    {
        // Arrange
        $entities = $this->createRequiredEntities();

        $chantier1 = new Chantier();
        $chantier1->setDateCreation(new \DateTime('2024-01-01'));
        $chantier1->setEstTermine(false);
        $chantier1->setProprietaire($entities['proprietaire']);
        $chantier1->setBien($entities['bien']);
        $chantier1->setInspecteur($entities['inspecteur']);
        $chantier1->setDocuments($entities['documents']);

        $chantier2 = new Chantier();
        $chantier2->setDateCreation(new \DateTime('2024-06-01'));
        $chantier2->setEstTermine(false);
        $chantier2->setProprietaire($entities['proprietaire']);
        $chantier2->setBien($entities['bien']);
        $chantier2->setInspecteur($entities['inspecteur']);
        $chantier2->setDocuments($entities['documents']);

        $this->entityManager->persist($chantier1);
        $this->entityManager->persist($chantier2);
        $this->entityManager->flush();
        $this->entityManager->clear();

        // Act
        $chantiersForBien = $this->entityManager->getRepository(Chantier::class)
            ->findBy(['bien' => $entities['bien']->getIdBien()]);

        // Assert
        $this->assertCount(2, $chantiersForBien);
    }
}
