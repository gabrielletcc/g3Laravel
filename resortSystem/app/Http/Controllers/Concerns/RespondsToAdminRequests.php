<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

// Admin responses: JSON for fetch() calls, redirect + toast for normal posts.
// Usage: return $this->respond($request, 'Saved', ['html' => $row]);
trait RespondsToAdminRequests
{
    /**
     * @param  array<string, mixed>  $data
     */
    protected function respond(Request $request, string $message, array $data = [], int $status = 200): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message] + $data, $status);
        }

        return back()->with('toast', $message);
    }
}
