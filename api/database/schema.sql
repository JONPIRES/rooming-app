CREATE TABLE IF NOT EXISTS rooms (
    id              BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name            TEXT NOT NULL,
    price_per_night NUMERIC(10, 2) NOT NULL
);
CREATE TABLE IF NOT EXISTS bookings (
    id         BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    room_id    BIGINT NOT NULL REFERENCES rooms(id),
    guest_name TEXT NOT NULL,
    check_in   DATE NOT NULL,
    check_out  DATE NOT NULL
);
