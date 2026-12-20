<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\RespondsToAdminRequests;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AccommodationRequest;
use App\Models\Accommodation;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Number;
use Illuminate\View\View;

// Admin > Accommodations. Add/edit/delete villas, returns the updated row html.
class AccommodationController extends Controller
{
    use RespondsToAdminRequests;

    public function __construct(private ActivityLogger $logger)
    {
    }

    public function index(): View
    {
        return view('admin.accommodations.index', [
            'accommodations' => Accommodation::with('activeReservations')->orderBy('accommodation_name')->get(),
        ]);
    }

    public function store(AccommodationRequest $request): JsonResponse|RedirectResponse
    {
        $accommodation = Accommodation::create($request->validated());
        $this->logger->record("Added accommodation “{$accommodation->accommodation_name}”");

        return $this->saved($request, $accommodation, 201);
    }

    public function update(AccommodationRequest $request, Accommodation $accommodation): JsonResponse|RedirectResponse
    {
        $before = $accommodation->only(['price_per_night', 'availability_status']);
        $accommodation->update($request->validated());

        $this->logger->record($this->describeUpdate($accommodation, $before));

        return $this->saved($request, $accommodation);
    }

    // Can't delete a villa with active bookings (409). The page offers Maintenance instead.
    public function destroy(Request $request, Accommodation $accommodation): JsonResponse|RedirectResponse
    {
        $active = $accommodation->activeReservations()->get();

        if ($active->isNotEmpty()) {
            $codes = $active->pluck('code')->implode(', ');
            $message = "{$accommodation->accommodation_name} has {$active->count()} upcoming ".str('reservation')->plural($active->count())." ({$codes}). Guests would lose their booking.";

            return $request->expectsJson()
                ? response()->json(['message' => $message, 'blocked' => true, 'count' => $active->count(), 'codes' => $active->pluck('code')], 409)
                : back()->withErrors(['accommodation' => $message]);
        }

        $name = $accommodation->accommodation_name;
        $accommodation->delete();
        $this->logger->record("Deleted accommodation “{$name}”");

        return $this->respond($request, "“{$name}” deleted");
    }

    // "Set to Maintenance" button in the can't-delete dialog
    public function maintenance(Request $request, Accommodation $accommodation): JsonResponse|RedirectResponse
    {
        $accommodation->update(['availability_status' => Accommodation::STATUS_MAINTENANCE]);
        $this->logger->record("Set {$accommodation->accommodation_name} availability to Maintenance");

        return $this->saved($request, $accommodation, message: "{$accommodation->accommodation_name} set to Maintenance");
    }

    private function saved(Request $request, Accommodation $accommodation, int $status = 200, ?string $message = null): JsonResponse|RedirectResponse
    {
        return $this->respond($request, $message ?? "{$accommodation->accommodation_name} saved", [
            'html' => view('admin.accommodations._row', ['accommodation' => $accommodation])->render(),
        ], $status);
    }

    /**
     * Log message that says what changed.
     *
     * @param  array<string, mixed>  $before
     */
    private function describeUpdate(Accommodation $accommodation, array $before): string
    {
        $name = $accommodation->accommodation_name;

        if ((float) $before['price_per_night'] !== (float) $accommodation->price_per_night) {
            $from = Number::currency($before['price_per_night'], 'PHP', precision: 0);
            $to = Number::currency($accommodation->price_per_night, 'PHP', precision: 0);

            return "Updated price_per_night of {$name} from {$from} to {$to}";
        }

        if ($before['availability_status'] !== $accommodation->availability_status) {
            return "Set {$name} availability to ".Accommodation::STATUSES[$accommodation->availability_status];
        }

        return "Updated accommodation “{$name}”";
    }
}
