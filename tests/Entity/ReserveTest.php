<?php

namespace App\Tests\Entity;

use App\Entity\Reserve;
use PHPUnit\Framework\TestCase;

class ReserveTest extends TestCase
{
    private Reserve $reserve;

    protected function setUp(): void
    {
        $this->reserve = new Reserve();
    }

    public function testReserveInitialisation(): void
    {
        // ✅ TEST: La réserve est bien initialisée
        $this->assertNull($this->reserve->getIdReserve());
        $this->assertEquals('Mineure', $this->reserve->getGravite());
        $this->assertEquals('Ouverte', $this->reserve->getStatut());
        $this->assertInstanceOf(\DateTime::class, $this->reserve->getDateCreation());
    }

    public function testSetTitre(): void
    {
        // ✅ TEST: Mettre un titre
        $titre = 'Fissure plafond';
        $this->reserve->setTitre($titre);
        $this->assertEquals($titre, $this->reserve->getTitre());
    }

    public function testSetDescription(): void
    {
        // ✅ TEST: Mettre une description
        $description = 'Fissure de 2cm dans le plafond du salon';
        $this->reserve->setDescription($description);
        $this->assertEquals($description, $this->reserve->getDescription());
    }

    public function testSetGraviteValides(): void
    {
        // ✅ TEST: Vérifier les niveaux de gravité valides
        $gravites = ['Mineure', 'Moyenne', 'Grave'];

        foreach ($gravites as $gravite) {
            $this->reserve->setGravite($gravite);
            $this->assertEquals($gravite, $this->reserve->getGravite());
        }
    }

    public function testSetStatutValides(): void
    {
        // ✅ TEST: Vérifier les statuts valides
        $statuts = ['Ouverte', 'En cours', 'Fermée'];

        foreach ($statuts as $statut) {
            $this->reserve->setStatut($statut);
            $this->assertEquals($statut, $this->reserve->getStatut());
        }
    }

    public function testReserveComplete(): void
    {
        // ✅ TEST: Créer une réserve complète
        $this->reserve->setTitre('Défaut peinture');
        $this->reserve->setDescription('Peinture écaillée sur 1m²');
        $this->reserve->setGravite('Moyenne');
        $this->reserve->setStatut('Ouverte');

        $this->assertEquals('Défaut peinture', $this->reserve->getTitre());
        $this->assertEquals('Peinture écaillée sur 1m²', $this->reserve->getDescription());
        $this->assertEquals('Moyenne', $this->reserve->getGravite());
        $this->assertEquals('Ouverte', $this->reserve->getStatut());
    }
}
