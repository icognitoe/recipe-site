<?php

namespace App\Models;

use CodeIgniter\Model;

class FavouriteModel extends Model
{
    protected $table         = 'favourites';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['user_id', 'recipe_id'];

    //Check if a user has already favourited a recipe 
    public function isFavourited(int $userId, int $recipeId): bool
    {
        return $this->where(['user_id' => $userId, 'recipe_id' => $recipeId])
            ->countAllResults() > 0;
    }

    //Get all favourited recipes for a user (with recipe details)
    public function getFavouritesForUser(int $userId): array
    {
        return $this->db->table('favourites f')
            ->select('r.id, r.title, r.image, r.prep_time, r.cook_time, c.name AS category_name')
            ->join('recipes r', 'r.id = f.recipe_id')
            ->join('categories c', 'c.id = r.category_id')
            ->where('f.user_id', $userId)
            ->get()
            ->getResultArray();
    }
}