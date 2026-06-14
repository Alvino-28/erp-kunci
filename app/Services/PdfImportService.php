<?php

namespace App\Services;

use Smalot\PdfParser\Parser;

class PdfImportService
{
    public function extractBasicData(string $path): array
    {
        try {
            $parser = new Parser();
            $pdf = $parser->parseFile($path);
            $text = trim($pdf->getText());

            return [
                'text' => $text,
                'supplier' => $this->match('/supplier[:\s]+([^\n]+)/i', $text),
                'document_number' => $this->match('/(invoice|nota|purchase)[\s#:.-]+([A-Z0-9\-\/]+)/i', $text, 2),
                'date' => $this->match('/(\d{2}[\/\-]\d{2}[\/\-]\d{4})/i', $text),
                'total' => $this->match('/total[:\sRp]*([\d\.,]+)/i', $text),
            ];
        } catch (\Throwable $e) {
            return [
                'text' => null,
                'supplier' => null,
                'document_number' => null,
                'date' => null,
                'total' => null,
                'error' => $e->getMessage(),
            ];
        }
    }

    protected function match(string $pattern, ?string $text, int $group = 1): ?string
    {
        if (! $text) {
            return null;
        }

        if (preg_match($pattern, $text, $matches)) {
            return trim($matches[$group] ?? '');
        }

        return null;
    }
}
