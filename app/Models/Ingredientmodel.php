<?php

namespace App\Models;

use CodeIgniter\Model;

class IngredientModel extends Model
{
    protected $table         = 'ingredients';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['recipe_id', 'name', 'quantity', 'unit'];
    protected $useTimestamps = false;
    protected $skipValidation = true;

    /** Suggestions for /api/autocomplete (rows must include a `name` column). */
    public function getUniqueNames(string $term): array
    {
        $term = trim($term);
        if ($term === '') {
            return [];
        }

        return $this->builder()
            ->select('name')
            ->distinct()
            ->like('name', $term)
            ->orderBy('name', 'ASC')
            ->limit(20)
            ->get()
            ->getResultArray();
    }

    /** All ingredient rows for one recipe (used on view/edit). */
    public function getForRecipe(int $recipeId): array
    {
        return $this->where('recipe_id', $recipeId)
            ->orderBy('id', 'ASC')
            ->findAll();
    }

    /** Remove all ingredients before re-saving on edit. */
    public function deleteForRecipe(int $recipeId): void
    {
        $this->where('recipe_id', $recipeId)->delete();
    }
}