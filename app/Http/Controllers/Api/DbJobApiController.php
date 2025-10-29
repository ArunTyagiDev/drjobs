<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDbJobRequest;
use App\Http\Requests\UpdateDbJobRequest;
use App\Jobs\SendJobApplicationNotification;
use App\Models\DbJob;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DbJobApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['location', 'type', 'min_salary', 'max_salary', 'is_active']);
        $q = $request->string('q')->toString();
        $sortBy = $request->string('sort_by')->toString();
        $order = $request->string('order')->toString();
        $perPage = (int) ($request->integer('per_page') ?: 15);

        $query = DbJob::query()
            ->filter($filters)
            ->search($q)
            ->sort($sortBy, $order);

        $paginator = $query->paginate($perPage)->appends($request->query());

        return response()->json([
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $job = DbJob::findOrFail($id);
        return response()->json(['data' => $job]);
    }

    public function store(StoreDbJobRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['is_active'] = $data['is_active'] ?? true;
        $data['created_by'] = Auth::id();

        $job = DbJob::create($data);

        return response()->json(['data' => $job], 201);
    }

    public function update(UpdateDbJobRequest $request, int $id): JsonResponse
    {
        $job = DbJob::findOrFail($id);
        $this->authorize('update', $job);

        $job->update($request->validated());

        return response()->json(['data' => $job]);
    }

    public function destroy(int $id): JsonResponse
    {
        $job = DbJob::findOrFail($id);
        $this->authorize('delete', $job);

        $job->delete();

        return response()->json(null, 204);
    }

    public function apply(Request $request, int $id): JsonResponse
    {
        $job = DbJob::findOrFail($id);

        SendJobApplicationNotification::dispatch(
            jobId: $job->id,
            userId: Auth::id(),
            applicantEmail: $request->string('email')->toString() ?: null
        );

        return response()->json(['message' => 'Application received and is being processed.'], 202);
    }
}


