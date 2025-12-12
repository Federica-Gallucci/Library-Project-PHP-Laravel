@extends('layouts.books')

@section('content')

<div class="container">

   <h1 class="text-center py-3">LISTA LIBRI</h1> 

   <a  class="btn btn-success my-3" href="{{route("books.create")}}">Aggiungi Libro</a>

   <div class="row">
    @foreach ($books as $book)

    <div class="col-12 col-sm-6 col-md-6 col-lg-3  my-2 ">


          <div class="card h-100 d-flex flex-column" >
             
             <div class="card-body">
             <h5 class="card-title">{{$book->titolo}}</h5>
             <p class="card-text">Autore: {{$book->autore}}</p>
             <p class="card-text">Editore: {{$book->editore}}</p>


             <p class="card-text">Prezzo: {{$book->prezzo}}€</p>
             <p class="card-text">Prezzo scontato del {{$book->sconto}}%:</p>
             <p class="text-danger fw-bold">{{$book->prezzo_scontato}}€</p>
             <a href="{{route("books.show", $book->id)}}" class="mt-auto text-decoration-none text-info">Dettagli</a>
         </div>
   



        
    </div>

    </div>       
        
    @endforeach
   </div>




</div>


    
@endsection

