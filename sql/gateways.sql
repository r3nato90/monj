
CREATE TABLE IF NOT EXISTS payment_gateways (
 id INT AUTO_INCREMENT PRIMARY KEY,
 code VARCHAR(30) UNIQUE,
 name VARCHAR(50),
 active TINYINT(1) DEFAULT 0,
 token TEXT,
 created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO payment_gateways (code,name) VALUES
('wishpag','WishPag'),
('bspay','BsPay'),
('versell','Versell');
