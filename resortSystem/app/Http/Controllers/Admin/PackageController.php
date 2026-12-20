<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\RespondsToAdminRequests;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PackageRequest;
use App\Models\Package;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Admin > Packages. Add/edit/delete packages.
class PackageController extends Controller
{
    use RespondsToAdminRequests;

    public function __construct(private ActivityLogger $logger)
    {
    }

    public function index(): View
    {
        $packages = Package::orderBy('package_id')->get();

        $inclusionOptions = $packages
            ->flatMap(fn (Package $p) => collect($p->inclusions_list))
            ->map(fn ($i) => trim($i))
            ->filter()
            ->unique(fn ($i) => mb_strtolower($i))
            ->sort(SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        return view('admin.packages.index', compact('packages', 'inclusionOptions'));
    }

    public function store(PackageRequest $request): JsonResponse|RedirectResponse
    {
        $package = Package::create($this->attributes($request));
        $this->logger->record("Added package “{$package->package_name}”");

        return $this->saved($request, $package, 201);
    }

    public function update(PackageRequest $request, Package $package): JsonResponse|RedirectResponse
    {
        $package->update($this->attributes($request));
        $this->logger->record("Updated package “{$package->package_name}”");

        return $this->saved($request, $package);
    }

    public function destroy(Request $request, Package $package): JsonResponse|RedirectResponse
    {
        $name = $package->package_name;
        $package->delete();
        $this->logger->record("Deleted package “{$name}”");

        return $this->respond($request, "“{$name}” deleted");
    }

    /** @return array<string, mixed> */
    private function attributes(PackageRequest $request): array
    {
        return [
            ...$request->safe()->only(['package_name', 'description', 'price']),
            'inclusions_details' => $request->inclusionsText(),
        ];
    }

    private function saved(Request $request, Package $package, int $status = 200): JsonResponse|RedirectResponse
    {
        return $this->respond($request, "{$package->package_name} saved", [
            'html' => view('admin.packages._row', ['package' => $package])->render(),
        ], $status);
    }
}