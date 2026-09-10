<?php

require_once __DIR__ . '/../../config/Database.php';

class Attachment
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    /**
     * Create a new attachment record
     */
    public function create($data)
    {
        $sql = "INSERT INTO attachments (ticket_id, reply_id, user_id, filename, original_filename, file_path, file_type, file_size, mime_type) 
                VALUES (:ticket_id, :reply_id, :user_id, :filename, :original_filename, :file_path, :file_type, :file_size, :mime_type)";
        
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindParam(':ticket_id', $data['ticket_id']);
        $stmt->bindParam(':reply_id', $data['reply_id']);
        $stmt->bindParam(':user_id', $data['user_id']);
        $stmt->bindParam(':filename', $data['filename']);
        $stmt->bindParam(':original_filename', $data['original_filename']);
        $stmt->bindParam(':file_path', $data['file_path']);
        $stmt->bindParam(':file_type', $data['file_type']);
        $stmt->bindParam(':file_size', $data['file_size']);
        $stmt->bindParam(':mime_type', $data['mime_type']);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        
        return false;
    }

    /**
     * Get all attachments for a ticket
     */
    public function getByTicketId($ticketId)
    {
        $sql = "SELECT a.*, u.firstname, u.lastname, u.email 
                FROM attachments a
                LEFT JOIN users u ON a.user_id = u.id
                WHERE a.ticket_id = :ticket_id
                ORDER BY a.created_at ASC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':ticket_id', $ticketId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get attachments for a specific reply
     */
    public function getByReplyId($replyId)
    {
        $sql = "SELECT a.*, u.firstname, u.lastname, u.email 
                FROM attachments a
                LEFT JOIN users u ON a.user_id = u.id
                WHERE a.reply_id = :reply_id
                ORDER BY a.created_at ASC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':reply_id', $replyId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get attachment by ID
     */
    public function findById($id)
    {
        $sql = "SELECT * FROM attachments WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Delete an attachment
     */
    public function delete($id)
    {
        $sql = "DELETE FROM attachments WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    /**
     * Validate file upload
     * Only allows images (jpg, jpeg, png, gif) and PDFs
     */
    public static function validateFile($file)
    {
        $errors = [];
        
        // Check if file was uploaded
        if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return ['valid' => true, 'errors' => []]; // No file is okay
        }
        
        // Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'File upload error: ' . $file['error'];
            return ['valid' => false, 'errors' => $errors];
        }
        
        // Check file size (max 5MB)
        $maxSize = 5 * 1024 * 1024; // 5MB in bytes
        if ($file['size'] > $maxSize) {
            $errors[] = 'File size must not exceed 5MB';
        }
        
        // Check file type
        $allowedMimeTypes = [
            'image/jpeg',
            'image/jpg',
            'image/png',
            'image/gif',
            'application/pdf'
        ];
        
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];
        
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($mimeType, $allowedMimeTypes) || !in_array($fileExtension, $allowedExtensions)) {
            $errors[] = 'Only images (JPG, PNG, GIF) and PDF files are allowed';
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors,
            'mime_type' => $mimeType,
            'extension' => $fileExtension
        ];
    }

    /**
     * Handle file upload
     */
    public static function uploadFile($file, $ticketId, $userId, $replyId = null)
    {
        // Validate file first
        $validation = self::validateFile($file);
        if (!$validation['valid']) {
            return ['success' => false, 'errors' => $validation['errors']];
        }
        
        // If no file was uploaded, return success
        if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return ['success' => true, 'attachment_id' => null];
        }
        
        // Create upload directory if it doesn't exist
        $uploadDir = '../uploads/attachments/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Generate unique filename
        $originalFilename = basename($file['name']);
        $extension = $validation['extension'];
        $uniqueFilename = uniqid() . '_' . time() . '.' . $extension;
        $filePath = $uploadDir . $uniqueFilename;
        
        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            // Create attachment record
            $attachmentModel = new Attachment();
            $attachmentId = $attachmentModel->create([
                'ticket_id' => $ticketId,
                'reply_id' => $replyId,
                'user_id' => $userId,
                'filename' => $uniqueFilename,
                'original_filename' => $originalFilename,
                'file_path' => $filePath,
                'file_type' => $extension,
                'file_size' => $file['size'],
                'mime_type' => $validation['mime_type']
            ]);
            
            if ($attachmentId) {
                return ['success' => true, 'attachment_id' => $attachmentId];
            } else {
                // Delete the uploaded file if database insert failed
                unlink($filePath);
                return ['success' => false, 'errors' => ['Failed to save attachment record']];
            }
        } else {
            return ['success' => false, 'errors' => ['Failed to upload file']];
        }
    }

    /**
     * Handle multiple file uploads
     */
    public static function uploadMultipleFiles($files, $ticketId, $userId, $replyId = null)
    {
        $results = [];
        $errors = [];
        
        // If no files uploaded
        if (empty($files['name'][0])) {
            return ['success' => true, 'attachment_ids' => []];
        }
        
        // Process each file
        $fileCount = count($files['name']);
        for ($i = 0; $i < $fileCount; $i++) {
            // Skip if no file at this index
            if ($files['error'][$i] === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            
            // Reconstruct file array for single file
            $file = [
                'name' => $files['name'][$i],
                'type' => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error' => $files['error'][$i],
                'size' => $files['size'][$i]
            ];
            
            $result = self::uploadFile($file, $ticketId, $userId, $replyId);
            
            if ($result['success']) {
                if ($result['attachment_id']) {
                    $results[] = $result['attachment_id'];
                }
            } else {
                $errors = array_merge($errors, $result['errors']);
            }
        }
        
        return [
            'success' => empty($errors),
            'attachment_ids' => $results,
            'errors' => $errors
        ];
    }

    /**
     * Format file size for display
     */
    public static function formatFileSize($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }

    /**
     * Get file icon based on file type
     */
    public static function getFileIcon($fileType)
    {
        $imageTypes = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array(strtolower($fileType), $imageTypes)) {
            return 'fa-image';
        } elseif (strtolower($fileType) === 'pdf') {
            return 'fa-file-pdf';
        }
        
        return 'fa-file';
    }
}
