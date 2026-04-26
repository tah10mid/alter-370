-- ============================================================
-- Seed data for ThesisFinder
-- 5 teachers, 15 students, 10 projects/theses, requests + chat.
-- All passwords below are bcrypt-hashed "password123" (cost 10).
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE sends_receives;
TRUNCATE message;
TRUNCATE team_request_status;
TRUNCATE team_request;
TRUNCATE student_join_project;
TRUNCATE work_skill;
TRUNCATE project_status;
TRUNCATE work;
TRUNCATE teacher_thesis_slot;
TRUNCATE teacher_thesis_interest;
TRUNCATE teacher_project_interest;
TRUNCATE user_thesis_interest;
TRUNCATE user_project_skill;
TRUNCATE user_project_interest;
TRUNCATE user_previous_work;
TRUNCATE teacher;
TRUNCATE student;
TRUNCATE user;
SET FOREIGN_KEY_CHECKS = 1;

-- ===== USERS =====
-- bcrypt hash of "password123"
SET @pw := '$2y$10$5PZ3EP0p4qSx5/yQRgU3Ge3v8JxUqjF20x4zr1.YgqU2MxIGevLKa';

-- Teachers (ids 1..5)
INSERT INTO user (id, email, password, full_name, email_verified) VALUES
  (1, 'aysha.rahman@university.edu', @pw, 'Dr. Aysha Rahman', 1),
  (2, 'khaled.hossain@university.edu', @pw, 'Dr. Khaled Hossain', 1),
  (3, 'niloy.chakraborty@university.edu', @pw, 'Dr. Niloy Chakraborty', 1),
  (4, 'tania.khan@university.edu', @pw, 'Dr. Tania Khan', 1),
  (5, 'samir.ahmed@university.edu', @pw, 'Dr. Samir Ahmed', 1);

INSERT INTO teacher (user_id, consultation_time, dept) VALUES
  (1, 'Tue & Thu, 2-4 PM', 'Computer Science'),
  (2, 'Mon, 11 AM - 1 PM', 'Computer Science'),
  (3, 'Wed, 3-5 PM', 'Computer Science'),
  (4, 'Tue & Fri, 10 AM - 12 PM', 'Electrical Engineering'),
  (5, 'Mon & Wed, 4-6 PM', 'Mathematics');

INSERT INTO teacher_project_interest (id, project_interest) VALUES
  (1, 'Edge ML'), (1, 'Privacy ML'), (1, 'IoT'),
  (2, 'Cryptography'), (2, 'Differential privacy'),
  (3, 'Computer vision'), (3, 'Adversarial ML'),
  (4, 'Reinforcement learning'), (4, 'Smart cities'),
  (5, 'Optimization'), (5, 'Statistical ML');

INSERT INTO teacher_thesis_interest (id, thesis_interest) VALUES
  (1, 'Federated learning'), (1, 'On-device learning'),
  (2, 'Privacy-preserving healthcare'), (2, 'Cryptographic protocols'),
  (3, 'Vision transformers'), (3, 'Robustness'),
  (4, 'Multi-agent RL'), (4, 'Traffic optimization'),
  (5, 'Convex optimization'), (5, 'Numerical methods');

INSERT INTO teacher_thesis_slot (id, thesis_slot) VALUES
  (1, 'Federated ML for healthcare (1 slot)'),
  (1, 'Edge ML for IoT (open)'),
  (2, 'Differential privacy (1 slot)'),
  (3, 'Adversarial robustness of ViT'),
  (4, 'Multi-agent RL for traffic'),
  (5, 'Optimization for ML training');

-- Students (ids 6..20)
INSERT INTO user (id, email, password, full_name, email_verified) VALUES
  (6,  'jane.doe@university.edu',     @pw, 'Jane Doe',          1),
  (7,  'marcus.lee@university.edu',   @pw, 'Marcus Lee',        1),
  (8,  'sara.islam@university.edu',   @pw, 'Sara Islam',        1),
  (9,  'rahim.taj@university.edu',    @pw, 'Rahim Taj',         1),
  (10, 'fatima.haque@university.edu', @pw, 'Fatima Haque',      1),
  (11, 'omar.khan@university.edu',    @pw, 'Omar Khan',         1),
  (12, 'lina.park@university.edu',    @pw, 'Lina Park',         1),
  (13, 'arif.shahid@university.edu',  @pw, 'Arif Shahid',       1),
  (14, 'maya.patel@university.edu',   @pw, 'Maya Patel',        1),
  (15, 'noah.smith@university.edu',   @pw, 'Noah Smith',        1),
  (16, 'aisha.ali@university.edu',    @pw, 'Aisha Ali',         1),
  (17, 'tom.brown@university.edu',    @pw, 'Tom Brown',         1),
  (18, 'priya.singh@university.edu',  @pw, 'Priya Singh',       1),
  (19, 'leo.kim@university.edu',      @pw, 'Leo Kim',           1),
  (20, 'zara.malik@university.edu',   @pw, 'Zara Malik',        1);

INSERT INTO student
  (user_id, student_id, cgpa, preferable_coding_language,
   thesis_starting_time, project_starting_time, dept, semester,
   undergrad_flag, postgrad_flag) VALUES
  (6,  '21-12345-1', 3.78, 'Python',     'Fall 2026',   'Summer 2026', 'Computer Science', 'Spring 2026', 1, 0),
  (7,  '21-22102-2', 3.65, 'TypeScript', 'Spring 2027', 'Fall 2026',   'Computer Science', 'Spring 2026', 1, 0),
  (8,  '20-31200-3', 3.91, 'TypeScript', 'Fall 2026',   'Summer 2026', 'Computer Science', 'Spring 2026', 1, 0),
  (9,  '19-44511-1', 3.85, 'Python',     'Fall 2026',   NULL,          'Computer Science', 'Year 2 MSc',  0, 1),
  (10, '21-50100-2', 3.50, 'Java',       'Fall 2026',   'Summer 2026', 'Computer Science', 'Spring 2026', 1, 0),
  (11, '21-51001-1', 3.42, 'C++',        'Spring 2027', 'Fall 2026',   'Electrical Engineering', 'Spring 2026', 1, 0),
  (12, '21-67780-3', 3.95, 'Python',     'Fall 2026',   'Summer 2026', 'Mathematics',     'Spring 2026', 1, 0),
  (13, '21-78900-1', 3.30, 'Go',         'Spring 2027', 'Fall 2026',   'Computer Science', 'Spring 2026', 1, 0),
  (14, '20-89001-2', 3.88, 'Python',     'Fall 2026',   'Summer 2026', 'Computer Science', 'Year 1 MSc',  0, 1),
  (15, '21-90112-1', 3.20, 'JavaScript', 'Spring 2027', 'Fall 2026',   'Computer Science', 'Spring 2026', 1, 0),
  (16, '21-91234-2', 3.71, 'Python',     'Fall 2026',   'Summer 2026', 'Computer Science', 'Spring 2026', 1, 0),
  (17, '21-92345-3', 3.55, 'Rust',       'Spring 2027', 'Fall 2026',   'Computer Science', 'Spring 2026', 1, 0),
  (18, '20-93456-1', 3.82, 'Python',     'Fall 2026',   NULL,          'Mathematics',     'Year 2 MSc',  0, 1),
  (19, '21-94567-2', 3.61, 'TypeScript', 'Spring 2027', 'Fall 2026',   'Computer Science', 'Spring 2026', 1, 0),
  (20, '21-95678-3', 3.45, 'Java',       'Fall 2026',   'Summer 2026', 'Electrical Engineering', 'Spring 2026', 1, 0);

-- Skills / interests / previous work
INSERT INTO user_project_skill (user_id, skill) VALUES
  (6,'PyTorch'),(6,'Python'),(6,'React'),(6,'Linux'),(6,'Postgres'),(6,'Docker'),
  (7,'TypeScript'),(7,'React'),(7,'Node.js'),(7,'WebSockets'),
  (8,'Python'),(8,'TensorFlow'),(8,'Mobile'),(8,'Android'),
  (9,'Cryptography'),(9,'Python'),(9,'Statistics'),
  (10,'Java'),(10,'Spring'),(10,'Kafka'),
  (11,'C++'),(11,'Embedded'),(11,'STM32'),
  (12,'Python'),(12,'R'),(12,'NumPy'),(12,'Probability'),
  (13,'Go'),(13,'gRPC'),(13,'Postgres'),
  (14,'Python'),(14,'PyTorch'),(14,'Computer vision'),
  (15,'JavaScript'),(15,'React Native'),
  (16,'Python'),(16,'Pandas'),(16,'scikit-learn'),
  (17,'Rust'),(17,'WASM'),(17,'Three.js'),
  (18,'Python'),(18,'Optimization'),(18,'CVXPY'),
  (19,'TypeScript'),(19,'Next.js'),(19,'Postgres'),
  (20,'Java'),(20,'Embedded');

INSERT INTO user_project_interest (user_id, project_interest) VALUES
  (6,'Edge ML'),(6,'Developer tools'),(6,'Realtime systems'),
  (7,'Realtime systems'),(7,'Web apps'),
  (8,'Mobile ML'),(8,'Open-source'),
  (9,'Privacy'),(9,'Healthcare ML'),
  (12,'Statistical ML'),(12,'Visualization'),
  (14,'Computer vision'),(14,'Generative AI'),
  (17,'Graphics'),(17,'WebXR'),
  (18,'Optimization'),(19,'Open-source');

INSERT INTO user_thesis_interest (user_id, thesis_interest) VALUES
  (6,'Federated learning'),(6,'Privacy-preserving ML'),(6,'IoT'),
  (8,'On-device learning'),
  (9,'Differential privacy'),
  (12,'Statistical ML'),
  (14,'Computer vision'),(14,'Adversarial ML'),
  (18,'Optimization for ML');

INSERT INTO user_previous_work (user_id, previous_work) VALUES
  (6,'CIFAR-10 on Raspberry Pi 4 (course project)'),
  (6,'FastAPI contributor (3 PRs merged)'),
  (6,'Hackathon winner — TF Lite mobile (2025)'),
  (7,'Multiplayer drawing app prototype'),
  (8,'Android image classifier with CameraX'),
  (12,'Bayesian inference course project'),
  (14,'GAN-based super-resolution course paper');

-- ===== WORK (projects + theses) =====
INSERT INTO work
  (project_id, title, description, owner_id, supervisor_id, thesis_flag, project_flag, dept, open_slots, start_at) VALUES
  (1, 'Federated learning on edge devices for smart agriculture',
      'Investigate low-bandwidth model averaging strategies for resource-constrained IoT sensors deployed across rural farmland. Two semesters, weekly sync.',
      1, 1, 1, 0, 'Computer Science', 1, 'Fall 2026'),
  (2, 'Real-time collaborative whiteboard with operational transforms',
      'Looking for two collaborators to build a Figma-style multi-cursor canvas. Strong React + WebSocket experience needed.',
      7, NULL, 0, 1, 'Computer Science', 2, 'Summer 2026'),
  (3, 'Differential privacy in healthcare datasets',
      'Formal study of epsilon-budgets for clinical trial data releases, with a case study on the MIMIC-IV ICU dataset.',
      2, 2, 1, 0, 'Computer Science', 1, 'Fall 2026'),
  (4, 'Smart traffic signal optimization with reinforcement learning',
      'Building a SUMO-based simulation environment and training a multi-agent RL system for downtown intersections.',
      4, 4, 0, 1, 'Electrical Engineering', 2, 'Fall 2026'),
  (5, 'Adversarial robustness of vision transformers',
      'Empirical study of patch-based attacks on ViT-Base and a proposed defense using random masking.',
      3, 3, 1, 0, 'Computer Science', 2, 'Fall 2026'),
  (6, 'Open-source job-board with verified employer flow',
      'A clean Next.js + tRPC monolith with email-verified employers. Need a frontend dev with a portfolio.',
      8, NULL, 0, 1, 'Computer Science', 2, 'Summer 2026'),
  (7, 'Low-latency speech-to-speech translation on mobile',
      'Quantization and streaming inference of a small encoder-decoder model on Pixel 7. Existing baselines included.',
      1, 1, 1, 0, 'Computer Science', 1, 'Fall 2026'),
  (8, 'VR campus tour with WebXR',
      'Full-stack project with a Three.js front-end and a tiny Go backend serving asset bundles. Open to artists.',
      9, NULL, 0, 1, 'Computer Science', 1, 'Fall 2026'),
  (9, 'Course-mate matching engine for the engineering faculty',
      'A small recommender system that pairs students taking the same course based on study habits.',
      6, NULL, 0, 1, 'Computer Science', 2, 'Summer 2026'),
  (10, 'Optimization-aware curriculum for ML training',
      'Compare convergence between gradient descent variants under principled curricula schedules.',
      18, 5, 1, 0, 'Mathematics', 1, 'Fall 2026');

INSERT INTO project_status (project_id, project_status) VALUES
  (1,'recruiting'),(2,'recruiting'),(3,'recruiting'),(4,'in_progress'),
  (5,'open'),(6,'recruiting'),(7,'open'),(8,'recruiting'),
  (9,'open'),(10,'open');

INSERT INTO work_skill (project_id, skill) VALUES
  (1,'PyTorch'),(1,'Linux/Embedded'),(1,'Distributed systems'),(1,'Statistics'),
  (2,'TypeScript'),(2,'WebSockets'),(2,'CRDTs'),(2,'React'),
  (3,'Privacy'),(3,'Healthcare'),(3,'Statistics'),
  (4,'Python'),(4,'Reinforcement learning'),(4,'SUMO'),
  (5,'PyTorch'),(5,'Vision'),(5,'Security'),
  (6,'Next.js'),(6,'Postgres'),(6,'tRPC'),
  (7,'ML'),(7,'Mobile'),(7,'Audio'),
  (8,'Three.js'),(8,'WebXR'),(8,'Go'),
  (9,'Python'),(9,'Recsys'),
  (10,'Optimization'),(10,'PyTorch');

-- Existing team memberships (joined students)
INSERT INTO student_join_project (student_id, project_id) VALUES
  (9, 1),  -- Rahim joined Federated thesis
  (8, 1),  -- Sara joined Federated thesis
  (7, 2),  -- Marcus joined whiteboard (his own project, owner)
  (10, 4), -- Fatima joined RL project
  (11, 4), -- Omar joined RL project
  (14, 5); -- Maya joined adversarial robustness

-- Team requests
INSERT INTO team_request (request_id, project_id, requester_id, note, requested_at) VALUES
  (1, 1, 6,  'Hi Dr. Rahman, I have edge ML experience and would love to contribute to the bandwidth-efficient aggregation work. CGPA 3.78.', NOW() - INTERVAL 2 DAY),
  (2, 3, 9,  'MSc student. Coursework on cryptography and information theory — interested in the epsilon-budget formalisation.',                  NOW() - INTERVAL 5 DAY),
  (3, 2, 6,  'Strong React and a side project with Y-protocol CRDTs.',                                                                          NOW() - INTERVAL 1 DAY),
  (4, 8, 17, 'Three.js portfolio attached. Happy to do art assets too.',                                                                        NOW() - INTERVAL 3 DAY),
  (5, 6, 19, 'Next.js + Postgres developer with prior production experience.',                                                                  NOW() - INTERVAL 4 DAY);

INSERT INTO team_request_status (request_id, team_request_status) VALUES
  (1,'pending'),(2,'pending'),(3,'accepted'),(4,'pending'),(5,'pending');

-- ===== MESSAGES =====
INSERT INTO message (message_id, sender_id, receiver_id, content, sent_at) VALUES
  (1, 1, 6, 'Hi Jane — your application for the federated learning thesis looks strong. Could we set up a short call?', NOW() - INTERVAL 3 HOUR),
  (2, 6, 1, 'Hi Dr. Rahman — yes, absolutely! I am free this week any time after 2 PM except Wednesday.',                NOW() - INTERVAL 2 HOUR - INTERVAL 50 MINUTE),
  (3, 1, 6, 'Sure, lets meet Tuesday at 3 PM. I will send a calendar invite.',                                            NOW() - INTERVAL 2 HOUR - INTERVAL 30 MINUTE),
  (4, 6, 1, 'Sounds good — see you then.',                                                                                 NOW() - INTERVAL 2 HOUR),
  (5, 7, 6, 'Welcome to the team! I will add you to the Discord.',                                                         NOW() - INTERVAL 1 HOUR),
  (6, 8, 6, 'Could we sync about the proposal draft this week?',                                                           NOW() - INTERVAL 30 MINUTE),
  (7, 9, 6, 'Sent the literature list, take a look when you can.',                                                         NOW() - INTERVAL 2 DAY),
  (8, 2, 6, 'Thanks for your interest. Can you share your CV?',                                                            NOW() - INTERVAL 5 DAY);

INSERT INTO sends_receives (message_id, user_id, request_id) VALUES
  (1, 6, 1), (2, 1, 1), (3, 6, 1), (4, 1, 1),
  (5, 6, 3), (6, 6, NULL), (7, 6, NULL), (8, 6, 2);
