<?php

namespace App\Http\Controllers;

use App\Services\AgrivoContextBuilder;
use App\Services\OpenRouterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class ChatController extends Controller
{
    public function ask(Request $request, OpenRouterService $openRouter, AgrivoContextBuilder $contextBuilder): JsonResponse
    {
        $validated = $request->validate([
            'prompt' => ['required', 'string', 'max:4000'],
        ]);

        try {
            $context = $contextBuilder->build($request->user());
            $reply = $openRouter->ask($validated['prompt'], systemContext: $context);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'Agrivo AI belum bisa menjawab. Periksa konfigurasi OpenRouter API key atau coba lagi nanti.',
            ], 502);
        }

        return response()->json(['reply' => $reply]);
    }
}
