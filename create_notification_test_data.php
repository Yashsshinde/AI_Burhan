<?php
/**
 * Create Notification Test Data
 * Run this file to create sample notifications for testing
 */

require_once 'config/config.php';

try {
    $db = Database::getInstance()->getConnection();
    
    echo "<h2>Creating Notification Test Data</h2>";
    
    // Check if we have required data
    $stmt = $db->prepare("SELECT COUNT(*) FROM schools WHERE status = 'active'");
    $stmt->execute();
    $school_count = $stmt->fetchColumn();
    
    if ($school_count == 0) {
        echo "<p style='color: red;'>No active schools found. Please run the main setup first.</p>";
        exit();
    }
    
    // Get school ID
    $stmt = $db->prepare("SELECT id FROM schools WHERE status = 'active' LIMIT 1");
    $stmt->execute();
    $school_id = $stmt->fetchColumn();
    
    // Get admin ID
    $stmt = $db->prepare("SELECT id FROM school_admins WHERE school_id = :school_id AND status = 'active' LIMIT 1");
    $stmt->execute([':school_id' => $school_id]);
    $admin_id = $stmt->fetchColumn();
    
    if (!$admin_id) {
        echo "<p style='color: orange;'>No school admin found. Creating sample notifications from super admin...</p>";
        $admin_id = 1; // Super admin
        $sender_type = 'super_admin';
    } else {
        $sender_type = 'school_admin';
    }
    
    // Create sample notifications
    $notifications = [
        [
            'title' => 'Welcome to the New School Year',
            'message' => 'Welcome to the 2025 academic year! We are excited to begin this new journey with you. Please check your class schedules and prepare for the upcoming orientation.',
            'recipient_type' => 'all',
            'notification_type' => 'general',
            'class_id' => null
        ],
        [
            'title' => 'Parent-Teacher Meeting Scheduled',
            'message' => 'Parent-teacher meetings are scheduled for next Friday from 3:00 PM to 6:00 PM. Please confirm your attendance and book your preferred time slot.',
            'recipient_type' => 'parents',
            'notification_type' => 'academic',
            'class_id' => null
        ],
        [
            'title' => 'Fee Payment Reminder',
            'message' => 'This is a gentle reminder that the monthly fee payment is due by the 15th of this month. Please ensure timely payment to avoid late fees.',
            'recipient_type' => 'parents',
            'notification_type' => 'fee',
            'class_id' => null
        ],
        [
            'title' => 'Science Fair 2025',
            'message' => 'We are organizing the annual Science Fair on March 20th, 2025. All students are encouraged to participate. Registration deadline is February 28th.',
            'recipient_type' => 'students',
            'notification_type' => 'event',
            'class_id' => null
        ],
        [
            'title' => 'Mathematics Assignment Submission',
            'message' => 'Dear students, your mathematics assignment on algebraic equations is due tomorrow. Please submit your completed work to your class teacher.',
            'recipient_type' => 'specific_class',
            'notification_type' => 'academic',
            'class_id' => 1
        ],
        [
            'title' => 'Staff Meeting - Urgent',
            'message' => 'Emergency staff meeting scheduled for today at 4:00 PM in the main conference room. Attendance is mandatory for all teaching staff.',
            'recipient_type' => 'teachers',
            'notification_type' => 'urgent',
            'class_id' => null
        ],
        [
            'title' => 'School Holiday Notice',
            'message' => 'School will remain closed on Monday, January 15th, due to a public holiday. Regular classes will resume on Tuesday, January 16th.',
            'recipient_type' => 'all',
            'notification_type' => 'general',
            'class_id' => null
        ],
        [
            'title' => 'Exam Schedule Released',
            'message' => 'The first term examination schedule has been released. Please check the academic portal for detailed timings and subjects. Exams start from February 1st.',
            'recipient_type' => 'students',
            'notification_type' => 'academic',
            'class_id' => null
        ]
    ];
    
    $created_count = 0;
    
    foreach ($notifications as $notification) {
        // Insert notification
        $sql = "INSERT INTO notifications (school_id, sender_id, sender_type, recipient_type, class_id, 
                                         title, message, notification_type, sent_at) 
                VALUES (:school_id, :sender_id, :sender_type, :recipient_type, :class_id, 
                        :title, :message, :notification_type, NOW() - INTERVAL FLOOR(RAND() * 10) DAY)";
        
        $stmt = $db->prepare($sql);
        $result = $stmt->execute([
            ':school_id' => $school_id,
            ':sender_id' => $admin_id,
            ':sender_type' => $sender_type,
            ':recipient_type' => $notification['recipient_type'],
            ':class_id' => $notification['class_id'],
            ':title' => $notification['title'],
            ':message' => $notification['message'],
            ':notification_type' => $notification['notification_type']
        ]);
        
        if ($result) {
            $notification_id = $db->lastInsertId();
            
            // Create some sample recipient records
            createSampleRecipients($db, $notification_id, $notification['recipient_type'], $notification['class_id'], $school_id);
            
            $created_count++;
            echo "<p style='color: green;'>✓ Created: " . htmlspecialchars($notification['title']) . "</p>";
        }
    }
    
    echo "<hr>";
    echo "<h3>Summary</h3>";
    echo "<p><strong>Total notifications created:</strong> {$created_count}</p>";
    echo "<p><strong>School ID:</strong> {$school_id}</p>";
    echo "<p><strong>Sender:</strong> " . ucwords(str_replace('_', ' ', $sender_type)) . " (ID: {$admin_id})</p>";
    echo "<hr>";
    echo "<p><a href='dashboards/notifications.php'>Go to Notification Center</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

function createSampleRecipients($db, $notification_id, $recipient_type, $class_id, $school_id) {
    try {
        $tables = [];
        
        switch ($recipient_type) {
            case 'all':
                $tables = [
                    'school_admins' => 'school_admin',
                    'teachers' => 'teacher',
                    'students' => 'student',
                    'parents' => 'parent'
                ];
                break;
            case 'teachers':
                $tables = ['teachers' => 'teacher'];
                break;
            case 'students':
                $tables = ['students' => 'student'];
                break;
            case 'parents':
                $tables = ['parents' => 'parent'];
                break;
            case 'specific_class':
                $tables = ['students' => 'student'];
                break;
        }
        
        foreach ($tables as $table => $type) {
            $sql = "SELECT id FROM {$table} WHERE status = 'active'";
            $params = [];
            
            if ($table === 'parents') {
                $sql .= " AND student_id IN (SELECT id FROM students WHERE school_id = :school_id AND status = 'active')";
                $params[':school_id'] = $school_id;
            } elseif ($table !== 'super_admins') {
                $sql .= " AND school_id = :school_id";
                $params[':school_id'] = $school_id;
            }
            
            if ($recipient_type === 'specific_class' && $class_id && $table === 'students') {
                $sql .= " AND class_id = :class_id";
                $params[':class_id'] = $class_id;
            }
            
            $sql .= " LIMIT 10"; // Limit for demo
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $recipients = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            foreach ($recipients as $recipient_id) {
                $insert_sql = "INSERT IGNORE INTO notification_recipients (notification_id, recipient_id, recipient_type, is_read) 
                              VALUES (:notification_id, :recipient_id, :recipient_type, :is_read)";
                $insert_stmt = $db->prepare($insert_sql);
                $insert_stmt->execute([
                    ':notification_id' => $notification_id,
                    ':recipient_id' => $recipient_id,
                    ':recipient_type' => $type,
                    ':is_read' => rand(0, 1) // Random read status for demo
                ]);
            }
        }
        
    } catch (Exception $e) {
        // Ignore errors in sample data creation
    }
}
?>