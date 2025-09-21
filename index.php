<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI_Burhan School Management System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: white;
        }

        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem;
        }

        .hero-content {
            max-width: 800px;
            animation: fadeInUp 1s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo {
            font-size: 4rem;
            font-weight: bold;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .tagline {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .description {
            font-size: 1.1rem;
            margin-bottom: 3rem;
            line-height: 1.6;
            opacity: 0.8;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .feature {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            transition: transform 0.3s ease;
        }

        .feature:hover {
            transform: translateY(-5px);
        }

        .feature h3 {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            color: #fff;
        }

        .feature p {
            opacity: 0.9;
            line-height: 1.5;
        }

        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 1rem 2rem;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
            display: inline-block;
        }

        .btn-primary {
            background: white;
            color: #667eea;
        }

        .btn-primary:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .btn-secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn-secondary:hover {
            background: white;
            color: #667eea;
            transform: translateY(-2px);
        }

        .roles-section {
            background: rgba(255,255,255,0.1);
            margin: 2rem 0;
            padding: 2rem;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }

        .roles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .role {
            background: rgba(255,255,255,0.1);
            padding: 1rem;
            border-radius: 10px;
            text-align: center;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .role h4 {
            margin-bottom: 0.5rem;
            color: #fff;
        }

        .role p {
            font-size: 0.9rem;
            opacity: 0.8;
        }

        .footer {
            position: absolute;
            bottom: 1rem;
            left: 50%;
            transform: translateX(-50%);
            text-align: center;
            opacity: 0.7;
        }

        @media (max-width: 768px) {
            .logo {
                font-size: 2.5rem;
            }
            
            .tagline {
                font-size: 1.2rem;
            }
            
            .hero-content {
                padding: 1rem;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 80%;
                max-width: 300px;
            }
        }
    </style>
</head>
<body>
    <div class="hero-section">
        <div class="hero-content">
            <h1 class="logo">AI_Burhan</h1>
            <p class="tagline">Advanced School Management System</p>
            <p class="description">
                Comprehensive solution for modern educational institutions featuring multi-level dashboards, 
                role-based access control, and intelligent management tools for administrators, teachers, 
                students, and parents.
            </p>

            <div class="features">
                <div class="feature">
                    <h3>🔐 Multi-Role Access</h3>
                    <p>Secure role-based authentication system with separate dashboards for all stakeholders</p>
                </div>
                <div class="feature">
                    <h3>📊 Real-time Analytics</h3>
                    <p>Comprehensive reports and analytics for attendance, performance, and school operations</p>
                </div>
                <div class="feature">
                    <h3>💰 Fee Management</h3>
                    <p>Complete fee structure management with payment tracking and automated reminders</p>
                </div>
                <div class="feature">
                    <h3>📚 Digital Learning</h3>
                    <p>Upload and manage learning materials, assignments, and exam results digitally</p>
                </div>
                <div class="feature">
                    <h3>📱 Parent Portal</h3>
                    <p>Keep parents informed with real-time updates on their child's progress and activities</p>
                </div>
                <div class="feature">
                    <h3>🔔 Smart Notifications</h3>
                    <p>Automated notification system for announcements, deadlines, and important updates</p>
                </div>
            </div>

            <div class="roles-section">
                <h3>Available User Roles</h3>
                <div class="roles-grid">
                    <div class="role">
                        <h4>Super Admin</h4>
                        <p>System-wide control and school management</p>
                    </div>
                    <div class="role">
                        <h4>School Admin</h4>
                        <p>Complete school operations and teacher management</p>
                    </div>
                    <div class="role">
                        <h4>Teacher</h4>
                        <p>Student management and academic activities</p>
                    </div>
                    <div class="role">
                        <h4>Student</h4>
                        <p>Access to learning materials and academic records</p>
                    </div>
                    <div class="role">
                        <h4>Parent</h4>
                        <p>Monitor child's progress and school activities</p>
                    </div>
                </div>
            </div>

            <div class="cta-buttons">
                <a href="login.php" class="btn btn-primary">Login to System</a>
                <a href="#demo" class="btn btn-secondary" onclick="showDemo()">View Demo</a>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>&copy; 2025 AI_Burhan School Management System. All rights reserved.</p>
    </div>

    <script>
        function showDemo() {
            alert('Demo Mode:\n\n' +
                  'Super Admin Login:\n' +
                  'Username: admin\n' +
                  'Password: password\n\n' +
                  'Other user accounts can be created through the Super Admin panel after logging in.\n\n' +
                  'Click "Login to System" to access the login page.');
        }

        // Add some interactive animations
        document.addEventListener('DOMContentLoaded', function() {
            const features = document.querySelectorAll('.feature');
            
            features.forEach((feature, index) => {
                feature.style.animationDelay = `${index * 0.1}s`;
                feature.style.animation = 'fadeInUp 0.8s ease-out forwards';
            });
        });

        // Parallax effect for hero section
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const parallax = document.querySelector('.hero-section');
            const speed = scrolled * 0.5;
            
            parallax.style.transform = `translateY(${speed}px)`;
        });
    </script>
</body>
</html>