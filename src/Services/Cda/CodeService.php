<?php
namespace OpenEMR\Services\Cda;

class CodeService
{
    public function resolveCode(string $codeValue, string $codeSystemName = '', string $displayName = ''): array
    {
        if (empty($codeValue)) {
            return [
                'formatted_code' => '',
                'code_text'      => $displayName ?: 'No code information'
            ];
        }

        // Normalize code system names
        $system = strtoupper($codeSystemName);

        // Example: handle CPT codes
        if ($system === 'CPT') {
            return [
                'formatted_code' => $codeValue,
                'code_text'      => $displayName ?: 'CPT Code'
            ];
        }

        // Example: handle SNOMED CT
        if ($system === 'SNOMED CT') {
            return [
                'formatted_code' => $codeValue,
                'code_text'      => $displayName ?: 'SNOMED Concept'
            ];
        }

        // Default fallback
        return [
            'formatted_code' => $codeValue,
            'code_text'      => $displayName ?: 'Unknown code'
        ];
    }

    public function getCodeWithType(string $codeValue, string $codeSystemName, bool $formatted = false): string
    {
        if ($formatted) {
            return $codeSystemName . ':' . $codeValue;
        }
        return $codeValue;
    }

    public function dischargeOptionIdFromCode(string $code): string
    {
        // Map discharge codes to internal option IDs
        $map = [
            '306701000' => 'home',
            '306703002' => 'rehab',
            // add more mappings here
        ];
        return $map[$code] ?? '';
    }
}
