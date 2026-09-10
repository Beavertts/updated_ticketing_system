<?php

/**
 * Canned Response Model
 * Handles pre-written responses for agents
 */
class CannedResponse
{
    private $db;
    private $table = 'canned_responses';

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Get all canned responses
     */
    public function getAll($filters = [])
    {
        $query = "SELECT cr.*, 
                         d.name as department_name,
                         u.firstname, u.lastname
                  FROM " . $this->table . " cr
                  LEFT JOIN departments d ON cr.department_id = d.id
                  LEFT JOIN users u ON cr.created_by = u.id
                  WHERE 1=1";
        
        $params = [];
        
        // Filter by active status
        if (isset($filters['is_active'])) {
            $query .= " AND cr.is_active = :is_active";
            $params[':is_active'] = $filters['is_active'];
        }
        
        // Filter by category
        if (isset($filters['category']) && !empty($filters['category'])) {
            $query .= " AND cr.category = :category";
            $params[':category'] = $filters['category'];
        }
        
        // Filter by department
        if (isset($filters['department_id']) && !empty($filters['department_id'])) {
            $query .= " AND (cr.department_id = :department_id OR cr.department_id IS NULL)";
            $params[':department_id'] = $filters['department_id'];
        }
        
        $query .= " ORDER BY cr.category ASC, cr.title ASC";
        
        $stmt = $this->db->prepare($query);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get active canned responses (for dropdown in reply interface)
     */
    public function getActive($departmentId = null)
    {
        return $this->getAll([
            'is_active' => 1,
            'department_id' => $departmentId
        ]);
    }

    /**
     * Get canned response by ID
     */
    public function getById($id)
    {
        $query = "SELECT cr.*, 
                         d.name as department_name,
                         u.firstname, u.lastname
                  FROM " . $this->table . " cr
                  LEFT JOIN departments d ON cr.department_id = d.id
                  LEFT JOIN users u ON cr.created_by = u.id
                  WHERE cr.id = :id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch();
    }

    /**
     * Get all unique categories
     */
    public function getCategories()
    {
        $query = "SELECT DISTINCT category 
                  FROM " . $this->table . " 
                  WHERE category IS NOT NULL 
                  ORDER BY category ASC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        $categories = [];
        while ($row = $stmt->fetch()) {
            $categories[] = $row['category'];
        }
        
        return $categories;
    }

    /**
     * Create new canned response
     */
    public function create($data)
    {
        $query = "INSERT INTO " . $this->table . " 
                  (title, content, category, department_id, is_active, created_by) 
                  VALUES (:title, :content, :category, :department_id, :is_active, :created_by)";
        
        $stmt = $this->db->prepare($query);
        
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':content', $data['content']);
        $stmt->bindParam(':category', $data['category']);
        $stmt->bindParam(':department_id', $data['department_id']);
        $stmt->bindParam(':is_active', $data['is_active']);
        $stmt->bindParam(':created_by', $data['created_by']);
        
        if ($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        
        return false;
    }

    /**
     * Update canned response
     */
    public function update($id, $data)
    {
        $query = "UPDATE " . $this->table . " 
                  SET title = :title,
                      content = :content,
                      category = :category,
                      department_id = :department_id,
                      is_active = :is_active
                  WHERE id = :id";
        
        $stmt = $this->db->prepare($query);
        
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':content', $data['content']);
        $stmt->bindParam(':category', $data['category']);
        $stmt->bindParam(':department_id', $data['department_id']);
        $stmt->bindParam(':is_active', $data['is_active']);
        
        return $stmt->execute();
    }

    /**
     * Delete canned response
     */
    public function delete($id)
    {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    /**
     * Toggle active status
     */
    public function toggleActive($id)
    {
        $query = "UPDATE " . $this->table . " 
                  SET is_active = IF(is_active = 1, 0, 1) 
                  WHERE id = :id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    /**
     * Get canned responses grouped by category
     */
    public function getGroupedByCategory($departmentId = null)
    {
        $responses = $this->getActive($departmentId);
        
        $grouped = [];
        foreach ($responses as $response) {
            $category = $response['category'] ?? 'Uncategorized';
            if (!isset($grouped[$category])) {
                $grouped[$category] = [];
            }
            $grouped[$category][] = $response;
        }
        
        return $grouped;
    }
}
