INSERT INTO quadras (id, nome, descricao, esta_ativa, created_at, updated_at) VALUES (1, 'Quadra do Ginásio Wadzislau Niemxeski', 'Quadra principal do ginásio de esportes de Camaquã.', 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);


INSERT INTO horarios (hora_inicio, hora_fim, esta_ativo, created_at, updated_at)
VALUES
('08:00', '09:00', 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('09:00', '10:00', 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('10:00', '11:00', 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('11:00', '12:00', 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('13:30', '14:30', 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('14:30', '15:30', 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('15:30', '16:30', 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('16:30', '17:30', 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

INSERT INTO usuarios (nome, email, senha, tipo, created_at, updated_at) VALUES ('Administrador', 'admin@email.com', '123456', 'admin', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

INSERT INTO usuarios (nome, email, senha, tipo, created_at, updated_at) VALUES ('Usuário Teste', 'usuario@email.com', '123456', 'usuario', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);