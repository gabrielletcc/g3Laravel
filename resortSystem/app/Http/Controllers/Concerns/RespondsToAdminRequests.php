<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Admin buttons call the server with fetch() and expect JSON, so the page can
 * update in place and show a toast. A plain form post (JavaScript off) gets a
 * redirect back with the same message flashed as a toast.
 */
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
