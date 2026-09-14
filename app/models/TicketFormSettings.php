<?php

/**
 * TicketFormSettings Model
 *
 * Controls how the ticket creation form is rendered:
 * - subject field type (free text vs. dropdown of predefined subjects)
 * - which optional fields are visible (phone, ext, student id, vodafone,
 *   attachments, priority)
 *
 * Stored as one row per user group (user / admin / guest) in the
 * ticket_form_settings table, keyed by a unique field_group column.
 */
class TicketFormSettings
{
    private $db;
    private $table = 'ticket_form_settings';

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Validate and normalize a group identifier.
     */
    public static function validGroup($group)
    {
        return in_array($group, ['user', 'admin', 'guest'], true) ? $group : 'user';
    }

    /**
     * Get ticket form settings for a group, falling back to defaults when missing.
     */
    public function get($group = 'user')
    {
        $group = self::validGroup($group);
        $query = "SELECT * FROM " . $this->table . " WHERE field_group = :group LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':group', $group);
        $stmt->execute();
        $row = $stmt->fetch();

        if ($row) {
            return $row;
        }

        return [
            'field_group' => $group,
            'subject_type' => 'text',
            'show_phone' => 1,
            'show_ext' => 1,
            'show_student_id' => 1,
            'show_vodafone' => 1,
            'show_attachments' => 1,
            'show_priority' => 1,
            'updated_at' => date('Y-m-d H:i:s')
        ];
    }

    /**
     * Update the settings row for a group. Creates the row on first use.
     */
    public function update($data, $group = 'user')
    {
        $group = self::validGroup($group);
        $query = "INSERT INTO " . $this->table . " (field_group, subject_type, show_phone, show_ext, show_student_id, show_vodafone, show_attachments, show_priority, updated_at)
                  VALUES (:field_group, :subject_type, :show_phone, :show_ext, :show_student_id, :show_vodafone, :show_attachments, :show_priority, NOW())
                  ON DUPLICATE KEY UPDATE
                      subject_type = VALUES(subject_type),
                      show_phone = VALUES(show_phone),
                      show_ext = VALUES(show_ext),
                      show_student_id = VALUES(show_student_id),
                      show_vodafone = VALUES(show_vodafone),
                      show_attachments = VALUES(show_attachments),
                      show_priority = VALUES(show_priority),
                      updated_at = NOW()";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':field_group', $group);

        $stmt->bindParam(':subject_type', $data['subject_type']);
        $stmt->bindParam(':show_phone', $data['show_phone'], PDO::PARAM_INT);
        $stmt->bindParam(':show_ext', $data['show_ext'], PDO::PARAM_INT);
        $stmt->bindParam(':show_student_id', $data['show_student_id'], PDO::PARAM_INT);
        $stmt->bindParam(':show_vodafone', $data['show_vodafone'], PDO::PARAM_INT);
        $stmt->bindParam(':show_attachments', $data['show_attachments'], PDO::PARAM_INT);
        $stmt->bindParam(':show_priority', $data['show_priority'], PDO::PARAM_INT);

        return $stmt->execute();
    }
}