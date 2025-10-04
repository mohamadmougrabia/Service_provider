<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceUpdateRequest;
use App\Http\Servicses\Admin\ServiceService;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    protected $serviceService;

    public function __construct(ServiceService $serviceService)
    {
        $this->serviceService = $serviceService;
    }

    /**
     * TODO: Display a listing of all services (Web Route)
     * Admin can see all services regardless of status
     */
    public function index()
    {
        $services = $this->serviceService->getAllServicesList();
        return view("admin.services.index", compact('services'));
    }

    /**
     * TODO: Display the specified service (Web Route)
     */
    public function show($id)
    {
        $service = $this->serviceService->getServiceById($id);
        return view("admin.services.show", ['service' => $service]);
    }

    /**
     * TODO: Update service status (Web Route)
     */
    public function updateStatus(ServiceUpdateRequest $request, $id)
    {
        $attr = $request->validated();
        $this->serviceService->updateServiceStatus($id, $attr['status']);
        return redirect()->route('admin.services.index')
            ->with('success', 'Service status updated successfully.');
    }

}
