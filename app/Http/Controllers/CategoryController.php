<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use OpenApi\Attributes as OA;


class CategoryController extends Controller
{
    #[OA\Get(
        path: '/api/categories',
        tags: ['Categories'],
        summary: 'Ambil semua data kategori',
        responses: [
            new OA\Response(response: 200, description: 'Success'),
            new OA\Response(response: 401, description: 'Unauthorized')
        ]
    )]
    public function index()
    {
        $category = Category::all();
        return response()->json($category);
    }

    #[OA\Post(
        path: '/api/categories',
        tags: ['Categories'],
        summary: 'Buat kategori baru',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Fiksi'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Kategori berhasil dibuat'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function store(Request $request)
    {
        $validation = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $newCategory = Category::create([
            'name' => $validation['name'],
        ]);

        return response()->json($newCategory, 201);
    }

    #[OA\Get(
        path: '/api/categories/{id}',
        tags: ['Categories'],
        summary: 'Menampilkan detail kategori',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Success'),
            new OA\Response(response: 404, description: 'Kategori tidak ditemukan')
        ]
    )]
    public function show(Category $category)
    {
        return response()->json($category);
    }

    #[OA\Put(
        path: '/api/categories/{id}',
        tags: ['Categories'],
        summary: 'Update data kategori',
        responses: [
            new OA\Response(response: 200, description: 'Data kategori berhasil diperbarui'),
            new OA\Response(response: 404, description: 'Kategori tidak ditemukan')
        ]
    )]
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
        ]);

        $category->update($validated);

        return response()->json([
            'message' => 'Data kategori berhasil diperbarui',
            'data'    => $category
        ]);
    }

    #[OA\Delete(
        path: '/api/categories/{id}',
        summary: 'Hapus data kategori',
        tags: ['Categories'],
        responses: [
            new OA\Response(response: 200, description: 'Data kategori berhasil dihapus'),
            new OA\Response(response: 404, description: 'Kategori tidak ditemukan')
        ]
    )]
    public function destroy(Category $category)
    {
        $category->delete();

        return response()->json([
            'message' => 'Data kategori berhasil dihapus'
        ]);
    }

    #[OA\Get(
        path: '/api/categories/{id}/books',
        tags: ['Categories'],
        summary: 'Ambil semua buku berdasarkan kategori',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Success'),
            new OA\Response(response: 404, description: 'Kategori tidak ditemukan')
        ]
    )]
    public function getBooks(Category $category)
    {
        return response()->json($category->load('books'));
    }
}
