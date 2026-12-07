-- Select your assigned MySQL database before importing.
CREATE TABLE IF NOT EXISTS products (
    product_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description VARCHAR(255) NOT NULL,
    unit_price DECIMAL(8,2) UNSIGNED NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    PRIMARY KEY (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO products (product_id, name, description, unit_price, image_path)
VALUES
    (1, 'Canvas Tote Bag', 'Reusable canvas tote for everyday essentials.', 18.00, 'assets/images/canvas-tote.jpg'),
    (2, 'Beaded Bracelet', 'Stretch bracelet with neutral beads.', 12.50, 'assets/images/beaded-bracelet.jpg'),
    (3, 'Claw Hair Clip', 'Matte claw clip for quick updos.', 8.00, 'assets/images/claw-hair-clip.jpg');
