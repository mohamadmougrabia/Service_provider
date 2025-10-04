<?php

namespace App\Http\Servicses\Client;

use App\Models\Service;
use Illuminate\Database\Eloquent\Collection;

class ServiceService
{
    /**
     * TODO: Get all active services without pagination
     *
     * @return Collection
     */
    public function getAllActiveServicesList(): Collection
    {
        return Service::with('category',)
            ->where('status', 'active')
            ->get();
    }

    /**
     * TODO: Get service by ID (only active services)
     *
     * @param int $id
     * @return Service
     */
    public function getActiveServiceById(int $id): Service
    {
        return Service::with('category')
            ->where('status', 'isActive')
            ->findOrFail($id);
    }

}
