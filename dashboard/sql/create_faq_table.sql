-- Create FAQ Table
CREATE TABLE IF NOT EXISTS faqs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    question VARCHAR(255) NOT NULL,
    answer LONGTEXT NOT NULL,
    status ENUM('draft', 'published') DEFAULT 'draft',
    `order` INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_order (`order`)
);

-- Optional: Insert sample FAQs
INSERT IGNORE INTO faqs (id, question, answer, status, `order`) VALUES
(1, '¿Qué es Analytee?', 'Analytee es una plataforma de gestión de reputación online impulsada por IA que ayuda a las empresas a monitorear, analizar y responder a reseñas y menciones en más de 50 fuentes.', 'published', 1),
(2, '¿Cómo funciona el análisis de IA?', 'Nuestro sistema de IA analiza el sentimiento, clasifica las reseñas, identifica tendencias y genera respuestas automáticas personalizadas para cada comentario.', 'published', 2),
(3, '¿Qué fuentes monitorea Analytee?', 'Monitoreamos Google Reviews, Facebook, Instagram, TripAdvisor, Trustpilot, y muchas más plataformas de reseñas en tiempo real.', 'published', 3);
