<?php

namespace App\Models;

class User
{
    private $id;
    private $guid;
    private $email;
    private $passwordHash;
    private $fullName;
    private $phone;
    private $role;
    private $status;
    private $createdAt;
    private $updatedAt;

    // Empty constructor
    public function __construct() {}

    // Getters
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getGuid(): ?string
    {
        return $this->guid;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getPasswordHash(): ?string
    {
        return $this->passwordHash;
    }

    public function getFullName(): ?string
    {
        return $this->fullName;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?string
    {
        return $this->updatedAt;
    }

    // Setters
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setGuid(string $guid): void
    {
        $this->guid = $guid;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function setPasswordHash(string $passwordHash): void
    {
        $this->passwordHash = $passwordHash;
    }

    public function setFullName(string $fullName): void
    {
        $this->fullName = $fullName;
    }

    public function setPhone(string $phone): void
    {
        $this->phone = $phone;
    }

    public function setRole(string $role): void
    {
        $this->role = $role;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function setCreatedAt(string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public function setUpdatedAt(string $updatedAt): void
    {
        $this->updatedAt = $updatedAt;
    }

    // Factory Methods
    
    /**
     * Create a new User instance for registration
     */
    public static function create(
        string $email,
        string $fullName,
        string $phone,
        string $role,
        string $passwordHash
    ): self {
        $user = new self();
        $user->setEmail($email);
        $user->setFullName($fullName);
        $user->setPhone($phone);
        $user->setRole($role);
        $user->setPasswordHash($passwordHash);
        $user->setStatus('active');
        return $user;
    }

    /**
     * Create a User instance from database row
     */
    public static function fromArray(array $data): self
    {
        $user = new self();
        
        if (isset($data['id'])) {
            $user->setId($data['id']);
        }
        
        if (isset($data['guid'])) {
            $user->setGuid($data['guid']);
        }
        
        if (isset($data['email'])) {
            $user->setEmail($data['email']);
        }
        
        if (isset($data['full_name'])) {
            $user->setFullName($data['full_name']);
        }
        
        if (isset($data['phone'])) {
            $user->setPhone($data['phone']);
        }
        
        if (isset($data['role'])) {
            $user->setRole($data['role']);
        }
        
        if (isset($data['password_hash'])) {
            $user->setPasswordHash($data['password_hash']);
        }
        
        if (isset($data['status'])) {
            $user->setStatus($data['status']);
        }
        
        if (isset($data['created_at'])) {
            $user->setCreatedAt($data['created_at']);
        }
        
        if (isset($data['updated_at'])) {
            $user->setUpdatedAt($data['updated_at']);
        }
        
        return $user;
    }

    // Helper methods
    
    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function isDriver(): bool
    {
        return $this->role === 'driver';
    }

    public function isDispatcher(): bool
    {
        return $this->role === 'dispatcher';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}