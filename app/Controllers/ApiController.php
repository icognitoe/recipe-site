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

    /**
     * Nutrition estimates from Spoonacular (server-side proxy; key stays off the client).
     * GET /api/nutrition/{recipeId}
     */
    public function nutrition(int $recipeId)
    {
        $recipe = (new RecipeModel())->find($recipeId);

        if (! $recipe) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Recipe not found.']);
        }

        $apiKey = env('spoonacular.apiKey', '');
        if (is_string($apiKey)) {
            $apiKey = trim($apiKey, " \t\n\r\0\x0B'\"");
        }

        if ($apiKey === '' || strcasecmp($apiKey, 'YOUR_API_KEY_HERE') === 0) {
            return $this->response->setJSON([
                'error' => 'Spoonacular API key is not set. Add spoonacular.apiKey to the .env file in the project root (see env file for an example).',
            ]);
        }

        $query = urlencode((string) $recipe['title']);
        $url   = 'https://api.spoonacular.com/recipes/complexSearch'
            . '?query=' . $query
            . '&addRecipeNutrition=true'
            . '&number=1'
            . '&apiKey=' . urlencode($apiKey);

        $verifySsl = filter_var(env('spoonacular.verifySSL', 'true'), FILTER_VALIDATE_BOOLEAN);

        $ch = curl_init($url);
        if ($ch === false) {
            return $this->response->setJSON(['error' => 'Could not start HTTP request.']);
        }

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 20,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYPEER => $verifySsl,
        ]);

        $response = curl_exec($ch);
        $curlErr  = curl_error($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false || $response === '') {
            return $this->response->setJSON([
                'error' => 'Could not reach nutrition service.' . ($curlErr !== '' ? ' (' . $curlErr . ')' : ''),
            ]);
        }

        $data = json_decode($response, true);
        if (! is_array($data)) {
            return $this->response->setJSON(['error' => 'Invalid response from nutrition service.']);
        }

        if ($httpCode === 401 || $httpCode === 403) {
            return $this->response->setJSON(['error' => 'Nutrition API rejected the request (check your API key).']);
        }

        if ($httpCode !== 200) {
            $msg = $data['message'] ?? $data['status'] ?? 'HTTP ' . $httpCode;

            return $this->response->setJSON(['error' => 'Nutrition service error: ' . $msg]);
        }

        $results = $data['results'] ?? [];
        if ($results === []) {
            return $this->response->setJSON([
                'error' => 'No matching recipe was found for nutrition data. Try a clearer recipe title.',
            ]);
        }

        $nutrients = $results[0]['nutrition']['nutrients'] ?? [];
        if ($nutrients === []) {
            return $this->response->setJSON(['error' => 'No nutrient breakdown returned for this recipe.']);
        }

        $wanted = ['Calories', 'Protein', 'Fat', 'Carbohydrates', 'Fiber', 'Sugar', 'Sodium'];
        $filtered = array_values(array_filter(
            $nutrients,
            static fn ($n) => is_array($n) && isset($n['name']) && in_array($n['name'], $wanted, true)
        ));

        return $this->response->setJSON($filtered);
    }
}