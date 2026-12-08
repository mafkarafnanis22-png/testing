<?php
 namespace App\Services;

 use App\Repositories\Interfaces\BookRepositoryInterface;
 use Illuminate\Support\Facades\DB;
 use Exception;

 class BookServices
 {
    public function __construct(
        protected BookRepositoryInterface $bookRepository
    ) {}

    public function getAllBooks(array $filters = [])
    {
        try {
            return $this->bookRepository->getAll($filters);
        } catch (Exception $e) {
            throw new Exception('Gagal Mengambil data buku' . $e->getMessage());
        }
    }

    public function getBookById(int $id)
    {
        try {
            $book = $this->bookRepository->findById($id);
            if (!$book) {
                throw new Exception('Buku Tidak ditemukan', 404);
            }
            return $book;
        } catch (Exception $e) {
            throw new Exception($e->getMessage(), $e->getCode() ?: 500);
        }
    }

    public function createBook(array $data)
    {
        try {
            DB::beginTransaction();
            $book = $this->bookRepository->create($data);
            DB::commit();
            return $book;
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception('Gagal Menambahkan Buku' . $e->getMessage());
        }
    }

    public function updateBook(int $id, array $data)
    {
        try {
            DB::beginTransaction();
            $book = $this->bookRepository->update($id, $data);
            if (!$book) {
                throw new Exception('Buku tidak ditemukan', 404);
            }
            DB::commit();
            return $book;
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage(), $e->getCode() ?: 500);
        }
    }

    public function deleteBook(int $id)
    {
        try {
            DB::beginTransaction();
            $deleted = $this->bookRepository->delete($id);
            if (!$deleted) {
                throw new Exception('Buku Tidak ditemukan', 404);
            }
            DB::commit();
            return true;
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage(), $e->getCode() ?: 500);
        }
    }
 }