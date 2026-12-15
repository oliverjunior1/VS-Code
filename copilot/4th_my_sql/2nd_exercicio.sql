/* CREATE TABLE IF NOT EXISTS vendas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  produto VARCHAR(100),
  categoria VARCHAR(100),
  quantidade INT,
  valor_unitario DECIMAL(10,2)
);

INSERT INTO vendas
(produto, categoria, quantidade, valor_unitario)
VALUES
('Notebook', 'Informática', 5, 3500.00),
('Mouse', 'Acessorios', 10, 80.00),
('Teclado', 'Acessorios', 8, 150.00),
('Monitor', 'Informática', 4, 1200.00),
('Headset', 'Acessorios', 6, 250.00); */

SELECT * FROM vendas;

SELECT * FROM vendas
WHERE quantidade > 5;

SELECT * FROM vendas
ORDER BY valor_unitario DESC;

SELECT categoria, SUM(quantidade) AS total_quantidade
FROM vendas
GROUP BY categoria;