<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\Recipe;

class ApiController extends Controller
{
    public function articles() { return Article::latest()->get(); }
    public function article(Article $article) { return $article; }

    public function recipes() { return Recipe::latest()->get(); }
    public function recipe(Recipe $recipe) { return $recipe; }

    public function medicines() { return Medicine::orderBy('nama')->get(); }
    public function medicine(Medicine $medicine) { return $medicine; }

    public function doctors() { return Doctor::all(); }
}
