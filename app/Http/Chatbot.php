<?php

namespace App\Http;

use App\Services\Chatbot\RagService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class Chatbot
{
    public function __construct(private readonly RagService $rag) {}

    public function chat(Request $request): JsonResponse
    {
        $data = $request->validate([
            'question' => 'required|string|max:1500',
            'conversation_id' => 'nullable|uuid',
        ]);

        $mode=BotDesk::settings()['mode'];
        if($mode==='off')return response()->json(['error'=>'The chat is currently offline.'],503);

        try {
            $sessionConv = $request->session()->get('vz_chat_conv');
            $requestedConv = $data['conversation_id'] ?? null;
            $boundConv = ($requestedConv !== null && is_string($sessionConv) && hash_equals($sessionConv, $requestedConv))
                ? $sessionConv
                : null;

            $result = BotDesk::localReply($data['question'],$boundConv,$mode==='faq'||!$this->rag->isConfigured())
                ?? $this->rag->chat($data['question'], $boundConv);
            if (!empty($result['conversation_id'])) {
                $request->session()->put('vz_chat_conv', $result['conversation_id']);
            }
            return response()->json($result);
        } catch (Throwable $e) {
            report($e);
            return response()->json([
                'error' => 'Sorry, I could not reach the AI assistant right now. Please try again or contact us on WhatsApp.',
            ], 502);
        }
    }

    public function listDocuments(): JsonResponse
    {
        $docs = DB::table('chatbot_documents as d')
            ->leftJoin('chatbot_chunks as c', 'c.document_id', '=', 'd.id')
            ->select('d.id', 'd.title', 'd.source_type', 'd.file_name', 'd.created_at', DB::raw('COUNT(c.id) as chunks_count'))
            ->groupBy('d.id', 'd.title', 'd.source_type', 'd.file_name', 'd.created_at')
            ->orderByDesc('d.id')
            ->get();

        return response()->json(['documents' => $docs]);
    }

    public function uploadDocument(Request $request): JsonResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,docx,txt,md|max:10240',
            'title' => 'nullable|string|max:200',
        ]);

        if (!$this->rag->isConfigured()) {
            return response()->json(['error' => 'GEMINI_API_KEY is not configured.'], 503);
        }

        $file = $request->file('file');
        try {
            $chunks = DB::transaction(fn()=>$this->rag->indexFile(
                $file->getRealPath(),
                $request->input('title'),
                $file->getClientOriginalName()
            ));
            if(!$chunks)return response()->json(['error'=>'No readable text was found.'],422);
        } catch (Throwable $e) {
            report($e);
            return response()->json([
                'error' => 'Could not extract or index this document. Please check that the file is a valid PDF, DOCX, TXT, or MD file.',
            ], 422);
        }

        return response()->json([
            'message' => 'Document indexed successfully.',
            'file' => $file->getClientOriginalName(),
            'chunks' => $chunks,
        ], 201);
    }

    public function deleteDocument(int $id): JsonResponse
    {
        $deleted = DB::table('chatbot_documents')->where('id', $id)->delete();
        abort_unless($deleted > 0, 404);
        return response()->json(['message' => 'Document deleted.']);
    }

    public function reindexCms(): JsonResponse
    {
        if (!$this->rag->isConfigured()) {
            return response()->json(['error' => 'GEMINI_API_KEY is not configured.'], 503);
        }

        try {
            $chunks = DB::transaction(fn()=>$this->rag->indexCmsPages());
        } catch (Throwable $e) {
            report($e);
            return response()->json(['error'=>'Indexing failed. Existing documents were retained. Check your model, quota and server logs.'],502);
        }
        return response()->json([
            'message' => 'CMS pages re-indexed successfully.',
            'chunks' => $chunks,
        ]);
    }
}
