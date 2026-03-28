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
    // GET /api/autocomplete?q=chick
    public function autocomplete()
    {
        $term    = trim($this->request->getGet('q') ?? '');
        $results = (new IngredientModel())->getUniqueNames($term);
        $names   = array_column($results, 'name');

        return $this->response->setJSON($names);
    }

    // FAVOURITE — toggle save/unsave a recipe
    // POST /api/favourite  body: recipe_id=5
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

    // NUTRITION — fetch from Spoonacular API server-side
    // GET /api/nutrition/5
    public function nutrition(int $recipeId)
    {
        $recipe = (new RecipeModel())->find($recipeId);

        if (! $recipe) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Recipe not found.']);
        }

        $apiKey = env('spoonacular.apiKey');

        if (! $apiKey || $apiKey === 'YOUR_API_KEY_HERE') {
            return $this->response->setJSON(['error' => 'API key not configured.']);
        }

        $url = 'https://api.spoonacular.com/recipes/complexSearch'
             . '?query='                . urlencode($recipe['title'])
             . '&addRecipeNutrition=true'
             . '&number=1'
             . '&apiKey='              . $apiKey;

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false || $httpCode !== 200) {
            return $this->response->setJSON(['error' => 'Could not fetch nutrition data.']);
        }

        $data      = json_decode($response, true);
        $nutrients = $data['results'][0]['nutrition']['nutrients'] ?? [];

        // Return only the nutrients we care about
        $wanted    = ['Calories', 'Protein', 'Fat', 'Carbohydrates', 'Fiber', 'Sugar', 'Sodium'];
        $filtered  = array_filter($nutrients, fn($n) => in_array($n['name'], $wanted));

        return $this->response->setJSON(array_values($filtered));
    }
}