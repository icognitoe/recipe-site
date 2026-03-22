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
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    //Get a single recipe with its author and category name 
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

    //Get all recipes with author + category, newest first 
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

    //Get recipes by a specific user 
    public function getByUser(int $userId): array
    {
        return $this->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    //Live search used by the Ajax search endpoint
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

    //Filter by category 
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