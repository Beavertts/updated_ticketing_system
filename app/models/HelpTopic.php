<?php

/**
 * HelpTopic Model
 */
class HelpTopic
{
    private $db;
    private $table = 'help_topics';

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Get all help topics
     */
    public function getAll($limit = null, $offset = null)
    {
        $query = "SELECT * FROM " . $this->table . " ORDER BY name ASC";
        
        if ($limit) {
            $query .= " LIMIT " . intval($limit);
            if ($offset) {
                $query .= " OFFSET " . intval($offset);
            }
        }
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Return the subjects column for a group ('user' keeps the legacy column).
     */
    public static function subjectsColumn($group)
    {
        if ($group === 'admin') return 'subjects_admin';
        if ($group === 'guest') return 'subjects_guest';
        return 'subjects';
    }

    /**
     * Get all help topics with the subject options for a given group,
     * exposing them under the standard `subjects` key.
     */
    public function getAllForGroup($group = 'user')
    {
        $col = self::subjectsColumn($group);
        $query = "SELECT *" . ($col === 'subjects' ? '' : ", $col AS subjects") .
                 " FROM " . $this->table . " ORDER BY name ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get the raw subjects JSON string for a topic within a group.
     */
    public function getSubjectsForGroup($id, $group = 'user')
    {
        $col = self::subjectsColumn($group);
        $query = "SELECT $col AS subjects FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row ? $row['subjects'] : null;
    }

    /**
     * Get help topic by ID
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
     * Count total help topics
     */
    public function countTotal()
    {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }

    /**
     * Create help topic
     */
    public function create($data)
    {
        $query = "INSERT INTO " . $this->table . "
                  (name, description, created_at, updated_at)
                  VALUES
                  (:name, :description, NOW(), NOW())";

        $stmt = $this->db->prepare($query);
        
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':description', $data['description']);
        
        return $stmt->execute();
    }

    /**
     * Update help topic
     */
    public function update($id, $data)
    {
        $query = "UPDATE " . $this->table . " 
                  SET name = :name, description = :description, updated_at = NOW() 
                  WHERE id = :id";

        $stmt = $this->db->prepare($query);
        
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':description', $data['description']);
        
        return $stmt->execute();
    }

    /**
     * Delete help topic
     */
    public function delete($id)
    {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    /**
     * Update predefined subject options for a help topic within a group
     * Accepts JSON array of strings: ["Internet is down", "Cannot login", ...]
     */
    public function updateSubjects($id, $subjectsJson, $group = 'user')
    {
        $col = self::subjectsColumn($group);
        $query = "UPDATE " . $this->table . " 
                  SET $col = :subjects, updated_at = NOW() 
                  WHERE id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':subjects', $subjectsJson);

        return $stmt->execute();
    }

    /**
     * Update keywords for a help topic
     * Accepts JSON array: [{"keyword": "urgent", "priority": "urgent"}, ...]
     */
    public function updateKeywords($id, $keywordsJson)
    {
        $query = "UPDATE " . $this->table . " 
                  SET keywords = :keywords, updated_at = NOW() 
                  WHERE id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':keywords', $keywordsJson);
        
        return $stmt->execute();
    }

    /**
     * Get all help topics with keywords
     * Returns keywords as JSON array
     */
    public function getAllWithKeywords()
    {
        $query = "SELECT id, name, keywords FROM " . $this->table . " 
                  WHERE keywords IS NOT NULL 
                  ORDER BY name ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $results = $stmt->fetchAll();
        
        // Parse JSON keywords
        foreach ($results as &$row) {
            if ($row['keywords']) {
                $row['keywords'] = json_decode($row['keywords'], true);
            } else {
                $row['keywords'] = [];
            }
        }
        
        return $results;
    }
}

?>
