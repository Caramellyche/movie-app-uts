<?php

namespace App\Repositories;

use App\Interfaces\MovieRepositoryInterface;
use App\Models\Movie;
use Illuminate\Pagination\LengthAwarePaginator;

class MovieRepository implements MovieRepositoryInterface
{
    public function __construct(private Movie $model) {}

    /**
     * {@inheritdoc}
     */
    public function getLatestPaginated(?string $search, int $perPage): LengthAwarePaginator
    {
        $query = $this->model->latest();

        if ($search) {
            $query->where('judul', 'like', "%{$search}%")
                  ->orWhere('sinopsis', 'like', "%{$search}%");
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * {@inheritdoc}
     */
    public function findById(string $id)
    {
        return $this->model->findOrFail($id);
    }

    /**
     * {@inheritdoc}
     */
    public function create(array $data)
    {
        return $this->model->create($data);
    }

    /**
     * {@inheritdoc}
     */
    public function update(string $id, array $data): bool
    {
        $movie = $this->findById($id);
        return $movie->update($data);
    }

    /**
     * {@inheritdoc}
     */
    public function delete(string $id): bool
    {
        $movie = $this->findById($id);
        return $movie->delete();
    }
}
