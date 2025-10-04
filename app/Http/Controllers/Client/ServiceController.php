<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Resources\ServiceResource;
use App\Http\Servicses\Client\ServiceService;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    protected $serviceService;

    public function __construct(ServiceService $serviceService)
    {
        $this->serviceService = $serviceService;
    }

    /**
     * TODO: Get active services for clients
     * Simple list of active services
     */
    public function index(Request $request)
    {
        $services = $this->serviceService->getAllActiveServicesList();
        return $this->success(['data' => ServiceResource::collection($services)], 'Services retrieved successfully.');
    }

    /**
     * TODO: Get active service by ID for clients
     */
    public function show($id)
    {
        $service = $this->serviceService->getActiveServiceById($id);
        return $this->success(new ServiceResource($service), 'Service retrieved successfully.');
    }

    /**
     * TODO: Get active services by category
     * Simple list - may need to implement filtering in controller
     */
    public function byCategory(Request $request, $categoryId)
    {
        $services = Service::where('category_id', $categoryId)
            ->where('status', 'active')
            ->get();
        return $this->success(['data' => ServiceResource::collection($services)], 'Services retrieved successfully.');
    }

    /**
     * TODO: Get active services by provider
     * Simple list - may need to implement filtering in controller
     */
    public function byProvider(Request $request, $providerId)
    {
        // TODO: Implement API endpoint to get active services by provider for clients
        // May need to filter $this->serviceService->getAllActiveServicesList() by provider
        $services = Service::where('provider_id', $providerId)
            ->where('status', 'active')
            ->get();
        return $this->success(['data' => ServiceResource::collection($services)], 'Services retrieved successfully.');
    }
}
