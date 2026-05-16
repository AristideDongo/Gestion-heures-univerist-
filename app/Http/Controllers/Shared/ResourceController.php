<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Http\Requests\ResourceRequest;
use App\Models\Resource;
use App\Services\ResourceService;

class ResourceController extends Controller
{
    public function __construct(
        private readonly ResourceService $resourceService
    ) {}

    public function store(ResourceRequest $request)
    {
        $this->resourceService->createResource($request->validated());
        return back()->with('success', 'Ressource ajoutée avec succès.');
    }

    public function update(ResourceRequest $request, Resource $resource)
    {
        $this->resourceService->updateResource($resource, $request->validated());
        return back()->with('success', 'Ressource mise à jour.');
    }

    public function destroy(Resource $resource)
    {
        $this->resourceService->deleteResource($resource);
        return back()->with('success', 'Ressource supprimée.');
    }
}
