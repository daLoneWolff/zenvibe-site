<?php

namespace App\Services\Chatbot;

use RuntimeException;
use Smalot\PdfParser\Parser;
use ZipArchive;

class DocumentExtractor
{
    public function extractFromPath(string $path, ?string $extension = null): string
    {
        $ext = strtolower($extension ?: pathinfo($path, PATHINFO_EXTENSION));

        return match ($ext) {
            'txt', 'md', 'csv' => $this->clean((string) file_get_contents($path)),
            'pdf' => $this->extractPdf($path),
            'docx' => $this->extractDocx($path),
            default => throw new RuntimeException("Unsupported document format: .{$ext}"),
        };
    }

    private function extractPdf(string $path): string
    {
        $parser = new Parser();
        $pdf = $parser->parseFile($path);
        return $this->clean($pdf->getText());
    }

    private function extractDocx(string $path): string
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new RuntimeException('Unable to open .docx archive.');
        }

        $xml = $zip->getFromName('word/document.xml');
        $zip->close();

        if ($xml === false) {
            throw new RuntimeException('Invalid .docx file: missing word/document.xml.');
        }

        $text = preg_replace('/<\/w:p>/', "\n", $xml);
        $text = strip_tags((string) $text);
        return $this->clean(html_entity_decode($text, ENT_QUOTES | ENT_XML1, 'UTF-8'));
    }

    private function clean(string $text): string
    {
        $text = str_replace(["\r\n", "\r"], "\n", $text);
        $text = preg_replace("/[ \t]+/", ' ', $text);
        $text = preg_replace("/\n{3,}/", "\n\n", (string) $text);
        $text = trim((string) $text);
        return mb_strlen($text, 'UTF-8') > 500000
            ? mb_substr($text, 0, 500000, 'UTF-8')
            : $text;
    }

    /**
     * Split text into overlapping character chunks (matching company-ai-chatbot chunking_service.py).
     *
     * @return string[]
     */
    public function splitText(string $text, int $chunkSize = 500, int $chunkOverlap = 50): array
    {
        $text = $this->clean($text);
        if ($text === '') {
            return [];
        }

        $chunks = [];
        $len = mb_strlen($text, 'UTF-8');
        $step = max(1, $chunkSize - $chunkOverlap);

        for ($start = 0; $start < $len; $start += $step) {
            $chunk = trim(mb_substr($text, $start, $chunkSize, 'UTF-8'));
            if ($chunk !== '') {
                $chunks[] = $chunk;
            }
            if ($start + $chunkSize >= $len) {
                break;
            }
        }

        return $chunks;
    }
}
