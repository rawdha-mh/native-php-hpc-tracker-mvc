INSERT INTO users (email, password_hash, role) VALUES
('admin@example.com', '$2y$10$K8YzJqXb1y1lq6F0e0DHeO0y9mVbQv0oFJwNzF3g1oI7o2E6A1m2S', 'admin'); -- password: admin123
INSERT INTO jobs (title, description, status, owner_id) VALUES
('Test Job', 'Erster Seed-Job', 'queued', 1);
