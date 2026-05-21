<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class BookController extends Controller
{

    #[OA\Get(
        path: '/api/books',
        tags: ['Books'],
        summary: 'Menampilkan daftar semua buku',
        responses: [
            new OA\Response(response: 200, description: 'Success'),
        ]
    )]
    public function index()
    {
        $book = Book::with('category')->get();
        return response()->json($book);
    }

    #[OA\Post(
        path: '/api/books',
        tags: ['Books'],
        summary: 'Menyimpan buku baru',
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['judul', 'penerbit', 'penulis', 'tahun_terbit'],
                properties: [
                    new OA\Property(property: 'judul', type: 'string', example: 'Laskar Pelangi'),
                    new OA\Property(property: 'penerbit', type: 'string', example: 'Bentang Pustaka'),
                    new OA\Property(property: 'penulis', type: 'string', example: 'Andrea Hirata'),
                    new OA\Property(property: 'tahun_terbit', type: 'integer', example: 2005),
                    new OA\Property(property: 'status', type: 'boolean', example: true),
                    new OA\Property(property: 'category_id', type: 'integer', example: 1),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Buku berhasil ditambahkan'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'        => 'required|string|max:255',
            'penerbit'     => 'required|string|max:255',
            'penulis'      => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'status'       => 'boolean',
            'category_id'  => 'nullable|exists:categories,id',
        ]);

        $book = Book::create($validated);

        return response()->json([
            'message' => 'Buku berhasil ditambahkan',
            'data'    => $book
        ], 201);
    }

    #[OA\Get(
        path: '/api/books/{id}',
        tags: ['Books'],
        summary: 'Menampilkan detail buku',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Success'),
            new OA\Response(response: 404, description: 'Buku tidak ditemukan')
        ]
    )]
    public function show(Book $book)
    {
        return response()->json($book->load('category'));
    }

    #[OA\Put(
        path: '/api/books/{id}',
        tags: ['Books'],
        summary: 'Memperbarui data buku',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'judul', type: 'string'),
                    new OA\Property(property: 'penerbit', type: 'string'),
                    new OA\Property(property: 'penulis', type: 'string'),
                    new OA\Property(property: 'tahun_terbit', type: 'integer'),
                    new OA\Property(property: 'status', type: 'boolean'),
                    new OA\Property(property: 'category_id', type: 'integer'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Data buku berhasil diperbarui'),
            new OA\Response(response: 404, description: 'Buku tidak ditemukan')
        ]
    )]
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'judul'        => 'sometimes|string|max:255',
            'penerbit'     => 'sometimes|string|max:255',
            'penulis'      => 'sometimes|string|max:255',
            'tahun_terbit' => 'sometimes|integer|min:1900|max:' . date('Y'),
            'status'       => 'boolean',
            'category_id'  => 'nullable|exists:categories,id',
        ]);

        $book->update($validated);

        return response()->json([
            'message' => 'Data buku berhasil diperbarui',
            'data'    => $book
        ]);
    }

    #[OA\Delete(
        path: '/api/books/{id}',
        tags: ['Books'],
        summary: 'Menghapus buku',
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Buku berhasil dihapus'),
            new OA\Response(response: 404, description: 'Buku tidak ditemukan')
        ]
    )]
    public function destroy(Book $book)
    {
        $book->delete();

        return response()->json([
            'message' => 'Buku berhasil dihapus'
        ]);
    }
}
