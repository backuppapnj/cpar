import DOMPurify from 'dompurify'

/**
 * Sanitize HTML content to prevent XSS attacks
 * @param dirty - The potentially unsafe HTML string
 * @returns Sanitized HTML string safe for rendering
 */
export function sanitizeHtml(dirty: string): string {
    return DOMPurify.sanitize(dirty, {
        // Allow common formatting tags
        ALLOWED_TAGS: [
            'p',
            'br',
            'strong',
            'em',
            'u',
            's',
            'ul',
            'ol',
            'li',
            'blockquote',
            'h1',
            'h2',
            'h3',
            'h4',
            'h5',
            'h6',
            'code',
            'pre',
            'a',
        ],
        // Allow specific attributes
        ALLOWED_ATTR: ['href', 'rel', 'target', 'class'],
        // Force links to open in new tab
        ADD_ATTR: ['target'],
        // Remove any data attributes
        FORBID_ATTR: ['data-*', 'style'],
        // Forbid <script>, <iframe>, <object>, etc.
        FORBID_TAGS: ['script', 'iframe', 'object', 'embed', 'form', 'input'],
    })
}

/**
 * React component helper to render sanitized HTML
 * Usage: <div {...createSanitizedMarkup(content)} />
 */
export function createSanitizedMarkup(content: string): {
    dangerouslySetInnerHTML: { __html: string }
} {
    return {
        dangerouslySetInnerHTML: { __html: sanitizeHtml(content) },
    }
}

/**
 * Strip all HTML tags and return plain text
 * Useful for displaying snippets or previews
 */
export function stripHtml(html: string): string {
    return DOMPurify.sanitize(html, { ALLOWED_TAGS: [] })
}
