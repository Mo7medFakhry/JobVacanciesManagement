<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use OpenAI\Laravel\Facades\OpenAI;
use Spatie\PdfToText\Pdf;


class ResumeAnalysisService
{
    public function extractResumeData(string $filePath)
    {
        try {
            // Extract text from the resume file (read file, and get text content)
            $rawText = $this->extractTextFromPdf($filePath);
            Log::debug(('successfully extracted text from resume: ' . strlen($rawText) . ' characters'));

            //use OpenAI API to organize and analyze the extracted text
            $response = OpenAI::chat()->create([
                'model' => 'gpt-4o-mini',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a precise resume parser. Extract information exactly as it appears in the resume without adding any interpretation or additional information.'
                    ],
                    [
                        'role' => 'user',
                        'content' => "Parse the following resume text and extract the following details in JSON format: summary, skills, experience, education.\n\nResume Text:\n" . $rawText . "\n\nReturn an empty string for any key if not found."
                    ]
                ],
                'response_format' => [
                    'type' => 'json_object'
                ],
                'temperature' => 0.1,
            ]);

            $result = $response->choices[0]->message->content;
            Log::debug('Resume parsing response: ' . $result);

            $parsedResult = json_decode($result, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('Failed to parse resume data JSON: ' . json_last_error_msg());
                throw new \RuntimeException('Failed to parse resume data from response.');
            }

            //validate and return extracted data
            $requiredKeys = ['summary', 'skills', 'experience', 'education'];
            $missingKeys = array_diff($requiredKeys, array_keys($parsedResult));
            if (count($missingKeys) > 0) {
                Log::error('Missing keys in parsed resume data: ' . implode(', ', $missingKeys));
                throw new \RuntimeException('Incomplete resume data extracted.');
            }

            //Output: summary , skills, experience, education -> json format
            //return json data
            return [
                'summary' => $parsedResult['summary'] ?? '',
                'skills' => $parsedResult['skills'] ?? '',
                'experience' => $parsedResult['experience'] ?? '',
                'education' => $parsedResult['education'] ?? ''
            ];
        } catch (\Exception $e) {
            Log::error('Error during resume analysis: ' . $e->getMessage());
            return [
                'summary' => '',
                'skills' => '',
                'experience' => '',
                'education' => ''
            ];
        }

    }

    private function extractTextFromPdf(string $filePath): string
    {
        // Common installation paths to search (including versioned folders)
        $commonPaths = [
            'C:\Program Files\xpdf-tools-win-4.06\bin64\pdftotext.exe',
            'C:\Program Files\xpdf-tools-win\bin64\pdftotext.exe',
            'C:\Program Files (x86)\xpdf-tools-win-4.06\bin64\pdftotext.exe',
            'C:\Program Files (x86)\xpdf-tools-win\bin64\pdftotext.exe',
            'C:\xpdf-tools-win\bin64\pdftotext.exe',
        ];

        // Get pdftotext path from environment or try to find it
        $pathToPdfText = env('PDFTOTEXT_PATH');

        if (!$pathToPdfText || !file_exists($pathToPdfText)) {
            // Try common installation paths
            foreach ($commonPaths as $path) {
                if (file_exists($path)) {
                    $pathToPdfText = $path;
                    break;
                }
            }

            // If still not found, try to find any xpdf-tools-win folder dynamically
            if (!$pathToPdfText || !file_exists($pathToPdfText)) {
                $xpdfBasePaths = [
                    'C:\Program Files',
                    'C:\Program Files (x86)',
                    'C:\\',
                ];

                foreach ($xpdfBasePaths as $basePath) {
                    if (is_dir($basePath)) {
                        $dirs = glob($basePath . '\xpdf-tools-win*', GLOB_ONLYDIR);
                        foreach ($dirs as $dir) {
                            $potentialPath = $dir . '\bin64\pdftotext.exe';
                            if (file_exists($potentialPath)) {
                                $pathToPdfText = $potentialPath;
                                break 2;
                            }
                            // Also try bin32
                            $potentialPath = $dir . '\bin32\pdftotext.exe';
                            if (file_exists($potentialPath)) {
                                $pathToPdfText = $potentialPath;
                                break 2;
                            }
                        }
                    }
                }
            }
        }

        // Check if pdftotext executable exists
        if (!$pathToPdfText || !file_exists($pathToPdfText)) {
            $errorMessage = "PDF text extraction tool (pdftotext.exe) not found.\n\n";
            $errorMessage .= "Please either:\n";
            $errorMessage .= "1. Install xpdf-tools-win from: https://www.xpdfreader.com/download.html\n";
            $errorMessage .= "2. Set PDFTOTEXT_PATH in your .env file to point to pdftotext.exe\n";
            $errorMessage .= "   Example: PDFTOTEXT_PATH=C:\\Program Files\\xpdf-tools-win\\bin64\\pdftotext.exe";

            Log::error("pdftotext executable not found. Searched paths: " . implode(', ', $commonPaths));
            throw new \RuntimeException($errorMessage);
        }

        // Construct the full path to the PDF file
        $pathToPdfFile = storage_path('app/public/' . $filePath);

        // Check if PDF file exists
        if (!file_exists($pathToPdfFile)) {
            Log::error("PDF file not found at: {$pathToPdfFile}");
            throw new \RuntimeException("Resume file not found: {$filePath}");
        }

        try {
            $instance = new Pdf($pathToPdfText);
            $instance->setPdf($pathToPdfFile);
            $text = $instance->text();

            if (empty(trim($text))) {
                Log::warning("Extracted text from PDF is empty: {$pathToPdfFile}");
            }

            return $text;
        } catch (\Spatie\PdfToText\Exceptions\CouldNotExtractText $e) {
            Log::error("Failed to extract text from PDF: {$pathToPdfFile}", [
                'error' => $e->getMessage(),
                'pdftotext_path' => $pathToPdfText
            ]);
            throw new \RuntimeException("Failed to extract text from resume. Please ensure the PDF file is valid and pdftotext is properly configured.", 0, $e);
        }
    }
}
