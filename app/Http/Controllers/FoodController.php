<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FoodController extends Controller
{
   public function index()
{
    $apiUrl = "https://foodish-api.com/api";

    $response = Http::timeout(30)->get('https://foodish-api.com/api'); // 30 seconds timeout
    $food = $response->json();

    // Extract food name from URL
    $imageUrl = $food['image'] ?? '';
    $foodName = '';

    if ($imageUrl) {
        $parts = explode('/', $imageUrl);
        $foodName = ucfirst($parts[4] ?? 'Food'); // 'pizza' → 'Pizza'
    }

    return view('food', compact('food', 'foodName'));
}


}
