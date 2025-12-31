<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function index()
    {
        return view('chat');
    }

    public function sendMessage(Request $request)
    {
        $prompt = $request->input('prompt');

        if (!$prompt) {
            return redirect('/chat')->with('error', 'Silakan masukkan pertanyaan.');
        }

        try {
            // First, check available models
            $modelsResponse = Http::timeout(10)->get('http://127.0.0.1:1234/v1/models');
            
            if (!$modelsResponse->successful()) {
                throw new \Exception("Gagal mengambil daftar model dari LM Studio. Pastikan server aktif.");
            }

            $modelsData = $modelsResponse->json();
            $availableModels = $modelsData['data'] ?? [];
            
            if (empty($availableModels)) {
                throw new \Exception("Tidak ada model yang ter-LOAD di LM Studio. Silakan load model terlebih dahulu.");
            }

            $modelToUse = 'qwen2.5-vl-7b-instruct';
            $isFound = false;
            foreach ($availableModels as $m) {
                if (($m['id'] ?? '') === $modelToUse) {
                    $isFound = true;
                    break;
                }
            }
            
            if (!$isFound) {
                $modelToUse = $availableModels[0]['id'] ?? 'qwen2.5-vl-7b-instruct';
            }

            Log::info("Using LM Studio model: " . $modelToUse);

            // Call Chat Completion
            $response = Http::timeout(180)
                ->withHeaders([
                    'Accept-Charset' => 'utf-8',
                    'Content-Type' => 'application/json',
                ])
                ->post('http://127.0.0.1:1234/v1/chat/completions', [
                    'model' => $modelToUse,
                    'messages' => [
                        ['role' => 'user', 'content' => $prompt],
                    ],
                    'temperature' => 0.7,
                    'max_tokens' => 128,
                    'top_p' => 0.95,
                ]);

            if (!$response->successful()) {
                $errorData = $response->json();
                $errorMsg = $errorData['error']['message'] ?? 'Unknown Error';
                throw new \Exception("LM Studio Error: " . $errorMsg);
            }

            $result = $response->json();
            
            if (!isset($result['choices'][0]['message']['content'])) {
                Log::error('Malformed LM Studio response: ' . json_encode($result));
                throw new \Exception("Format balasan dari LM Studio tidak sesuai (Missing choices).");
            }

            $content = $result['choices'][0]['message']['content'];
            
            // Clean up any corrupted characters
            $content = mb_convert_encoding($content, 'UTF-8', 'UTF-8');
            $content = preg_replace('/[\x00-\x1F\x7F]/u', '', $content);

        } catch (\Exception $e) {
            Log::error('Chat Error: ' . $e->getMessage());
            $content = "⚠️ Gagal terhubung ke LM Studio. Mohon pastikan:\n1. LM Studio sudah dibuka.\n2. Local Server sudah di-START (Port 1234).\n3. Model qwen2.5-vl-7b-instruct sudah ter-LOAD.\n\nDetail Error: " . $e->getMessage();
        }

        if (preg_match('/^[!-\/:-@\[-`{-~]+$/', substr($content, 0, 10))) {
            $content = "⚠️ Model memberikan jawaban yang tidak terbaca. Silakan reload model di LM Studio.";
        }

        return redirect('/chat')->with([
            'prompt' => $prompt,
            'response' => $content
        ]);
    }
}
