<?php

namespace App\Http\Controllers;

use App\Models\ApiKey;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ApiKeyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $apiKeys = $user->apiKeys()->get();

        return Inertia::render('ApiKeys/Index', [
            'apiKeys' => $apiKeys,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $secret_key = Str::random(50);
        $secret_key_hashed = hash('sha256', $secret_key);

        $apiKey = ApiKey::create([
            'uuid' => 'key-'.Str::uuid(),
            'user_id' => $request->user()->id,
            'key' => $secret_key_hashed,
            'name' => $request->name,
        ]);

        return redirect()->route('api-keys.index')->with('new-key', $secret_key);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ApiKey $apiKey)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ApiKey $apiKey)
    {
        //
    }
}
