<?php

namespace App\Tests\Entity;

use App\Entity\Utilisateur;
use PHPUnit\Framework\TestCase;

class UtilisateurTest extends TestCase
{
    /**
     * Test that a Utilisateur entity can be created and retrieved with its email and hashed password.
     */
    public function testUtilisateurCanBeCreatedAndRetrievedWithEmailAndHashedPassword(): void
    {
        // Arrange
        $email = 'test@example.com';
        $hashedPassword = '$2y$13$hashedpassword123';

        // Act
        $utilisateur = new Utilisateur();
        $utilisateur->setEmail($email);
        $utilisateur->setPassword($hashedPassword);

        // Assert
        $this->assertSame($email, $utilisateur->getEmail());
        $this->assertSame($hashedPassword, $utilisateur->getPassword());
        $this->assertSame($email, $utilisateur->getUserIdentifier());
    }

    /**
     * Test that the getRoles() method correctly returns the user's roles.
     */
    public function testGetRolesReturnsUserRolesWithDefaultRoleUser(): void
    {
        // Arrange
        $utilisateur = new Utilisateur();

        // Act - Test default behavior (should always include ROLE_USER)
        $roles = $utilisateur->getRoles();

        // Assert
        $this->assertContains('ROLE_USER', $roles);
        $this->assertCount(1, $roles);
    }

    /**
     * Test that custom roles are properly returned along with the default ROLE_USER.
     */
    public function testGetRolesReturnsCustomRolesWithDefaultRoleUser(): void
    {
        // Arrange
        $utilisateur = new Utilisateur();
        $customRoles = ['ROLE_ADMIN', 'ROLE_MANAGER'];

        // Act
        $utilisateur->setRoles($customRoles);
        $roles = $utilisateur->getRoles();

        // Assert
        $this->assertContains('ROLE_USER', $roles);
        $this->assertContains('ROLE_ADMIN', $roles);
        $this->assertContains('ROLE_MANAGER', $roles);
        $this->assertCount(3, $roles);
    }

    /**
     * Test that duplicate roles are removed by getRoles().
     */
    public function testGetRolesRemovesDuplicateRoles(): void
    {
        // Arrange
        $utilisateur = new Utilisateur();
        $rolesWithDuplicates = ['ROLE_ADMIN', 'ROLE_USER', 'ROLE_ADMIN'];

        // Act
        $utilisateur->setRoles($rolesWithDuplicates);
        $roles = $utilisateur->getRoles();

        // Assert
        $this->assertContains('ROLE_USER', $roles);
        $this->assertContains('ROLE_ADMIN', $roles);
        $this->assertCount(2, $roles); // Should contain only unique roles
    }

    /**
     * Test that setRoles correctly updates the user's roles.
     */
    public function testSetRolesUpdatesUserRoles(): void
    {
        // Arrange
        $utilisateur = new Utilisateur();
        $newRoles = ['ROLE_EDITOR', 'ROLE_CONTRIBUTOR'];

        // Act
        $result = $utilisateur->setRoles($newRoles);

        // Assert
        $this->assertSame($utilisateur, $result); // Test fluent interface
        $roles = $utilisateur->getRoles();
        $this->assertContains('ROLE_EDITOR', $roles);
        $this->assertContains('ROLE_CONTRIBUTOR', $roles);
        $this->assertContains('ROLE_USER', $roles);
    }

    /**
     * Test that an empty roles array still returns ROLE_USER.
     */
    public function testEmptyRolesArrayStillReturnsRoleUser(): void
    {
        // Arrange
        $utilisateur = new Utilisateur();

        // Act
        $utilisateur->setRoles([]);
        $roles = $utilisateur->getRoles();

        // Assert
        $this->assertContains('ROLE_USER', $roles);
        $this->assertCount(1, $roles);
    }

    /**
     * Test that the ID is initially null for a new entity.
     */
    public function testIdIsInitiallyNull(): void
    {
        // Arrange & Act
        $utilisateur = new Utilisateur();

        // Assert
        $this->assertNull($utilisateur->getId());
    }

    /**
     * Test the fluent interface for setEmail.
     */
    public function testSetEmailReturnsUtilisateurInstance(): void
    {
        // Arrange
        $utilisateur = new Utilisateur();

        // Act
        $result = $utilisateur->setEmail('fluent@example.com');

        // Assert
        $this->assertSame($utilisateur, $result);
    }

    /**
     * Test the fluent interface for setPassword.
     */
    public function testSetPasswordReturnsUtilisateurInstance(): void
    {
        // Arrange
        $utilisateur = new Utilisateur();

        // Act
        $result = $utilisateur->setPassword('hashedpassword');

        // Assert
        $this->assertSame($utilisateur, $result);
    }
}
