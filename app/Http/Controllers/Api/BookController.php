<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Genre;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(){
        
        
        $books=Book::with("genres")->get();

        return response()->json([
            "success"=>true,
            "results"=> $books
        ]);

    }


     public function show(Book $book){
        $book->load("genres");
        
        return response()->json(
            [
                "success" => true,
                "results" => $book
            ]
        );
    }
}
