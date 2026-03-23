CREATE TABLE roles (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(50) NOT NULL UNIQUE,
  description VARCHAR(255) NULL
);

CREATE TABLE companies (
  id INT PRIMARY KEY AUTO_INCREMENT,
  legal_name VARCHAR(150) NOT NULL,
  trade_name VARCHAR(150) NOT NULL,
  cnpj VARCHAR(20) NOT NULL UNIQUE,
  phone VARCHAR(20) NULL,
  email VARCHAR(120) NOT NULL,
  address VARCHAR(255) NULL,
  logo VARCHAR(255) NULL,
  status TINYINT(1) NOT NULL DEFAULT 1,
  plan_type VARCHAR(50) NOT NULL DEFAULT 'standard',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  company_id INT NULL,
  role_id INT NOT NULL,
  driver_id INT NULL,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(120) NOT NULL,
  phone VARCHAR(20) NULL,
  cpf VARCHAR(14) NULL,
  login VARCHAR(60) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  status TINYINT(1) NOT NULL DEFAULT 1,
  last_access_at DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_users_company FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE SET NULL,
  CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles(id)
);
CREATE INDEX idx_users_company_role ON users(company_id, role_id);

CREATE TABLE user_roles (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  role_id INT NOT NULL,
  CONSTRAINT fk_user_roles_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_user_roles_role FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE
);

CREATE TABLE drivers (
  id INT PRIMARY KEY AUTO_INCREMENT,
  company_id INT NOT NULL,
  name VARCHAR(120) NOT NULL,
  cpf VARCHAR(14) NOT NULL,
  birth_date DATE NULL,
  phone VARCHAR(20) NOT NULL,
  email VARCHAR(120) NULL,
  address VARCHAR(255) NULL,
  cnh_number VARCHAR(30) NOT NULL,
  cnh_category VARCHAR(10) NULL,
  cnh_expiration DATE NULL,
  status TINYINT(1) NOT NULL DEFAULT 1,
  notes TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
);

CREATE TABLE vehicles (
  id INT PRIMARY KEY AUTO_INCREMENT,
  company_id INT NOT NULL,
  plate VARCHAR(10) NOT NULL,
  vehicle_type VARCHAR(40) NOT NULL,
  brand VARCHAR(60) NOT NULL,
  model VARCHAR(60) NOT NULL,
  year_year VARCHAR(4) NULL,
  color VARCHAR(30) NULL,
  capacity INT NOT NULL,
  renavam VARCHAR(20) NULL,
  status VARCHAR(20) NOT NULL,
  main_driver_id INT NULL,
  gps_tracker_id VARCHAR(60) NULL,
  notes TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
  FOREIGN KEY (main_driver_id) REFERENCES drivers(id) ON DELETE SET NULL
);
CREATE INDEX idx_vehicles_company_status ON vehicles(company_id, status);

CREATE TABLE guardians (
  id INT PRIMARY KEY AUTO_INCREMENT,
  company_id INT NOT NULL,
  name VARCHAR(120) NOT NULL,
  cpf VARCHAR(14) NULL,
  phone VARCHAR(20) NULL,
  email VARCHAR(120) NULL,
  relationship_type VARCHAR(60) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
);

CREATE TABLE routes (
  id INT PRIMARY KEY AUTO_INCREMENT,
  company_id INT NOT NULL,
  name VARCHAR(120) NOT NULL,
  code VARCHAR(30) NOT NULL,
  transport_type VARCHAR(50) NOT NULL,
  shift VARCHAR(20) NOT NULL,
  vehicle_id INT NOT NULL,
  driver_id INT NOT NULL,
  start_point VARCHAR(150) NULL,
  end_point VARCHAR(150) NULL,
  departure_time TIME NOT NULL,
  expected_arrival_time TIME NOT NULL,
  operation_days VARCHAR(30) NULL,
  estimated_distance DECIMAL(10,2) NULL,
  estimated_time_minutes INT NULL,
  status VARCHAR(20) NOT NULL,
  notes TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
  FOREIGN KEY (vehicle_id) REFERENCES vehicles(id),
  FOREIGN KEY (driver_id) REFERENCES drivers(id)
);
CREATE INDEX idx_routes_company_shift ON routes(company_id, shift);

CREATE TABLE passengers (
  id INT PRIMARY KEY AUTO_INCREMENT,
  company_id INT NOT NULL,
  user_id INT NULL,
  guardian_id INT NULL,
  vehicle_id INT NULL,
  route_id INT NULL,
  name VARCHAR(120) NOT NULL,
  cpf VARCHAR(14) NOT NULL,
  birth_date DATE NULL,
  gender VARCHAR(20) NULL,
  phone VARCHAR(20) NOT NULL,
  email VARCHAR(120) NULL,
  full_address VARCHAR(255) NULL,
  district VARCHAR(120) NULL,
  city VARCHAR(120) NULL,
  zip_code VARCHAR(12) NULL,
  pickup_lat DECIMAL(10,7) NULL,
  pickup_lng DECIMAL(10,7) NULL,
  dropoff_lat DECIMAL(10,7) NULL,
  dropoff_lng DECIMAL(10,7) NULL,
  pickup_point VARCHAR(120) NULL,
  dropoff_point VARCHAR(120) NULL,
  pickup_address VARCHAR(255) NOT NULL,
  dropoff_address VARCHAR(255) NOT NULL,
  expected_arrival_time TIME NOT NULL,
  service_type VARCHAR(50) NULL,
  special_needs TEXT NULL,
  notes TEXT NULL,
  status TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (guardian_id) REFERENCES guardians(id) ON DELETE SET NULL,
  FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE SET NULL,
  FOREIGN KEY (route_id) REFERENCES routes(id) ON DELETE SET NULL
);

CREATE TABLE passenger_weekdays (
  id INT PRIMARY KEY AUTO_INCREMENT,
  passenger_id INT NOT NULL,
  weekday TINYINT NOT NULL,
  FOREIGN KEY (passenger_id) REFERENCES passengers(id) ON DELETE CASCADE
);

CREATE TABLE route_stops (
  id INT PRIMARY KEY AUTO_INCREMENT,
  route_id INT NOT NULL,
  name VARCHAR(120) NOT NULL,
  address VARCHAR(255) NOT NULL,
  latitude DECIMAL(10,7) NULL,
  longitude DECIMAL(10,7) NULL,
  stop_order INT NOT NULL,
  estimated_time TIME NULL,
  FOREIGN KEY (route_id) REFERENCES routes(id) ON DELETE CASCADE
);

CREATE TABLE route_passengers (
  id INT PRIMARY KEY AUTO_INCREMENT,
  route_id INT NOT NULL,
  passenger_id INT NOT NULL,
  stop_id INT NULL,
  FOREIGN KEY (route_id) REFERENCES routes(id) ON DELETE CASCADE,
  FOREIGN KEY (passenger_id) REFERENCES passengers(id) ON DELETE CASCADE,
  FOREIGN KEY (stop_id) REFERENCES route_stops(id) ON DELETE SET NULL
);

CREATE TABLE trips (
  id INT PRIMARY KEY AUTO_INCREMENT,
  company_id INT NOT NULL,
  route_id INT NOT NULL,
  vehicle_id INT NOT NULL,
  driver_id INT NOT NULL,
  operation_date DATE NOT NULL,
  start_time TIME NULL,
  end_time TIME NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'scheduled',
  notes TEXT NULL,
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
  FOREIGN KEY (route_id) REFERENCES routes(id),
  FOREIGN KEY (vehicle_id) REFERENCES vehicles(id),
  FOREIGN KEY (driver_id) REFERENCES drivers(id)
);

CREATE TABLE boardings (
  id INT PRIMARY KEY AUTO_INCREMENT,
  trip_id INT NOT NULL,
  passenger_id INT NOT NULL,
  status VARCHAR(20) NOT NULL,
  boarded_at DATETIME NULL,
  absence_reason TEXT NULL,
  occurrence TEXT NULL,
  FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
  FOREIGN KEY (passenger_id) REFERENCES passengers(id) ON DELETE CASCADE
);

CREATE TABLE cancellations (
  id INT PRIMARY KEY AUTO_INCREMENT,
  company_id INT NOT NULL,
  passenger_id INT NOT NULL,
  route_id INT NULL,
  vehicle_id INT NULL,
  date DATE NOT NULL,
  reason TEXT NOT NULL,
  cancelled_by_user_id INT NOT NULL,
  cancelled_at DATETIME NOT NULL,
  status VARCHAR(20) NOT NULL,
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
  FOREIGN KEY (passenger_id) REFERENCES passengers(id) ON DELETE CASCADE,
  FOREIGN KEY (route_id) REFERENCES routes(id) ON DELETE SET NULL,
  FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE SET NULL,
  FOREIGN KEY (cancelled_by_user_id) REFERENCES users(id)
);

CREATE TABLE vehicle_locations (
  id INT PRIMARY KEY AUTO_INCREMENT,
  company_id INT NOT NULL,
  vehicle_id INT NOT NULL,
  route_id INT NULL,
  latitude DECIMAL(10,7) NOT NULL,
  longitude DECIMAL(10,7) NOT NULL,
  speed DECIMAL(8,2) NULL,
  direction INT NULL,
  ignition_on TINYINT(1) NOT NULL DEFAULT 1,
  positioned_at DATETIME NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
  FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE,
  FOREIGN KEY (route_id) REFERENCES routes(id) ON DELETE SET NULL
);
CREATE INDEX idx_locations_vehicle_time ON vehicle_locations(vehicle_id, positioned_at);

CREATE TABLE payment_plans (
  id INT PRIMARY KEY AUTO_INCREMENT,
  company_id INT NOT NULL,
  name VARCHAR(120) NOT NULL,
  monthly_amount DECIMAL(10,2) NOT NULL,
  due_day TINYINT NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'active',
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
);

CREATE TABLE charges (
  id INT PRIMARY KEY AUTO_INCREMENT,
  company_id INT NOT NULL,
  passenger_id INT NOT NULL,
  reference VARCHAR(20) NOT NULL,
  due_date DATE NOT NULL,
  original_amount DECIMAL(10,2) NOT NULL,
  discount_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
  penalty_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
  interest_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
  final_amount DECIMAL(10,2) NOT NULL,
  payment_date DATE NULL,
  payment_method VARCHAR(30) NULL,
  notes TEXT NULL,
  status VARCHAR(20) NOT NULL,
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
  FOREIGN KEY (passenger_id) REFERENCES passengers(id) ON DELETE CASCADE
);

CREATE TABLE payments (
  id INT PRIMARY KEY AUTO_INCREMENT,
  charge_id INT NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  paid_at DATETIME NOT NULL,
  method VARCHAR(30) NOT NULL,
  notes TEXT NULL,
  FOREIGN KEY (charge_id) REFERENCES charges(id) ON DELETE CASCADE
);

CREATE TABLE notifications (
  id INT PRIMARY KEY AUTO_INCREMENT,
  company_id INT NOT NULL,
  channel VARCHAR(30) NOT NULL,
  recipient VARCHAR(120) NOT NULL,
  template_name VARCHAR(80) NULL,
  message TEXT NOT NULL,
  status VARCHAR(20) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
);

CREATE TABLE logs (
  id INT PRIMARY KEY AUTO_INCREMENT,
  company_id INT NULL,
  user_id INT NULL,
  action VARCHAR(60) NOT NULL,
  entity VARCHAR(60) NOT NULL,
  entity_id INT NULL,
  context JSON NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE SET NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE company_settings (
  id INT PRIMARY KEY AUTO_INCREMENT,
  company_id INT NOT NULL,
  cancel_window_hours INT NOT NULL DEFAULT 12,
  lgpd_consent_text TEXT NULL,
  whatsapp_template_registration TEXT NULL,
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
);
