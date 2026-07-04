<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AffairesController;


Route::apiResource('affaires', AffairesController::class);
