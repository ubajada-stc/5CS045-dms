<?php

namespace App\Repositories;

use App\Config\Database;
use App\Models\User;
use PDO;

class UserRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Create a new user in the database
     */
    public function create(User $user): ?User
    {
        $sql = "INSERT INTO users (guid, email, password_hash, full_name, phone, role, status) 
                VALUES (:guid, :email, :password_hash, :full_name, :phone, :role, :status)";

        try {
            $stmt = $this->db->prepare($sql);
            
            $guid = generateGuid();
            
            $stmt->execute([
                ':guid' => $guid,
                ':email' => $user->getEmail(),
                ':password_hash' => $user->getPasswordHash(),
                ':full_name' => $user->getFullName(),
                ':phone' => $user->getPhone(),
                ':role' => $user->getRole(),
                ':status' => $user->getStatus()
            ]);

            // Get the inserted ID and fetch the complete user
            $userId = $this->db->lastInsertId();
            return $this->findById($userId);

        } catch (\PDOException $e) {
            // Log error here in production
            error_log("Error creating user: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Find user by ID
     */
    public function findById(int $id): ?User
    {
        $sql = "SELECT * FROM users WHERE id = :id LIMIT 1";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);
            
            $data = $stmt->fetch();
            
            if ($data) {
                return User::fromArray($data);
            }
            
            return null;

        } catch (\PDOException $e) {
            error_log("Error finding user by ID: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Find user by GUID
     */
    public function findByGuid(string $guid): ?User
    {
        $sql = "SELECT * FROM users WHERE guid = :guid LIMIT 1";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':guid' => $guid]);
            
            $data = $stmt->fetch();
            
            if ($data) {
                return User::fromArray($data);
            }
            
            return null;

        } catch (\PDOException $e) {
            error_log("Error finding user by GUID: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Find user by email
     */
    public function findByEmail(string $email): ?User
    {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':email' => $email]);
            
            $data = $stmt->fetch();
            
            if ($data) {
                return User::fromArray($data);
            }
            
            return null;

        } catch (\PDOException $e) {
            error_log("Error finding user by email: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Get all users with optional role filter
     */
    public function findAll(?string $role = null): array
    {
        if ($role) {
            $sql = "SELECT * FROM users WHERE role = :role ORDER BY created_at DESC";
        } else {
            $sql = "SELECT * FROM users ORDER BY created_at DESC";
        }
        
        try {
            $stmt = $this->db->prepare($sql);
            
            if ($role) {
                $stmt->execute([':role' => $role]);
            } else {
                $stmt->execute();
            }
            
            $users = [];
            while ($data = $stmt->fetch()) {
                $users[] = User::fromArray($data);
            }
            
            return $users;

        } catch (\PDOException $e) {
            error_log("Error finding all users: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Update user
     */
    public function update(User $user): bool
    {
        $sql = "UPDATE users 
                SET email = :email, 
                    full_name = :full_name, 
                    phone = :phone, 
                    role = :role, 
                    status = :status 
                WHERE id = :id";

        try {
            $stmt = $this->db->prepare($sql);
            
            return $stmt->execute([
                ':email' => $user->getEmail(),
                ':full_name' => $user->getFullName(),
                ':phone' => $user->getPhone(),
                ':role' => $user->getRole(),
                ':status' => $user->getStatus(),
                ':id' => $user->getId()
            ]);

        } catch (\PDOException $e) {
            error_log("Error updating user: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete user (soft delete by changing status)
     */
    public function delete(int $id): bool
    {
        $sql = "UPDATE users SET status = 'inactive' WHERE id = :id";
        
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':id' => $id]);

        } catch (\PDOException $e) {
            error_log("Error deleting user: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if email already exists
     */
    public function emailExists(string $email): bool
    {
        $sql = "SELECT COUNT(*) as count FROM users WHERE email = :email";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':email' => $email]);
            
            $result = $stmt->fetch();
            return $result['count'] > 0;

        } catch (\PDOException $e) {
            error_log("Error checking email existence: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update user profile
     */
    public function updateProfile(int $userId, string $fullName, string $email, ?string $phone = null): bool
    {
        $sql = "UPDATE users
                SET full_name = :full_name,
                    email = :email,
                    phone = :phone,
                    updated_at = NOW()
                WHERE id = :user_id";

        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':full_name' => $fullName,
                ':email' => $email,
                ':phone' => $phone,
                ':user_id' => $userId
            ]);
        } catch (\PDOException $e) {
            error_log("Error updating profile: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update user password
     */
    public function updatePassword(int $userId, string $passwordHash): bool
    {
        $sql = "UPDATE users
                SET password_hash = :password_hash,
                    updated_at = NOW()
                WHERE id = :user_id";

        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':password_hash' => $passwordHash,
                ':user_id' => $userId
            ]);
        } catch (\PDOException $e) {
            error_log("Error updating password: " . $e->getMessage());
            return false;
        }
    }
}