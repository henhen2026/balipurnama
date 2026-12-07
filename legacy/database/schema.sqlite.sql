PRAGMA foreign_keys = OFF;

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
    "key"   TEXT PRIMARY KEY,
    "value" TEXT NOT NULL DEFAULT ''
);

CREATE TABLE admins (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    name          TEXT NOT NULL,
    email         TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    role          TEXT NOT NULL DEFAULT 'admin',
    is_active     INTEGER NOT NULL DEFAULT 1,
    last_login_at TEXT,
    created_at    TEXT NOT NULL
);

CREATE TABLE routes (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    origin          TEXT NOT NULL,
    destination     TEXT NOT NULL,
    origin_slug     TEXT NOT NULL,
    destination_slug TEXT NOT NULL,
    distance_km     INTEGER,
    duration_minutes INTEGER,
    description     TEXT,
    is_active       INTEGER NOT NULL DEFAULT 1,
    sort_order      INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE classes (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    name          TEXT NOT NULL,
    slug          TEXT NOT NULL UNIQUE,
    description   TEXT,
    seat_capacity INTEGER NOT NULL DEFAULT 9,
    layout        TEXT NOT NULL DEFAULT '2-1',
    facilities    TEXT,
    image         TEXT,
    is_active     INTEGER NOT NULL DEFAULT 1,
    sort_order    INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE fleets (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    name         TEXT NOT NULL,
    plate_number TEXT NOT NULL,
    class_id     INTEGER NOT NULL REFERENCES classes(id),
    capacity     INTEGER NOT NULL DEFAULT 9,
    layout       TEXT NOT NULL DEFAULT '2-1',
    image        TEXT,
    status       TEXT NOT NULL DEFAULT 'active',
    notes        TEXT,
    created_at   TEXT NOT NULL
);

CREATE TABLE schedules (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    route_id       INTEGER NOT NULL REFERENCES routes(id),
    fleet_id       INTEGER NOT NULL REFERENCES fleets(id),
    class_id       INTEGER NOT NULL REFERENCES classes(id),
    departure_time TEXT NOT NULL,
    arrival_time   TEXT,
    price_override INTEGER,
    is_active      INTEGER NOT NULL DEFAULT 1,
    sort_order     INTEGER NOT NULL DEFAULT 0,
    notes          TEXT
);

CREATE TABLE tariffs (
    id       INTEGER PRIMARY KEY AUTOINCREMENT,
    route_id INTEGER NOT NULL REFERENCES routes(id),
    class_id INTEGER NOT NULL REFERENCES classes(id),
    price    INTEGER NOT NULL,
    notes    TEXT,
    UNIQUE (route_id, class_id)
);

CREATE TABLE package_rates (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    route_id       INTEGER NOT NULL REFERENCES routes(id),
    base_price     INTEGER NOT NULL DEFAULT 0,
    price_per_kg   INTEGER NOT NULL DEFAULT 0,
    min_weight     REAL NOT NULL DEFAULT 1,
    estimated_days TEXT NOT NULL DEFAULT '1 hari',
    is_active      INTEGER NOT NULL DEFAULT 1
);

CREATE TABLE customers (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    name       TEXT NOT NULL,
    phone      TEXT NOT NULL UNIQUE,
    email      TEXT,
    address    TEXT,
    created_at TEXT NOT NULL
);

CREATE TABLE bookings (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    code            TEXT NOT NULL UNIQUE,
    customer_id     INTEGER REFERENCES customers(id),
    schedule_id     INTEGER NOT NULL REFERENCES schedules(id),
    travel_date     TEXT NOT NULL,
    passenger_name  TEXT NOT NULL,
    passenger_phone TEXT NOT NULL,
    passenger_email TEXT,
    pickup_address  TEXT,
    dropoff_address TEXT,
    seats_count     INTEGER NOT NULL DEFAULT 1,
    seat_numbers    TEXT NOT NULL,
    price_per_seat  INTEGER NOT NULL,
    subtotal        INTEGER NOT NULL,
    total           INTEGER NOT NULL,
    status          TEXT NOT NULL DEFAULT 'pending',
    payment_status  TEXT NOT NULL DEFAULT 'unpaid',
    notes           TEXT,
    created_at      TEXT NOT NULL,
    updated_at      TEXT NOT NULL
);

CREATE TABLE booking_seats (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    booking_id  INTEGER NOT NULL REFERENCES bookings(id) ON DELETE CASCADE,
    schedule_id INTEGER NOT NULL,
    travel_date TEXT NOT NULL,
    seat_number TEXT NOT NULL,
    UNIQUE (schedule_id, travel_date, seat_number)
);

CREATE TABLE shipments (
    id                INTEGER PRIMARY KEY AUTOINCREMENT,
    tracking_code     TEXT NOT NULL UNIQUE,
    route_id          INTEGER REFERENCES routes(id),
    sender_name       TEXT NOT NULL,
    sender_phone      TEXT NOT NULL,
    sender_address    TEXT,
    receiver_name     TEXT NOT NULL,
    receiver_phone    TEXT NOT NULL,
    receiver_address  TEXT,
    item_description  TEXT NOT NULL,
    weight_kg         REAL NOT NULL DEFAULT 1,
    service           TEXT NOT NULL DEFAULT 'reguler',
    declared_value    INTEGER,
    cost              INTEGER NOT NULL DEFAULT 0,
    status            TEXT NOT NULL DEFAULT 'received',
    payment_status    TEXT NOT NULL DEFAULT 'unpaid',
    notes             TEXT,
    created_at        TEXT NOT NULL,
    updated_at        TEXT NOT NULL
);

CREATE TABLE shipment_events (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    shipment_id INTEGER NOT NULL REFERENCES shipments(id) ON DELETE CASCADE,
    status      TEXT NOT NULL,
    location    TEXT,
    description TEXT,
    occurred_at TEXT NOT NULL,
    created_by  INTEGER,
    created_at  TEXT NOT NULL
);

CREATE TABLE payments (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    reference_type TEXT NOT NULL,
    reference_id   INTEGER NOT NULL,
    reference_code TEXT NOT NULL,
    payer_name     TEXT NOT NULL,
    payer_phone    TEXT NOT NULL,
    amount         INTEGER NOT NULL,
    method         TEXT NOT NULL DEFAULT 'transfer',
    proof_file     TEXT,
    status         TEXT NOT NULL DEFAULT 'waiting',
    verified_by    INTEGER,
    verified_at    TEXT,
    admin_note     TEXT,
    created_at     TEXT NOT NULL
);

CREATE TABLE posts (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    title        TEXT NOT NULL,
    slug         TEXT NOT NULL UNIQUE,
    excerpt      TEXT,
    content      TEXT,
    image        TEXT,
    category     TEXT,
    author       TEXT DEFAULT 'Admin',
    status       TEXT NOT NULL DEFAULT 'draft',
    published_at TEXT,
    created_at   TEXT NOT NULL,
    updated_at   TEXT NOT NULL
);

CREATE TABLE gallery (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    title      TEXT NOT NULL,
    image      TEXT NOT NULL,
    category   TEXT,
    sort_order INTEGER NOT NULL DEFAULT 0,
    is_active  INTEGER NOT NULL DEFAULT 1,
    created_at TEXT NOT NULL
);

CREATE TABLE faqs (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    question   TEXT NOT NULL,
    answer     TEXT NOT NULL,
    category   TEXT,
    sort_order INTEGER NOT NULL DEFAULT 0,
    is_active  INTEGER NOT NULL DEFAULT 1
);

CREATE TABLE testimonials (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    name       TEXT NOT NULL,
    role       TEXT,
    content    TEXT NOT NULL,
    rating     INTEGER NOT NULL DEFAULT 5,
    is_active  INTEGER NOT NULL DEFAULT 1,
    sort_order INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE messages (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    name       TEXT NOT NULL,
    email      TEXT,
    phone      TEXT,
    subject    TEXT,
    message    TEXT NOT NULL,
    status     TEXT NOT NULL DEFAULT 'new',
    created_at TEXT NOT NULL
);

CREATE TABLE activity_logs (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    admin_id   INTEGER,
    action     TEXT NOT NULL,
    details    TEXT,
    ip         TEXT,
    created_at TEXT NOT NULL
);

CREATE TABLE login_attempts (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    ip           TEXT NOT NULL,
    email        TEXT,
    success      INTEGER NOT NULL DEFAULT 0,
    attempted_at TEXT NOT NULL
);

CREATE INDEX idx_schedules_route ON schedules(route_id, is_active);
CREATE INDEX idx_bookings_date ON bookings(travel_date, status);
CREATE INDEX idx_bookings_code ON bookings(code);
CREATE INDEX idx_booking_seats_lookup ON booking_seats(schedule_id, travel_date);
CREATE INDEX idx_shipments_code ON shipments(tracking_code);
CREATE INDEX idx_payments_ref ON payments(reference_type, reference_id);
CREATE INDEX idx_posts_status ON posts(status, published_at);
CREATE INDEX idx_messages_status ON messages(status);
CREATE INDEX idx_login_attempts ON login_attempts(ip, attempted_at);

PRAGMA foreign_keys = ON;
