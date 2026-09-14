<?php

/**
 * Department Model - osTicket-like feature
 * 
 * Departments organize tickets and routes them to specific teams
 */
class Department
{
    private $db;
    private $table = 'departments';

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Get all departments
     */
    public function getAll()
    {
        $query = "SELECT * FROM " . $this->table . " ORDER BY name";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get all departments with agent count and manager info
     * This is used for the departments list view to show accurate counts
     */
    public function getAllWithAgentInfo()
    {
        $query = "SELECT 
                    d.*,
                    COUNT(DISTINCT da.user_id) as agent_count,
                    COUNT(DISTINCT dht.help_topic_id) as topic_count,
                    CONCAT(COALESCE(u.firstname, ''), ' ', COALESCE(u.lastname, '')) as manager_name
                  FROM " . $this->table . " d
                  LEFT JOIN department_agents da ON d.id = da.department_id
                  LEFT JOIN department_help_topics dht ON d.id = dht.department_id
                  LEFT JOIN (
                    SELECT u.id, u.firstname, u.lastname
                    FROM users u
                    INNER JOIN department_agents da ON u.id = da.user_id
                    WHERE da.is_manager = TRUE
                  ) u ON d.id = (
                    SELECT department_id FROM department_agents 
                    WHERE is_manager = TRUE AND department_id = d.id LIMIT 1
                  )
                  GROUP BY d.id
                  ORDER BY d.name";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get department by ID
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
     * Get department by ID with agent info
     */
    public function getByIdWithAgentInfo($id)
    {
        $query = "SELECT 
                    d.*,
                    COUNT(DISTINCT da.user_id) as agent_count,
                    COUNT(DISTINCT dht.help_topic_id) as topic_count,
                    CONCAT(COALESCE(u.firstname, ''), ' ', COALESCE(u.lastname, '')) as manager_name
                  FROM " . $this->table . " d
                  LEFT JOIN department_agents da ON d.id = da.department_id
                  LEFT JOIN department_help_topics dht ON d.id = dht.department_id
                  LEFT JOIN (
                    SELECT u.id, u.firstname, u.lastname
                    FROM users u
                    INNER JOIN department_agents da ON u.id = da.user_id
                    WHERE da.is_manager = TRUE
                  ) u ON d.id = (
                    SELECT department_id FROM department_agents 
                    WHERE is_manager = TRUE AND department_id = d.id LIMIT 1
                  )
                  WHERE d.id = :id
                  GROUP BY d.id
                  LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Create department
     */
    public function create($data)
    {
        $query = "INSERT INTO " . $this->table . "
                  (name, description, email, created_at)
                  VALUES
                  (:name, :description, :email, NOW())";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':email', $data['email']);

        return $stmt->execute() ? $this->db->lastInsertId() : false;
    }

    /**
     * Update department
     */
    public function update($id, $data)
    {
        $query = "UPDATE " . $this->table . "
                  SET name = :name,
                      description = :description,
                      email = :email,
                      updated_at = NOW()
                  WHERE id = :id";

        $stmt = $this->db->prepare($query);
        
        // Prepare variables to avoid NULL binding issues
        $name = $data['name'];
        $description = $data['description'] ?? null;
        $email = $data['email'] ?? null;
        
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    /**
     * Delete department
     */
    public function delete($id)
    {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    /**
     * Get all agents (users with role 'agent' or 'admin')
     */
    public function getAllAgents()
    {
        $query = "SELECT id, CONCAT(firstname, ' ', lastname) as name, email, role 
                  FROM users 
                  WHERE role IN ('" . ROLE_AGENT . "', '" . ROLE_ADMIN . "') 
                  AND is_active = TRUE
                  ORDER BY firstname, lastname";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get agents assigned to a department
     */
    public function getAgentsByDepartment($department_id)
    {
        $query = "SELECT u.id, CONCAT(u.firstname, ' ', u.lastname) as name, 
                         u.email, u.role, da.is_manager
                  FROM users u
                  INNER JOIN department_agents da ON u.id = da.user_id
                  WHERE da.department_id = :dept_id
                  ORDER BY da.is_manager DESC, u.firstname, u.lastname";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':dept_id', $department_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Assign agent to department
     */
    public function assignAgent($department_id, $agent_id, $is_manager = false)
    {
        $query = "INSERT INTO department_agents (department_id, agent_id, is_manager)
                  VALUES (:dept_id, :agent_id, :is_manager)
                  ON DUPLICATE KEY UPDATE is_manager = VALUES(is_manager)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':dept_id', $department_id);
        $stmt->bindParam(':agent_id', $agent_id);
        $stmt->bindParam(':is_manager', $is_manager, PDO::PARAM_BOOL);
        return $stmt->execute();
    }

    /**
     * Remove agent from department
     */
    public function removeAgent($department_id, $agent_id)
    {
        $query = "DELETE FROM department_agents 
                  WHERE department_id = :dept_id AND agent_id = :agent_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':dept_id', $department_id);
        $stmt->bindParam(':agent_id', $agent_id);
        return $stmt->execute();
    }

    /**
     * Get all help topics (subject options exposed per group)
     */
    public function getAllHelpTopics($group = 'user')
    {
        $col = HelpTopic::subjectsColumn($group);
        $colExpr = ($col === 'subjects') ? 'subjects' : "$col AS subjects";
        $query = "SELECT id, name, description, $colExpr FROM help_topics ORDER BY name";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get help topics for multiple departments (for Department Managers)
     */
    public function getHelpTopicsForDepartments($departmentIds, $group = 'user')
    {
        if (empty($departmentIds)) {
            return [];
        }
        
        $col = HelpTopic::subjectsColumn($group);
        $colExpr = ($col === 'subjects') ? 'ht.subjects' : "ht.$col AS subjects";
        $placeholders = implode(',', array_fill(0, count($departmentIds), '?'));
        $query = "SELECT DISTINCT ht.id, ht.name, ht.description, $colExpr
                  FROM help_topics ht
                  INNER JOIN department_help_topics dht ON ht.id = dht.help_topic_id
                  WHERE dht.department_id IN ($placeholders)
                  ORDER BY ht.name";
        $stmt = $this->db->prepare($query);
        $stmt->execute($departmentIds);
        return $stmt->fetchAll();
    }

    /**
     * Get help topics assigned to a department
     */
    public function getHelpTopicsByDepartment($department_id)
    {
        $query = "SELECT ht.id, ht.name, ht.description, dht.is_default
                  FROM help_topics ht
                  INNER JOIN department_help_topics dht ON ht.id = dht.help_topic_id
                  WHERE dht.department_id = :dept_id
                  ORDER BY dht.is_default DESC, ht.name";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':dept_id', $department_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Assign help topic to department
     */
    public function assignHelpTopic($department_id, $help_topic_id, $is_default = false)
    {
        $query = "INSERT INTO department_help_topics (department_id, help_topic_id, is_default)
                  VALUES (:dept_id, :topic_id, :is_default)
                  ON DUPLICATE KEY UPDATE is_default = VALUES(is_default)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':dept_id', $department_id);
        $stmt->bindParam(':topic_id', $help_topic_id);
        $stmt->bindParam(':is_default', $is_default, PDO::PARAM_BOOL);
        return $stmt->execute();
    }

    /**
     * Remove help topic from department
     */
    public function removeHelpTopic($department_id, $help_topic_id)
    {
        $query = "DELETE FROM department_help_topics 
                  WHERE department_id = :dept_id AND help_topic_id = :topic_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':dept_id', $department_id);
        $stmt->bindParam(':topic_id', $help_topic_id);
        return $stmt->execute();
    }

    /**
     * Count agents in department
     */
    public function countAgents($department_id)
    {
        $query = "SELECT COUNT(*) as count FROM department_agents WHERE department_id = :dept_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':dept_id', $department_id);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['count'] ?? 0;
    }

    /**
     * Count help topics in department
     */
    public function countHelpTopics($department_id)
    {
        $query = "SELECT COUNT(*) as count FROM department_help_topics WHERE department_id = :dept_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':dept_id', $department_id);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['count'] ?? 0;
    }

    /**
     * Get help topic by ID
     */
    public function getHelpTopicById($id)
    {
        $query = "SELECT * FROM help_topics WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Get help topic name by ID (Helper method to avoid code duplication)
     * @param int $id - Help topic ID
     * @return string - Help topic name or the original ID if not found
     */
    public function getHelpTopicName($id)
    {
        $helpTopic = $this->getHelpTopicById($id);
        return $helpTopic ? $helpTopic['name'] : $id;
    }

    /**
     * Get department for a help topic by help topic name
     * Returns the first department assigned to this help topic
     */
    /**
     * Get department for a help topic by topic ID or name
     * @param mixed $help_topic - Can be help topic ID (int) or name (string)
     */
    public function getDepartmentByHelpTopic($help_topic)
    {
        // Determine if input is ID or name
        $is_id = is_numeric($help_topic);
        
        if ($is_id) {
            $query = "SELECT DISTINCT d.id, d.name
                      FROM departments d
                      INNER JOIN department_help_topics dht ON d.id = dht.department_id
                      WHERE dht.help_topic_id = :topic_id
                      LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':topic_id', $help_topic, PDO::PARAM_INT);
        } else {
            $query = "SELECT DISTINCT d.id, d.name
                      FROM departments d
                      INNER JOIN department_help_topics dht ON d.id = dht.department_id
                      INNER JOIN help_topics ht ON ht.id = dht.help_topic_id
                      WHERE ht.name = :topic_name
                      LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':topic_name', $help_topic);
        }
        
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Get department for a help topic by topic name (deprecated - use getDepartmentByHelpTopic instead)
     */
    public function getDepartmentByHelpTopicName($help_topic_name)
    {
        return $this->getDepartmentByHelpTopic($help_topic_name);
    }
}

