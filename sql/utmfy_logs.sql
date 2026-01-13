
CREATE TABLE IF NOT EXISTS utmfy_logs (
 id BIGINT AUTO_INCREMENT PRIMARY KEY,
 order_id VARCHAR(100),
 status VARCHAR(50),
 request_payload LONGTEXT,
 response_payload LONGTEXT,
 http_code INT,
 created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
