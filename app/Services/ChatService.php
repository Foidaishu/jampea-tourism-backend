<?php

namespace App\Services;

use App\Models\Destination;
use App\Services\GeminiService;

class ChatService
{
    protected GeminiService $gemini;

    public function __construct(GeminiService $gemini)
    {
        $this->gemini = $gemini;
    }

    public function handleChat(string $message): string
    {
        $context = $this->retrieveContext($message);

        if (!$context) {
            return "Maaf, saya tidak menemukan informasi terkait di Pulau Jampea.";
        }

        $prompt = $this->buildPrompt($context, $message);

        return $this->gemini->generate($prompt);
    }

    private function retrieveContext(string $message): string
    {
        $destinations = Destination::with('category')
            ->where('name', 'like', "%$message%")
            ->orWhere('description', 'like', "%$message%")
            ->get();

        if ($destinations->isEmpty()) {
            return "";
        }

        $context = "";

        foreach ($destinations as $destination) {
            $context .= "Nama: {$destination->name}\n";
            $context .= "Kategori: {$destination->category->name}\n";
            $context .= "Deskripsi: {$destination->description}\n\n";
        }

        return $context;
    }

    private function buildPrompt(string $context, string $message): string
    {
        return "
You are a tourism assistant specialized only in Pulau Jampea.
Use ONLY the context below to answer.
If the answer is not in the context, say you don't know.

Context:
$context

User Question:
$message
";
    }
}
