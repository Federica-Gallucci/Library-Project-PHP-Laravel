<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;



class BooksTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */


    // funzione per prezzo scontato

    public function discountPrice($price, $discount){
        $discountPrice = ($price*$discount)/100; //percentuale di sconto
        $finalPrice= $price - $discountPrice; //prezzo scontato


        return $finalPrice ;

    }

    public function run(): void
    {
              $books = [
    [
        'titolo' => 'Il Gattopardo',
        'autore' => 'Giuseppe Tomasi di Lampedusa',
        'editore' => 'Feltrinelli',
        'prezzo' => 14.90,
        'sconto' => 10,
        'descrizione' => 'Un affresco storico della Sicilia durante il Risorgimento, visto attraverso gli occhi del principe Fabrizio.'
       
       
    ],
    [
        'titolo' => 'La coscienza di Zeno',
        'autore' => 'Italo Svevo',
        'editore' => 'Einaudi',
        'prezzo' => 12.50,
        'sconto' => 5,
        'descrizione' => 'Un romanzo psicologico che esplora le nevrosi del protagonista attraverso un diario terapeutico.'
 
    ],
    [
        'titolo' => 'Cent\'anni di solitudine',
        'autore' => 'Gabriel García Márquez',
        'editore' => 'Mondadori',
        'prezzo' => 16.00,
        'sconto' => 15,
        'descrizione' => 'La saga della famiglia Buendía nel villaggio immaginario di Macondo, tra realismo magico e storia.'

    ],
    [
        'titolo' => 'Il barone rampante',
        'autore' => 'Italo Calvino',
        'editore' => 'Mondadori',
        'prezzo' => 13.40,
        'sconto' => 10,
        'descrizione' => 'La storia di Cosimo, un ragazzo che decide di vivere sugli alberi per sempre.'
       
    ],
    [
        'titolo' => 'Sostiene Pereira',
        'autore' => 'Antonio Tabucchi',
        'editore' => 'Feltrinelli',
        'prezzo' => 11.90,
        'sconto' => 20,
        'descrizione' => 'Un giornalista portoghese si risveglia alla coscienza politica durante la dittatura di Salazar.'
 
    ],
    [
        'titolo' => 'Norwegian Wood',
        'autore' => 'Haruki Murakami',
        'editore' => 'Einaudi',
        'prezzo' => 14.00,
        'sconto' => 10,
        'descrizione' => 'Una storia di amore e perdita nell\'universo malinconico di Murakami.'
        
    ],
    [
        'titolo' => 'Il giovane Holden',
        'autore' => 'J.D. Salinger',
        'editore' => 'Einaudi',
        'prezzo' => 10.50,
        'sconto' => 5,
        'descrizione' => 'Il racconto di un adolescente ribelle alla ricerca di sé stesso.'
        
    ],
    [
        'titolo' => 'La strada',
        'autore' => 'Cormac McCarthy',
        'editore' => 'Einaudi',
        'prezzo' => 13.90,
        'sconto' => 10,
        'descrizione' => 'Un padre e un figlio attraversano un mondo post-apocalittico in cerca di speranza.'
        
    ],
    [
        'titolo' => 'L\'ombra del vento',
        'autore' => 'Carlos Ruiz Zafón',
        'editore' => 'Mondadori',
        'prezzo' => 15.50,
        'sconto' => 15,
        'descrizione' => 'Un giovane scopre un libro misterioso che lo conduce in un intrigo letterario nella Barcellona del dopoguerra.'

    ],
    [
        'titolo' => 'Il cacciatore di aquiloni',
        'autore' => 'Khaled Hosseini',
        'editore' => 'Piemme',
        'prezzo' => 12.80,
        'sconto' => 10,
        'descrizione' => 'Una storia di amicizia e redenzione ambientata in Afghanistan.'

    ]
        ];


        foreach ($books as $book) {
         $newBook = new Book();

        $newBook->titolo =$book["titolo"]; 
        $newBook->autore =$book["autore"];
        $newBook->editore =$book["editore"];
        $newBook->prezzo = $book["prezzo"];
        $newBook->sconto = $book["sconto"];
        $newBook->prezzo_scontato =$this->discountPrice($newBook->prezzo, $newBook->sconto);
        $newBook->descrizione = $book["descrizione"];
        $newBook->save();



        }
        

       
    }
}
