<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Http\Requests\Provider\ServiceStoreRequest;
use App\Http\Resources\ServiceResource;
use App\Http\Servicses\Provider\ServiceService;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    protected $serviceService;

    public function __construct(ServiceService $serviceService)
    {
        $this->serviceService = $serviceService;
    }

    // API Methods

    /**
     * TODO: Get provider's services
     */
    public function index(Request $request)
    {
        $services = $this->serviceService->getMyServicesList();
        return $this->success(['data' => ServiceResource::collection($services)], 'Services retrieved successfully.');
    }

    /**
     * TODO: Get service by ID
     */
    public function show($id)
    {
        $service = $this->serviceService->getServiceById($id);
        return $this->success(new ServiceResource($service), 'Service retrieved successfully.');
    }

    /**
     * TODO: Create new service
     */
    public function store(ServiceStoreRequest $request)
    {
        $service = $this->serviceService->createService($request->validated());
        return $this->success(new ServiceResource($service), 'Service created successfully.', 201);
    }

    /**
     * TODO: Update service
     */
    public function update(ServiceStoreRequest $request, $id)
    {
        $service = $this->serviceService->getServiceById($id);
        $service->update($request->validated());
        return $this->success(new ServiceResource($service), 'Service updated successfully.');
    }

    /**
     * TODO: Delete service
     */
    public function destroy($id)
    {
        $service = $this->serviceService->deleteService($id);
        return $this->success($service, 'Service deleted successfully.');
    }

}
