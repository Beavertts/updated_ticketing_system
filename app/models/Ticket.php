<?php

/**
 * Ticket Model
 */
class Ticket
{
    private $db;
    private $table = 'tickets';

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    /**
     * Create a new ticket
     */
    public function create($data)
    {
        // Generate unique ticket number
        //$ticket_number = 'TKT-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        $ticket_number = 'TKT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));
        // Prepare optional fields
        $department_id = $data['department_id'] ?? null;
        $sla_id = $data['sla_id'] ?? null;
        $matched_keywords = $data['matched_keywords'] ?? null;
        $auto_priority = $data['auto_priority'] ?? 0;
        $escalated_by_trend = $data['escalated_by_trend'] ?? 0;
        $trend_reason = $data['trend_reason'] ?? null;
        
        $query = "INSERT INTO " . $this->table . "
                  (ticket_number, user_id, title, description, custom_fields, status, priority, category, department_id, sla_id, matched_keywords, auto_priority, escalated_by_trend, trend_reason, created_at, updated_at)
                  VALUES
                  (:ticket_number, :user_id, :title, :description, :custom_fields, :status, :priority, :category, :department_id, :sla_id, :matched_keywords, :auto_priority, :escalated_by_trend, :trend_reason, NOW(), NOW())";

        $stmt = $this->db->prepare($query);

        // Bind values
        $custom_fields = $data['custom_fields'] ?? null;
        $stmt->bindParam(':ticket_number', $ticket_number);
        $stmt->bindParam(':user_id', $data['user_id']);
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':custom_fields', $custom_fields);
        $stmt->bindParam(':status', $data['status']);
        $stmt->bindParam(':priority', $data['priority']);
        $stmt->bindParam(':category', $data['category']);
        $stmt->bindParam(':department_id', $department_id);
        $stmt->bindParam(':sla_id', $sla_id);
        $stmt->bindParam(':matched_keywords', $matched_keywords);
        $stmt->bindParam(':auto_priority', $auto_priority);
        $stmt->bindParam(':escalated_by_trend', $escalated_by_trend);
        $stmt->bindParam(':trend_reason', $trend_reason);

        if ($stmt->execute()) {
            // Return array with ticket ID and ticket number
            return [
                'id' => $this->db->lastInsertId(),
                'ticket_number' => $ticket_number
            ];
        }
        return false;
    }

    /**
     * Get ticket by ID
     */
    public function getById($id)
    {
        $query = "SELECT t.id, t.ticket_number, t.user_id, t.assigned_to, t.title, t.description,
                         t.custom_fields,
                         t.status, t.priority, t.category, t.department_id, t.created_at, t.updated_at,
                         t.merged_into, t.sla_id, t.matched_keywords, t.auto_priority, t.escalated_by_trend, t.trend_reason,
                         t.is_anonymized, t.anonymized_at, t.prevent_anonymization,
                         u.firstname, u.lastname, u.email, u.student_id, u.phone, u.ext, u.vodafone,
                         d.id as dept_id, d.name as dept_name,
                         s.name as sla_name, s.response_time_hours, s.resolution_time_hours
                  FROM " . $this->table . " t
                  JOIN users u ON t.user_id = u.id
                  LEFT JOIN departments d ON t.department_id = d.id
                  LEFT JOIN slas s ON t.sla_id = s.id
                  WHERE t.id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch();
    }

    /**
     * Get ticket by ticket number (includes merged child tickets)
     * Used for guest tracking where we need to find tickets even if they've been merged
     */
    public function getByTicketNumber($ticketNumber)
    {
        $query = "SELECT t.id, t.ticket_number, t.user_id, t.assigned_to, t.title, t.description,
                         t.custom_fields,
                         t.status, t.priority, t.category, t.department_id, t.created_at, t.updated_at,
                         t.merged_into,
                         u.firstname, u.lastname, u.email, u.student_id, u.phone, u.ext, u.vodafone,
                         d.id as dept_id, d.name as dept_name
                  FROM " . $this->table . " t
                  JOIN users u ON t.user_id = u.id
                  LEFT JOIN departments d ON t.department_id = d.id
                  WHERE t.ticket_number = :ticket_number";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':ticket_number', $ticketNumber);
        $stmt->execute();

        return $stmt->fetch();
    }

    /**
     * Get user tickets
     */
    public function getUserTickets($user_id, $limit = 10, $offset = 0)
    {
        $query = "SELECT DISTINCT t.*, d.name as dept_name
                  FROM " . $this->table . " t
                  LEFT JOIN departments d ON t.department_id = d.id
                  WHERE t.user_id = :user_id
                  ORDER BY t.created_at DESC
                  LIMIT " . $limit . " OFFSET " . $offset;

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Get all tickets with user and department info, plus assigned agent details
     * With optional filtering based on user's role and department access
     */
    public function getAll($limit = 10, $offset = 0, $userId = null, $filterByDepartment = false)
    {
        $isSuperAdmin = false;
        
        // Base query
        $query = "SELECT DISTINCT t.id, t.ticket_number, t.user_id, t.assigned_to, t.title, t.description,
                         t.custom_fields,
                         t.status, t.priority, t.category, t.department_id, t.merged_into, 
                         t.created_at, t.updated_at, t.closed_at, t.first_response_at,
                         t.sla_id, t.matched_keywords, t.auto_priority, t.escalated_by_trend,
                         t.is_anonymized, t.anonymized_at, t.prevent_anonymization,
                         u.id as user_id_ref, u.firstname, u.lastname, u.email, u.student_id, u.phone, u.ext, u.vodafone,
                         d.id as dept_id, d.name as dept_name,
                         agent.firstname as assigned_agent_firstname, agent.lastname as assigned_agent_lastname,
                         s.name as sla_name, s.response_time_hours, s.resolution_time_hours
                  FROM " . $this->table . " t
                  JOIN users u ON t.user_id = u.id
                  LEFT JOIN departments d ON t.department_id = d.id
                  LEFT JOIN users agent ON t.assigned_to = agent.id
                  LEFT JOIN slas s ON t.sla_id = s.id";

        // Apply department filtering for agents
        if ($filterByDepartment && $userId) {
            // Check if user is Super Admin (they see everything)
            $roleModel = new Role();
            $userRoles = $roleModel->getUserRoles($userId);
            
            foreach ($userRoles as $role) {
                if ($role['name'] === 'super_admin') {
                    $isSuperAdmin = true;
                    break;
                }
            }
            
            if (!$isSuperAdmin) {
                // Get user's departments
                $deptAgentModel = new DepartmentAgent();
                $userDepartments = $deptAgentModel->getUserDepartmentIds($userId);
                
                if (!empty($userDepartments)) {
                    $deptIds = implode(',', array_map('intval', $userDepartments));
                    
                    // Agent sees tickets that are:
                    // 1. In their departments, OR
                    // 2. Explicitly assigned to them from other departments
                    // 3. Not child tickets (hide merged children)
                    $query .= " WHERE (t.department_id IN ($deptIds) OR t.assigned_to = :user_id) AND t.merged_into IS NULL";
                } else {
                    // No departments assigned, only see tickets explicitly assigned to them
                    $query .= " WHERE t.assigned_to = :user_id AND t.merged_into IS NULL";
                }
            } else {
                // Super admin - hide child tickets from list view
                $query .= " WHERE t.merged_into IS NULL";
            }
        } else {
            // No filtering - hide child tickets from list view
            $query .= " WHERE t.merged_into IS NULL";
        }

        $query .= " ORDER BY t.created_at DESC
                    LIMIT " . $limit . " OFFSET " . $offset;

        $stmt = $this->db->prepare($query);
        
        // Bind user_id if filtering
        if ($filterByDepartment && $userId && !$isSuperAdmin) {
            $stmt->bindParam(':user_id', $userId);
        }
        
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Get tickets by status
     */
    public function getByStatus($status, $limit = 10, $offset = 0)
    {
        $query = "SELECT DISTINCT t.*, u.firstname, u.lastname, u.email, d.name as dept_name
                  FROM " . $this->table . " t
                  JOIN users u ON t.user_id = u.id
                  LEFT JOIN departments d ON t.department_id = d.id
                  WHERE t.status = :status
                  ORDER BY t.created_at DESC
                  LIMIT " . $limit . " OFFSET " . $offset;

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Update ticket
     */
    public function update($id, $data)
    {
        // Check if status is being changed to closed or resolved
        $closedAtSql = '';
        if (isset($data['status']) && ($data['status'] === 'closed' || $data['status'] === 'resolved')) {
            $closedAtSql = ', closed_at = NOW()';
        } elseif (isset($data['status']) && !in_array($data['status'], ['closed', 'resolved'])) {
            // If reopening ticket, clear closed_at
            $closedAtSql = ', closed_at = NULL';
        }
        
        $query = "UPDATE " . $this->table . "
                  SET title = :title,
                      description = :description,
                      status = :status,
                      priority = :priority,
                      category = :category,
                      assigned_to = :assigned_to,
                      updated_at = NOW()
                      {$closedAtSql}
                  WHERE id = :id";

        $stmt = $this->db->prepare($query);

        // Bind values
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':status', $data['status']);
        $stmt->bindParam(':priority', $data['priority']);
        $stmt->bindParam(':category', $data['category']);
        $stmt->bindParam(':assigned_to', $data['assigned_to']);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    /**
     * Count total tickets
     */
    public function countTotal()
    {
        $query = "SELECT COUNT(*) FROM " . $this->table;

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchColumn();
    }

    /**
     * Count open tickets
     */
    public function countOpen()
    {
        $query = "SELECT COUNT(*) FROM " . $this->table . " WHERE status = :status";

        $stmt = $this->db->prepare($query);
        $status = STATUS_OPEN;
        $stmt->bindParam(':status', $status);
        $stmt->execute();

        return $stmt->fetchColumn();
    }

    /**
     * Count user tickets
     */
    public function countUserTickets($user_id)
    {
        $query = "SELECT COUNT(*) FROM " . $this->table . " WHERE user_id = :user_id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();

        return $stmt->fetchColumn();
    }

    /**
     * Close ticket
     */
    public function close($id, $resolution)
    {
        $query = "UPDATE " . $this->table . "
                  SET status = :status,
                      resolution = :resolution,
                      closed_at = NOW(),
                      updated_at = NOW()
                  WHERE id = :id";

        $stmt = $this->db->prepare($query);

        $status = STATUS_CLOSED;
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':resolution', $resolution);
        $stmt->bindParam(':id', $id);

        $result = $stmt->execute();
        
        // If this is a parent ticket, also close all linked child tickets
        if ($result) {
            $mergedTickets = $this->getMergedTickets($id);
            
            if (!empty($mergedTickets)) {
                foreach ($mergedTickets as $mergedTicket) {
                    $childQuery = "UPDATE " . $this->table . "
                                   SET status = :status,
                                       resolution = :resolution,
                                       updated_at = NOW()
                                   WHERE id = :child_id";
                    
                    $childStmt = $this->db->prepare($childQuery);
                    $childStmt->bindParam(':status', $status);
                    $childStmt->bindParam(':resolution', $resolution);
                    $childStmt->bindParam(':child_id', $mergedTicket['id']);
                    $childStmt->execute();
                }
            }
        }
        
        return $result;
    }

    /**
     * Delete ticket
     */
    public function delete($id)
    {
        try {
            $this->db->beginTransaction();
            
            // Get all merged child tickets before deleting
            $mergedTickets = $this->getMergedTickets($id);
            
            // Delete all child tickets in the merge
            if (!empty($mergedTickets)) {
                foreach ($mergedTickets as $mergedTicket) {
                    $childId = $mergedTicket['id'];
                    
                    // Delete child ticket's replies
                    $deleteRepliesQuery = "DELETE FROM replies WHERE ticket_id = :ticket_id";
                    $stmt = $this->db->prepare($deleteRepliesQuery);
                    $stmt->bindParam(':ticket_id', $childId);
                    $stmt->execute();
                    
                    // Delete child ticket
                    $deleteTicketQuery = "DELETE FROM tickets WHERE id = :id";
                    $stmt = $this->db->prepare($deleteTicketQuery);
                    $stmt->bindParam(':id', $childId);
                    $stmt->execute();
                }
                
                // Delete merge records
                $deleteMergeQuery = "DELETE FROM ticket_merges WHERE parent_ticket_id = :parent_id";
                $stmt = $this->db->prepare($deleteMergeQuery);
                $stmt->bindParam(':parent_id', $id);
                $stmt->execute();
            }
            
            // Delete parent ticket's replies
            $deleteRepliesQuery = "DELETE FROM replies WHERE ticket_id = :ticket_id";
            $stmt = $this->db->prepare($deleteRepliesQuery);
            $stmt->bindParam(':ticket_id', $id);
            $stmt->execute();
            
            // Delete the parent ticket
            $query = "DELETE FROM " . $this->table . " WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Failed to delete ticket: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if a ticket can be reopened by the user
     * Returns true if: ticket is closed AND within 15 days of closure
     */
    public function canUserReopen($id)
    {
        $query = "SELECT id, status, updated_at 
                  FROM " . $this->table . " 
                  WHERE id = :id AND status = :status";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':status', 'closed');
        $stmt->execute();
        
        $ticket = $stmt->fetch();
        
        if (!$ticket) {
            return false; // Not closed or not found
        }
        
        // Check if within 15 days
        $closedAt = strtotime($ticket['updated_at']);
        $daysAgo = (time() - $closedAt) / (60 * 60 * 24);
        
        return $daysAgo <= 15; // Can reopen within 15 days
    }

    /**
     * Get days remaining until ticket can no longer be reopened
     */
    public function getDaysUntilExpire($id)
    {
        $query = "SELECT updated_at FROM " . $this->table . " WHERE id = :id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        $ticket = $stmt->fetch();
        
        if (!$ticket) {
            return 0;
        }
        
        $closedAt = strtotime($ticket['updated_at']);
        $daysAgo = (time() - $closedAt) / (60 * 60 * 24);
        $daysRemaining = 15 - $daysAgo;
        
        return max(0, ceil($daysRemaining));
    }

    /**
     * Reopen a closed/resolved ticket
     */
    public function reopen($id)
    {
        $query = "UPDATE " . $this->table . " 
                  SET status = :status, 
                      reopened_count = reopened_count + 1,
                      last_reopened_at = NOW(),
                      closed_at = NULL,
                      updated_at = NOW()
                  WHERE id = :id";
        
        $stmt = $this->db->prepare($query);
        $status = 'reopened';
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        
        $result = $stmt->execute();
        
        // If this is a parent ticket, also reopen all linked child tickets
        if ($result) {
            $mergedTickets = $this->getMergedTickets($id);
            if (!empty($mergedTickets)) {
                foreach ($mergedTickets as $mergedTicket) {
                    $childQuery = "UPDATE " . $this->table . "
                                   SET status = :status,
                                       reopened_count = reopened_count + 1,
                                       last_reopened_at = NOW(),
                                       closed_at = NULL,
                                       updated_at = NOW()
                                   WHERE id = :child_id";
                    
                    $childStmt = $this->db->prepare($childQuery);
                    $childStmt->bindParam(':status', $status);
                    $childStmt->bindParam(':child_id', $mergedTicket['id']);
                    $childStmt->execute();
                }
            }
        }
        
        return $result;
    }

    /**
     * Assign ticket to an agent
     */
    public function assignTicket($ticket_id, $agent_id)
    {
        $query = "UPDATE " . $this->table . " 
                  SET assigned_to = :agent_id,
                      updated_at = NOW()
                  WHERE id = :id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':agent_id', $agent_id);
        $stmt->bindParam(':id', $ticket_id);
        
        return $stmt->execute();
    }

    /**
     * Get tickets assigned to a specific agent
     */
    public function getAssignedToAgent($agent_id, $limit = 0, $offset = 0)
    {
        $query = "SELECT t.*, 
                         u.firstname as user_firstname, 
                         u.lastname as user_lastname,
                         u.email as user_email,
                         a.firstname as assigned_firstname,
                         a.lastname as assigned_lastname
                  FROM " . $this->table . " t
                  LEFT JOIN users u ON t.user_id = u.id
                  LEFT JOIN users a ON t.assigned_to = a.id
                  WHERE t.assigned_to = :agent_id
                  ORDER BY t.created_at DESC";

        if ($limit > 0) {
            $query .= " LIMIT " . $limit . " OFFSET " . $offset;
        }

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':agent_id', $agent_id);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Get tickets awaiting staff response (no staff reply yet and past response SLA)
     */
    public function getTicketsAwaitingResponse($departmentId = null)
    {
        $query = "SELECT t.*, 
                         u.firstname, u.lastname, u.email,
                         d.name as dept_name,
                         s.response_time_hours,
                         TIMESTAMPDIFF(HOUR, t.created_at, NOW()) as hours_waiting
                  FROM " . $this->table . " t
                  JOIN users u ON t.user_id = u.id
                  LEFT JOIN departments d ON t.department_id = d.id
                  LEFT JOIN slas s ON t.sla_id = s.id OR s.priority = t.priority
                  LEFT JOIN (
                      SELECT ticket_id, MIN(created_at) as first_reply
                      FROM replies
                      WHERE user_id IN (
                          SELECT DISTINCT ur.user_id 
                          FROM user_roles ur
                          JOIN roles r ON ur.role_id = r.id
                          WHERE r.name IN ('Super Administrator', 'Administrator', 'Department Manager', 'Agent')
                      )
                      GROUP BY ticket_id
                  ) r ON t.id = r.ticket_id
                  WHERE t.status NOT IN ('closed', 'resolved')
                  AND r.first_reply IS NULL";
        
        if ($departmentId) {
            $query .= " AND t.department_id = :department_id";
        }
        
        $query .= " HAVING hours_waiting > 
                      CASE 
                          WHEN s.response_time_hours IS NOT NULL THEN s.response_time_hours
                          WHEN t.priority = 'urgent' THEN 1
                          WHEN t.priority = 'high' THEN 4
                          WHEN t.priority = 'medium' THEN 12
                          ELSE 24
                      END
                    ORDER BY hours_waiting DESC";

        $stmt = $this->db->prepare($query);
        
        if ($departmentId) {
            $stmt->bindParam(':department_id', $departmentId);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Count tickets awaiting staff response by department
     */
    public function countAwaitingResponseByDepartment()
    {
        $query = "SELECT d.id, d.name, COUNT(t.id) as awaiting_count
                  FROM departments d
                  LEFT JOIN tickets t ON d.id = t.department_id
                  LEFT JOIN slas s ON t.sla_id = s.id OR s.priority = t.priority
                  LEFT JOIN (
                      SELECT ticket_id, MIN(created_at) as first_reply
                      FROM replies
                      WHERE user_id IN (
                          SELECT DISTINCT ur.user_id 
                          FROM user_roles ur
                          JOIN roles r ON ur.role_id = r.id
                          WHERE r.name IN ('Super Administrator', 'Administrator', 'Department Manager', 'Agent')
                      )
                      GROUP BY ticket_id
                  ) r ON t.id = r.ticket_id
                  WHERE t.status NOT IN ('closed', 'resolved')
                  AND r.first_reply IS NULL
                  AND TIMESTAMPDIFF(MINUTE, t.created_at, NOW()) > 
                      CASE 
                          WHEN s.response_time_hours IS NOT NULL THEN s.response_time_hours * 60
                          WHEN t.priority = 'urgent' THEN 60
                          WHEN t.priority = 'high' THEN 240
                          WHEN t.priority = 'medium' THEN 720
                          ELSE 1440
                      END
                  GROUP BY d.id, d.name
                  ORDER BY d.name";

        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Count tickets awaiting response by topic
     */
    public function countAwaitingResponseByTopic()
    {
        $query = "SELECT t.category as topic_name, COUNT(t.id) as awaiting_count
                  FROM tickets t
                  LEFT JOIN slas s ON t.sla_id = s.id OR s.priority = t.priority
                  LEFT JOIN (
                      SELECT ticket_id, MIN(created_at) as first_reply
                      FROM replies
                      WHERE user_id IN (
                          SELECT DISTINCT ur.user_id 
                          FROM user_roles ur
                          JOIN roles r ON ur.role_id = r.id
                          WHERE r.name IN ('Super Administrator', 'Administrator', 'Department Manager', 'Agent')
                      )
                      GROUP BY ticket_id
                  ) r ON t.id = r.ticket_id
                  WHERE t.status NOT IN ('closed', 'resolved')
                  AND r.first_reply IS NULL
                  AND TIMESTAMPDIFF(MINUTE, t.created_at, NOW()) > 
                      CASE 
                          WHEN s.response_time_hours IS NOT NULL THEN s.response_time_hours * 60
                          WHEN t.priority = 'urgent' THEN 60
                          WHEN t.priority = 'high' THEN 240
                          WHEN t.priority = 'medium' THEN 720
                          ELSE 1440
                      END
                  GROUP BY t.category
                  ORDER BY t.category";

        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Count tickets awaiting response by agent
     */
    public function countAwaitingResponseByAgent()
    {
        $query = "SELECT 
                      COALESCE(CONCAT(u.firstname, ' ', u.lastname), 'Unassigned') as agent_name,
                      COUNT(t.id) as awaiting_count
                  FROM tickets t
                  LEFT JOIN users u ON t.assigned_to = u.id
                  LEFT JOIN slas s ON t.sla_id = s.id OR s.priority = t.priority
                  LEFT JOIN (
                      SELECT ticket_id, MIN(created_at) as first_reply
                      FROM replies
                      WHERE user_id IN (
                          SELECT DISTINCT ur.user_id 
                          FROM user_roles ur
                          JOIN roles r ON ur.role_id = r.id
                          WHERE r.name IN ('Super Administrator', 'Administrator', 'Department Manager', 'Agent')
                      )
                      GROUP BY ticket_id
                  ) r ON t.id = r.ticket_id
                  WHERE t.status NOT IN ('closed', 'resolved')
                  AND r.first_reply IS NULL
                  AND TIMESTAMPDIFF(MINUTE, t.created_at, NOW()) > 
                      CASE 
                          WHEN s.response_time_hours IS NOT NULL THEN s.response_time_hours * 60
                          WHEN t.priority = 'urgent' THEN 60
                          WHEN t.priority = 'high' THEN 240
                          WHEN t.priority = 'medium' THEN 720
                          ELSE 1440
                      END
                  GROUP BY agent_name
                  ORDER BY agent_name";

        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get overdue tickets (tickets that have breached SLA)
     */
    public function getOverdueTickets($departmentId = null)
    {
        $query = "SELECT t.*, 
                         u.firstname, u.lastname, u.email,
                         d.name as dept_name,
                         s.response_time_hours, s.resolution_time_hours,
                         TIMESTAMPDIFF(HOUR, t.created_at, NOW()) as age_hours
                  FROM " . $this->table . " t
                  JOIN users u ON t.user_id = u.id
                  LEFT JOIN departments d ON t.department_id = d.id
                  LEFT JOIN slas s ON t.sla_id = s.id OR s.priority = t.priority
                  WHERE t.status NOT IN ('closed', 'resolved')";
        
        if ($departmentId) {
            $query .= " AND t.department_id = :department_id";
        }
        
        $query .= " HAVING age_hours > COALESCE(resolution_time_hours, 72)
                    ORDER BY age_hours DESC";

        $stmt = $this->db->prepare($query);
        
        if ($departmentId) {
            $stmt->bindParam(':department_id', $departmentId);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Count overdue tickets by department
     */
    public function countOverdueByDepartment()
    {
        $query = "SELECT d.id, d.name, COUNT(t.id) as overdue_count
                  FROM departments d
                  LEFT JOIN tickets t ON d.id = t.department_id
                  LEFT JOIN slas s ON t.sla_id = s.id OR s.priority = t.priority
                  WHERE t.status NOT IN ('closed', 'resolved')
                  AND TIMESTAMPDIFF(HOUR, t.created_at, NOW()) > COALESCE(s.resolution_time_hours, 72)
                  GROUP BY d.id, d.name
                  ORDER BY d.name";

        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Calculate average response time (time to first staff reply)
     */
    public function getAverageResponseTime($departmentId = null)
    {
        $query = "SELECT AVG(TIMESTAMPDIFF(HOUR, t.created_at, r.created_at)) as avg_hours
                  FROM " . $this->table . " t
                  INNER JOIN (
                      SELECT ticket_id, MIN(created_at) as created_at
                      FROM replies
                      WHERE user_id IN (
                          SELECT DISTINCT ur.user_id 
                          FROM user_roles ur
                          JOIN roles r ON ur.role_id = r.id
                          WHERE r.name IN ('Super Administrator', 'Administrator', 'Department Manager', 'Agent')
                      )
                      GROUP BY ticket_id
                  ) r ON t.id = r.ticket_id";
        
        if ($departmentId) {
            $query .= " WHERE t.department_id = :department_id";
        }

        $stmt = $this->db->prepare($query);
        
        if ($departmentId) {
            $stmt->bindParam(':department_id', $departmentId);
        }
        
        $stmt->execute();
        $result = $stmt->fetch();
        return $result ? round($result['avg_hours'], 2) : null;
    }

    /**
     * Calculate average response time by department
     */
    public function getAverageResponseTimeByDepartment()
    {
        $query = "SELECT d.id, d.name, 
                         AVG(TIMESTAMPDIFF(HOUR, t.created_at, r.created_at)) as avg_hours
                  FROM departments d
                  LEFT JOIN tickets t ON d.id = t.department_id
                  LEFT JOIN (
                      SELECT ticket_id, MIN(created_at) as created_at
                      FROM replies
                      WHERE user_id IN (
                          SELECT DISTINCT ur.user_id 
                          FROM user_roles ur
                          JOIN roles r ON ur.role_id = r.id
                          WHERE r.name IN ('Super Administrator', 'Administrator', 'Department Manager', 'Agent')
                      )
                      GROUP BY ticket_id
                  ) r ON t.id = r.ticket_id
                  WHERE r.created_at IS NOT NULL
                  GROUP BY d.id, d.name
                  ORDER BY d.name";

        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $results = $stmt->fetchAll();
        
        foreach ($results as &$result) {
            $result['avg_hours'] = $result['avg_hours'] ? round($result['avg_hours'], 2) : null;
        }
        
        return $results;
    }

    /**
     * Calculate average service/resolution time (time to close ticket)
     */
    public function getAverageServiceTime($departmentId = null)
    {
        $query = "SELECT AVG(TIMESTAMPDIFF(HOUR, t.created_at, t.closed_at)) as avg_hours
                  FROM " . $this->table . " t
                  WHERE t.status = 'closed' AND t.closed_at IS NOT NULL";
        
        if ($departmentId) {
            $query .= " AND t.department_id = :department_id";
        }

        $stmt = $this->db->prepare($query);
        
        if ($departmentId) {
            $stmt->bindParam(':department_id', $departmentId);
        }
        
        $stmt->execute();
        $result = $stmt->fetch();
        return $result ? round($result['avg_hours'], 2) : null;
    }

    /**
     * Calculate average service time by department
     */
    public function getAverageServiceTimeByDepartment()
    {
        $query = "SELECT d.id, d.name, 
                         AVG(TIMESTAMPDIFF(HOUR, t.created_at, t.closed_at)) as avg_hours
                  FROM departments d
                  LEFT JOIN tickets t ON d.id = t.department_id
                  WHERE t.status = 'closed' AND t.closed_at IS NOT NULL
                  GROUP BY d.id, d.name
                  ORDER BY d.name";

        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $results = $stmt->fetchAll();
        
        foreach ($results as &$result) {
            $result['avg_hours'] = $result['avg_hours'] ? round($result['avg_hours'], 2) : null;
        }
        
        return $results;
    }

    /**
     * Format hours into human-readable format
     */
    public static function formatTime($hours)
    {
        if ($hours === null) {
            return '—';
        }
        
        if ($hours < 1) {
            return round($hours * 60) . ' mins';
        } elseif ($hours < 24) {
            return round($hours, 1) . ' hours';
        } else {
            $days = floor($hours / 24);
            $remainingHours = $hours % 24;
            return $days . 'd ' . round($remainingHours) . 'h';
        }
    }

    /**
     * Calculate average response time by topic/category
     */
    public function getAverageResponseTimeByTopic()
    {
        $query = "SELECT t.category as topic_name, 
                         AVG(TIMESTAMPDIFF(HOUR, t.created_at, r.created_at)) as avg_hours
                  FROM tickets t
                  LEFT JOIN (
                      SELECT ticket_id, MIN(created_at) as created_at
                      FROM replies
                      WHERE user_id IN (
                          SELECT DISTINCT ur.user_id 
                          FROM user_roles ur
                          JOIN roles r ON ur.role_id = r.id
                          WHERE r.name IN ('Super Administrator', 'Administrator', 'Department Manager', 'Agent')
                      )
                      GROUP BY ticket_id
                  ) r ON t.id = r.ticket_id
                  WHERE r.created_at IS NOT NULL
                  GROUP BY t.category
                  ORDER BY t.category";

        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $results = $stmt->fetchAll();
        
        $formatted = [];
        foreach ($results as $result) {
            $category = $result['topic_name'] ?: CATEGORY_UNCATEGORIZED;
            $formatted[$category] = [
                'avg_hours' => $result['avg_hours'] ? round($result['avg_hours'], 2) : null,
                'formatted' => self::formatTime($result['avg_hours'])
            ];
        }
        
        return $formatted;
    }

    /**
     * Calculate average service time by topic/category
     */
    public function getAverageServiceTimeByTopic()
    {
        $query = "SELECT t.category as topic_name,
                         AVG(TIMESTAMPDIFF(HOUR, t.created_at, t.closed_at)) as avg_hours
                  FROM tickets t
                  WHERE t.status = :status AND t.closed_at IS NOT NULL
                  GROUP BY t.category
                  ORDER BY t.category";

        $stmt = $this->db->prepare($query);
        $status = STATUS_CLOSED;
        $stmt->bindParam(':status', $status);
        $stmt->execute();
        $results = $stmt->fetchAll();
        
        $formatted = [];
        foreach ($results as $result) {
            $category = $result['topic_name'] ?: CATEGORY_UNCATEGORIZED;
            $formatted[$category] = [
                'avg_hours' => $result['avg_hours'] ? round($result['avg_hours'], 2) : null,
                'formatted' => self::formatTime($result['avg_hours'])
            ];
        }
        
        return $formatted;
    }

    /**
     * Calculate average response time by agent
     */
    public function getAverageResponseTimeByAgent()
    {
        $query = "SELECT 
                      COALESCE(CONCAT(u.firstname, ' ', u.lastname), 'Unassigned') as agent_name,
                      AVG(TIMESTAMPDIFF(HOUR, t.created_at, r.created_at)) as avg_hours
                  FROM tickets t
                  LEFT JOIN users u ON t.assigned_to = u.id
                  LEFT JOIN (
                      SELECT ticket_id, MIN(created_at) as created_at
                      FROM replies
                      WHERE user_id IN (
                          SELECT DISTINCT ur.user_id 
                          FROM user_roles ur
                          JOIN roles r ON ur.role_id = r.id
                          WHERE r.name IN ('Super Administrator', 'Administrator', 'Department Manager', 'Agent')
                      )
                      GROUP BY ticket_id
                  ) r ON t.id = r.ticket_id
                  WHERE r.created_at IS NOT NULL
                  GROUP BY agent_name
                  ORDER BY agent_name";

        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $results = $stmt->fetchAll();
        
        $formatted = [];
        foreach ($results as $result) {
            $formatted[$result['agent_name']] = [
                'avg_hours' => $result['avg_hours'] ? round($result['avg_hours'], 2) : null,
                'formatted' => self::formatTime($result['avg_hours'])
            ];
        }
        
        return $formatted;
    }

    /**
     * Calculate average service time by agent
     */
    public function getAverageServiceTimeByAgent()
    {
        $query = "SELECT 
                      COALESCE(CONCAT(u.firstname, ' ', u.lastname), 'Unassigned') as agent_name,
                      AVG(TIMESTAMPDIFF(HOUR, t.created_at, t.closed_at)) as avg_hours
                  FROM tickets t
                  LEFT JOIN users u ON t.assigned_to = u.id
                  WHERE t.status = :status AND t.closed_at IS NOT NULL
                  GROUP BY agent_name
                  ORDER BY agent_name";

        $stmt = $this->db->prepare($query);
        $status = STATUS_CLOSED;
        $stmt->bindParam(':status', $status);
        $stmt->execute();
        $results = $stmt->fetchAll();
        
        $formatted = [];
        foreach ($results as $result) {
            $formatted[$result['agent_name']] = [
                'avg_hours' => $result['avg_hours'] ? round($result['avg_hours'], 2) : null,
                'formatted' => self::formatTime($result['avg_hours'])
            ];
        }
        
        return $formatted;
    }

    /**
     * Merge multiple tickets into a parent ticket
     * Purpose: Link tickets together so one reply can be sent to all merged tickets
     * 
     * @param int $parentTicketId The main ticket (parent)
     * @param array $childTicketIds Array of ticket IDs to link to parent
     * @param int $userId User performing the merge
     * @param string $reason Reason for merging
     * @return bool Success status
     */
    public function mergeTickets($parentTicketId, $childTicketIds, $userId, $reason = '')
    {
        try {
            $this->db->beginTransaction();

            // Get parent ticket
            $parentTicket = $this->getById($parentTicketId);
            if (!$parentTicket) {
                throw new Exception("Parent ticket not found");
            }

            // Validate parent ticket is not already a child of another merge
            if ($parentTicket['merged_into']) {
                throw new Exception("Cannot use a merged ticket as parent");
            }

            foreach ($childTicketIds as $childId) {
                // Skip if trying to merge ticket into itself
                if ($childId == $parentTicketId) {
                    continue;
                }

                // Get child ticket
                $childTicket = $this->getById($childId);
                if (!$childTicket) {
                    continue; // Skip non-existent tickets
                }

                // Check if child is already merged
                if ($childTicket['merged_into']) {
                    throw new Exception("Ticket #{$childTicket['ticket_number']} is already merged");
                }

                // 1. Add merge note to parent ticket
                $mergeNote = "🔗 Linked with ticket #{$childTicket['ticket_number']} - {$childTicket['title']}. Replies to this ticket will be sent to all linked tickets.";
                $noteQuery = "INSERT INTO replies (ticket_id, user_id, message, is_internal_note, created_at) 
                             VALUES (:ticket_id, :user_id, :message, 1, NOW())";
                $stmt = $this->db->prepare($noteQuery);
                $stmt->bindParam(':ticket_id', $parentTicketId);
                $stmt->bindParam(':user_id', $userId);
                $stmt->bindParam(':message', $mergeNote);
                $stmt->execute();

                // 2. Add merge note to child ticket (keep it open)
                $childNote = "🔗 Linked with ticket #{$parentTicket['ticket_number']} - {$parentTicket['title']}. Updates to the main ticket will be sent here.";
                $stmt = $this->db->prepare($noteQuery);
                $stmt->bindParam(':ticket_id', $childId);
                $stmt->bindParam(':user_id', $userId);
                $stmt->bindParam(':message', $childNote);
                $stmt->execute();

                // 3. Mark child ticket as merged (but keep it open)
                $updateChildQuery = "UPDATE tickets 
                                    SET merged_into = :parent_id,
                                        updated_at = NOW()
                                    WHERE id = :child_id";
                $stmt = $this->db->prepare($updateChildQuery);
                $stmt->bindParam(':parent_id', $parentTicketId);
                $stmt->bindParam(':child_id', $childId);
                $stmt->execute();

                // 4. Record merge history
                $mergeHistoryQuery = "INSERT INTO ticket_merges 
                                     (parent_ticket_id, child_ticket_id, merged_by, merge_reason, created_at) 
                                     VALUES (:parent_id, :child_id, :merged_by, :reason, NOW())";
                $stmt = $this->db->prepare($mergeHistoryQuery);
                $stmt->bindParam(':parent_id', $parentTicketId);
                $stmt->bindParam(':child_id', $childId);
                $stmt->bindParam(':merged_by', $userId);
                $stmt->bindParam(':reason', $reason);
                $stmt->execute();
            }

            // Update parent ticket timestamp
            $updateParentQuery = "UPDATE tickets SET updated_at = NOW() WHERE id = :parent_id";
            $stmt = $this->db->prepare($updateParentQuery);
            $stmt->bindParam(':parent_id', $parentTicketId);
            $stmt->execute();

            $this->db->commit();
            return true;

        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Merge error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get tickets that were merged into a parent ticket
     * Includes full ticket details for merged view
     * 
     * @param int $parentTicketId
     * @return array List of merged child tickets with user info
     */
    public function getMergedTickets($parentTicketId)
    {
        $query = "SELECT t.*, tm.merge_reason, tm.created_at as merged_at,
                         CONCAT(u_merge.firstname, ' ', u_merge.lastname) as merged_by_name,
                         u_ticket.firstname, u_ticket.lastname, u_ticket.email
                  FROM ticket_merges tm
                  JOIN tickets t ON tm.child_ticket_id = t.id
                  LEFT JOIN users u_merge ON tm.merged_by = u_merge.id
                  LEFT JOIN users u_ticket ON t.user_id = u_ticket.id
                  WHERE tm.parent_ticket_id = :parent_id
                  ORDER BY tm.created_at DESC";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':parent_id', $parentTicketId);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Get merge history for a ticket
     * 
     * @param int $ticketId
     * @return array|null Merge info if ticket was merged
     */
    public function getMergeInfo($ticketId)
    {
        $query = "SELECT tm.*, 
                         pt.ticket_number as parent_ticket_number,
                         pt.title as parent_title,
                         CONCAT(u.firstname, ' ', u.lastname) as merged_by_name
                  FROM ticket_merges tm
                  JOIN tickets pt ON tm.parent_ticket_id = pt.id
                  LEFT JOIN users u ON tm.merged_by = u.id
                  WHERE tm.child_ticket_id = :ticket_id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':ticket_id', $ticketId);
        $stmt->execute();

        return $stmt->fetch();
    }

    /**
     * Check if a ticket can be merged
     * 
     * @param int $ticketId
     * @return bool
     */
    public function canBeMerged($ticketId)
    {
        $ticket = $this->getById($ticketId);
        
        if (!$ticket) {
            return false;
        }

        // Cannot merge already merged tickets
        if ($ticket['merged_into']) {
            return false;
        }

        // Cannot merge deleted tickets (if soft delete is implemented)
        // Can add more business rules here

        return true;
    }

    /**
     * Search tickets for merging (exclude already merged tickets)
     * 
     * @param string $search Search term (ticket number or title)
     * @param int $excludeId Ticket ID to exclude from results
     * @param int $limit Maximum results
     * @return array Matching tickets
     */
    public function searchForMerge($search, $excludeId = null, $limit = 10)
    {
        $query = "SELECT t.id, t.ticket_number, t.title, t.status, t.priority, t.created_at,
                         CONCAT(u.firstname, ' ', u.lastname) as requester_name,
                         d.name as dept_name
                  FROM tickets t
                  LEFT JOIN users u ON t.user_id = u.id
                  LEFT JOIN departments d ON t.department_id = d.id
                  WHERE t.merged_into IS NULL
                  AND (t.ticket_number LIKE :search 
                       OR t.title LIKE :search 
                       OR CONCAT(u.firstname, ' ', u.lastname) LIKE :search)";

        if ($excludeId) {
            $query .= " AND t.id != :exclude_id";
        }

        $query .= " ORDER BY t.created_at DESC LIMIT :limit";

        $stmt = $this->db->prepare($query);
        $searchTerm = "%{$search}%";
        $stmt->bindParam(':search', $searchTerm);
        
        if ($excludeId) {
            $stmt->bindParam(':exclude_id', $excludeId);
        }
        
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Unmerge tickets - remove merge relationships
     * 
     * @param array $ticketIds Array of ticket IDs to unmerge
     * @param int $userId User performing the unmerge
     * @return bool Success status
     */
    public function unmergeTickets($ticketIds, $userId)
    {
        if (empty($ticketIds)) {
            return false;
        }

        try {
            $this->db->beginTransaction();

            foreach ($ticketIds as $ticketId) {
                // Get merge info to know if it's parent or child
                $ticket = $this->getById($ticketId);
                
                if (!$ticket) {
                    continue;
                }

                // If ticket is a child (merged into another ticket)
                if ($ticket['merged_into']) {
                    // Remove from ticket_merges table
                    $deleteQuery = "DELETE FROM ticket_merges 
                                   WHERE child_ticket_id = :child_id";
                    $deleteStmt = $this->db->prepare($deleteQuery);
                    $deleteStmt->bindParam(':child_id', $ticketId);
                    $deleteStmt->execute();

                    // Clear merged_into field
                    $updateQuery = "UPDATE " . $this->table . " 
                                   SET merged_into = NULL 
                                   WHERE id = :id";
                    $updateStmt = $this->db->prepare($updateQuery);
                    $updateStmt->bindParam(':id', $ticketId);
                    $updateStmt->execute();
                }
                
                // If ticket is a parent (has children merged into it)
                $mergedChildren = $this->getMergedTickets($ticketId);
                if (!empty($mergedChildren)) {
                    foreach ($mergedChildren as $child) {
                        // Remove from ticket_merges table
                        $deleteQuery = "DELETE FROM ticket_merges 
                                       WHERE parent_ticket_id = :parent_id 
                                       AND child_ticket_id = :child_id";
                        $deleteStmt = $this->db->prepare($deleteQuery);
                        $deleteStmt->bindParam(':parent_id', $ticketId);
                        $deleteStmt->bindParam(':child_id', $child['id']);
                        $deleteStmt->execute();

                        // Clear merged_into field on child
                        $updateQuery = "UPDATE " . $this->table . " 
                                       SET merged_into = NULL 
                                       WHERE id = :child_id";
                        $updateStmt = $this->db->prepare($updateQuery);
                        $updateStmt->bindParam(':child_id', $child['id']);
                        $updateStmt->execute();
                    }
                }
            }

            $this->db->commit();
            return true;

        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Unmerge error: " . $e->getMessage());
            return false;
        }
    }
}


