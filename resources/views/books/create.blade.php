@extends('layouts.books')

@section('content')
    <div class="container">

    <h1>Aggiungi un nuovo libro</h1>

    <form action="{{route("books.store")}}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="titolo" class="form-label">Titolo</label>
            <input type="text" class="form-control" name="titolo" id="titolo" >
    

            <label for="autore" class="form-label">Autore</label>
            <input type="text" class="form-control" name="autore" id="autore" >


            <label for="editore" class="form-label">Editore</label>
            <input type="text" class="form-control" name="editore"id="editore" >


            <label for="genres" class="form-label">Generi</label>
            <div class="form-control mb-3 d-flex flex-wrap">
              @foreach($genres as $genre)

               <div class="genre mx-3">

                    <input type="checkbox" name="genres[]" value="{{$genre->id}}" id="genre-{{$genre->id}}">
                   <label for="genre-{{$genre->id}}">{{$genre->nome}}</label>
               </div>

              @endforeach

            </div>

            <div class="form-control mb-3 d-flex flex-wrap gap-4">
                
                <label for="image">Immagine</label>
                <input id="image" name="image" type="file">
                

            </div>


           <label for="prezzo" class="form-label">prezzo</label>
           <input type="number" class="form-control" name="prezzo" id="prezzo" >


           <label for="sconto" class="form-label">sconto</label>
           <input type="number" class="form-control" name="sconto" id="sconto" >

           <label for="descrizione" class="form-label">descrizione</label>
           <input type="textarea" class="form-control" name="descrizione" id="descrizione" rows=4 >



           

          

           <div class="col-12 d-flex justify-content-between my-2">
              <input class="btn btn-success" type="submit" value="Aggiungi Libro">
              <a href="{{route("books.index")}}" class="text-decoration-none my-3">Torna alla lista</a>
           </div>
        </div>

    
    </form>


  
    </div>
@endsection







