<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function rating(Request $request){
        Rating::updateOrCreate([
            "user_id"    => $request->userId,
            "product_id" => $request->productId,
        ], [
            "count" => $request->rating,
        ]);

        return back();
    }
}
