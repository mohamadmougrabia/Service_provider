<?php

namespace App\Http\Servicses\Admin;

use App\Models\Service;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

class ServiceService
{

    public function getAllServicesList(): Collection
    {
        return Service::with('category')->get();
    }

    
    public function getServiceById(int $id): Service
    {
        return Service::with('category')->findOrFail($id);
    }

    /**
     * TODO: Update service status
     *
     * @param int $id
     * @param string $status
     * @return Service
     */
    public function updateServiceStatus(int $id, string $status): Service
    {
        $service = Service::findOrFail($id);
        $service->update(['status' => $status]);
        return $service;
    }

}
