<?php

namespace App\Controllers;

use App\Models\RecipeModel;
use App\Models\FavouriteModel;
use App\Models\IngredientModel;

class ApiController extends BaseController
{
    // SEARCH — called by the live search bar as user types
    // GET /api/search?q=pasta
    public function search()
    {
        $term = trim($this->request->getGet('q') ?? '');

        if (strlen($term) < 2) {
            return $this->response->setJSON([]);
        }

        $results = (new RecipeModel())->search($term);

        // Add image URLs so JS can render thumbnails
        foreach ($results as &$r) {
            $r['image_url'] = $r['image']
                ? base_url('uploads/' . $r['image'])
                : base_url('assets/img/placeholder.jpg');
        }

        return $this->response->setJSON($results);
    }

    // AUTOCOMPLETE — ingredient name suggestions as user types
    public function autocomplete()
    {
        $term    = trim($this->request->getGet('q') ?? '');
        $results = (new IngredientModel())->getUniqueNames($term);
        $names   = array_column($results, 'name');

        return $this->response->setJSON($names);
    }

    // FAVOURITE — toggle save/unsave a recipe
    public function favourite()
    {
        // Must be logged in
        if (! session()->get('user_id')) {
            return $this->response
                ->setStatusCode(401)
                ->setJSON(['error' => 'Please log in to save recipes.']);
        }

        $userId   = (int) session()->get('user_id');
        $recipeId = (int) $this->request->getPost('recipe_id');

        if (! $recipeId) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON(['error' => 'No recipe specified.']);
        }

        $model    = new FavouriteModel();
        $existing = $model->where(['user_id' => $userId, 'recipe_id' => $recipeId])->first();

        if ($existing) {
            $model->delete($existing['id']);
            return $this->response->setJSON(['status' => 'removed', 'message' => 'Removed from favourites']);
        }

        $model->insert(['user_id' => $userId, 'recipe_id' => $recipeId]);
        return $this->response->setJSON(['status' => 'saved', 'message' => 'Saved to favourites']);
    }

    
}