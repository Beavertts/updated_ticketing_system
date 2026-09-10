<?php

/**
 * Priority Helper
 * Handles auto-prioritization of tickets based on keyword matching
 */
class PriorityHelper
{
    /**
     * Analyze ticket content and suggest priority based on help topic keywords
     * 
     * @param string $title Ticket title
     * @param string $description Ticket description
     * @param int $helpTopicId Help topic ID (optional)
     * @param bool $returnDetails If true, returns array with priority and matched keywords
     * @return string|array Suggested priority or array with details
     */
    public static function suggestPriority($title, $description, $helpTopicId = null, $returnDetails = false)
    {
        $helpTopicModel = new HelpTopic();
        
        // Combine title and description for analysis
        $content = strtolower($title . ' ' . $description);
        
        // Get all help topics with keywords (now returns JSON arrays)
        $topicsWithKeywords = $helpTopicModel->getAllWithKeywords();
        
        if (empty($topicsWithKeywords)) {
            // No keyword rules defined, return default
            return $returnDetails 
                ? ['priority' => PRIORITY_MEDIUM, 'matched_keywords' => [], 'auto_assigned' => false]
                : PRIORITY_MEDIUM;
        }
        
        $matchedPriorities = [];
        $matchedKeywords = [];
        
        // Check each help topic's keywords
        foreach ($topicsWithKeywords as $topic) {
            if (empty($topic['keywords']) || !is_array($topic['keywords'])) {
                continue;
            }
            
            // Each keyword is now a JSON object: {"keyword": "urgent", "priority": "urgent"}
            foreach ($topic['keywords'] as $keywordObj) {
                if (empty($keywordObj['keyword'])) {
                    continue;
                }
                
                $keyword = strtolower(trim($keywordObj['keyword']));
                $priority = $keywordObj['priority'] ?? PRIORITY_MEDIUM;
                
                // Check for keyword match (whole word or phrase)
                if (strpos($content, $keyword) !== false) {
                    // Keyword matched - use the assigned priority
                    $matchedPriorities[] = $priority;
                    $matchedKeywords[] = $keyword;
                }
            }
        }
        
        // If matches found, return the highest priority
        if (!empty($matchedPriorities)) {
            $priority = self::getHighestPriority($matchedPriorities);
            return $returnDetails 
                ? ['priority' => $priority, 'matched_keywords' => $matchedKeywords, 'auto_assigned' => true]
                : $priority;
        }
        
        // No matches found, return default
        return $returnDetails 
            ? ['priority' => PRIORITY_MEDIUM, 'matched_keywords' => [], 'auto_assigned' => false]
            : PRIORITY_MEDIUM;
    }
    
    /**
     * Get the highest priority from an array of priorities
     * 
     * @param array $priorities Array of priority strings
     * @return string Highest priority
     */
    private static function getHighestPriority($priorities)
    {
        $priorityLevels = [
            PRIORITY_URGENT => 4,
            PRIORITY_HIGH => 3,
            PRIORITY_MEDIUM => 2,
            PRIORITY_LOW => 1
        ];
        
        $highestLevel = 0;
        $highestPriority = PRIORITY_MEDIUM;
        
        foreach ($priorities as $priority) {
            $level = $priorityLevels[$priority] ?? 0;
            if ($level > $highestLevel) {
                $highestLevel = $level;
                $highestPriority = $priority;
            }
        }
        
        return $highestPriority;
    }
    
    /**
     * Get priority explanation based on matched keywords
     * 
     * @param string $title Ticket title
     * @param string $description Ticket description
     * @return string Explanation of why this priority was assigned
     */
    public static function getPriorityExplanation($title, $description)
    {
        $helpTopicModel = new HelpTopic();
        $content = strtolower($title . ' ' . $description);
        $topicsWithKeywords = $helpTopicModel->getAllWithKeywords();
        
        $matchedKeywords = [];
        
        foreach ($topicsWithKeywords as $topic) {
            if (empty($topic['keywords'])) {
                continue;
            }
            
            $keywords = array_map('trim', explode(',', strtolower($topic['keywords'])));
            
            foreach ($keywords as $keyword) {
                if (empty($keyword)) {
                    continue;
                }
                
                if (strpos($content, $keyword) !== false) {
                    $matchedKeywords[] = "'" . $keyword . "'";
                }
            }
        }
        
        if (empty($matchedKeywords)) {
            return "Default priority (no keywords matched)";
        }
        
        return "Matched keywords: " . implode(', ', array_unique($matchedKeywords));
    }
}
