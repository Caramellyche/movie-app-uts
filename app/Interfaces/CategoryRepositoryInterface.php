<?php

namespace App\Interfaces;

use Illuminate\Database\Eloquent\Collection;

interface CategoryRepositoryInterface
{
    /**
     * Ambil semua kategori.
     */
    public function getAllCategories(): Collection;
}
