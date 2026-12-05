CREATE TABLE IF NOT EXISTS shipments (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    origin VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(origin)) > 0),
    destination VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(destination)) > 0),
    cargo VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(cargo)) > 0),
    weight_kg INT NOT NULL CHECK (weight_kg > 0)
);

CREATE TABLE IF NOT EXISTS shipment_stops (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    shipment_id INT NOT NULL,
    city VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(city)) > 0),
    position INT NOT NULL CHECK (position > 0),
    UNIQUE (shipment_id, position),
    FOREIGN KEY (shipment_id) REFERENCES shipments (id) ON DELETE CASCADE
);
