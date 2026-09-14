<?php

/**
 * TicketFormField Model
 *
 * Admin-defined custom fields (label + field type) shown on the ticket
 * creation form. Values submitted for these fields are stored on the
 * ticket under `tickets.custom_fields` (JSON: label => value).
 */
class TicketFormField
{
    private $db;
    private $table = 'ticket_form_fields';

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public static function allowedTypes()
    {
        return ['text', 'textarea', 'select', 'number', 'date', 'email'];
    }

    /**
     * Validate and normalize a group identifier.
     */
    public static function validGroup($group)
    {
        return in_array($group, ['user', 'admin', 'guest'], true) ? $group : 'user';
    }

    /**
     * Get all fields for one group (used by the admin builder)
     */
    public function getAll($group = 'user')
    {
        $group = self::validGroup($group);
        $query = "SELECT * FROM " . $this->table . " WHERE field_group = :group ORDER BY sort_order ASC, id ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':group', $group);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get only active fields for one group, in display order
     */
    public function getActive($group = 'user')
    {
        $group = self::validGroup($group);
        $query = "SELECT * FROM " . $this->table . " WHERE field_group = :group AND is_active = 1 ORDER BY sort_order ASC, id ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':group', $group);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get one field by ID
     */
    public function getById($id)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Insert or update a field. New fields are created for the given group.
     */
    public function save($data, $id = null, $group = 'user')
    {
        $group = self::validGroup($group);
        $label = trim($data['label'] ?? '');
        $field_type = in_array($data['field_type'] ?? '', self::allowedTypes()) ? $data['field_type'] : 'text';
        $options = $data['options'] ?? null;
        $is_required = !empty($data['is_required']) ? 1 : 0;
        $sort_order = (int)($data['sort_order'] ?? 0);
        $is_active = !empty($data['is_active']) ? 1 : 0;

        if ($options !== null) {
            $options = trim((string)$options);
            $options = $options === '' ? null : $options;
        }

        if ($id) {
            $query = "UPDATE " . $this->table . "
                      SET label = :label,
                          field_type = :field_type,
                          options = :options,
                          is_required = :is_required,
                          sort_order = :sort_order,
                          is_active = :is_active,
                          updated_at = NOW()
                      WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':label', $label);
            $stmt->bindParam(':field_type', $field_type);
            $stmt->bindParam(':options', $options);
            $stmt->bindParam(':is_required', $is_required);
            $stmt->bindParam(':sort_order', $sort_order);
            $stmt->bindParam(':is_active', $is_active);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        }

        $query = "INSERT INTO " . $this->table . "
                  (field_group, label, field_type, options, is_required, sort_order, is_active, created_at, updated_at)
                  VALUES
                  (:field_group, :label, :field_type, :options, :is_required, :sort_order, :is_active, NOW(), NOW())";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':field_group', $group);
        $stmt->bindParam(':label', $label);
        $stmt->bindParam(':field_type', $field_type);
        $stmt->bindParam(':options', $options);
        $stmt->bindParam(':is_required', $is_required);
        $stmt->bindParam(':sort_order', $sort_order);
        $stmt->bindParam(':is_active', $is_active);
        return $stmt->execute();
    }

    /**
     * Delete a field (stored ticket values are kept)
     */
    public function delete($id)
    {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    /**
     * Parse select options (newline or comma separated) into a JSON array
     */
    public static function parseOptions($raw)
    {
        if (!$raw) {
            return null;
        }
        $raw = str_replace(["\r\n", "\r"], "\n", (string)$raw);
        $lines = array_filter(array_map('trim', explode("\n", $raw)), 'strlen');
        $options = [];
        foreach ($lines as $line) {
            foreach (array_map('trim', explode(',', $line)) as $opt) {
                if ($opt !== '') {
                    $options[] = $opt;
                }
            }
        }
        $options = array_values(array_unique($options));
        return empty($options) ? null : json_encode($options);
    }
}