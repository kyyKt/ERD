<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book; // <-- Import model Book di sini

class BookController extends Controller // <-- Gunakan huruf kapital 'B'
{
    public function show($id)
    {
        // Gunakan huruf kapital 'B' untuk memanggil model
        $book = Book::with('bookshelf')->where('id', $id)->firstOrFail();
        
        // Kembalikan variabel $book (bisa berupa response JSON atau diarahkan ke View)
        return response()->json($book); 
    }
} // <-- Hapus titik koma di sini