<?php
// Database configuration
$host = 'localhost';
$username = 'root'; // Change this to your MySQL username
$password = ''; // Change this to your MySQL password
$database = 'dawooduni';

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8");

// Function to get all students with course names
function getStudents($conn) {
    $sql = "SELECT s.rollno, s.name, s.attendance, 
                   c1.name as course_1_name, 
                   c2.name as course_2_name, 
                   c3.name as course_3_name
            FROM students s
            LEFT JOIN courses c1 ON s.course_1 = c1.ccode
            LEFT JOIN courses c2 ON s.course_2 = c2.ccode
            LEFT JOIN courses c3 ON s.course_3 = c3.ccode";
    
    $result = $conn->query($sql);
    $students = [];
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $students[] = $row;
        }
    }
    
    return $students;
}

// Function to get all courses
function getCourses($conn) {
    $sql = "SELECT * FROM courses ORDER BY ccode";
    $result = $conn->query($sql);
    $courses = [];
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $courses[] = $row;
        }
    }
    
    return $courses;
}

// Function to get all teachers
function getTeachers($conn) {
    $sql = "SELECT * FROM teachers ORDER BY idno";
    $result = $conn->query($sql);
    $teachers = [];
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $teachers[] = $row;
        }
    }
    
    return $teachers;
}

// Function to get statistics
function getStats($conn) {
    $stats = [];
    
    // Count students
    $result = $conn->query("SELECT COUNT(*) as count FROM students");
    $stats['students'] = $result->fetch_assoc()['count'];
    
    // Count courses
    $result = $conn->query("SELECT COUNT(*) as count FROM courses");
    $stats['courses'] = $result->fetch_assoc()['count'];
    
    // Count teachers
    $result = $conn->query("SELECT COUNT(*) as count FROM teachers");
    $stats['teachers'] = $result->fetch_assoc()['count'];
    
    return $stats;
}

// Handle AJAX requests
if (isset($_GET['action'])) {
    header('Content-Type: application/json');
    
    switch ($_GET['action']) {
        case 'students':
            echo json_encode(getStudents($conn));
            break;
        case 'courses':
            echo json_encode(getCourses($conn));
            break;
        case 'teachers':
            echo json_encode(getTeachers($conn));
            break;
        case 'stats':
            echo json_encode(getStats($conn));
            break;
        default:
            echo json_encode(['error' => 'Invalid action']);
    }
    exit;
}

// If no action specified, return all data
$data = [
    'students' => getStudents($conn),
    'courses' => getCourses($conn),
    'teachers' => getTeachers($conn),
    'stats' => getStats($conn)
];

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dawood University - Student Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .main-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            margin-top: 2rem;
            margin-bottom: 2rem;
        }
        
        .header-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 2rem;
            border-radius: 20px 20px 0 0;
            text-align: center;
        }
        
        .nav-pills .nav-link {
            color: var(--primary-color);
            border-radius: 15px;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
        }
        
        .nav-pills .nav-link.active {
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);
        }
        
        .nav-pills .nav-link:hover:not(.active) {
            background-color: rgba(52, 152, 219, 0.1);
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            padding: 1rem 1.5rem;
        }
        
        .table {
            border-radius: 10px;
            overflow: hidden;
        }
        
        .table thead th {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            border: none;
            padding: 1rem;
        }
        
        .table tbody tr:nth-child(even) {
            background-color: rgba(52, 152, 219, 0.05);
        }
        
        .table tbody tr:hover {
            background-color: rgba(52, 152, 219, 0.1);
        }
        
        .badge {
            font-size: 0.85em;
            padding: 0.5rem 1rem;
            border-radius: 10px;
        }
        
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .stats-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .attendance-bar {
            height: 20px;
            background: #e9ecef;
            border-radius: 10px;
            overflow: hidden;
        }
        
        .attendance-fill {
            height: 100%;
            background: linear-gradient(90deg, #28a745 0%, #20c997 100%);
            transition: width 0.3s ease;
        }
        
        .connection-status {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }
    </style>
</head>
<body>
    <div class="connection-status">
        <div class="alert alert-success alert-dismissible fade show" role="alert" id="connectionAlert">
            <i class="fas fa-check-circle"></i> Database Connected Successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="main-container">
                    <div class="header-section">
                        <h1 class="mb-3">
                            <i class="fas fa-graduation-cap"></i> 
                            Dawood University Management System
                        </h1>
                        <p class="lead mb-0">Student, Course & Teacher Management Dashboard</p>
                    </div>
                    
                    <div class="p-4">
                        <!-- Statistics Cards -->
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="stats-card text-center">
                                    <div class="stats-number"><?php echo $data['stats']['students']; ?></div>
                                    <div><i class="fas fa-users"></i> Total Students</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stats-card text-center">
                                    <div class="stats-number"><?php echo $data['stats']['courses']; ?></div>
                                    <div><i class="fas fa-book"></i> Total Courses</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stats-card text-center">
                                    <div class="stats-number"><?php echo $data['stats']['teachers']; ?></div>
                                    <div><i class="fas fa-chalkboard-teacher"></i> Total Teachers</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Navigation Pills -->
                        <ul class="nav nav-pills mb-4 justify-content-center" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="students-tab" data-bs-toggle="pill" data-bs-target="#students" type="button" role="tab">
                                    <i class="fas fa-users"></i> Students
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="courses-tab" data-bs-toggle="pill" data-bs-target="#courses" type="button" role="tab">
                                    <i class="fas fa-book"></i> Courses
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="teachers-tab" data-bs-toggle="pill" data-bs-target="#teachers" type="button" role="tab">
                                    <i class="fas fa-chalkboard-teacher"></i> Teachers
                                </button>
                            </li>
                        </ul>
                        
                        <!-- Tab Content -->
                        <div class="tab-content" id="myTabContent">
                            <!-- Students Tab -->
                            <div class="tab-pane fade show active" id="students" role="tabpanel">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">
                                            <i class="fas fa-users"></i> Student Records
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Roll No</th>
                                                        <th>Name</th>
                                                        <th>Attendance</th>
                                                        <th>Course 1</th>
                                                        <th>Course 2</th>
                                                        <th>Course 3</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach($data['students'] as $student): ?>
                                                    <tr>
                                                        <td><span class="badge bg-primary"><?php echo $student['rollno']; ?></span></td>
                                                        <td><strong><?php echo htmlspecialchars($student['name']); ?></strong></td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="attendance-bar me-2" style="width: 100px;">
                                                                    <div class="attendance-fill" style="width: <?php echo $student['attendance']; ?>%"></div>
                                                                </div>
                                                                <?php 
                                                                $attendanceClass = $student['attendance'] >= 75 ? 'bg-success' : 
                                                                                  ($student['attendance'] >= 50 ? 'bg-warning' : 'bg-danger');
                                                                ?>
                                                                <span class="badge <?php echo $attendanceClass; ?>"><?php echo $student['attendance']; ?>%</span>
                                                            </div>
                                                        </td>
                                                        <td><span class="badge bg-info"><?php echo htmlspecialchars($student['course_1_name'] ?? 'N/A'); ?></span></td>
                                                        <td><span class="badge bg-info"><?php echo htmlspecialchars($student['course_2_name'] ?? 'N/A'); ?></span></td>
                                                        <td><span class="badge bg-secondary"><?php echo htmlspecialchars($student['course_3_name'] ?? 'N/A'); ?></span></td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Courses Tab -->
                            <div class="tab-pane fade" id="courses" role="tabpanel">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">
                                            <i class="fas fa-book"></i> Course Catalog
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Course Code</th>
                                                        <th>Course Name</th>
                                                        <th>Department</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach($data['courses'] as $course): ?>
                                                    <tr>
                                                        <td><span class="badge bg-primary"><?php echo $course['ccode']; ?></span></td>
                                                        <td><strong><?php echo htmlspecialchars($course['name']); ?></strong></td>
                                                        <td><span class="badge bg-success"><?php echo htmlspecialchars($course['department']); ?></span></td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Teachers Tab -->
                            <div class="tab-pane fade" id="teachers" role="tabpanel">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">
                                            <i class="fas fa-chalkboard-teacher"></i> Faculty Directory
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>ID No</th>
                                                        <th>Name</th>
                                                        <th>Department</th>
                                                        <th>Courses</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach($data['teachers'] as $teacher): ?>
                                                    <tr>
                                                        <td><span class="badge bg-primary"><?php echo $teacher['idno']; ?></span></td>
                                                        <td><strong><?php echo htmlspecialchars($teacher['name']); ?></strong></td>
                                                        <td><span class="badge bg-success"><?php echo htmlspecialchars($teacher['department']); ?></span></td>
                                                        <td><span class="badge bg-info"><?php echo htmlspecialchars($teacher['courses']); ?></span></td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
