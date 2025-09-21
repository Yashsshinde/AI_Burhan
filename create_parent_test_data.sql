-- Add sample parent for testing
-- First, let's create a parent for an existing student

-- Insert a parent for student ID 1 (assuming we have students in the database)
INSERT INTO parents (
    student_id, 
    username, 
    email, 
    password, 
    father_name, 
    mother_name, 
    father_phone, 
    mother_phone, 
    father_occupation, 
    mother_occupation, 
    address, 
    status
) 
SELECT 
    s.id,
    CONCAT('parent_', s.student_id),
    CONCAT('parent_', s.student_id, '@email.com'),
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: password
    'Ahmad Khan',
    'Fatima Khan',
    '+92-300-1234567',
    '+92-300-1234568',
    'Engineer',
    'Teacher',
    '123 Model Town, Lahore, Punjab, Pakistan',
    'active'
FROM students s
WHERE s.status = 'active'
LIMIT 1;

-- If no students exist, create a sample student first
INSERT IGNORE INTO students (
    school_id,
    student_id,
    username,
    email,
    full_name,
    date_of_birth,
    gender,
    phone,
    address,
    class_id,
    section_id,
    academic_year_id,
    roll_number,
    emergency_contact,
    password,
    created_by,
    status
) VALUES (
    1, -- school_id
    'STU001',
    'student001',
    'student001@email.com',
    'Ali Hassan Khan',
    '2010-05-15',
    'male',
    '+92-300-9876543',
    '123 Model Town, Lahore, Punjab, Pakistan',
    1, -- class_id (assuming class exists)
    1, -- section_id
    1, -- academic_year_id (assuming academic year exists)
    '001',
    '+92-300-1234567',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: password
    1, -- created_by (teacher_id)
    'active'
);

-- Then create parent for the student we just created
INSERT IGNORE INTO parents (
    student_id, 
    username, 
    email, 
    password, 
    father_name, 
    mother_name, 
    father_phone, 
    mother_phone, 
    father_occupation, 
    mother_occupation, 
    address, 
    status
) VALUES (
    (SELECT id FROM students WHERE student_id = 'STU001' LIMIT 1),
    'parent_stu001',
    'parent_stu001@email.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: password
    'Ahmad Hassan Khan',
    'Fatima Hassan Khan',
    '+92-300-1234567',
    '+92-300-1234568',
    'Software Engineer',
    'School Teacher',
    '123 Model Town, Lahore, Punjab, Pakistan',
    'active'
);

-- Insert some sample attendance records for the student
INSERT IGNORE INTO attendance (
    student_id,
    teacher_id,
    subject_id,
    class_id,
    section_id,
    attendance_date,
    status,
    remarks
) 
SELECT 
    s.id,
    1, -- teacher_id (assuming teacher exists)
    1, -- subject_id (assuming subject exists)
    s.class_id,
    s.section_id,
    DATE_SUB(CURDATE(), INTERVAL days.day DAY),
    CASE 
        WHEN RAND() > 0.1 THEN 'present'
        WHEN RAND() > 0.5 THEN 'absent'
        ELSE 'late'
    END,
    'Sample attendance record'
FROM students s
CROSS JOIN (
    SELECT 0 as day UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION 
    SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9 UNION
    SELECT 10 UNION SELECT 11 UNION SELECT 12 UNION SELECT 13 UNION SELECT 14 UNION
    SELECT 15 UNION SELECT 16 UNION SELECT 17 UNION SELECT 18 UNION SELECT 19 UNION
    SELECT 20 UNION SELECT 21 UNION SELECT 22 UNION SELECT 23 UNION SELECT 24 UNION
    SELECT 25 UNION SELECT 26 UNION SELECT 27 UNION SELECT 28 UNION SELECT 29
) days
WHERE s.student_id = 'STU001'
AND DATE_SUB(CURDATE(), INTERVAL days.day DAY) >= DATE_SUB(CURDATE(), INTERVAL 30 DAY);

-- Insert some sample assignments for the student's class
INSERT IGNORE INTO assignments (
    teacher_id,
    class_id,
    section_id,
    subject_id,
    title,
    description,
    assigned_date,
    due_date,
    max_marks,
    instructions,
    status
) VALUES 
(1, 1, 1, 1, 'Math Homework - Chapter 5', 'Complete exercises 1-20 from Chapter 5: Algebra Basics', CURDATE() - INTERVAL 5 DAY, CURDATE() + INTERVAL 2 DAY, 100, 'Show all working clearly. Submit in your math notebook.', 'active'),
(1, 1, 1, 2, 'English Essay', 'Write a 500-word essay on "My Future Goals"', CURDATE() - INTERVAL 3 DAY, CURDATE() + INTERVAL 4 DAY, 50, 'Use proper grammar and structure. Minimum 500 words.', 'active'),
(1, 1, 1, 1, 'Science Project', 'Create a model of the solar system', CURDATE() - INTERVAL 7 DAY, CURDATE() - INTERVAL 1 DAY, 75, 'Use recyclable materials. Include information cards for each planet.', 'active');

-- Insert sample assignment submissions
INSERT IGNORE INTO assignment_submissions (
    assignment_id,
    student_id,
    submission_text,
    submitted_at,
    marks_obtained,
    teacher_feedback,
    status
) VALUES 
(
    (SELECT id FROM assignments WHERE title = 'Science Project' LIMIT 1),
    (SELECT id FROM students WHERE student_id = 'STU001' LIMIT 1),
    'I have created a solar system model using cardboard, paint, and string. Each planet is painted with accurate colors and positioned according to their distance from the sun.',
    CURDATE() - INTERVAL 2 DAY,
    68,
    'Excellent work! The model is well-crafted and the information cards are informative. Minor improvements needed in planet proportions.',
    'graded'
);

-- Insert sample fee structures for the class
INSERT IGNORE INTO fee_structures (
    school_id,
    class_id,
    academic_year_id,
    fee_type,
    amount,
    due_date,
    description,
    created_by,
    status
) VALUES 
(1, 1, 1, 'Monthly Tuition', 5000.00, LAST_DAY(CURDATE()), 'Monthly tuition fee for regular classes', 1, 'active'),
(1, 1, 1, 'Activity Fee', 1500.00, CURDATE() + INTERVAL 15 DAY, 'Annual activity and sports fee', 1, 'active'),
(1, 1, 1, 'Exam Fee', 2000.00, CURDATE() + INTERVAL 30 DAY, 'Annual examination fee', 1, 'active');

-- Insert sample fee payment (partial payment for tuition)
INSERT IGNORE INTO fee_payments (
    student_id,
    fee_structure_id,
    amount_paid,
    payment_date,
    payment_method,
    receipt_number,
    remarks,
    recorded_by,
    status
) VALUES (
    (SELECT id FROM students WHERE student_id = 'STU001' LIMIT 1),
    (SELECT id FROM fee_structures WHERE fee_type = 'Monthly Tuition' LIMIT 1),
    3000.00,
    CURDATE() - INTERVAL 5 DAY,
    'bank_transfer',
    'RCP001',
    'Partial payment for monthly tuition',
    1,
    'confirmed'
);

-- Insert sample notifications
INSERT IGNORE INTO notifications (
    school_id,
    sender_id,
    sender_type,
    recipient_type,
    class_id,
    title,
    message,
    notification_type,
    sent_at,
    is_active
) VALUES 
(1, 1, 'school_admin', 'parents', 1, 'Parent-Teacher Meeting', 'Parent-teacher meeting scheduled for next Friday at 3:00 PM. Please confirm your attendance.', 'academic', NOW() - INTERVAL 2 DAY, 1),
(1, 1, 'school_admin', 'all', NULL, 'School Holiday Notice', 'School will remain closed on Monday due to public holiday. Regular classes will resume on Tuesday.', 'general', NOW() - INTERVAL 1 DAY, 1),
(1, 1, 'teacher', 'parents', 1, 'Assignment Reminder', 'Reminder: Math homework is due tomorrow. Please ensure your child has completed all exercises.', 'academic', NOW() - INTERVAL 6 HOUR, 1);

-- Show created records
SELECT 'Parent Account Created:' as Info;
SELECT username, email, father_name, mother_name, status FROM parents WHERE username = 'parent_stu001';

SELECT 'Student Account Created:' as Info;
SELECT student_id, username, full_name, class_id, status FROM students WHERE student_id = 'STU001';