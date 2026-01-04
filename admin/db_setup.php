<?php
/**
 * Filename   : db_setup.php
 * Author     : Salim Nazir / JA Square
 * Email      : salnazi@gmail.com
 * Powered By : JA Square
 * Path       : /public_html/event-management-system/db_setup.php
 * Module     : Database Schema Initialization with User Authentication
 */

include 'db_connect.php';

// --- DROP TABLES IF THEY EXIST (Strict Refresh) ---
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");
mysqli_query($conn, "DROP TABLE IF EXISTS {$table_prefix}check_ins");
mysqli_query($conn, "DROP TABLE IF EXISTS {$table_prefix}registrations");
mysqli_query($conn, "DROP TABLE IF EXISTS {$table_prefix}attendees");
mysqli_query($conn, "DROP TABLE IF EXISTS {$table_prefix}events");
mysqli_query($conn, "DROP TABLE IF EXISTS {$table_prefix}users");
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");

// 0. Users Table (Authentication)
$sql0 = "CREATE TABLE {$table_prefix}users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    role ENUM('Admin', 'Staff') DEFAULT 'Admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// 1. Events Table
$sql1 = "CREATE TABLE {$table_prefix}events (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    event_title VARCHAR(255) NOT NULL,
    event_description TEXT,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    venue VARCHAR(255) NOT NULL,
    capacity INT(11),
    status ENUM('Upcoming', 'Ongoing', 'Completed', 'Cancelled') DEFAULT 'Upcoming',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// 2. Attendees Table
$sql2 = "CREATE TABLE {$table_prefix}attendees (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    company_org VARCHAR(150),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// 3. Registrations Table
$sql3 = "CREATE TABLE {$table_prefix}registrations (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    event_id INT(11),
    attendee_id INT(11),
    ticket_number VARCHAR(50) UNIQUE,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    payment_status ENUM('Pending', 'Paid', 'Free') DEFAULT 'Free',
    FOREIGN KEY (event_id) REFERENCES {$table_prefix}events(id) ON DELETE CASCADE,
    FOREIGN KEY (attendee_id) REFERENCES {$table_prefix}attendees(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// 4. Check-ins Table
$sql4 = "CREATE TABLE {$table_prefix}check_ins (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    registration_id INT(11),
    check_in_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    device_info VARCHAR(255),
    FOREIGN KEY (registration_id) REFERENCES {$table_prefix}registrations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

$tables = [
    "Users" => $sql0,
    "Events" => $sql1, 
    "Attendees" => $sql2, 
    "Registrations" => $sql3, 
    "Check-ins" => $sql4
];

echo "<h2>Initializing System Database...</h2><hr>";

foreach ($tables as $name => $sql) {
    if (mysqli_query($conn, $sql)) {
        echo "✅ Table <b>$name</b> created successfully.<br>";
    } else {
        echo "❌ Error creating <b>$name</b>: " . mysqli_error($conn) . "<br>";
    }
}

// --- FEED DATA ---

// Insert Demo Admin (Username: admin / Password: admin123)
// Note: Using password_hash for security, though simple check is used in index.php demo
$pass_hashed = password_hash('admin123', PASSWORD_DEFAULT);
mysqli_query($conn, "INSERT INTO {$table_prefix}users (username, password, full_name, role) VALUES ('admin', '$pass_hashed', 'Salim Nazir', 'Admin')");

// 10 Sample Events
$events = [
    ['AI Innovation Summit', 'Future breakthroughs in 2026', '2026-03-15', '10:00:00', 'Convention Center', 1000, 'Upcoming'],
    ['M3 Design Workshop', 'Modern UI/UX with Material 3', '2026-02-10', '09:30:00', 'Studio 51', 100, 'Upcoming'],
    ['Venture Pitch Day', 'Connect with tech investors', '2026-01-20', '14:00:00', 'Sky Lounge', 50, 'Upcoming'],
    ['PHP 8.4 Seminar', 'Deep dive into performance', '2026-04-05', '11:00:00', 'Virtual Room 1', 250, 'Upcoming'],
    ['Cyber Defense Hub', 'Securing the cloud in 2026', '2026-05-12', '09:00:00', 'Tech Park Hall', 500, 'Upcoming'],
    ['Echo IoT Launch', 'The next smart device unveiling', '2026-01-08', '18:00:00', 'Grand Ballroom', 200, 'Ongoing'],
    ['Data Science Camp', 'Machine Learning fundamentals', '2025-12-15', '10:00:00', 'Lab 12', 30, 'Completed'],
    ['Corporate Wellness', 'Health at the workplace', '2026-06-21', '07:00:00', 'Garden Arena', 150, 'Upcoming'],
    ['Web3 & Blockchain', 'The future of DeFi', '2026-07-14', '15:00:00', 'Business Hub', 300, 'Upcoming'],
    ['Tech HR Conclave', 'Hiring in the AI age', '2026-08-22', '10:00:00', 'The Oberoi', 120, 'Upcoming']
];

foreach ($events as $ev) {
    $stmt = $conn->prepare("INSERT INTO {$table_prefix}events (event_title, event_description, event_date, event_time, venue, capacity, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssis", $ev[0], $ev[1], $ev[2], $ev[3], $ev[4], $ev[5], $ev[6]);
    $stmt->execute();
}

// 10 Sample Attendees
$attendees = [
    ['Arjun Sharma', 'arjun@example.com', '9876543210', 'Sharma Tech'],
    ['Priya Patel', 'priya@gmail.com', '9876543211', 'Freelance Designer'],
    ['John Doe', 'john.doe@corp.com', '9876543212', 'Global Solutions'],
    ['Meera Reddy', 'meera@startup.in', '9876543213', 'Reddy Logistics'],
    ['Vikram Singh', 'vikram@edu.org', '9876543214', 'City University'],
    ['Sara Khan', 'sara.k@media.com', '9876543215', 'Insight Media'],
    ['Amit Verma', 'amit@fintech.com', '9876543216', 'Verma Capital'],
    ['Anjali Nair', 'anjali@health.in', '9876543217', 'Nair Clinics'],
    ['Rohan Das', 'rohan@dev.io', '9876543218', 'OpenSource Ltd'],
    ['Kavita Rao', 'kavita@arch.com', '9876543219', 'Rao Architects']
];

foreach ($attendees as $att) {
    $stmt = $conn->prepare("INSERT INTO {$table_prefix}attendees (full_name, email, phone, company_org) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $att[0], $att[1], $att[2], $att[3]);
    $stmt->execute();
}

// Link Attendees to First Event
for($i=1; $i<=10; $i++) {
    $ticket = "TIC-" . rand(1000, 9999);
    $conn->query("INSERT INTO {$table_prefix}registrations (event_id, attendee_id, ticket_number, payment_status) VALUES (1, $i, '$ticket', 'Paid')");
}

echo "<hr>✅ <b>Setup Complete.</b><br>";
echo "🔑 Login: <b>admin</b> / Password: <b>admin123</b>";

mysqli_close($conn);
?>