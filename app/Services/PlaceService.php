<?php

namespace App\Services;

use App\Models\Place;
use Illuminate\Support\Str;

class PlaceService
{
    public function list(?string $name = null, int $perPage = 10)
    {
        $query = Place::query();

        /**
         * List places filtered by name if provided.
         */
        if ($name) {
            $query->where('name', 'ilike', '%' . $name . '%');
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Find a place by its ID.
     */
    public function find(int $id): ?Place
    {
        return Place::find($id);
    }

    /**
     * Create a new place.
     */
    public function create(array $data): Place
    {
        if (empty($data['slug']) && !empty($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        return Place::create($data);
    }

    /**
     * Update an existing place.
     */
    public function update(Place $place, array $data): Place
    {
        if (isset($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        $place->update($data);
        return $place->fresh();
    }
}
