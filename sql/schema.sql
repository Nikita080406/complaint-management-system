CREATE DATABASE IF NOT EXISTS complaint_db;
USE complaint_db;

CREATE TABLE IF NOT EXISTS complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    status ENUM('Pending', 'In Progress', 'Resolved') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data so the UI isn't empty on first load
INSERT INTO complaints (student_name, category, title, description, status) VALUES
('Aarav Mehta', 'Wi-Fi / Lab', 'Lab 3 Internet Down', 'No connectivity on systems 12 to 20 since morning.', 'Pending'),
('Sneha Kulkarni', 'Infrastructure', 'Projector Flickering', 'Room 204 projector turns off intermittently.', 'In Progress');