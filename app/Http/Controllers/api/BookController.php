<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return response()->json([
            "status" => true,
            "message" => "Berhasil mengambil semua data buku",
            "data" => $books
        ], 200);
    }

    public function show($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                "status" => false,
                "message" => "Data tidak ditemukan",
                "data" => null
            ], 404);
        }

        return response()->json([
            "status" => true,
            "message" => "Data ditemukan",
            "data" => $book
        ], 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'author' => 'required|string',
            'year' => 'required|integer|min:1900',
            'stock' => 'required|integer|min:0'
        ]);

        $book = Book::create([
            'title' => $request->title,
            'author' => $request->author,
            'year' => $request->year,
            'stock' => $request->stock
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Buku berhasil ditambahkan',
            'data' => $book
        ], 201);

    }

    public function update(Request $request, $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                "status" => false,
                "message" => "Data tidak ditemukan",
                "data" => null
            ], 404);
        }
        $validatedData = $request->validate([
            'title'  => 'required',
            'author' => 'required',
            'year'   => 'required|integer|min:1900',
            'stock'  => 'required|integer|min:0',
        ]);

        $book->update($validatedData);
        
        return response()->json([
            "status" => true,
            "message" => "Buku berhasil diperbarui",
            "data" => $book
        ], 200);
    }

    public function destroy($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                "status" => false,
                "message" => "Data tidak ditemukan",
                "data" => null
            ], 404);
        }

        $book->delete();

        return response()->json([
            "status" => true,
            "message" => "Buku berhasil dihapus",
            "data" => null
        ], 200);
    }

}
