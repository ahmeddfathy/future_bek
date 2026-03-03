<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactMessageStoreRequest;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;

class ContactMessageController extends Controller
{
    public function store(ContactMessageStoreRequest $request): JsonResponse
    {
        $contactMessage = ContactMessage::query()->create($request->validated());

        return response()->json([
            'message' => 'Message received successfully.',
            'data' => $contactMessage,
        ], 201);
    }
}
