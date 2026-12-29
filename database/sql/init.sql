
BEGIN;
SET LOCAL TIME ZONE 'Africa/Casablanca';


CREATE TABLE users (
    id            INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    display_name  VARCHAR(100) NOT NULL CHECK (btrim(display_name) <> ''),
    email         VARCHAR(254) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role          VARCHAR(10) NOT NULL DEFAULT 'member',
    registered_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    is_banned     BOOLEAN NOT NULL DEFAULT FALSE,
    is_active     BOOLEAN NOT NULL DEFAULT FALSE,

    CONSTRAINT valid_user_role CHECK (role IN ('member', 'admin')),
    CONSTRAINT valid_email CHECK (email ~ '^[^@[:space:]]+@[^@[:space:]]+[.][^@[:space:]]+$'),
    -- Basic format guard for PHP Argon2id and bcrypt hashes.
    CONSTRAINT valid_hash_format CHECK (
        length(password_hash) >= 60 AND
        (password_hash LIKE '$argon2id$%' OR password_hash LIKE '$2y$%')
    )
);

CREATE UNIQUE INDEX users_email_unique ON users (lower(email));

CREATE TABLE skills (
    id     INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name   VARCHAR(100) NOT NULL CHECK (btrim(name) <> ''),
    domain VARCHAR(80) NOT NULL CHECK (btrim(domain) <> '')
);

CREATE UNIQUE INDEX skills_name_unique ON skills (lower(btrim(name)));


CREATE TABLE workshops (
    id          INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    title       VARCHAR(150) NOT NULL CHECK (btrim(title) <> ''),
    description TEXT NOT NULL CHECK (btrim(description) <> ''),
    starts_at   TIMESTAMPTZ NOT NULL CHECK (isfinite(starts_at)),
    location    VARCHAR(150) NOT NULL CHECK (btrim(location) <> ''),
    capacity    INTEGER NOT NULL CHECK (capacity > 0),
    price       NUMERIC(10, 2) NOT NULL DEFAULT 0 CHECK (price >= 0 AND price <> 'NaN'),
    level       VARCHAR(15) NOT NULL DEFAULT 'beginner',
    host_id     INTEGER NOT NULL REFERENCES users(id) ON DELETE RESTRICT,

    CONSTRAINT valid_workshop_level CHECK (level IN ('beginner', 'intermediate', 'advanced'))
);

CREATE INDEX workshops_host_index ON workshops (host_id);
CREATE INDEX workshops_date_index ON workshops (starts_at);


CREATE TABLE workshop_skills (
    workshop_id INTEGER NOT NULL REFERENCES workshops(id) ON DELETE CASCADE,
    skill_id    INTEGER NOT NULL REFERENCES skills(id) ON DELETE CASCADE,
    PRIMARY KEY (workshop_id, skill_id)
);

CREATE INDEX workshop_skills_skill_index ON workshop_skills (skill_id);


CREATE FUNCTION check_workshop_date()
RETURNS TRIGGER LANGUAGE plpgsql AS $$
BEGIN
    IF TG_OP = 'UPDATE' AND NEW.starts_at = OLD.starts_at THEN
        RETURN NEW;
    END IF;

    IF NEW.starts_at <= clock_timestamp() THEN
        RAISE EXCEPTION 'The workshop must start in the future.'
            USING ERRCODE = '23514';
    END IF;
    RETURN NEW;
END;
$$;

CREATE TRIGGER workshop_future_date
BEFORE INSERT OR UPDATE OF starts_at ON workshops
FOR EACH ROW EXECUTE FUNCTION check_workshop_date();

CREATE FUNCTION check_workshop_has_skill()
RETURNS TRIGGER LANGUAGE plpgsql AS $$
DECLARE
    target_id INTEGER;
BEGIN
    IF TG_TABLE_NAME = 'workshops' THEN
        target_id := NEW.id;
    ELSE
        target_id := OLD.workshop_id;
    END IF;

    -- Lock the parent before counting links. A deleted workshop needs no check.
    PERFORM id FROM workshops WHERE id = target_id FOR NO KEY UPDATE;
    IF NOT FOUND THEN
        RETURN NULL;
    END IF;

    IF NOT EXISTS (SELECT 1 FROM workshop_skills WHERE workshop_id = target_id) THEN
        RAISE EXCEPTION 'Workshop % must have at least one skill.', target_id
            USING ERRCODE = '23514';
    END IF;
    RETURN NULL;
END;
$$;

CREATE CONSTRAINT TRIGGER workshop_needs_skill
AFTER INSERT OR UPDATE OF id ON workshops
DEFERRABLE INITIALLY DEFERRED
FOR EACH ROW EXECUTE FUNCTION check_workshop_has_skill();

CREATE CONSTRAINT TRIGGER workshop_keeps_skill
AFTER DELETE OR UPDATE OF workshop_id ON workshop_skills
DEFERRABLE INITIALLY DEFERRED
FOR EACH ROW EXECUTE FUNCTION check_workshop_has_skill();


INSERT INTO users (display_name, email, password_hash, role, registered_at, is_active) VALUES
    ('Nora El Fassi', 'nora@example.com',
     '$argon2id$v=19$m=65536,t=4,p=1$aWNjQUJMNGV4MkY5MzRMNA$VVl13FNeUozmVzSKR/ms//h2yfqB4VUFzrwcZZsWGqA', 'admin',  CURRENT_TIMESTAMP - INTERVAL '120 days', TRUE),
    ('Salma Amrani', 'salma@example.com',
     '$argon2id$v=19$m=65536,t=4,p=1$RGZjcXMzWFJjLkVxRDBUcA$I3HvLZND/TMBBFlsYCk9Zx/C44c2ypLMNQqJ3Ri5/qQ', 'member', CURRENT_TIMESTAMP - INTERVAL '90 days', TRUE),
    ('Youssef Bennis', 'youssef@example.com',
     '$argon2id$v=19$m=65536,t=4,p=1$Zy5wOE5GaDJ5dDguU3BpaA$A2GRUaMKl3pRa8qQpNZhEuTtm9p6qfNafjZTRTeUdLU', 'member', CURRENT_TIMESTAMP - INTERVAL '75 days', TRUE),
    ('Lina Idrissi', 'lina@example.com',
     '$argon2id$v=19$m=65536,t=4,p=1$bnp0VFVWWmpsRHpXc25Vaw$4kNltuupxuYbtFQb+uSi9PHLubSpR4OwJZqV9Vy7N/E', 'member', CURRENT_TIMESTAMP - INTERVAL '62 days', TRUE),
    ('Amine Alaoui', 'amine@example.com',
     '$argon2id$v=19$m=65536,t=4,p=1$ZjhPWk1oZ0lWNTVaUnBnQQ$Jf2N6wFF3lk/RYI2NcjeeBnxXy3UaRsVzrWZRFaTpFk', 'member', CURRENT_TIMESTAMP - INTERVAL '46 days', TRUE),
    ('Hana Mansouri', 'hana@example.com',
     '$argon2id$v=19$m=65536,t=4,p=1$WHdZMTRJVHNiTEdTbXgzeA$XuD6Se8qjuvgqUGNZhEoSNFMJm/pTciurllqU/kAlV8', 'member', CURRENT_TIMESTAMP - INTERVAL '20 days', TRUE);


INSERT INTO users (display_name, email, password_hash) VALUES
    ('Omar Naji', 'omar@example.com', '$argon2id$v=19$m=65536,t=4,p=1$TTJFWWNZTFozY29YNktGdw$iv9KJU0FsK9x+MEkUgWCwN3Hh833yXGs0ck7V36Et/0');

INSERT INTO skills (name, domain) VALUES
    ('Bread making',           'Cooking'),        -- 1
    ('Moroccan cooking',       'Cooking'),        -- 2
    ('Food photography',      'Photography'),    -- 3
    ('Smartphone photography','Photography'),    -- 4
    ('Bicycle repair',        'Repair'),         -- 5
    ('Hand tools',            'Repair'),         -- 6
    ('Soldering',             'Repair'),         -- 7
    ('Electronics',           'Technology'),     -- 8
    ('English conversation',  'Languages'),      -- 9
    ('Public speaking',       'Communication'),  -- 10
    ('Urban gardening',       'Gardening'),      -- 11
    ('Composting',            'Gardening'),      -- 12
    ('Spreadsheets',          'Digital skills'), -- 13
    ('Watercolor painting',   'Art');            -- 14


INSERT INTO workshops (title, description, starts_at, location, capacity, price, level, host_id) VALUES
    -- 1
    ('Bake Moroccan flatbread', 'Mix, knead and bake a round loaf to take home.',
     CURRENT_DATE + 2 + TIME '10:00', 'Community Kitchen', 10, 25.00, 'beginner', 2),
    -- 2
    ('Cook and photograph a tagine', 'Prepare a vegetable tagine and photograph the finished dish.',
     CURRENT_DATE + 3 + TIME '11:00', 'Community Kitchen', 12, 35.00, 'intermediate', 2),
    -- 3
    ('Master layered msemen', 'Practice folding and cooking thin layers on a griddle.',
     CURRENT_DATE + 5 + TIME '09:30', 'Community Kitchen', 8, 15.00, 'advanced', 2),
    -- 4
    ('Fix a flat bicycle tire', 'Remove a wheel, patch the inner tube and refit the tire.',
     CURRENT_DATE + 6 + TIME '15:00', 'Bike Workshop', 14, 0.00, 'beginner', 3),
    -- 5
    ('Adjust bicycle brakes', 'Align the pads and set the cable tension on a practice bike.',
     CURRENT_DATE + 7 + TIME '16:00', 'Bike Workshop', 10, 10.00, 'intermediate', 3),
    -- 6
    ('Repair a battery-powered lamp', 'Identify a loose connection and solder a replacement wire.',
     CURRENT_DATE + 8 + TIME '14:30', 'Repair Lab', 8, 25.00, 'advanced', 3),
    -- 7
    ('Phone photography at the market', 'Frame colorful food stalls using a smartphone camera.',
     CURRENT_DATE + 9 + TIME '09:00', 'Market Entrance', 16, 0.00, 'beginner', 4),
    -- 8
    ('Food portraits in natural light', 'Use a window and a reflector to photograph a plate of fruit.',
     CURRENT_DATE + 10 + TIME '11:30', 'Photo Studio', 12, 20.00, 'intermediate', 4),
    -- 9
    ('Build a household budget', 'Use spreadsheet formulas to track weekly expenses.',
     CURRENT_DATE + 11 + TIME '17:00', 'Computer Room', 14, 0.00, 'beginner', 4),
    -- 10
    ('Present your neighborhood in English', 'Prepare a short talk about a favorite local place.',
     CURRENT_DATE + 12 + TIME '18:00', 'Library Hall', 18, 0.00, 'intermediate', 5),
    -- 11
    ('English conversation cafe', 'Practice greetings and everyday questions in pairs.',
     CURRENT_DATE + 14 + TIME '17:30', 'Reading Room', 10, 10.00, 'beginner', 5),
    -- 12
    ('Start a balcony garden', 'Plant herbs in pots and enrich the soil with homemade compost.',
     CURRENT_DATE + 15 + TIME '10:30', 'Community Garden', 15, 0.00, 'beginner', 6),
    -- 13
    ('Build a wooden planter', 'Measure and assemble a small planter for a balcony.',
     CURRENT_DATE + 18 + TIME '15:30', 'Community Garden', 10, 15.00, 'intermediate', 6);


INSERT INTO workshop_skills (workshop_id, skill_id) VALUES
    (1, 1), (1, 2),
    (2, 2), (2, 3),
    (3, 1), (3, 2),
    (4, 5), (4, 6),
    (5, 5), (5, 6),
    (6, 6), (6, 7), (6, 8),
    (7, 3), (7, 4),
    (8, 3), (8, 4),
    (9, 13),
    (10, 9), (10, 10),
    (11, 9),
    (12, 11), (12, 12),
    (13, 6), (13, 11);

COMMIT;