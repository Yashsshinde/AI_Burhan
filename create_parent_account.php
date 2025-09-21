<?php
/**
 * Create Parent Test Account
 * Run this file to create a test parent account for login testing
 */

require_once 'config/config.php';

try {
    $db = Database::getInstance()->getConnection();
    
    echo "<h2>Creating Parent Test Account</h2>";
    
    // First, check if we have any students
    $stmt = $db->prepare("SELECT COUNT(*) FROM students WHERE status = 'active'");
    $stmt->execute();
    $student_count = $stmt->fetchColumn();
    
    if ($student_count == 0) {
        echo "<p>No active students found. Creating a test student first...</p>";
        
        // Create a test student
        $student_sql = "INSERT IGNORE INTO students (
            school_id, student_id, username, email, full_name, date_of_birth, gender, 
            phone, address, class_id, section_id, academic_year_id, roll_number, 
            emergency_contact, password, created_by, status
        ) VALUES (
            1, 'STU001', 'student001', 'student001@email.com', 'Ali Hassan Khan',
            '2010-05-15', 'male', '+92-300-9876543', '123 Model Town, Lahore',
            1, 1, 1, '001', '+92-300-1234567', 
            '$2y$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
            1, 'active'
        )";
        
        $db->exec($student_sql);
        echo "<p style='color: green;'>✓ Test student created: username = student001, password = password</p>";
    }
    
    // Get the student ID for linking to parent
    $stmt = $db->prepare("SELECT id FROM students WHERE status = 'active' LIMIT 1");
    $stmt->execute();
    $student = $stmt->fetch();
    
    if (!$student) {
        echo "<p style='color: red;'>Error: No students found to link parent account.</p>";
        exit();
    }
    
    $student_id = $student['id'];
    
    // Check if parent already exists
    $stmt = $db->prepare("SELECT COUNT(*) FROM parents WHERE username = 'parent_stu001'");
    $stmt->execute();
    $parent_exists = $stmt->fetchColumn();
    
    if ($parent_exists > 0) {
        echo "<p style='color: orange;'>Parent account already exists!</p>";
    } else {
        // Create parent account
        $parent_sql = "INSERT INTO parents (
            student_id, username, email, password, father_name, mother_name, 
            father_phone, mother_phone, father_occupation, mother_occupation, 
            address, status
        ) VALUES (
            :student_id, 'parent_stu001', 'parent_stu001@email.com',
            '$2y$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
            'Ahmad Hassan Khan', 'Fatima Hassan Khan',
            '+92-300-1234567', '+92-300-1234568',
            'Software Engineer', 'School Teacher',
            '123 Model Town, Lahore, Punjab, Pakistan',
            'active'
        )";
        
        $stmt = $db->prepare($parent_sql);
        $stmt->execute([':student_id' => $student_id]);
        echo "<p style='color: green;'>✓ Parent account created successfully!</p>";
    }
    
    // Test authentication
    echo "<h3>Testing Parent Authentication</h3>";
    
    require_once 'includes/auth.php';
    
    $auth_result = authenticate_user('parent_stu001', 'password', 'parent');
    
    if ($auth_result['success']) {
        echo "<p style='color: green;'>✓ Authentication test successful!</p>";
        echo "<p style='color: green;'>✓ Parent login is working correctly.</p>";
        
        // Clean up the test session
        if (isset($_SESSION['user_id'])) {
            session_unset();
            session_destroy();
        }
    } else {
        echo "<p style='color: red;'>✗ Authentication test failed: " . $auth_result['message'] . "</p>";
    }
    
    echo "<hr>";
    echo "<h3>Login Credentials</h3>";
    echo "<p><strong>Username:</strong> parent_stu001</p>";
    echo "<p><strong>Password:</strong> password</p>";
    echo "<p><strong>Role:</strong> Parent</p>";
    echo "<hr>";
    echo "<p><a href='login.php'>Go to Login Page</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>