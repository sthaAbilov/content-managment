<?php

namespace App\Http\Controllers;

use App\Http\Resources\PlatformAccountResource;
use App\Models\PlatformAccount;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class PlatformAccountController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $accounts = PlatformAccount::ownedBy($request->user())
            ->orderBy('platform')
            ->orderBy('account_name')
            ->get();

        return PlatformAccountResource::collection($accounts);
    }

    public function destroy(Request $request, PlatformAccount $platformAccount): Response
    {
        abort_unless($platformAccount->user_id === $request->user()->id, 403);

        $platformAccount->delete();

        return response()->noContent();
    }
}
