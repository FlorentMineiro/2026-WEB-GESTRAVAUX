<?php

namespace App\Tests\Entity;

use App\Entity\AvancementChantier;
use App\Entity\Chantier;
use App\Entity\Entrepreneur;
use PHPUnit\Framework\TestCase;

class AvancementChantierTest extends TestCase
{
    private AvancementChantier $avancement;

    protected function setUp(): void
    {
        // Préparation avant chaque test
        $this->avancement = new AvancementChantier();
    }

    public function testAvancementInitialisation(): void
    {
        // ✅ TEST: Vérifier que l'avancement est bien initialisé
        $this->assertNull($this->avancement->getIdAvancement());
        $this->assertEquals(0, $this->avancement->getPourcentage());
        $this->assertInstanceOf(\DateTime::class, $this->avancement->getDateMiseAJour());
    }

    public function testSetPourcentage(): void
    {
        // ✅ TEST: Mettre à jour le pourcentage
        $this->avancement->setPourcentage(50);
        $this->assertEquals(50, $this->avancement->getPourcentage());
    }

    public function testSetDescription(): void
    {
        // ✅ TEST: Ajouter une description
        $description = "Travaux en cours - Maçonnerie 50%";
        $this->avancement->setDescription($description);
        $this->assertEquals($description, $this->avancement->getDescription());
    }

    public function testSetStatut(): void
    {
        // ✅ TEST: Changer le statut
        $this->avancement->setStatut('Terminé');
        $this->assertEquals('Terminé', $this->avancement->getStatut());
    }

    public function testSetDateMiseAJour(): void
    {
        // ✅ TEST: Mettre à jour la date
        $date = new \DateTime('2026-04-15 14:30:00');
        $this->avancement->setDateMiseAJour($date);
        $this->assertEquals($date, $this->avancement->getDateMiseAJour());
    }

    public function testAddPhoto(): void
    {
        // ✅ TEST: Ajouter une photo
        $photo = new \App\Entity\PhotoAvancement();
        $this->avancement->addPhoto($photo);

        $this->assertTrue($this->avancement->getPhotos()->contains($photo));
        $this->assertEquals($this->avancement, $photo->getAvancement());
    }

    public function testAvancementProgressionValides(): void
    {
        // ✅ TEST: Vérifier les progressions valides
        $progressions = [0, 25, 50, 75, 100];

        foreach ($progressions as $progression) {
            $this->avancement->setPourcentage($progression);
            $this->assertEquals($progression, $this->avancement->getPourcentage());
        }
    }
}
