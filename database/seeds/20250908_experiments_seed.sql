INSERT INTO experiments (name, description) VALUES
  ('Baseline SGD', 'Learning rate sweep'),
  ('AdamW tuned', 'Weight decay + cosine schedule');

-- Parameters
INSERT INTO experiment_parameters (experiment_id, name, value) VALUES
  (1,'lr','0.01'), (1,'batch','64'), (1,'optimizer','SGD'),
  (2,'lr','0.001'), (2,'batch','64'), (2,'optimizer','AdamW');

-- Metrics (accuracy over steps)
INSERT INTO experiment_metrics (experiment_id, name, step, value, ts) VALUES
  (1,'accuracy',1,0.72,NOW()), (1,'accuracy',2,0.78,NOW()),
  (1,'accuracy',3,0.81,NOW()), (1,'accuracy',4,0.83,NOW()), (1,'accuracy',5,0.835,NOW()),
  (2,'accuracy',1,0.70,NOW()), (2,'accuracy',2,0.79,NOW()),
  (2,'accuracy',3,0.84,NOW()), (2,'accuracy',4,0.86,NOW()), (2,'accuracy',5,0.869,NOW());

-- Another metric (loss) to try switching charts
INSERT INTO experiment_metrics (experiment_id, name, step, value, ts) VALUES
  (1,'loss',1,0.85,NOW()), (1,'loss',2,0.70,NOW()), (1,'loss',3,0.60,NOW()),
  (1,'loss',4,0.56,NOW()), (1,'loss',5,0.55,NOW()),
  (2,'loss',1,0.90,NOW()), (2,'loss',2,0.72,NOW()), (2,'loss',3,0.58,NOW()),
  (2,'loss',4,0.52,NOW()), (2,'loss',5,0.50,NOW());
