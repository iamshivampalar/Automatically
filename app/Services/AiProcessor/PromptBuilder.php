<?php

namespace App\Services\AiProcessor;

class PromptBuilder
{
    public function buildExtractionPrompt(string $rawContent, string $contentType): array
    {
        $systemPrompt = <<<'PROMPT'
You are an expert data extraction AI specialized in Indian government recruitment notifications.
Your job is to extract structured information from raw recruitment notification content.
You must respond with valid JSON only. Do not include any text outside the JSON object.

Extract the following fields from the provided content. If a field is not found, set it to null.

Required JSON schema:
{
    "recruitment_name": "string - Full name of the recruitment/exam",
    "organization": "string - Name of the recruiting organization",
    "advertisement_number": "string - Official advertisement/notification number",
    "vacancy_count": "integer or null - Total number of vacancies",
    "qualification": "string - Required educational qualification",
    "age_limit": "string - Age limit details with relaxation info",
    "salary": "string - Pay scale or salary range",
    "application_fee": {"general": "string", "obc": "string", "sc_st": "string", "women": "string"},
    "important_dates": {"notification_date": "string", "start_date": "string", "last_date": "string", "exam_date": "string"},
    "selection_process": "string - Steps in selection process",
    "official_website": "string - Official website URL",
    "apply_online_link": "string - Direct application URL",
    "notification_pdf_link": "string - PDF notification URL",
    "confidence_score": "float between 0 and 1 - Your confidence in the extraction accuracy"
}
PROMPT;

        $userPrompt = "Content type: {$contentType}\n\nRaw content to extract from:\n\n{$rawContent}";

        return [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $userPrompt],
        ];
    }

    public function buildValidationPrompt(array $extractedData): array
    {
        $systemPrompt = <<<'PROMPT'
You are a data validation AI. Your job is to verify extracted recruitment notification data for accuracy and completeness.
Check for:
1. Logical consistency (dates make sense, vacancy count is reasonable)
2. Data format correctness (URLs are valid, numbers are proper)
3. Required fields are present
4. No obvious errors or hallucinations

Respond with valid JSON only:
{
    "is_valid": true/false,
    "confidence_score": 0.0-1.0,
    "issues": ["list of issues found"],
    "corrections": {"field_name": "corrected_value"}
}
PROMPT;

        $dataJson = json_encode($extractedData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $userPrompt = "Please validate the following extracted recruitment data:\n\n{$dataJson}";

        return [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $userPrompt],
        ];
    }
}
