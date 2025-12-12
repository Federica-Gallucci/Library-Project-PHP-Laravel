<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::all();
        $genres = Genre::all();
        // dd($books);
        return view("books.index", compact("books", "genres"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $genres = Genre::all();
        return view("books.create", compact("genres"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
        $data = $request->all();

       
        $newBook=new Book();
        $newBook->titolo = $data["titolo"];
        $newBook->autore = $data["autore"];
        $newBook->editore =$data["editore"];
        $newBook->prezzo = $data["prezzo"];
        $newBook->sconto = $data["sconto"];
    
        
        $newBook->descrizione = $data["descrizione"];
        

        if($newBook->sconto){

            $newBook->prezzo_scontato = round(($newBook->prezzo*(100-$newBook->sconto)/100),2);


        }else{
            $newBook->prezzo_scontato = $newBook->prezzo;

        }

        // controllo immagine
        if(array_key_exists("image", $data)){

            // utilizziamo la facciata Storage per caricare il nostro file tramite putFile
            // nella cartella books e ci carica il valore contenuto nell'array $data con chiave image
           
            $img_url=Storage::putFile("books", $data["image"]);
            $newBook->image = $img_url;
        }


        



        $newBook->save();

        
        $newBook->genres()->attach($data["genres"]);
            

        
        


        return redirect()->route("books.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)

    {
        $genres = Genre::all();
        return view("books.show", compact("book", "genres"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {   
        $genres = Genre::all();
        return view("books.edit", compact("book", "genres"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $data = $request->all();

        $book->titolo = $data["titolo"];
        $book->autore = $data["autore"];
        $book->editore = $data["editore"];
        $book->prezzo = $data["prezzo"];
        $book->sconto = $data["sconto"];
        $book->descrizione = $data["descrizione"];


        if($book->sconto){

            $book->prezzo_scontato = round(($book->prezzo*(100-$book->sconto))/100);
        }else{
            $book->prezzo_scontato = $book->prezzo;

        }


        if(array_key_exists("image", $data)){

            if($book->image){
                Storage::delete($book->image); 

            }

            
            $img_url=Storage::putFile("books", $data["image"]); 
            $book->image = $img_url;

        }


        $book->update();

        if($request->has("genres")){
            $book->genres()->sync($data["genres"]);

        }else{

            $book->genres()->detach();

        }


        return redirect()->route("books.show", $book->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {

           if($book->image){
            Storage::delete($book->image);
           }
           $book->genres()->detach();
           $book->delete();
        return redirect()->route("books.index");
    }
}
