<?php

namespace App\Models;

use CodeIgniter\Model;

class RecipeModel extends Model
{
    protected $table         = 'recipes';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'user_id', 'category_id', 'title', 'description',
        'instructions', 'image', 'prep_time', 'cook_time', 'servings'
    ];

    // Let the DB handle created_at via DEFAULT CURRENT_TIMESTAMP
    protected $useTimestamps  = false;
    protected $skipValidation = true;

    public function getWithDetails(int $id): ?array
    {
        return $this->db->table('recipes r')
            ->select('r.*, u.username, c.name AS category_name')
            ->join('users u', 'u.id = r.user_id')
            ->join('categories c', 'c.id = r.category_id')
            ->where('r.id', $id)
            ->get()
            ->getRowArray();
    }

    public function getAllWithDetails(): array
    {
        return $this->db->table('recipes r')
            ->select('r.*, u.username, c.name AS category_name')
            ->join('users u', 'u.id = r.user_id')
            ->join('categories c', 'c.id = r.category_id')
            ->orderBy('r.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getByUser(int $userId): array
    {
        return $this->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    public function search(string $term): array
    {
        return $this->db->table('recipes r')
            ->select('r.id, r.title, r.image, c.name AS category_name')
            ->join('categories c', 'c.id = r.category_id')
            ->like('r.title', $term)
            ->orLike('r.description', $term)
            ->limit(8)
            ->get()
            ->getResultArray();
    }

    public function getByCategory(int $categoryId): array
    {
        return $this->db->table('recipes r')
            ->select('r.*, u.username, c.name AS category_name')
            ->join('users u', 'u.id = r.user_id')
            ->join('categories c', 'c.id = r.category_id')
            ->where('r.category_id', $categoryId)
            ->orderBy('r.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }
}