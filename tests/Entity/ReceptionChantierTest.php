<?php

namespace App\Tests\Entity;

use App\Entity\ReceptionChantier;
use App\Entity\Reserve;
use PHPUnit\Framework\TestCase;

class ReceptionChantierTest extends TestCase
{
    private ReceptionChantier $reception;

    protected function setUp(): void
    {
        $this->reception = new ReceptionChantier();
    }

    public function testReceptionInitialisation(): void
    {
        // ✅ TEST: La réception est bien initialisée
        $this->assertNull($this->reception->getIdReception());
        $this->assertEquals('En attente', $this->reception->getStatut());
        $this->assertInstanceOf(\DateTime::class, $this->reception->getDateReception());
        $this->assertEquals(0, $this->reception->getReserves()->count());
    }

    public function testSetStatut(): void
    {
        // ✅ TEST: Changer le statut
        $this->reception->setStatut('Validée');
        $this->assertEquals('Validée', $this->reception->getStatut());
    }

    public function testAddReserve(): void
    {
        // ✅ TEST: Ajouter une réserve
        $reserve = new Reserve();
        $reserve->setTitre('Finition murale');
        $reserve->setDescription('Présence de fissures');

        $this->reception->addReserve($reserve);

        $this->assertTrue($this->reception->getReserves()->contains($reserve));
        $this->assertEquals($this->reception, $reserve->getReception());
    }

    public function testSetSignatureBase64(): void
    {
        // ✅ TEST: Ajouter une signature
        $signature = 'data:image/png;base64,iVBORw0KGgoAAAANS...';
        $this->reception->setSignatureBase64($signature);
        $this->assertEquals($signature, $this->reception->getSignatureBase64());
    }

    public function testSetValidationDate(): void
    {
        // ✅ TEST: Mettre à jour la date de validation
        $date = new \DateTime('2026-04-15 15:00:00');
        $this->reception->setValidationDate($date);
        $this->assertEquals($date, $this->reception->getValidationDate());
    }

    public function testAjouterMultiplesReserves(): void
    {
        // ✅ TEST: Ajouter plusieurs réserves
        $reserve1 = new Reserve();
        $reserve1->setTitre('Réserve 1');

        $reserve2 = new Reserve();
        $reserve2->setTitre('Réserve 2');

        $this->reception->addReserve($reserve1);
        $this->reception->addReserve($reserve2);

        $this->assertEquals(2, $this->reception->getReserves()->count());
    }
}
