<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Http\Requests\SequenceRequest;
use App\Models\Sequence;
use App\Services\ResourceService;

class SequenceController extends Controller
{
    public function __construct(
        private readonly ResourceService $resourceService
    ) {}

    public function store(SequenceRequest $request)
    {
        $this->resourceService->createSequence($request->validated());
        return back()->with('success', 'Séquence créée avec succès.');
    }

    public function update(SequenceRequest $request, Sequence $sequence)
    {
        $this->resourceService->updateSequence($sequence, $request->validated());
        return back()->with('success', 'Séquence mise à jour.');
    }

    public function destroy(Sequence $sequence)
    {
        $this->resourceService->deleteSequence($sequence);
        return back()->with('success', 'Séquence supprimée.');
    }
}
