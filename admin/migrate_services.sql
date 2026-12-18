-- Consultancy services and their editable bullet point details.
CREATE TABLE IF NOT EXISTS consultancy_services (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
 service_group ENUM('finance','operations','education') NOT NULL,
 title VARCHAR(190) NOT NULL,
 icon VARCHAR(90) NOT NULL DEFAULT 'fa-check',
 subpoints_json JSON NOT NULL,
 sort_order INT NOT NULL DEFAULT 0,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 UNIQUE KEY uq_consultancy_service_title(service_group,title),
 KEY idx_consultancy_services_group(service_group,is_active,sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO consultancy_services(service_group,title,icon,subpoints_json,sort_order,is_active) VALUES
('finance','Financial Reporting','fa-file-invoice-dollar','["Finalizing monthly management accounts","Finalizing the external audit of the company with external auditors","Preparation of divisional / SBU-wise Profit & Loss statements with budgets and actuals","Preparation of cash flow statements on balance sheet and bank basis, with comparison of profitability and cash flows","Financial statement analysis: horizontal, vertical, trend and ratio analysis"]',1,1),
('finance','Comprehensive Financial Planning and Solutions','fa-chart-pie','["Preparation of annual budgets on SBU basis and performance analysis of actuals against budgets","Preparation of standard costing and variance analysis on actuals vs standards and budgets","Preparation of monthly forecasted cash flows based on annual budgets, and weekly follow-up of actuals against forecasts with variances","Conducting meetings with respective SBU heads and top management","Preparation of expenditure analysis and advice on cost reduction and cash flow improvements"]',2,1),
('finance','Business Planning','fa-chess-knight','["Conducting monthly management meetings on financial performance and advising on financial aspects","Advice on improving the financial discipline of the company","Advice on financial aspects of strategy implementation: diversifications, expansions, restructuring, amalgamations and combinations"]',3,1),
('finance','Corporate Finance','fa-building-columns','["Preparation of business valuations and share valuations","Preparation of CAPEX business proposals with financial plans based on capital budgeting requirements for new investments","Preparation of feasibility reports on new investments covering operational, economic, marketing, social and financial feasibility","Advice on new business opportunities, new ventures and banking facilities"]',4,1),
('finance','Internal Control Evaluation and Internal Audits','fa-magnifying-glass-chart','["Conducting internal audits and providing regular reports on selected areas to improve economy, efficiency and effectiveness","Implementation of internal control procedures suitable for the organisation''s business processes","Advice on improving the internal control procedures of the company","Conducting periodic stock verifications and providing stock verification and reconciliation reports"]',5,1),
('finance','Tax Regulatory Reporting and Compliance','fa-scale-balanced','["Compliance with income tax and other tax matters with the Inland Revenue Department and other tax-related institutions","Compliance with the company''s finance-related statutory requirements"]',6,1),
('operations','Planning and Project Management','fa-diagram-project','["Strategic Planning","Operational Planning","Project Management"]',1,1),
('operations','Supply Chain, Production and Quality','fa-truck-fast','["Supply Chain Management","Product Design and Process Planning","Set up Quality Control measures"]',2,1),
('operations','Human Resources','fa-users-gear','["Setup of manpower requirements with JDs and KPIs","Performance analysis of staff and management on a periodic basis"]',3,1),
('operations','Business Setup and Systems Implementation','fa-building','["Company incorporations and setup of new business ventures","Implementation of Accounting, Marketing, Human Resources and Manufacturing related IT systems with external service providers, suitable to the company environment"]',4,1),
('education','Online and Technical Education Support','fa-laptop', '[]',1,1),
('education','Teacher Training and Development','fa-chalkboard-user','[]',2,1),
('education','Developing National and International Partnerships','fa-handshake','[]',3,1),
('education','Career Advice and Guidance','fa-compass','[]',4,1),
('education','Curriculum Development','fa-book-open','[]',5,1),
('education','Certificate, Diploma, HND, Degree and Master level program development (UGC, TVEC, OTHM, etc)','fa-graduation-cap','[]',6,1),
('education','Leadership Support for School Administrators','fa-people-group','[]',7,1),
('education','Institutional Approvals for Educational Organizations (UGC, TVEC, Pearson, OTHM, etc)','fa-building-columns','[]',8,1),
('education','Advising on Teaching and Learning Processes','fa-person-chalkboard','[]',9,1);

