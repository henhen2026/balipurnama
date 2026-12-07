SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS booking_seats;
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS shipment_events;
DROP TABLE IF EXISTS shipments;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS schedules;
DROP TABLE IF EXISTS tariffs;
DROP TABLE IF EXISTS package_rates;
DROP TABLE IF EXISTS fleets;
DROP TABLE IF EXISTS classes;
DROP TABLE IF EXISTS routes;
DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS gallery;
DROP TABLE IF EXISTS faqs;
DROP TABLE IF EXISTS testimonials;
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS activity_logs;
DROP TABLE IF EXISTS login_attempts;
DROP TABLE IF EXISTS admins;
DROP TABLE IF EXISTS settings;

CREATE TABLE settings (
    `key`   VARCHAR(100) PRIMARY KEY,
    `value` TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE admins (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(120) NOT NULL,
    email         VARCHAR(160) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role          VARCHAR(30) NOT NULL DEFAULT 'admin',
    is_active     TINYINT(1) NOT NULL DEFAULT 1,
    last_login_at DATETIME NULL,
    created_at    DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE routes (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    origin           VARCHAR(120) NOT NULL,
    destination      VARCHAR(120) NOT NULL,
    origin_slug      VARCHAR(120) NOT NULL,
    destination_slug VARCHAR(120) NOT NULL,
    distance_km      INT NULL,
    duration_minutes INT NULL,
    description      TEXT NULL,
    is_active        TINYINT(1) NOT NULL DEFAULT 1,
    sort_order       INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE classes (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(120) NOT NULL,
    slug          VARCHAR(120) NOT NULL UNIQUE,
    description   TEXT NULL,
    seat_capacity INT NOT NULL DEFAULT 9,
    layout        VARCHAR(10) NOT NULL DEFAULT '2-1',
    facilities    TEXT NULL,
    image         VARCHAR(255) NULL,
    is_active     TINYINT(1) NOT NULL DEFAULT 1,
    sort_order    INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE fleets (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(120) NOT NULL,
    plate_number VARCHAR(30) NOT NULL,
    class_id     INT UNSIGNED NOT NULL,
    capacity     INT NOT NULL DEFAULT 9,
    layout       VARCHAR(10) NOT NULL DEFAULT '2-1',
    image        VARCHAR(255) NULL,
    status       VARCHAR(30) NOT NULL DEFAULT 'active',
    notes        TEXT NULL,
    created_at   DATETIME NOT NULL,
    CONSTRAINT fk_fleets_class FOREIGN KEY (class_id) REFERENCES classes(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE schedules (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    route_id       INT UNSIGNED NOT NULL,
    fleet_id       INT UNSIGNED NOT NULL,
    class_id       INT UNSIGNED NOT NULL,
    departure_time VARCHAR(5) NOT NULL,
    arrival_time   VARCHAR(5) NULL,
    price_override INT NULL,
    is_active      TINYINT(1) NOT NULL DEFAULT 1,
    sort_order     INT NOT NULL DEFAULT 0,
    notes          TEXT NULL,
    CONSTRAINT fk_schedules_route FOREIGN KEY (route_id) REFERENCES routes(id),
    CONSTRAINT fk_schedules_fleet FOREIGN KEY (fleet_id) REFERENCES fleets(id),
    CONSTRAINT fk_schedules_class FOREIGN KEY (class_id) REFERENCES classes(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE tariffs (
    id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    route_id INT UNSIGNED NOT NULL,
    class_id INT UNSIGNED NOT NULL,
    price    INT NOT NULL,
    notes    TEXT NULL,
    UNIQUE KEY uq_tariff (route_id, class_id),
    CONSTRAINT fk_tariffs_route FOREIGN KEY (route_id) REFERENCES routes(id),
    CONSTRAINT fk_tariffs_class FOREIGN KEY (class_id) REFERENCES classes(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE package_rates (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    route_id       INT UNSIGNED NOT NULL,
    base_price     INT NOT NULL DEFAULT 0,
    price_per_kg   INT NOT NULL DEFAULT 0,
    min_weight     DECIMAL(6,2) NOT NULL DEFAULT 1,
    estimated_days VARCHAR(50) NOT NULL DEFAULT '1 hari',
    is_active      TINYINT(1) NOT NULL DEFAULT 1,
    CONSTRAINT fk_package_rates_route FOREIGN KEY (route_id) REFERENCES routes(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE customers (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(160) NOT NULL,
    phone      VARCHAR(30) NOT NULL UNIQUE,
    email      VARCHAR(160) NULL,
    address    TEXT NULL,
    created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE bookings (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code            VARCHAR(40) NOT NULL UNIQUE,
    customer_id     INT UNSIGNED NULL,
    schedule_id     INT UNSIGNED NOT NULL,
    travel_date     DATE NOT NULL,
    passenger_name  VARCHAR(160) NOT NULL,
    passenger_phone VARCHAR(30) NOT NULL,
    passenger_email VARCHAR(160) NULL,
    pickup_address  TEXT NULL,
    dropoff_address TEXT NULL,
    seats_count     INT NOT NULL DEFAULT 1,
    seat_numbers    VARCHAR(255) NOT NULL,
    price_per_seat  INT NOT NULL,
    subtotal        INT NOT NULL,
    total           INT NOT NULL,
    status          VARCHAR(30) NOT NULL DEFAULT 'pending',
    payment_status  VARCHAR(30) NOT NULL DEFAULT 'unpaid',
    notes           TEXT NULL,
    created_at      DATETIME NOT NULL,
    updated_at      DATETIME NOT NULL,
    CONSTRAINT fk_bookings_customer FOREIGN KEY (customer_id) REFERENCES customers(id),
    CONSTRAINT fk_bookings_schedule FOREIGN KEY (schedule_id) REFERENCES schedules(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE booking_seats (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id  INT UNSIGNED NOT NULL,
    schedule_id INT UNSIGNED NOT NULL,
    travel_date DATE NOT NULL,
    seat_number VARCHAR(10) NOT NULL,
    UNIQUE KEY uq_seat (schedule_id, travel_date, seat_number),
    CONSTRAINT fk_booking_seats_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE shipments (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tracking_code    VARCHAR(40) NOT NULL UNIQUE,
    route_id         INT UNSIGNED NULL,
    sender_name      VARCHAR(160) NOT NULL,
    sender_phone     VARCHAR(30) NOT NULL,
    sender_address   TEXT NULL,
    receiver_name    VARCHAR(160) NOT NULL,
    receiver_phone   VARCHAR(30) NOT NULL,
    receiver_address TEXT NULL,
    item_description TEXT NOT NULL,
    weight_kg        DECIMAL(8,2) NOT NULL DEFAULT 1,
    service          VARCHAR(30) NOT NULL DEFAULT 'reguler',
    declared_value   INT NULL,
    cost             INT NOT NULL DEFAULT 0,
    status           VARCHAR(30) NOT NULL DEFAULT 'received',
    payment_status   VARCHAR(30) NOT NULL DEFAULT 'unpaid',
    notes            TEXT NULL,
    created_at       DATETIME NOT NULL,
    updated_at       DATETIME NOT NULL,
    CONSTRAINT fk_shipments_route FOREIGN KEY (route_id) REFERENCES routes(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE shipment_events (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    shipment_id INT UNSIGNED NOT NULL,
    status      VARCHAR(30) NOT NULL,
    location    VARCHAR(160) NULL,
    description TEXT NULL,
    occurred_at DATETIME NOT NULL,
    created_by  INT UNSIGNED NULL,
    created_at  DATETIME NOT NULL,
    CONSTRAINT fk_events_shipment FOREIGN KEY (shipment_id) REFERENCES shipments(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE payments (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reference_type VARCHAR(20) NOT NULL,
    reference_id   INT UNSIGNED NOT NULL,
    reference_code VARCHAR(40) NOT NULL,
    payer_name     VARCHAR(160) NOT NULL,
    payer_phone    VARCHAR(30) NOT NULL,
    amount         INT NOT NULL,
    method         VARCHAR(40) NOT NULL DEFAULT 'transfer',
    proof_file     VARCHAR(255) NULL,
    status         VARCHAR(30) NOT NULL DEFAULT 'waiting',
    verified_by    INT UNSIGNED NULL,
    verified_at    DATETIME NULL,
    admin_note     TEXT NULL,
    created_at     DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE posts (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title        VARCHAR(220) NOT NULL,
    slug         VARCHAR(240) NOT NULL UNIQUE,
    excerpt      TEXT NULL,
    content      LONGTEXT NULL,
    image        VARCHAR(255) NULL,
    category     VARCHAR(80) NULL,
    author       VARCHAR(120) NULL,
    status       VARCHAR(20) NOT NULL DEFAULT 'draft',
    published_at DATETIME NULL,
    created_at   DATETIME NOT NULL,
    updated_at   DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE gallery (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title      VARCHAR(160) NOT NULL,
    image      VARCHAR(255) NOT NULL,
    category   VARCHAR(80) NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_active  TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE faqs (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    question   VARCHAR(255) NOT NULL,
    answer     TEXT NOT NULL,
    category   VARCHAR(80) NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_active  TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE testimonials (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(120) NOT NULL,
    role       VARCHAR(120) NULL,
    content    TEXT NOT NULL,
    rating     INT NOT NULL DEFAULT 5,
    is_active  TINYINT(1) NOT NULL DEFAULT 1,
    sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE messages (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(160) NOT NULL,
    email      VARCHAR(160) NULL,
    phone      VARCHAR(30) NULL,
    subject    VARCHAR(200) NULL,
    message    TEXT NOT NULL,
    status     VARCHAR(20) NOT NULL DEFAULT 'new',
    created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE activity_logs (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admin_id   INT UNSIGNED NULL,
    action     VARCHAR(80) NOT NULL,
    details    TEXT NULL,
    ip         VARCHAR(45) NULL,
    created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE login_attempts (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ip           VARCHAR(45) NOT NULL,
    email        VARCHAR(160) NULL,
    success      TINYINT(1) NOT NULL DEFAULT 0,
    attempted_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE INDEX idx_schedules_route ON schedules(route_id, is_active);
CREATE INDEX idx_bookings_date ON bookings(travel_date, status);
CREATE INDEX idx_bookings_code ON bookings(code);
CREATE INDEX idx_booking_seats_lookup ON booking_seats(schedule_id, travel_date);
CREATE INDEX idx_shipments_code ON shipments(tracking_code);
CREATE INDEX idx_payments_ref ON payments(reference_type, reference_id);
CREATE INDEX idx_posts_status ON posts(status, published_at);
CREATE INDEX idx_messages_status ON messages(status);
CREATE INDEX idx_login_attempts ON login_attempts(ip, attempted_at);

SET FOREIGN_KEY_CHECKS = 1;
