-- =====================================================================
-- Section 6: Sample data (DML)
-- Inserted in dependency order; project / proposal / assignment / review
-- statuses are produced by the triggers, not typed in by hand.
-- =====================================================================
USE ai_freelance_platform;

INSERT INTO skill_category (category_name, description) VALUES
  ('Machine Learning', 'Predictive modelling, regression, classification and forecasting'),
  ('Deep Learning', 'Neural network design and training'),
  ('Natural Language Processing', 'Text understanding, classification and conversational AI'),
  ('Computer Vision', 'Image and video understanding'),
  ('Generative AI', 'Large language models, RAG and image generation'),
  ('Data Analytics', 'Business intelligence, statistics and data warehousing'),
  ('Robotics & Automation', 'Autonomous systems and reinforcement learning'),
  ('MLOps & Deployment', 'Packaging, deploying and monitoring models'),
  ('Speech & Audio AI', 'Speech recognition and synthesis'),
  ('AI Ethics & Governance', 'Fairness, privacy and regulatory compliance');

INSERT INTO ai_skill (category_id, skill_name, description) VALUES
  (1, 'Scikit-learn Modelling', 'Classical ML with scikit-learn'),
  (1, 'Feature Engineering', 'Creating predictive features from raw data'),
  (1, 'Time-Series Forecasting', 'ARIMA, Prophet and ML forecasting'),
  (2, 'PyTorch', 'Building and training models in PyTorch'),
  (2, 'TensorFlow/Keras', 'Building and training models in TensorFlow'),
  (3, 'Text Classification', 'Classifying documents and messages'),
  (3, 'Named Entity Recognition', 'Extracting entities from text'),
  (3, 'Sentiment Analysis', 'Opinion and emotion mining'),
  (3, 'Chatbot Development', 'Dialogue systems and virtual assistants'),
  (4, 'Object Detection', 'YOLO / Faster R-CNN style detectors'),
  (4, 'Image Classification', 'CNN and transfer learning classifiers'),
  (4, 'OCR & Document AI', 'Text extraction from scanned documents'),
  (5, 'Prompt Engineering', 'Designing prompts and evaluation sets'),
  (5, 'LLM Fine-Tuning', 'LoRA and full fine-tuning of language models'),
  (5, 'Retrieval-Augmented Generation', 'Vector search plus LLM answer generation'),
  (5, 'Diffusion Image Generation', 'Stable Diffusion style image synthesis'),
  (6, 'Power BI Dashboards', 'Interactive dashboards and DAX'),
  (6, 'SQL & Data Warehousing', 'Schema design, ETL and analytics SQL'),
  (6, 'Statistical Analysis', 'Hypothesis testing and statistical modelling'),
  (7, 'ROS Development', 'Robot Operating System applications'),
  (7, 'Reinforcement Learning', 'Policy learning and simulation'),
  (8, 'Model Deployment (Docker/K8s)', 'Containerised model serving'),
  (8, 'MLflow Experiment Tracking', 'Experiment and model registry management'),
  (8, 'CI/CD for ML', 'Automated testing and release of ML pipelines'),
  (9, 'Speech Recognition', 'ASR models and pipelines'),
  (9, 'Text-to-Speech', 'Neural voice synthesis'),
  (10, 'Bias & Fairness Auditing', 'Measuring and mitigating model bias'),
  (10, 'AI Privacy & Compliance', 'GDPR and responsible-AI compliance');

INSERT INTO ai_service (category_id, service_name, description, base_price, delivery_days) VALUES
  (1, 'Custom ML Model Development', 'End-to-end predictive model built on client data', 1800, 21),
  (1, 'Demand Forecasting Solution', 'Sales / demand forecasting with dashboards', 2500, 28),
  (2, 'Deep Learning Model Training', 'Design and train a neural network for a defined task', 3000, 30),
  (3, 'Sentiment Analysis Pipeline', 'Pipeline to score customer feedback sentiment', 1200, 14),
  (3, 'Customer Support Chatbot', 'Trained support chatbot with web widget', 2800, 28),
  (4, 'Object Detection System', 'Custom detector with evaluation report', 3500, 35),
  (4, 'Document OCR Automation', 'Automated extraction from invoices and forms', 2200, 21),
  (5, 'RAG Knowledge Assistant', 'LLM assistant grounded in company documents', 3200, 28),
  (5, 'LLM Fine-Tuning Package', 'Domain fine-tuning with evaluation', 2900, 21),
  (6, 'Business Intelligence Dashboard', 'Interactive BI dashboard with data model', 1500, 14),
  (8, 'Model Deployment & Monitoring', 'Containerised serving with drift monitoring', 3400, 25),
  (10, 'AI Bias Audit', 'Independent fairness audit with report', 2600, 21);

INSERT INTO freelancer (first_name, last_name, email, password_hash, phone, country, hourly_rate, experience_years, bio, account_status, registered_date) VALUES
  ('Kasun', 'Perera', 'kasun.perera@mail.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', '+94 77 123 4501', 'Sri Lanka', 45, 6, 'Data scientist focused on retail and supply-chain forecasting.', 'Active', '2025-11-03'),
  ('Amaya', 'Fernando', 'amaya.fernando@mail.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', '+94 71 123 4502', 'Sri Lanka', 40, 5, 'NLP engineer building classifiers and chatbots for Sinhala and English text.', 'Active', '2025-11-10'),
  ('Rohan', 'Silva', 'rohan.silva@mail.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', '+94 76 123 4503', 'Sri Lanka', 50, 6, 'Computer vision specialist in detection and OCR for logistics and retail.', 'Active', '2025-11-18'),
  ('Priya', 'Nair', 'priya.nair@mail.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', '+91 98 4500 1204', 'India', 60, 4, 'Generative AI engineer delivering RAG assistants and LLM fine-tuning.', 'Active', '2025-12-02'),
  ('Daniel', 'Whitfield', 'daniel.whitfield@mail.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', '+44 7700 900123', 'United Kingdom', 85, 8, 'MLOps lead experienced with Kubernetes, MLflow and CI/CD for ML.', 'Active', '2025-12-09'),
  ('Sara', 'Malik', 'sara.malik@mail.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', '+92 300 1234567', 'Pakistan', 38, 7, 'Analytics engineer building Power BI dashboards and data warehouses.', 'Active', '2025-12-15'),
  ('Tharindu', 'Jayasuriya', 'tharindu.jayasuriya@mail.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', '+94 77 123 4507', 'Sri Lanka', 48, 5, 'Deep learning researcher in PyTorch and TensorFlow.', 'Active', '2026-01-06'),
  ('Elena', 'Petrova', 'elena.petrova@mail.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', '+49 151 2345 6789', 'Germany', 90, 7, 'Responsible-AI consultant for fairness audits and privacy compliance.', 'Active', '2026-01-14'),
  ('Imran', 'Hossain', 'imran.hossain@mail.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', '+880 17 1234 5609', 'Bangladesh', 35, 4, 'Speech recognition engineer; account awaiting verification.', 'Pending', '2026-11-20'),
  ('Nethmi', 'Wijesinghe', 'nethmi.wijesinghe@mail.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', '+94 71 123 4510', 'Sri Lanka', 42, 3, 'Prompt engineer and diffusion artist building chatbots and RAG tools.', 'Active', '2026-01-25'),
  ('Arjun', 'Mehta', 'arjun.mehta@mail.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', '+91 99 8800 1211', 'India', 55, 5, 'Robotics engineer working on ROS and reinforcement learning.', 'Active', '2026-02-03'),
  ('Lucas', 'Moreau', 'lucas.moreau@mail.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', '+33 6 12 34 56 78', 'France', 75, 9, 'Senior statistician and forecaster with production ML experience.', 'Active', '2026-02-11');

INSERT INTO client (organization_name, contact_person, email, password_hash, phone, country, industry, registered_date) VALUES
  ('LankaRetail Analytics', 'Nuwan Rathnayake', 'hello@lankaretail.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', '+94 11 234 5601', 'Sri Lanka', 'Retail', '2025-10-01'),
  ('BlueWave Logistics', 'Chathuri Dissanayake', 'tech@bluewave.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', '+94 11 234 5602', 'Sri Lanka', 'Logistics', '2025-10-10'),
  ('Medisphere Health', 'Dr. Anura Gamage', 'innovation@medisphere.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', '+94 11 234 5603', 'Sri Lanka', 'Healthcare', '2025-10-19'),
  ('AgriGrow Cooperative', 'Lakmal Herath', 'projects@agrigrow.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', '+94 81 234 5604', 'Sri Lanka', 'Agriculture', '2025-10-28'),
  ('NorthBridge Financial', 'Oliver Grant', 'data@northbridge.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', '+44 20 7946 0605', 'United Kingdom', 'Finance', '2025-11-06'),
  ('EduSpark Academy', 'Mei Ling Tan', 'digital@eduspark.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', '+65 6123 4606', 'Singapore', 'Education', '2025-11-15'),
  ('GreenLeaf Energy', 'Hasan Qureshi', 'analytics@greenleaf.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', '+971 4 123 4607', 'United Arab Emirates', 'Energy', '2025-11-24'),
  ('UrbanMove Transit', 'Sofia Alvarez', 'ai@urbanmove.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', '+34 91 123 4608', 'Spain', 'Transport', '2025-12-03'),
  ('CineVista Media', 'Jonathan Bell', 'studio@cinevista.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', '+1 415 555 0609', 'United States', 'Media', '2025-12-12'),
  ('Helios Telecom', 'Ruwan Abeywickrama', 'cx@helios.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', '+94 11 234 5610', 'Sri Lanka', 'Telecommunications', '2025-12-21');

INSERT INTO admin_user (full_name, email, password_hash, role, created_date) VALUES
  ('Ishara Gunawardena', 'ishara.g@aifreelance.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', 'Admin', '2025-09-15'),
  ('Mohamed Rizwan', 'mohamed.r@aifreelance.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', 'Admin', '2025-09-15'),
  ('Chamodi Weerasinghe', 'chamodi.w@aifreelance.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', 'Admin', '2025-09-15'),
  ('Ravindu Abeysekara', 'ravindu.a@aifreelance.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', 'Admin', '2025-09-15'),
  ('Anjali Menon', 'anjali.m@aifreelance.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', 'Admin', '2025-09-15'),
  ('Tom Hargreaves', 'tom.h@aifreelance.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', 'Admin', '2025-09-15'),
  ('Dilini Rajapaksa', 'dilini.r@aifreelance.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', 'Manager', '2025-09-15'),
  ('Sameera Kodikara', 'sameera.k@aifreelance.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', 'Manager', '2025-09-15'),
  ('Hannah Brooks', 'hannah.b@aifreelance.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', 'Manager', '2025-09-15'),
  ('Vikram Shah', 'vikram.s@aifreelance.example', '$2y$10$t8CSR40pUZ6sauJCab5c5epOcfU41IXUdqr4M88ut0ylxjwYiCLqW', 'Manager', '2025-09-15');

INSERT INTO freelancer_skill (freelancer_id, skill_id, proficiency_level, years_experience) VALUES
  (1, 1, 4, 6),
  (1, 2, 4, 6),
  (1, 3, 3, 4),
  (1, 18, 3, 5),
  (2, 6, 4, 5),
  (2, 7, 3, 3),
  (2, 8, 4, 4),
  (2, 9, 3, 3),
  (3, 10, 4, 5),
  (3, 11, 4, 6),
  (3, 4, 4, 5),
  (3, 12, 3, 3),
  (4, 15, 4, 3),
  (4, 14, 4, 3),
  (4, 13, 4, 4),
  (4, 4, 3, 4),
  (5, 22, 4, 7),
  (5, 23, 4, 5),
  (5, 24, 3, 4),
  (5, 1, 3, 5),
  (6, 17, 4, 6),
  (6, 18, 4, 7),
  (6, 19, 4, 6),
  (6, 3, 2, 2),
  (7, 4, 4, 4),
  (7, 5, 4, 5),
  (7, 11, 3, 3),
  (7, 21, 2, 1),
  (8, 27, 4, 6),
  (8, 28, 4, 5),
  (8, 19, 3, 5),
  (9, 25, 4, 4),
  (9, 26, 3, 2),
  (9, 4, 3, 3),
  (9, 8, 2, 2),
  (10, 13, 4, 2),
  (10, 16, 3, 2),
  (10, 9, 3, 3),
  (10, 14, 2, 1),
  (11, 20, 4, 5),
  (11, 21, 4, 4),
  (11, 5, 3, 3),
  (11, 4, 3, 2),
  (12, 1, 4, 8),
  (12, 19, 4, 8),
  (12, 3, 4, 6),
  (12, 22, 3, 3),
  (12, 2, 3, 5);

INSERT INTO freelancer_service (freelancer_id, service_id, custom_price, delivery_days) VALUES
  (1, 1, 1800.0, 21),
  (1, 2, 2625.0, 28),
  (2, 4, 1140.0, 12),
  (2, 5, 2800.0, 28),
  (3, 6, 3675.0, 35),
  (3, 7, 2200.0, 21),
  (4, 8, 3520.0, 25),
  (4, 9, 3190.0, 21),
  (5, 11, 3910.0, 22),
  (6, 10, 1350.0, 12),
  (6, 2, 2125.0, 30),
  (7, 3, 3000.0, 30),
  (8, 12, 3120.0, 18),
  (9, 4, 1080.0, 14),
  (10, 5, 2520.0, 25),
  (10, 8, 3040.0, 28),
  (11, 3, 3300.0, 35),
  (12, 1, 2160.0, 18),
  (12, 2, 2875.0, 24);

-- Projects (all start as 'Open'; later statuses are driven by triggers)
INSERT INTO project (client_id, category_id, title, description, budget, posted_date, deadline) VALUES
  (1, 1, 'Retail Demand Forecasting Model', 'Forecast weekly SKU-level demand for 40 stores to reduce stock-outs and overstock.', 3500, '2026-01-12', '2026-03-28'),
  (2, 4, 'Parcel Damage Detection from Images', 'Detect dents and tears on parcels from conveyor-belt photos.', 5000, '2026-01-20', '2026-04-05'),
  (3, 3, 'Clinical Notes Sentiment & Triage Classifier', 'Classify patient feedback notes by sentiment and urgency.', 4200, '2026-02-03', '2026-04-19'),
  (4, 6, 'Crop Yield Analytics Dashboard', 'Interactive dashboard of seasonal crop yield across cooperative farms.', 2200, '2026-02-15', '2026-05-01'),
  (5, 10, 'Loan Approval Model Bias Audit', 'Independent fairness audit of the credit-scoring model before regulator review.', 3800, '2026-03-02', '2026-05-16'),
  (6, 5, 'Course Q&A Assistant using RAG', 'Assistant answering student questions from course material with citations.', 4500, '2026-03-18', '2026-06-01'),
  (7, 1, 'Solar Output Prediction', 'Predict hourly solar farm output from weather and sensor data.', 3000, '2026-04-06', '2026-06-20'),
  (8, 8, 'Deploy Route-Optimisation Model on Kubernetes', 'Containerise and deploy a route model with experiment tracking.', 4000, '2026-04-20', '2026-07-04'),
  (9, 5, 'Poster Concept Generation with Diffusion', 'Generate campaign poster concepts for an upcoming film release.', 1800, '2026-09-14', '2026-11-28'),
  (10, 3, 'Telecom Customer Support Chatbot', 'Chatbot handling billing and plan enquiries in English and Sinhala.', 3600, '2026-09-28', '2026-12-12'),
  (1, 4, 'Shelf Stock Detection from CCTV', 'Detect empty shelf facings from in-store camera feeds.', 4800, '2026-10-05', '2026-12-19'),
  (8, 7, 'Warehouse Robot Navigation with RL', 'Reinforcement-learning navigation policy for warehouse robots.', 6000, '2026-05-04', '2026-07-18'),
  (2, 4, 'Handwritten Delivery Note OCR', 'Digitise handwritten delivery notes into structured records.', 2600, '2026-11-02', '2027-01-16'),
  (4, 1, 'Fertilizer Recommendation Engine', 'Recommend fertilizer plans from soil and weather data.', 3100, '2026-11-09', '2027-01-23'),
  (5, 8, 'Model Monitoring & Drift Alerts', 'Add drift detection and alerting to production credit models.', 3500, '2026-11-16', '2027-01-30'),
  (6, 3, 'Essay Feedback NER Pipeline', 'Extract named entities and structure from student essays.', 2100, '2026-11-20', '2027-02-03'),
  (9, 6, 'Audience Analytics Dashboard', 'Dashboard of streaming audience behaviour for the marketing team.', 2400, '2026-11-25', '2027-02-08'),
  (10, 10, 'AI Compliance Checklist', 'Checklist of privacy obligations for the new customer analytics system.', 1500, '2026-08-10', '2026-10-24');

-- Project requirements
INSERT INTO project_requirement (project_id, skill_id, min_proficiency, is_mandatory) VALUES
  (1, 3, 3, 1),
  (1, 2, 3, 1),
  (1, 18, 2, 0),
  (2, 10, 3, 1),
  (2, 11, 3, 1),
  (2, 4, 3, 0),
  (3, 6, 3, 1),
  (3, 8, 3, 1),
  (4, 17, 3, 1),
  (4, 18, 3, 1),
  (4, 19, 3, 0),
  (5, 27, 3, 1),
  (5, 28, 3, 1),
  (6, 15, 3, 1),
  (6, 13, 3, 1),
  (6, 14, 2, 0),
  (7, 3, 3, 1),
  (7, 1, 3, 1),
  (8, 22, 3, 1),
  (8, 23, 3, 1),
  (8, 24, 3, 0),
  (9, 16, 3, 1),
  (9, 13, 3, 1),
  (10, 9, 3, 1),
  (10, 6, 2, 1),
  (11, 10, 3, 1),
  (11, 4, 3, 1),
  (12, 20, 3, 1),
  (12, 21, 3, 1),
  (13, 12, 3, 1),
  (13, 4, 2, 0),
  (14, 1, 3, 1),
  (14, 2, 3, 1),
  (15, 23, 3, 1),
  (15, 22, 3, 1),
  (16, 7, 3, 1),
  (16, 6, 2, 0),
  (17, 17, 3, 1),
  (17, 19, 3, 1),
  (18, 28, 3, 1);

-- Proposals
INSERT INTO proposal (project_id, freelancer_id, proposed_amount, estimated_days, cover_letter, submitted_date) VALUES
  (1, 1, 3200, 30, 'My approach is iterative with weekly demos so you see progress early.', '2026-01-13 09:15:00'),
  (1, 12, 3600, 25, 'I will provide a documented, reproducible solution with a handover session.', '2026-01-15 10:15:00'),
  (1, 6, 2900, 35, 'Happy to adapt the scope; I focus on measurable results.', '2026-01-17 11:15:00'),
  (2, 3, 4800, 40, 'I have delivered similar work before and can start immediately.', '2026-01-21 09:15:00'),
  (2, 7, 4500, 45, 'My approach is iterative with weekly demos so you see progress early.', '2026-01-23 10:15:00'),
  (3, 2, 4000, 35, 'I will provide a documented, reproducible solution with a handover session.', '2026-02-04 09:15:00'),
  (3, 4, 3900, 30, 'Happy to adapt the scope; I focus on measurable results.', '2026-02-06 10:15:00'),
  (4, 6, 2000, 20, 'I have delivered similar work before and can start immediately.', '2026-02-16 09:15:00'),
  (4, 12, 2400, 18, 'My approach is iterative with weekly demos so you see progress early.', '2026-02-18 10:15:00'),
  (4, 1, 2300, 22, 'I will provide a documented, reproducible solution with a handover session.', '2026-02-20 11:15:00'),
  (5, 8, 3600, 21, 'Happy to adapt the scope; I focus on measurable results.', '2026-03-03 09:15:00'),
  (5, 12, 3700, 28, 'I have delivered similar work before and can start immediately.', '2026-03-05 10:15:00'),
  (6, 4, 4300, 30, 'My approach is iterative with weekly demos so you see progress early.', '2026-03-19 09:15:00'),
  (6, 10, 3600, 35, 'I will provide a documented, reproducible solution with a handover session.', '2026-03-21 10:15:00'),
  (7, 12, 2800, 20, 'Happy to adapt the scope; I focus on measurable results.', '2026-04-07 09:15:00'),
  (7, 1, 2700, 28, 'I have delivered similar work before and can start immediately.', '2026-04-09 10:15:00'),
  (8, 5, 4000, 25, 'My approach is iterative with weekly demos so you see progress early.', '2026-04-21 09:15:00'),
  (8, 12, 3800, 30, 'I will provide a documented, reproducible solution with a handover session.', '2026-04-23 10:15:00'),
  (9, 10, 1700, 14, 'Happy to adapt the scope; I focus on measurable results.', '2026-09-15 09:15:00'),
  (9, 4, 2000, 12, 'I have delivered similar work before and can start immediately.', '2026-09-17 10:15:00'),
  (10, 2, 3400, 30, 'My approach is iterative with weekly demos so you see progress early.', '2026-09-29 09:15:00'),
  (10, 10, 3200, 28, 'I will provide a documented, reproducible solution with a handover session.', '2026-10-01 10:15:00'),
  (11, 3, 4600, 35, 'Happy to adapt the scope; I focus on measurable results.', '2026-10-06 09:15:00'),
  (11, 7, 4400, 40, 'I have delivered similar work before and can start immediately.', '2026-10-08 10:15:00'),
  (12, 11, 5800, 50, 'My approach is iterative with weekly demos so you see progress early.', '2026-05-05 09:15:00'),
  (12, 7, 5500, 55, 'I will provide a documented, reproducible solution with a handover session.', '2026-05-07 10:15:00'),
  (13, 3, 2500, 20, 'Happy to adapt the scope; I focus on measurable results.', '2026-11-03 09:15:00'),
  (13, 7, 2400, 22, 'I have delivered similar work before and can start immediately.', '2026-11-05 10:15:00'),
  (14, 1, 2900, 25, 'My approach is iterative with weekly demos so you see progress early.', '2026-11-10 09:15:00'),
  (14, 12, 3300, 20, 'I will provide a documented, reproducible solution with a handover session.', '2026-11-12 10:15:00'),
  (15, 5, 3400, 20, 'Happy to adapt the scope; I focus on measurable results.', '2026-11-17 09:15:00'),
  (16, 2, 2000, 18, 'I have delivered similar work before and can start immediately.', '2026-11-21 09:15:00'),
  (17, 6, 2300, 21, 'My approach is iterative with weekly demos so you see progress early.', '2026-11-26 09:15:00'),
  (18, 8, 1400, 10, 'I will provide a documented, reproducible solution with a handover session.', '2026-08-11 09:15:00');

-- Assignments: each INSERT fires the triggers that set project -> 'In Progress',
-- proposal -> 'Accepted' and competing proposals -> 'Rejected'.
INSERT INTO assignment (proposal_id, agreed_amount, start_date) VALUES
  (1, 3200, '2026-01-19'),
  (4, 4800, '2026-01-27'),
  (6, 4000, '2026-02-10'),
  (8, 2000, '2026-02-22'),
  (11, 3600, '2026-03-09'),
  (13, 4300, '2026-03-25'),
  (15, 2800, '2026-04-13'),
  (17, 4000, '2026-04-27'),
  (19, 1700, '2026-09-21'),
  (21, 3400, '2026-10-05'),
  (23, 4600, '2026-10-12'),
  (25, 5800, '2026-05-11');

-- Progress updates, completions and one termination (fire the status triggers)
UPDATE assignment SET status='Completed', end_date='2026-02-16' WHERE assignment_id=1;
UPDATE assignment SET status='Completed', end_date='2026-03-06' WHERE assignment_id=2;
UPDATE assignment SET status='Completed', end_date='2026-03-15' WHERE assignment_id=3;
UPDATE assignment SET status='Completed', end_date='2026-03-12' WHERE assignment_id=4;
UPDATE assignment SET status='Completed', end_date='2026-03-28' WHERE assignment_id=5;
UPDATE assignment SET status='Completed', end_date='2026-04-22' WHERE assignment_id=6;
UPDATE assignment SET status='Completed', end_date='2026-05-01' WHERE assignment_id=7;
UPDATE assignment SET status='Completed', end_date='2026-05-20' WHERE assignment_id=8;
UPDATE assignment SET progress_pct=40 WHERE assignment_id=9;
UPDATE assignment SET progress_pct=65 WHERE assignment_id=10;
UPDATE assignment SET progress_pct=25 WHERE assignment_id=11;
UPDATE assignment SET progress_pct=30 WHERE assignment_id=12;

-- Payments (platform_fee is calculated by trg_payment_before_insert)
INSERT INTO payment (assignment_id, amount, payment_date, method, status, transaction_ref) VALUES
  (1, 1600.0, '2026-01-19 10:01:00', 'Bank Transfer', 'Completed', 'TXN-10001'),
  (1, 1600.0, '2026-02-16 10:02:00', 'PayPal', 'Completed', 'TXN-10002'),
  (2, 2400.0, '2026-01-27 10:03:00', 'Wallet', 'Completed', 'TXN-10003'),
  (2, 2400.0, '2026-03-06 10:04:00', 'Card', 'Completed', 'TXN-10004'),
  (3, 2000.0, '2026-02-10 10:05:00', 'Bank Transfer', 'Failed', 'TXN-10005'),
  (3, 2000.0, '2026-02-10 10:06:00', 'PayPal', 'Completed', 'TXN-10006'),
  (3, 2000.0, '2026-03-15 10:07:00', 'Wallet', 'Completed', 'TXN-10007'),
  (4, 1000.0, '2026-02-22 10:08:00', 'Card', 'Completed', 'TXN-10008'),
  (4, 1000.0, '2026-03-12 10:09:00', 'Bank Transfer', 'Completed', 'TXN-10009'),
  (5, 3600, '2026-03-28 10:10:00', 'PayPal', 'Completed', 'TXN-10010'),
  (6, 2150.0, '2026-03-25 10:11:00', 'Wallet', 'Completed', 'TXN-10011'),
  (6, 2150.0, '2026-04-22 10:12:00', 'Card', 'Completed', 'TXN-10012'),
  (7, 1400.0, '2026-04-13 10:13:00', 'Bank Transfer', 'Completed', 'TXN-10013'),
  (7, 1400.0, '2026-05-01 10:14:00', 'PayPal', 'Completed', 'TXN-10014'),
  (8, 4000, '2026-05-20 10:15:00', 'Wallet', 'Completed', 'TXN-10015'),
  (9, 680.0, '2026-09-21 10:16:00', 'Card', 'Completed', 'TXN-10016'),
  (9, 510.0, '2026-10-05 10:17:00', 'Bank Transfer', 'Pending', 'TXN-10017'),
  (10, 1360.0, '2026-10-05 10:18:00', 'PayPal', 'Completed', 'TXN-10018'),
  (10, 1020.0, '2026-10-19 10:19:00', 'Wallet', 'Pending', 'TXN-10019'),
  (11, 1840.0, '2026-10-12 10:20:00', 'Card', 'Completed', 'TXN-10020'),
  (11, 1380.0, '2026-10-26 10:21:00', 'Bank Transfer', 'Pending', 'TXN-10021'),
  (12, 1740.0, '2026-05-11 10:22:00', 'PayPal', 'Completed', 'TXN-10022');

-- Terminate the abandoned robotics project (project becomes 'Cancelled' by trigger)
UPDATE assignment SET status='Terminated', end_date='2026-06-16' WHERE assignment_id=12;
-- Client cancels an Open project directly; its pending proposal is withdrawn
UPDATE proposal SET status='Withdrawn' WHERE project_id=18;
UPDATE project SET status='Cancelled' WHERE project_id=18;

-- Reviews (allowed only on Completed assignments; ratings are rolled up by trigger)
INSERT INTO review (assignment_id, reviewer_type, rating, comment, review_date) VALUES
  (1, 'Client', 5, 'Excellent communication and a very accurate model.', '2026-02-18'),
  (1, 'Freelancer', 5, 'Clear requirements and prompt payments.', '2026-02-19'),
  (2, 'Client', 5, 'Delivered on time with clear documentation.', '2026-03-08'),
  (2, 'Freelancer', 5, 'Pleasant client, quick feedback cycles.', '2026-03-09'),
  (3, 'Client', 4, 'Good quality work, minor delays in the middle.', '2026-03-17'),
  (3, 'Freelancer', 4, 'Scope changed twice but communication was good.', '2026-03-18'),
  (4, 'Client', 5, 'Outstanding technical depth. Would hire again.', '2026-03-14'),
  (4, 'Freelancer', 5, 'Well organised client; would work again.', '2026-03-15'),
  (5, 'Client', 4, 'Solid result; some rework was required on the final report.', '2026-03-30'),
  (5, 'Freelancer', 5, 'Responsive and fair throughout.', '2026-03-31'),
  (6, 'Client', 5, 'Professional and proactive throughout.', '2026-04-24'),
  (6, 'Freelancer', 4, 'Very clear brief and fast approvals.', '2026-04-25'),
  (7, 'Client', 5, 'Great results and a very smooth handover.', '2026-05-03'),
  (8, 'Client', 5, 'Met the brief fully and answered every question.', '2026-05-22');

-- Disputes handled by administrative staff
INSERT INTO dispute (assignment_id, raised_by, subject, description, status, raised_date, resolved_date, handled_by, resolution_notes) VALUES
  (2, 'Client', 'Defect threshold dispute', 'Client believes the detector under-reports small dents.', 'Resolved', '2026-03-12', '2026-03-20', 1, 'Threshold retuned; both parties accepted updated results.'),
  (11, 'Freelancer', 'Scope extension request', 'Additional camera angles were added after kickoff.', 'Under Review', '2026-11-12', NULL, 2, NULL),
  (12, 'Client', 'Delay in milestone delivery', 'Navigation milestone delivered three weeks late.', 'Resolved', '2026-06-02', '2026-06-15', 3, 'Partial work paid; contract terminated by mutual agreement.'),
  (12, 'Freelancer', 'Unpaid second milestone', 'Freelancer claims second milestone invoice was not honoured.', 'Rejected', '2026-06-18', '2026-06-25', 3, 'Milestone not accepted by client; contract already terminated.'),
  (9, 'Freelancer', 'Late payment of deposit', 'Second payment is still pending.', 'Open', '2026-11-25', NULL, 4, NULL),
  (10, 'Client', 'Chatbot language coverage', 'Sinhala intents are not recognised as agreed.', 'Under Review', '2026-11-18', NULL, 5, NULL),
  (5, 'Client', 'Report formatting', 'Final report did not follow the agreed template.', 'Resolved', '2026-04-25', '2026-04-28', 1, 'Freelancer reissued the report in the agreed template.'),
  (1, 'Freelancer', 'Delayed data access', 'Warehouse data extracts were delivered late.', 'Resolved', '2026-02-02', '2026-02-05', 2, 'Client provided access; deadline extended by five days.'),
  (6, 'Client', 'Model documentation gap', 'Client requests extra documentation on the fine-tuning process.', 'Resolved', '2026-05-15', '2026-05-19', 6, 'Additional documentation delivered.'),
  (8, 'Freelancer', 'Change of cloud environment', 'Client changed cluster provider mid-project.', 'Resolved', '2026-06-01', '2026-06-08', 4, 'Extra effort agreed as a small additional fee.');
