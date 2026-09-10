<?php

class HtmlHelper
{
    /**
     * Sanitize HTML content from rich text editor
     * Allows safe HTML tags while removing dangerous ones
     * 
     * @param string $html The HTML content to sanitize
     * @return string Sanitized HTML
     */
    public static function sanitize($html)
    {
        if (empty($html)) {
            return '';
        }

        // Define allowed tags
        $allowedTags = '<p><br><strong><b><em><i><u><ul><ol><li><a><h1><h2><h3><h4><h5><h6><blockquote><code><pre><table><thead><tbody><tr><th><td><span><div>';

        // Strip tags that are not in the allowed list
        $cleaned = strip_tags($html, $allowedTags);

        // Remove dangerous attributes from allowed tags
        $cleaned = self::removeUnsafeAttributes($cleaned);

        return $cleaned;
    }

    /**
     * Remove potentially dangerous HTML attributes
     * 
     * @param string $html HTML content
     * @return string Cleaned HTML
     */
    private static function removeUnsafeAttributes($html)
    {
        // Remove on* event handlers (onclick, onload, etc.)
        $html = preg_replace('/\s*on\w+\s*=\s*["\'][^"\']*["\']/i', '', $html);
        
        // Remove javascript: protocol in href and src
        $html = preg_replace('/href\s*=\s*["\']javascript:[^"\']*["\']/i', '', $html);
        $html = preg_replace('/src\s*=\s*["\']javascript:[^"\']*["\']/i', '', $html);
        
        // Remove data: protocol (can be used for XSS)
        $html = preg_replace('/href\s*=\s*["\']data:[^"\']*["\']/i', '', $html);
        $html = preg_replace('/src\s*=\s*["\']data:[^"\']*["\']/i', '', $html);
        
        return $html;
    }

    /**
     * Display sanitized HTML content
     * Use this when outputting rich text content
     * 
     * @param string $html The HTML content to display
     * @return string Safe HTML for display
     */
    public static function display($html)
    {
        // Return sanitized HTML as-is for display
        return self::sanitize($html);
    }

    /**
     * Check if content contains HTML tags
     * 
     * @param string $content Content to check
     * @return bool True if HTML tags detected
     */
    public static function hasHtml($content)
    {
        return $content !== strip_tags($content);
    }

    /**
     * Convert plain text to HTML (for backward compatibility)
     * 
     * @param string $text Plain text
     * @return string HTML with line breaks
     */
    public static function textToHtml($text)
    {
        return nl2br(htmlspecialchars($text));
    }
}
