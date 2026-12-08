<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Http\Resources\BookResource;
use App\Services\BookServices;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

class BookController extends Controller
{
    public function __construct(
        protected BookServices $bookServices
    ) {}

    public function index(Request $request): JsonResponse
    {
        try {
            $books = $this->bookServices->getAllBooks($request->all());
            return response()->json([
                'success'       => true,
                'message'       => 'Data buku berhasil di ambil',
                'data'          => BookResource::collection($books)->response()->getData(true),
            ]);
        } catch (Exception $e) {
            return response()-> json([
                'success'       => false,
                'message'       => $e->getMessage(),
            ], 500);
        }
    }

    
    public function store(StoreBookRequest $request): JsonResponse
    {
        try {
            $book = $this->bookServices->createBook($request->validated());
            return response()->json([
                'success'       => true,
                'message'       => 'Buku Berhasil ditambahkan',
                'data'          => new BookResource($book),
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'success'       => false,
                'message'       => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        try {
            $book = $this->bookServices->getBookById($id);
            return response()->json([
                'success'   => true,
                'message'   => 'Detail buku berhasil di ambil',
                'data'      => new BookResource($book)
            ]);
        } catch (Exception $e) {
            $code = $e->getCode() ?:500;
            return response()->json([
                'success'   => false,
                'message'   => $e->getMessage(),
            ], $code >= 400 && $code < 600 ? $code : 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBookRequest $request, int $id): JsonResponse
    {
        try {
            $book = $this->bookServices->updateBook($id, $request->validated());
            return response()->json([
                'success'   => true,
                'message'   => 'Buku berhasil diupdate',
                'data'      => new BookResource($book),
            ]);
        } catch (Exception $e) {
            $code = $e->getCode() ?:500;
            return response()->json([
                'success'   => false,
                'message'   => $e->getMessage(),
            ], $code >= 400 && $code < 600 ? $code : 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        try{
            $this->bookServices->deleteBook($id);
            return response()->json([
                'success'   => true,
                'message'   => 'Buku berhasil dihapus',
            ]);
        } catch (Exception $e) {
            $code = $e->getCode() ?: 500;
            return response()->json([
                'success'   => false,
                'message'   => $e->getMessage(),
            ], $code >= 400 && $code < 600 ? $code : 500);
        }
    }
}
