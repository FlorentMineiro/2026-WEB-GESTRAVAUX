<?php

namespace App\Tests;

use Doctrine\ORM\Tools\SchemaTool;

trait DatabaseTestTrait
{
    protected function initDatabase(): void
    {
        $entityManager = $this->entityManager ?? $this->getContainer()->get('doctrine')->getManager();
        
        $metadatas = $entityManager->getMetadataFactory()->getAllMetadata();
        $schemaTool = new SchemaTool($entityManager);
        
        // Drop and create schema
        $schemaTool->dropSchema($metadatas);
        $schemaTool->createSchema($metadatas);
    }
}
