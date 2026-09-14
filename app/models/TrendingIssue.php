<?php

/**
 * TrendingIssue Model
 * Tracks repeated help topics and subject patterns to auto-escalate priority
 */
class TrendingIssue
{
    private $db;
    private $occurrenceTable = 'issue_occurrences';
    private $rulesTable = 'priority_escalation_rules';

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Record a ticket occurrence for trending analysis
     * 
     * @param int $ticketId
     * @param int $userId
     * @param string $subject
     * @param int $helpTopicId
     */
    public function recordOccurrence($ticketId, $userId, $subject, $helpTopicId = null)
    {
        // Normalize subject for pattern matching (remove special chars, lowercase, trim)
        $normalized = $this->normalizeSubject($subject);
        $subjectHash = md5($normalized);

        $query = "INSERT INTO " . $this->occurrenceTable . "
                  (ticket_id, user_id, subject_hash, subject_normalized, help_topic_id, created_at)
                  VALUES
                  (:ticket_id, :user_id, :subject_hash, :subject_normalized, :help_topic_id, NOW())";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':ticket_id', $ticketId);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':subject_hash', $subjectHash);
        $stmt->bindParam(':subject_normalized', $normalized);
        $stmt->bindParam(':help_topic_id', $helpTopicId);

        return $stmt->execute();
    }

    /**
     * Check if priority should be escalated based on trending patterns
     * 
     * @param string $subject
     * @param int $helpTopicId
     * @param int $excludeUserId Don't count tickets from this user (current user)
     * @return array ['should_escalate' => bool, 'priority' => string, 'reason' => string]
     */
    public function checkForEscalation($subject, $helpTopicId = null, $excludeUserId = null)
    {
        $result = [
            'should_escalate' => false,
            'priority' => null,
            'reason' => null,
            'trend_count' => 0,
            'rule_type' => null,
            'help_topic_id' => null,
            'subject_hash' => null,
            'time_window_hours' => null
        ];

        // Get active escalation rules
        $rules = $this->getActiveRules();
        
        if (empty($rules)) {
            return $result;
        }

        $normalized = $this->normalizeSubject($subject);
        $subjectHash = md5($normalized);

        foreach ($rules as $rule) {
            $count = 0;
            $timeLimit = date('Y-m-d H:i:s', strtotime("-{$rule['time_window_hours']} hours"));

            if ($rule['rule_type'] === 'help_topic' && $helpTopicId) {
                // Skip rules that are scoped to a different specific help topic
                if (!empty($rule['help_topic_id']) && (int)$rule['help_topic_id'] !== (int)$helpTopicId) {
                    continue;
                }

                // Count occurrences of this help topic from different users
                $count = $this->countHelpTopicOccurrences($helpTopicId, $timeLimit, $excludeUserId);
                
                if ($count >= $rule['occurrence_count']) {
                    $result['should_escalate'] = true;
                    $result['priority'] = $rule['escalate_to_priority'];
                    $result['reason'] = "Help topic reported {$count} times in {$rule['time_window_hours']} hours (threshold: {$rule['occurrence_count']})";
                    $result['trend_count'] = $count;
                    $result['rule_type'] = 'help_topic';
                    $result['help_topic_id'] = $helpTopicId;
                    $result['time_window_hours'] = $rule['time_window_hours'];
                    return $result; // Return highest priority rule that matches
                }
            } 
            elseif ($rule['rule_type'] === 'subject_pattern') {
                // Count occurrences of similar subjects from different users
                $count = $this->countSubjectPatternOccurrences($subjectHash, $timeLimit, $excludeUserId);
                
                if ($count >= $rule['occurrence_count']) {
                    $result['should_escalate'] = true;
                    $result['priority'] = $rule['escalate_to_priority'];
                    $result['reason'] = "Similar subject reported {$count} times in {$rule['time_window_hours']} hours (threshold: {$rule['occurrence_count']})";
                    $result['trend_count'] = $count;
                    $result['rule_type'] = 'subject_pattern';
                    $result['subject_hash'] = $subjectHash;
                    $result['time_window_hours'] = $rule['time_window_hours'];
                    return $result;
                }
            }
        }

        return $result;
    }

    /**
     * Count help topic occurrences from different users within time window
     */
    private function countHelpTopicOccurrences($helpTopicId, $timeLimit, $excludeUserId = null)
    {
        $query = "SELECT COUNT(DISTINCT user_id) as count
                  FROM " . $this->occurrenceTable . "
                  WHERE help_topic_id = :help_topic_id
                  AND created_at >= :time_limit";
        
        if ($excludeUserId) {
            $query .= " AND user_id != :exclude_user_id";
        }

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':help_topic_id', $helpTopicId);
        $stmt->bindParam(':time_limit', $timeLimit);
        
        if ($excludeUserId) {
            $stmt->bindParam(':exclude_user_id', $excludeUserId);
        }

        $stmt->execute();
        $result = $stmt->fetch();
        return $result['count'] ?? 0;
    }

    /**
     * Count subject pattern occurrences from different users within time window
     */
    private function countSubjectPatternOccurrences($subjectHash, $timeLimit, $excludeUserId = null)
    {
        $query = "SELECT COUNT(DISTINCT user_id) as count
                  FROM " . $this->occurrenceTable . "
                  WHERE subject_hash = :subject_hash
                  AND created_at >= :time_limit";
        
        if ($excludeUserId) {
            $query .= " AND user_id != :exclude_user_id";
        }

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':subject_hash', $subjectHash);
        $stmt->bindParam(':time_limit', $timeLimit);
        
        if ($excludeUserId) {
            $stmt->bindParam(':exclude_user_id', $excludeUserId);
        }

        $stmt->execute();
        $result = $stmt->fetch();
        return $result['count'] ?? 0;
    }

    /**
     * Get active escalation rules ordered by priority (highest first)
     */
    private function getActiveRules()
    {
        $query = "SELECT * FROM " . $this->rulesTable . "
                  WHERE is_active = TRUE
                  ORDER BY 
                    CASE escalate_to_priority
                        WHEN 'urgent' THEN 4
                        WHEN 'high' THEN 3
                        WHEN 'medium' THEN 2
                        WHEN 'low' THEN 1
                    END DESC,
                    occurrence_count ASC";

        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get trending help topics within a date range
     */
    public function getTrendingHelpTopics($startDate = null, $endDate = null, $limit = 10)
    {
        if (!$startDate) {
            $startDate = date('Y-m-d', strtotime('-7 days'));
        }
        if (!$endDate) {
            $endDate = date('Y-m-d');
        }

        $query = "SELECT ht.id, ht.name as topic_name, COUNT(DISTINCT io.user_id) as unique_users,
                         COUNT(*) as occurrence_count,
                         MAX(io.created_at) as last_occurrence
                  FROM " . $this->occurrenceTable . " io
                  JOIN help_topics ht ON io.help_topic_id = ht.id
                  WHERE io.created_at >= :start_date
                    AND io.created_at < DATE_ADD(:end_date, INTERVAL 1 DAY)
                  GROUP BY ht.id, ht.name
                  HAVING unique_users >= 2
                  ORDER BY unique_users DESC, occurrence_count DESC
                  LIMIT :limit";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get trending subject patterns within a date range
     */
    public function getTrendingSubjects($startDate = null, $endDate = null, $limit = 10)
    {
        if (!$startDate) {
            $startDate = date('Y-m-d', strtotime('-7 days'));
        }
        if (!$endDate) {
            $endDate = date('Y-m-d');
        }

        $query = "SELECT subject_normalized, COUNT(DISTINCT user_id) as unique_users,
                         COUNT(*) as occurrence_count,
                         MAX(created_at) as last_occurrence
                  FROM " . $this->occurrenceTable . "
                  WHERE created_at >= :start_date
                    AND created_at < DATE_ADD(:end_date, INTERVAL 1 DAY)
                  GROUP BY subject_hash, subject_normalized
                  HAVING unique_users >= 2
                  ORDER BY unique_users DESC, occurrence_count DESC
                  LIMIT :limit";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Normalize subject for pattern matching
     * Remove special characters, extra spaces, convert to lowercase
     */
    public function normalizeSubject($subject)
    {
        $normalized = strtolower($subject);
        $normalized = preg_replace('/[^a-z0-9\s]/', '', $normalized);
        $normalized = preg_replace('/\s+/', ' ', $normalized);
        return trim($normalized);
    }

    /**
     * Get all escalation rules
     */
    public function getAllRules()
    {
        $query = "SELECT * FROM " . $this->rulesTable . " ORDER BY escalate_to_priority DESC, occurrence_count ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Update escalation rule
     */
    public function updateRule($id, $data)
    {
        $helpTopicId = $this->resolveHelpTopicId($data);

        $query = "UPDATE " . $this->rulesTable . "
                  SET rule_name = :rule_name,
                      rule_type = :rule_type,
                      help_topic_id = :help_topic_id,
                      occurrence_count = :occurrence_count,
                      time_window_hours = :time_window_hours,
                      escalate_to_priority = :escalate_to_priority,
                      is_active = :is_active,
                      updated_at = NOW()
                  WHERE id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':rule_name', $data['rule_name']);
        $stmt->bindParam(':rule_type', $data['rule_type']);
        if ($helpTopicId !== null) {
            $stmt->bindValue(':help_topic_id', $helpTopicId, PDO::PARAM_INT);
        } else {
            $stmt->bindValue(':help_topic_id', null, PDO::PARAM_NULL);
        }
        $stmt->bindParam(':occurrence_count', $data['occurrence_count']);
        $stmt->bindParam(':time_window_hours', $data['time_window_hours']);
        $stmt->bindParam(':escalate_to_priority', $data['escalate_to_priority']);
        $stmt->bindParam(':is_active', $data['is_active']);

        return $stmt->execute();
    }

    /**
     * Create new escalation rule
     */
    public function createRule($data)
    {
        $helpTopicId = $this->resolveHelpTopicId($data);

        $query = "INSERT INTO " . $this->rulesTable . "
                  (rule_name, rule_type, help_topic_id, occurrence_count, time_window_hours, escalate_to_priority, is_active)
                  VALUES
                  (:rule_name, :rule_type, :help_topic_id, :occurrence_count, :time_window_hours, :escalate_to_priority, :is_active)";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':rule_name', $data['rule_name']);
        $stmt->bindParam(':rule_type', $data['rule_type']);
        if ($helpTopicId !== null) {
            $stmt->bindValue(':help_topic_id', $helpTopicId, PDO::PARAM_INT);
        } else {
            $stmt->bindValue(':help_topic_id', null, PDO::PARAM_NULL);
        }
        $stmt->bindParam(':occurrence_count', $data['occurrence_count']);
        $stmt->bindParam(':time_window_hours', $data['time_window_hours']);
        $stmt->bindParam(':escalate_to_priority', $data['escalate_to_priority']);
        $stmt->bindParam(':is_active', $data['is_active']);

        if ($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Resolve the help topic ID from submitted data
     * Supports both 'help_topic_id' and 'specific_topic_id' keys
     */
    private function resolveHelpTopicId($data)
    {
        if (!empty($data['help_topic_id'])) {
            return (int)$data['help_topic_id'];
        }
        if (!empty($data['specific_topic_id'])) {
            return (int)$data['specific_topic_id'];
        }
        return null;
    }

    /**
     * Get single rule by ID
     */
    public function getRuleById($id)
    {
        $query = "SELECT * FROM " . $this->rulesTable . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Delete escalation rule
     */
    public function deleteRule($id)
    {
        $query = "DELETE FROM " . $this->rulesTable . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    /**
     * Escalate existing tickets when trending threshold is reached
     * 
     * @param int $helpTopicId
     * @param string $subjectHash
     * @param string $newPriority
     * @param string $reason
     * @param int $hoursBack
     * @return array List of escalated ticket IDs
     */
    public function escalateExistingTickets($helpTopicId = null, $subjectHash = null, $newPriority, $reason, $hoursBack = 24)
    {
        $escalatedTickets = [];
        $timeLimit = date('Y-m-d H:i:s', strtotime("-{$hoursBack} hours"));

        // Build query based on whether we're matching by topic or subject
        if ($helpTopicId) {
            // Escalate tickets with same help topic that aren't already escalated by trend
            $query = "SELECT DISTINCT t.id, t.priority, t.sla_id
                      FROM tickets t
                      JOIN issue_occurrences io ON t.id = io.ticket_id
                      WHERE io.help_topic_id = :help_topic_id
                      AND io.created_at >= :time_limit
                      AND t.status != 'closed'
                      AND (t.escalated_by_trend = 0 OR t.escalated_by_trend IS NULL)";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':help_topic_id', $helpTopicId);
            $stmt->bindParam(':time_limit', $timeLimit);
        } elseif ($subjectHash) {
            // Escalate tickets with similar subjects
            $query = "SELECT DISTINCT t.id, t.priority, t.sla_id
                      FROM tickets t
                      JOIN issue_occurrences io ON t.id = io.ticket_id
                      WHERE io.subject_hash = :subject_hash
                      AND io.created_at >= :time_limit
                      AND t.status != 'closed'
                      AND (t.escalated_by_trend = 0 OR t.escalated_by_trend IS NULL)";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':subject_hash', $subjectHash);
            $stmt->bindParam(':time_limit', $timeLimit);
        } else {
            return $escalatedTickets; // No criteria provided
        }

        $stmt->execute();
        $tickets = $stmt->fetchAll();

        // Get SLA for the new priority
        $slaQuery = "SELECT id FROM slas WHERE priority = :priority LIMIT 1";
        $slaStmt = $this->db->prepare($slaQuery);
        $slaStmt->bindParam(':priority', $newPriority);
        $slaStmt->execute();
        $sla = $slaStmt->fetch();
        $newSlaId = $sla['id'] ?? null;

        // Update each ticket
        foreach ($tickets as $ticket) {
            // Only escalate if new priority is higher than current
            if ($this->isPriorityHigher($newPriority, $ticket['priority'])) {
                $updateQuery = "UPDATE tickets 
                               SET priority = :priority,
                                   sla_id = :sla_id,
                                   escalated_by_trend = 1,
                                   trend_reason = :reason,
                                   updated_at = NOW()
                               WHERE id = :ticket_id";
                
                $updateStmt = $this->db->prepare($updateQuery);
                $updateStmt->bindParam(':priority', $newPriority);
                $updateStmt->bindParam(':sla_id', $newSlaId);
                $updateStmt->bindParam(':reason', $reason);
                $updateStmt->bindParam(':ticket_id', $ticket['id']);
                
                if ($updateStmt->execute()) {
                    $escalatedTickets[] = $ticket['id'];
                }
            }
        }

        return $escalatedTickets;
    }

    /**
     * Check if priority A is higher than priority B
     */
    private function isPriorityHigher($priorityA, $priorityB)
    {
        $levels = [
            'LOW' => 1,
            'MEDIUM' => 2,
            'HIGH' => 3,
            'URGENT' => 4
        ];

        $levelA = $levels[strtoupper($priorityA)] ?? 0;
        $levelB = $levels[strtoupper($priorityB)] ?? 0;

        return $levelA > $levelB;
    }
}
