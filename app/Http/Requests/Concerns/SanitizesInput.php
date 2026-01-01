<?php

namespace App\Http\Requests\Concerns;

trait SanitizesInput
{
    /**
     * Prepare the data for validation by sanitizing HTML inputs
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'description' => $this->sanitizeHtmlField('description'),
            'root_cause_analysis' => $this->sanitizeHtmlField('root_cause_analysis'),
            'corrective_action' => $this->sanitizeHtmlField('corrective_action'),
            'preventive_action' => $this->sanitizeHtmlField('preventive_action'),
        ]);
    }

    /**
     * Sanitize a single HTML field using HTMLPurifier
     */
    private function sanitizeHtmlField(?string $fieldName): mixed
    {
        $value = $this->input($fieldName);

        // Return as-is if not a string (e.g., arrays, null, etc.)
        if (! is_string($value)) {
            return $value;
        }

        // Return empty strings as-is
        if ($value === '') {
            return $value;
        }

        // Use HTMLPurifier to clean the input
        return clean($value, [
            'HTML.Allowed' => 'p,br,strong,em,u,s,ul,ol,li,blockquote,h1,h2,h3,h4,h5,h6,code,pre,a[href|rel|target]',
            'AutoFormat.RemoveEmpty' => true,
            'AutoFormat.AutoParagraph' => false,
            'AutoFormat.Linkify' => true,
            'HTML.Nofollow' => true,
            'URI.DisableExternalResources' => true,
            'URI.DisableExternal' => false,
            'Attr.AllowedFrameTargets' => ['_blank'],
            'HTML.TargetBlank' => true,
        ]);
    }
}
