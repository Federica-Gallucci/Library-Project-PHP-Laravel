@extends('layouts.books')

@section("content")

<div class="container py-5">

    

        
        
          <div class="d-flex align-items-start gap-5 p-3 rounded-1 bg-light shadow-sm">
            

            

            <div class="image">

              
             @if ($book->image)

               <div id="book-image">

                   <img src="{{asset("storage/" .$book->image)}}" class="image-fluid" style="max-width: 300px; height:auto;" alt="immagine">
               </div>

              
             
              
                 
             @endif
             


            </div>

            <div class="text ">
              <h5 class="">{{$book->titolo}}</h5>

              <h6 class=" mb-2">Autore: {{$book->autore}}</h6>
             <h6 class=" mb-2 text-muted">Editore: {{$book->editore}} </h6>

             <p>Generi: 
                @forelse ($book->genres as $genre)

                <span class="badge bg-secondary me-1">{{$genre->nome}}</span>
                    
                @empty
                Nessun genere
                    
                @endforelse
             </p>


             <p class="">Prezzo: {{$book->prezzo}}€</p>
             <p class="">Prezzo scontato del {{$book->sconto}}%: </p>
             <p class="text-danger fw-bold">{{$book->prezzo_scontato}}€</p>
             <p>Descrizione:</p>
             <p class="">{{$book->descrizione}}</p>


             <div class="d-flex justify-content-between">
             <div class="d-flex gap-2">
                <a href="{{route("books.edit", $book->id)}}" class="btn btn-warning">Modifica</a>
                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#exampleModal">
                  Elimina
              </button>


            </div>
            
             
          </div>
          
             
             

             


             
            


            </div>
            
    
        
  
</div>
<div class="text-end py-1">
<a href="{{route("books.index")}}" class="text-decoration-none text-info">Torna alla lista</a>
</div>



{{-- MODALE PER L'ELIMINAZIONE DI UN BOOK --}}


<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Elimina il LIBRO</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Vuoi eliminare definitivamente il LIBRO?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Chiudi</button>
        <form action="{{route("books.destroy", $book)}}" method="POST">
            @csrf

            @method("DELETE")

            <input class="btn btn-danger" type="submit" value="Elimina definitivamente">


        </form>
      </div>
    </div>
  </div>
</div>





    
@endsection



