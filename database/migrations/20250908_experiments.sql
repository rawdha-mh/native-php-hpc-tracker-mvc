CREATE TABLE IF NOT EXISTS experiments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS experiment_parameters (
  id INT AUTO_INCREMENT PRIMARY KEY,
  experiment_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  value VARCHAR(255) NOT NULL,
  UNIQUE KEY uniq_param (experiment_id, name),
  CONSTRAINT fk_param_exp FOREIGN KEY (experiment_id) REFERENCES experiments(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS experiment_metrics (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  experiment_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  step INT NULL,
  value DOUBLE NOT NULL,
  ts TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  KEY idx_exp_metric (experiment_id, name, step),
  CONSTRAINT fk_metric_exp FOREIGN KEY (experiment_id) REFERENCES experiments(id) ON DELETE CASCADE
);
