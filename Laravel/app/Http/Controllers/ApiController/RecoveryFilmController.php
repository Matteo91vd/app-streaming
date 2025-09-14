<?php

namespace App\Http\Controllers\ApiController;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Film;

class RecoveryFilmController extends Controller
{
    public function index () {
        $films = Film::all(); // recupera tutti i film dal db

        return response()->json([
           'succes' => true,
           'data' => $films,
           'total' => $films->count()
        ]);
    }
}
