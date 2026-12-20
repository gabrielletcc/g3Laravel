<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\RespondsToAdminRequests;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AmenityRequest;
use App\Models\Amenity;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Admin > Amenities. Add/edit/delete add-on experiences.
class AmenityController extends Controller
{
    use RespondsToAdminRequests;

    public function __construct(private ActivityLogger $logger)
    {
    }

    public function index(): View
    {
        return view('admin.amenities.index', [
            'amenities' => Amenity::orderBy('amenity_id')->get(),
        ]);
    }

    public function store(AmenityRequest $request): JsonResponse|RedirectResponse
    {
        $amenity = Amenity::create($request->validated());
        $this->logger->record("Added amenity “{$amenity->amenity_name}”");

        return $this->saved($request, $amenity, 201);
    }

    public function update(AmenityRequest $request, Amenity $amenity): JsonResponse|RedirectResponse
    {
        $amenity->update($request->validated());
        $this->logger->record("Updated amenity “{$amenity->amenity_name}”");

        return $this->saved($request, $amenity);
    }

    public function destroy(Request $request, Amenity $amenity): JsonResponse|RedirectResponse
    {
        $name = $amenity->amenity_name;
        $amenity->delete();
        $this->logger->record("Deleted amenity “{$name}”");

        return $this->respond($request, "“{$name}” deleted");
    }

    private function saved(Request $request, Amenity $amenity, int $status = 200): JsonResponse|RedirectResponse
    {
        return $this->respond($request, "{$amenity->amenity_name} saved", [
            'html' => view('admin.amenities._row', ['amenity' => $amenity])->render(),
        ], $status);
    }
}
