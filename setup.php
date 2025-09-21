<?php
/**
 * AI_Burhan School Management System
 * Database Setup Script
 * Created: 2025-09-18
 */

require_once 'config/config.php';

// Create database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";charset=" . DB_CHARSET, DB_USERNAME, DB_PASSWORD);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>AI_Burhan School Management System - Database Setup</h2>";
    
    // Read and execute the database schema
    $sql = file_get_contents('database_schema.sql');
    
    if ($sql === false) {
        throw new Exception("Could not read database_schema.sql file");
    }
    
    // Split SQL file into individual statements
    $statements = explode(';', $sql);
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            try {
                $pdo->exec($statement);
            } catch (PDOException $e) {
                // Skip if table/database already exists
                if (strpos($e->getMessage(), 'already exists') === false) {
                    echo "<p style='color: red;'>Error executing statement: " . $e->getMessage() . "</p>";
                    echo "<pre>" . htmlspecialchars($statement) . "</pre>";
                }
            }
        }
    }
    
    // Update the admin password to be correctly hashed
    $correct_password_hash = password_hash('password', PASSWORD_DEFAULT);
    $update_sql = "UPDATE super_admins SET password = :password WHERE username = 'admin'";
    $stmt = $pdo->prepare($update_sql);
    $stmt->execute([':password' => $correct_password_hash]);
    
    echo "<div style='background: #d4edda; color: #155724; padding: 15px; margin: 20px 0; border-radius: 5px;'>";
    echo "<h3>✅ Database Setup Completed Successfully!</h3>";
    echo "<p><strong>Default Login Credentials:</strong></p>";
    echo "<p>Username: <code>admin</code></p>";
    echo "<p>Password: <code>password</code></p>";
    echo "<p>Role: Super Admin</p>";
    echo "<br>";
    echo "<a href='login.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Login Page</a>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; margin: 20px 0; border-radius: 5px;'>";
    echo "<h3>❌ Database Setup Failed</h3>";
    echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Please check your database configuration in config/config.php</p>";
    echo "</div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup - AI_Burhan SMS</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        h2 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        
        code {
            background: #f1f3f4;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
        
        pre {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
        }
        
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- PHP output appears here -->
        
        <div class="footer">
            <p>&copy; 2025 AI_Burhan School Management System</p>
        </div>
    </div>
</body>
</html>