<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContestRequest;
use App\Http\Requests\UpdateContestRequest;
use App\Http\Resources\ContestResource;
use App\Models\Contest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ContestController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $contests = Contest::orderByDesc('created_at')->paginate(20);

        return ContestResource::collection($contests);
    }

    public function show(Contest $contest): ContestResource
    {
        return ContestResource::make($contest);
    }

    public function store(StoreContestRequest $request): JsonResponse
    {
        $contest = Contest::create($request->validated());

        return response()->json(ContestResource::make($contest), 201);
    }

    public function update(UpdateContestRequest $request, Contest $contest): ContestResource
    {
        $contest->update($request->validated());

        return ContestResource::make($contest->fresh());
    }

    public function destroy(Contest $contest): JsonResponse
    {
        $this->authorize('delete', $contest);

        $contest->delete();

        return response()->json(['message' => 'Конкурс удалён.']);
    }
}
