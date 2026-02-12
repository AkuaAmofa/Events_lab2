-- Events Management API Database Setup
-- Database: events_db

CREATE DATABASE IF NOT EXISTS events_db;
USE events_db;

-- Drop table if exists (for clean setup)
DROP TABLE IF EXISTS events;

-- Create events table
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(255) NOT NULL,
    start_time DATETIME NOT NULL,
    end_time DATETIME NOT NULL,
    location VARCHAR(255) NOT NULL,
    description TEXT,
    organizer VARCHAR(100),
    capacity INT DEFAULT 0,
    status ENUM('upcoming', 'ongoing', 'completed', 'cancelled') DEFAULT 'upcoming',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample events for testing
INSERT INTO events (event_name, start_time, end_time, location, description, organizer, capacity, status) VALUES
('Tech Conference 2025', '2025-03-15 09:00:00', '2025-03-15 17:00:00', 'Accra International Conference Centre', 'Annual technology and innovation conference', 'Ghana Tech Hub', 500, 'upcoming'),
('Web Development Workshop', '2025-02-20 14:00:00', '2025-02-20 18:00:00', 'University of Ghana', 'Hands-on workshop for building modern web applications', 'CS Department', 50, 'upcoming'),
('Startup Pitch Night', '2025-04-10 18:00:00', '2025-04-10 21:00:00', 'Impact Hub Accra', 'Entrepreneurs pitch their startup ideas to investors', 'Startup Ghana', 100, 'upcoming');