CREATE TABLE IF NOT EXISTS rooms (
    id              BIGINT AUTO_INCREMENT PRIMARY KEY,
    name            TEXT NOT NULL,
    price_per_night DECIMAL(10, 2) NOT NULL
);
CREATE TABLE IF NOT EXISTS bookings (
    id         BIGINT AUTO_INCREMENT PRIMARY KEY,
    room_id    BIGINT NOT NULL,
    guest_name TEXT NOT NULL,
    check_in   DATE NOT NULL,
    check_out  DATE NOT NULL,
    -- MySQL 8 silently ignores REFERENCES written on the column itself
    FOREIGN KEY (room_id) REFERENCES rooms(id)
);
