<?php

namespace App\Http\Servicses\Provider;

use App\Http\Requests\Provider\ServiceStoreRequest;
use App\Models\Service;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;


class ServiceService
{
    /**
     * TODO: Get my services without pagination
     *
     * @return Collection
     */
    public function getMyServicesList(): Collection
    {
        // TODO: Implement method to get all services with relationships
        return Service::with(['provider','category'])
        ->where('provider_id' , Auth::id())->get();
        //return collect(); // Temporary return
    }

    /**
     * TODO: Get service by ID
     *
     * @param int $id
     * @return Service
     */
    public function getServiceById(int $id): Service
    {
        // TODO: Implement method to get service by ID with relationships
        return Service::with(['provider','category'])
        ->where('provider_id' , Auth::id())->findOrFail($id);
    }

    /**
     * TODO: Create a new service
     *
     * @param array $data
     * @return Service
     */
    public function createService($request): Service
    {
       return Service::create([
            'name'        => $request['name'],
            'description' => $request['description'],
            'price'       => $request['price'],
            'category_id' => $request['category_id'],
            'status'      => 'inactive', // Default status
            'provider_id' => Auth::id(),
        ]); 
    }

    public function deleteService(int $id): void
    {
        $service = $this->getServiceById($id);
        $service->delete();
    }

}