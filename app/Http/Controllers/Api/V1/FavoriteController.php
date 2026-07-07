<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\User;
use App\Http\Requests\StoreFavoriteRequest;
use App\Http\Requests\UpdateFavoriteRequest;
use App\Http\Resources\V1\FavoriteResource;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $user = Auth::user();
         $userId = $user->id;

         $favoritesRaw = Favorite::with('product')
        ->where('user_id', $userId)
        ->get();

        $favorites = [];

        foreach ($favoritesRaw as $favorite) {
            $favorites[] =  [
                'product' => $favorite->product,
                'favoriteId' => $favorite->id
            ];
        }
        
        return $favorites;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFavoriteRequest $request)
    {
        $user = Auth::user();
        $productId = $request->product_id;

        $validated = $request->validate([
            'product_id' => ['required'],
        ]);
       

        $favorite = Favorite::create([
            'user_id' => $user->id,
            'product_id' => $productId,
       ] );

        return response()->json($favorite, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Favorite $favorite)
    {

         return new FavoriteResource($favorite);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFavoriteRequest $request, Favorite $favorite)
    {
        //Not used
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //TODO проверка на актуального юзера => что бы не удалить товары из списков других юзеров
        $favorite = Favorite::findOrFail($id);
        $favorite->delete();

        return response()->json([
            'message' => 'Удален из списка Избранные товары',
        ]);
    }

}
