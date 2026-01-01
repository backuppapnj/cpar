<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

class SecureFileUpload implements ValidationRule
{
    /**
     * Allowed file types with their magic bytes (file signatures)
     */
    private const ALLOWED_TYPES = [
        'pdf' => [
            'mime' => ['application/pdf'],
            'magic' => ['25504446'], // %PDF
        ],
        'jpg' => [
            'mime' => ['image/jpeg'],
            'magic' => ['FFD8FFE0', 'FFD8FFE1', 'FFD8FFE2', 'FFD8FFE3', 'FFD8FFE8'], // JPEG signatures
        ],
        'png' => [
            'mime' => ['image/png'],
            'magic' => ['89504E47'], // PNG signature
        ],
        'docx' => [
            'mime' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
            'magic' => ['504B0304'], // ZIP signature (DOCX is a ZIP file)
        ],
    ];

    private const MAX_SIZE = 5 * 1024 * 1024; // 5MB in bytes

    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $value instanceof UploadedFile) {
            $fail('File tidak valid.');

            return;
        }

        // Check file size
        if ($value->getSize() > self::MAX_SIZE) {
            $fail('Ukuran file maksimal 5MB.');

            return;
        }

        // Get file extension
        $extension = strtolower($value->getClientOriginalExtension());

        // Check if extension is allowed
        if (! isset(self::ALLOWED_TYPES[$extension])) {
            $fail('Format file harus: pdf, jpg, png, atau docx.');

            return;
        }

        // Check MIME type
        $mimeType = $value->getMimeType();
        $allowedMimes = self::ALLOWED_TYPES[$extension]['mime'];

        if (! in_array($mimeType, $allowedMimes)) {
            $fail('Tipe file tidak sesuai dengan ekstensi.');

            return;
        }

        // Check magic bytes (file signature)
        $fileHandle = fopen($value->getRealPath(), 'rb');
        if ($fileHandle === false) {
            $fail('File tidak dapat dibaca.');

            return;
        }

        $magicBytes = bin2hex(fread($fileHandle, 8)); // Read first 8 bytes
        fclose($fileHandle);

        $allowedMagicBytes = self::ALLOWED_TYPES[$extension]['magic'];
        $isValidSignature = false;

        foreach ($allowedMagicBytes as $signature) {
            if (str_starts_with(strtoupper($magicBytes), $signature)) {
                $isValidSignature = true;
                break;
            }
        }

        if (! $isValidSignature) {
            $fail('File signature tidak valid. File mungkin corrupt atau berbahaya.');

            return;
        }

        // Additional check for executable files disguised as images
        $this->checkForEmbeddedExecutable($value, $fail);
    }

    /**
     * Check for embedded executable code (polyglot files)
     */
    private function checkForEmbeddedExecutable(UploadedFile $file, Closure $fail): void
    {
        $content = file_get_contents($file->getRealPath());

        // Check for PHP tags
        if (str_contains($content, '<?php') || str_contains($content, '<?=')) {
            $fail('File mengandung kode PHP yang tidak diizinkan.');

            return;
        }

        // Check for common executable patterns
        $dangerousPatterns = [
            'eval(',
            'exec(',
            'system(',
            'passthru(',
            'shell_exec(',
            'MZ', // PE executable signature
            '#!/', // Shell script
        ];

        foreach ($dangerousPatterns as $pattern) {
            if (str_contains($content, $pattern)) {
                $fail('File mengandung konten berbahaya.');

                return;
            }
        }
    }
}
