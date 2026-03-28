<?php

namespace App\Controllers;

use App\Models\RecipeModel;
use App\Models\IngredientModel;
use App\Models\CategoryModel;
use App\Models\FavouriteModel;

class RecipeController extends BaseController
{
    // ── Redirect if not logged in ─────────────────────────────────
    private function requireLogin()
    {
        if (! session()->get('logged_in')) {
            session()->setFlashdata('error', 'Please log in first.');
            return redirect()->to(base_url('user/login'));
        }
        return null;
    }

    // ────────────────────────────────────────────────────────────
    // INDEX — browse all recipes
    // ────────────────────────────────────────────────────────────
    public function index()
    {
        $recipeModel   = new RecipeModel();
        $categoryModel = new CategoryModel();
        $categoryId    = $this->request->getGet('category');

        $data = [
            'title'             => 'All Recipes',
            'categories'        => $categoryModel->findAll(),
            'recipes'           => $categoryId
                                    ? $recipeModel->getByCategory((int) $categoryId)
                                    : $recipeModel->getAllWithDetails(),
            'selected_category' => $categoryId,
        ];

        return view('recipe/index', $data);
    }

    // ────────────────────────────────────────────────────────────
    // VIEW — single recipe
    // ────────────────────────────────────────────────────────────
    public function view(int $id)
    {
        $recipe = (new RecipeModel())->getWithDetails($id);

        if (! $recipe) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Recipe #$id not found.");
        }

        $userId      = session()->get('user_id');
        $isFavourite = $userId
            ? (new FavouriteModel())->isFavourited($userId, $id)
            : false;

        $data = [
            'title'       => $recipe['title'],
            'recipe'      => $recipe,
            'ingredients' => (new IngredientModel())->getForRecipe($id),
            'isFavourite' => $isFavourite,
        ];

        return view('recipe/view', $data);
    }

    // ────────────────────────────────────────────────────────────
    // ADD
    // ────────────────────────────────────────────────────────────
    public function add()
    {
        if ($redirect = $this->requireLogin()) return $redirect;

        $data = [
            'title'      => 'Add a Recipe',
            'categories' => (new CategoryModel())->findAll(),
            'errors'     => [],
        ];

        if ($this->request->getMethod() === 'post') {

            $rules = [
                'title'        => 'required|min_length[3]|max_length[150]',
                'category_id'  => 'required|integer',
                'instructions' => 'required|min_length[10]',
                'prep_time'    => 'required|integer|greater_than[0]',
                'cook_time'    => 'required|integer|greater_than[0]',
                'servings'     => 'required|integer|greater_than[0]',
            ];

            if (! $this->validate($rules)) {
                $data['errors'] = $this->validator->getErrors();
                return view('recipe/add', $data);
            }

            $imageName   = $this->handleImageUpload();
            $recipeModel = new RecipeModel();

            $recipeId = $recipeModel->insert([
                'user_id'      => session()->get('user_id'),
                'category_id'  => $this->request->getPost('category_id'),
                'title'        => $this->request->getPost('title'),
                'description'  => $this->request->getPost('description'),
                'instructions' => $this->request->getPost('instructions'),
                'prep_time'    => $this->request->getPost('prep_time'),
                'cook_time'    => $this->request->getPost('cook_time'),
                'servings'     => $this->request->getPost('servings'),
                'image'        => $imageName,
            ]);

            $this->saveIngredients($recipeId);

            session()->setFlashdata('success', 'Recipe added successfully!');
            return redirect()->to(base_url('recipe/' . $recipeId));
        }

        return view('recipe/add', $data);
    }

    // ────────────────────────────────────────────────────────────
    // EDIT
    // ────────────────────────────────────────────────────────────
    public function edit(int $id)
    {
        if ($redirect = $this->requireLogin()) return $redirect;

        $recipeModel = new RecipeModel();
        $recipe      = $recipeModel->find($id);

        if (! $recipe) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Recipe #$id not found.");
        }

        if ((int)$recipe['user_id'] !== (int)session()->get('user_id')) {
            session()->setFlashdata('error', 'You can only edit your own recipes.');
            return redirect()->to(base_url('recipe/' . $id));
        }

        $data = [
            'title'       => 'Edit Recipe',
            'recipe'      => $recipe,
            'categories'  => (new CategoryModel())->findAll(),
            'ingredients' => (new IngredientModel())->getForRecipe($id),
            'errors'      => [],
        ];

        if ($this->request->getMethod() === 'post') {

            $rules = [
                'title'        => 'required|min_length[3]|max_length[150]',
                'category_id'  => 'required|integer',
                'instructions' => 'required|min_length[10]',
                'prep_time'    => 'required|integer|greater_than[0]',
                'cook_time'    => 'required|integer|greater_than[0]',
                'servings'     => 'required|integer|greater_than[0]',
            ];

            if (! $this->validate($rules)) {
                $data['errors'] = $this->validator->getErrors();
                return view('recipe/edit', $data);
            }

            $imageName = $this->handleImageUpload() ?? $recipe['image'];

            $recipeModel->update($id, [
                'category_id'  => $this->request->getPost('category_id'),
                'title'        => $this->request->getPost('title'),
                'description'  => $this->request->getPost('description'),
                'instructions' => $this->request->getPost('instructions'),
                'prep_time'    => $this->request->getPost('prep_time'),
                'cook_time'    => $this->request->getPost('cook_time'),
                'servings'     => $this->request->getPost('servings'),
                'image'        => $imageName,
            ]);

            (new IngredientModel())->deleteForRecipe($id);
            $this->saveIngredients($id);

            session()->setFlashdata('success', 'Recipe updated successfully!');
            return redirect()->to(base_url('recipe/' . $id));
        }

        return view('recipe/edit', $data);
    }

    // ────────────────────────────────────────────────────────────
    // DELETE
    // ────────────────────────────────────────────────────────────
    public function delete(int $id)
    {
        if ($redirect = $this->requireLogin()) return $redirect;

        $recipeModel = new RecipeModel();
        $recipe      = $recipeModel->find($id);

        if (! $recipe || (int)$recipe['user_id'] !== (int)session()->get('user_id')) {
            session()->setFlashdata('error', 'Recipe not found or permission denied.');
            return redirect()->to(base_url('recipes'));
        }

        $imagePath = WRITEPATH . 'uploads/' . $recipe['image'];
        if ($recipe['image'] && file_exists($imagePath)) {
            unlink($imagePath);
        }

        $recipeModel->delete($id);
        session()->setFlashdata('success', 'Recipe deleted successfully.');
        return redirect()->to(base_url('recipes'));
    }

    // ────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ────────────────────────────────────────────────────────────
    private function handleImageUpload(): ?string
    {
        // Camera capture (base64)
        $capturedData = $this->request->getPost('captured_image');
        if ($capturedData && str_starts_with($capturedData, 'data:image')) {
            $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $capturedData));
            $fileName  = uniqid('cam_') . '.jpg';
            file_put_contents(WRITEPATH . 'uploads/' . $fileName, $imageData);
            return $fileName;
        }

        // Normal file upload
        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && ! $image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move(WRITEPATH . 'uploads', $newName);
            return $newName;
        }

        return null;
    }

    private function saveIngredients(int $recipeId): void
    {
        $ingredientModel = new IngredientModel();
        $names           = $this->request->getPost('ingredient_name') ?? [];
        $quantities      = $this->request->getPost('ingredient_qty')  ?? [];
        $units           = $this->request->getPost('ingredient_unit') ?? [];

        foreach ($names as $i => $name) {
            $name = trim($name);
            if ($name !== '') {
                $ingredientModel->insert([
                    'recipe_id' => $recipeId,
                    'name'      => $name,
                    'quantity'  => trim($quantities[$i] ?? ''),
                    'unit'      => trim($units[$i] ?? ''),
                ]);
            }
        }
    }
}