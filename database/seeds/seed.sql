INSERT INTO roles (id, name, description) VALUES
(1, 'super_admin', 'Super Administrador'),
(2, 'company_admin', 'Administrador da Empresa'),
(3, 'operator', 'Operador'),
(4, 'driver', 'Motorista'),
(5, 'passenger', 'Passageiro'),
(6, 'guardian', 'Responsável');

INSERT INTO companies (id, legal_name, trade_name, cnpj, phone, email, address, status, plan_type) VALUES
(1, 'Transporte Escolar Alfa LTDA', 'Alfa Vans', '12.345.678/0001-90', '(11) 99999-0001', 'contato@alfavans.com', 'Rua Central, 100 - São Paulo/SP', 1, 'premium'),
(2, 'Mobilidade Executiva Beta LTDA', 'Beta Fretados', '98.765.432/0001-10', '(21) 98888-0002', 'contato@betafretados.com', 'Avenida Atlântica, 500 - Rio de Janeiro/RJ', 1, 'business');

INSERT INTO drivers (id, company_id, name, cpf, phone, email, cnh_number, cnh_category, cnh_expiration, status, notes) VALUES
(1, 1, 'Carlos Motorista', '123.456.789-00', '(11)98888-1111', 'carlos@alfavans.com', 'CNH12345', 'D', '2027-08-10', 1, 'Condutor principal da van escolar'),
(2, 2, 'Marina Condutora', '987.654.321-00', '(21)97777-2222', 'marina@betafretados.com', 'CNH77777', 'E', '2028-05-22', 1, 'Condutora de fretado executivo');

INSERT INTO vehicles (id, company_id, plate, vehicle_type, brand, model, year_year, color, capacity, renavam, status, main_driver_id, gps_tracker_id, notes) VALUES
(1, 1, 'ABC1D23', 'van escolar', 'Mercedes-Benz', 'Sprinter', '2022', 'Branca', 16, '11111111111', 'active', 1, 'GPS-ALFA-001', 'Van com monitor escolar'),
(2, 2, 'XYZ9K87', 'fretado', 'Volare', 'Fly 10', '2023', 'Prata', 28, '22222222222', 'active', 2, 'GPS-BETA-002', 'Micro-ônibus executivo');

INSERT INTO routes (id, company_id, name, code, transport_type, shift, vehicle_id, driver_id, start_point, end_point, departure_time, expected_arrival_time, operation_days, estimated_distance, estimated_time_minutes, status, notes) VALUES
(1, 1, 'Rota Escolar Manhã', 'ALFA-MANHA', 'van escolar', 'morning', 1, 1, 'Bairro A', 'Escola Central', '06:30:00', '07:20:00', '1,2,3,4,5', 18.5, 50, 'active', 'Atende alunos da zona sul'),
(2, 2, 'Fretado Centro', 'BETA-CENTRO', 'fretado', 'morning', 2, 2, 'Barra', 'Centro Empresarial', '07:00:00', '08:10:00', '1,2,3,4,5', 25.0, 70, 'active', 'Atende profissionais do centro');

INSERT INTO users (id, company_id, role_id, driver_id, name, email, phone, cpf, login, password, status) VALUES
(1, NULL, 1, NULL, 'Super Admin', 'super@findvan.local', '(11)90000-0000', '000.000.000-00', 'superadmin', '$2y$10$w5E3w2Pc1KJ8xVn9Yx8ZXOQqWR6QnIzt0TO.ZcdLXxax3CX6XfT1e', 1),
(2, 1, 2, NULL, 'Ana Gestora', 'ana@alfavans.com', '(11)90000-1111', '111.111.111-11', 'ana', '$2y$10$w5E3w2Pc1KJ8xVn9Yx8ZXOQqWR6QnIzt0TO.ZcdLXxax3CX6XfT1e', 1),
(3, 1, 4, 1, 'Carlos Motorista', 'carlos@alfavans.com', '(11)98888-1111', '123.456.789-00', 'carlos', '$2y$10$w5E3w2Pc1KJ8xVn9Yx8ZXOQqWR6QnIzt0TO.ZcdLXxax3CX6XfT1e', 1),
(4, 1, 5, NULL, 'Pedro Passageiro', 'pedro@alfavans.com', '(11)97777-3333', '222.333.444-55', 'pedro', '$2y$10$w5E3w2Pc1KJ8xVn9Yx8ZXOQqWR6QnIzt0TO.ZcdLXxax3CX6XfT1e', 1),
(5, 1, 6, NULL, 'Maria Responsável', 'maria@alfavans.com', '(11)96666-4444', '555.666.777-88', 'maria', '$2y$10$w5E3w2Pc1KJ8xVn9Yx8ZXOQqWR6QnIzt0TO.ZcdLXxax3CX6XfT1e', 1);

INSERT INTO user_roles (user_id, role_id) VALUES (1,1),(2,2),(3,4),(4,5),(5,6);

INSERT INTO guardians (id, company_id, name, cpf, phone, email, relationship_type) VALUES
(1, 1, 'Maria Responsável', '555.666.777-88', '(11)96666-4444', 'maria@alfavans.com', 'Mãe');

INSERT INTO passengers (id, company_id, user_id, guardian_id, vehicle_id, route_id, name, cpf, phone, email, full_address, district, city, zip_code, pickup_lat, pickup_lng, dropoff_lat, dropoff_lng, pickup_point, dropoff_point, pickup_address, dropoff_address, expected_arrival_time, service_type, special_needs, notes, status) VALUES
(1, 1, 4, 1, 1, 1, 'Pedro Passageiro', '222.333.444-55', '(11)97777-3333', 'pedro@alfavans.com', 'Rua das Flores, 50', 'Centro', 'São Paulo', '01000-000', -23.5489, -46.6388, -23.5611, -46.6558, 'Portaria do condomínio', 'Portão 2', 'Rua das Flores, 50', 'Escola Central', '07:20:00', 'Escolar', 'Nenhuma', 'Aluno regular de segunda, quarta e sexta', 1);

INSERT INTO passenger_weekdays (passenger_id, weekday) VALUES (1,1),(1,3),(1,5);
INSERT INTO route_stops (route_id, name, address, latitude, longitude, stop_order, estimated_time) VALUES (1, 'Condomínio Flores', 'Rua das Flores, 50', -23.5489, -46.6388, 1, '06:40:00');
INSERT INTO route_passengers (route_id, passenger_id, stop_id) VALUES (1, 1, 1);
INSERT INTO trips (id, company_id, route_id, vehicle_id, driver_id, operation_date, start_time, end_time, status, notes) VALUES (1, 1, 1, 1, 1, CURDATE(), '06:30:00', NULL, 'in_progress', 'Viagem de demonstração');
INSERT INTO boardings (trip_id, passenger_id, status, boarded_at, absence_reason, occurrence) VALUES (1, 1, 'boarded', NOW(), NULL, NULL);
INSERT INTO vehicle_locations (company_id, vehicle_id, route_id, latitude, longitude, speed, direction, ignition_on, positioned_at) VALUES (1, 1, 1, -23.5505, -46.6333, 42.5, 180, 1, NOW());
INSERT INTO payment_plans (company_id, name, monthly_amount, due_day, status) VALUES (1, 'Mensal Escolar', 850.00, 5, 'active');
INSERT INTO charges (company_id, passenger_id, reference, due_date, original_amount, discount_amount, penalty_amount, interest_amount, final_amount, payment_date, payment_method, notes, status) VALUES
(1, 1, '2026-03', '2026-03-05', 850.00, 0, 0, 0, 850.00, '2026-03-04', 'pix', 'Mensalidade março', 'paid'),
(1, 1, '2026-04', '2026-04-05', 850.00, 0, 0, 0, 850.00, NULL, NULL, 'Mensalidade abril', 'pending');
INSERT INTO payments (charge_id, amount, paid_at, method, notes) VALUES (1, 850.00, NOW(), 'pix', 'Pagamento integral');
INSERT INTO notifications (company_id, channel, recipient, template_name, message, status) VALUES (1, 'whatsapp', '(11)97777-3333', 'boas_vindas', 'Bem-vindo ao FindVan', 'sent');
INSERT INTO company_settings (company_id, cancel_window_hours, lgpd_consent_text, whatsapp_template_registration) VALUES (1, 12, 'Consentimento LGPD básico', 'Olá {{nome}}, seu cadastro foi confirmado.');
