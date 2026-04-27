<?php

namespace App\Interfaces;

use Illuminate\Pagination\LengthAwarePaginator;

interface MovieRepositoryInterface
{
    /**
     * Ambil daftar movie terbaru dengan pagination dan pencarian opsional.
     */
    public function getLatestPaginated(?string $search, int $perPage): LengthAwarePaginator;

    /**
     * Cari movie berdasarkan ID, throw ModelNotFoundException jika tidak ditemukan.
     */
    public function findById(string $id);

    /**
     * Simpan movie baru ke database.
     */
    public function create(array $data);

    /**
     * Perbarui data movie berdasarkan ID.
     */
    public function update(string $id, array $data): bool;

    /**
     * Hapus movie berdasarkan ID.
     */
    public function delete(string $id): bool;
}
