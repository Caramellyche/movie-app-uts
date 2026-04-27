<?php

namespace App\Repositories;

use App\Interfaces\CategoryRepositoryInterface;
use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function __construct(private Category $model) {}

    /**
     * {@inheritdoc}
     */
    public function getAllCategories(): Collection
    {
        return $this->model->all();
    }
}
