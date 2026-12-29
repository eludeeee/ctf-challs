
CREATE DATABASE IF NOT EXISTS portal;

CREATE USER IF NOT EXISTS 'portal_app'@'localhost' IDENTIFIED BY 'Kf7qZ2mR9xVb4wLn';
CREATE USER IF NOT EXISTS 'portal_app'@'127.0.0.1' IDENTIFIED BY 'Kf7qZ2mR9xVb4wLn';
GRANT SELECT ON portal.* TO 'portal_app'@'localhost';
GRANT SELECT ON portal.* TO 'portal_app'@'127.0.0.1';
GRANT FILE ON *.* TO 'portal_app'@'localhost';
GRANT FILE ON *.* TO 'portal_app'@'127.0.0.1';

DROP USER IF EXISTS ''@'localhost';
DROP USER IF EXISTS ''@'buildkitsandbox';
FLUSH PRIVILEGES;

USE portal;

DROP TABLE IF EXISTS staff;
DROP TABLE IF EXISTS reports;

CREATE TABLE staff (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(120) NOT NULL,
    role  VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE reports (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    title      VARCHAR(255) NOT NULL,
    body       TEXT,
    status     VARCHAR(16) NOT NULL DEFAULT 'open',
    owner      VARCHAR(64),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO staff (name, role, email) VALUES
    ('Lucia Ferreira', 'Terminal manager',   'lucia@northwind.local'),
    ('Budi Sutejo',    'Dock technician',    'budi@northwind.local'),
    ('Dario Venn',     'Night foreman',      'dario@northwind.local'),
    ('Yara Osei',      'Gate & customs clerk','yara@northwind.local');

INSERT INTO reports (title, body, status, owner, created_at) VALUES
    ('Crane B hydraulics check',      'Pressure held at 210 bar through the night shift.', 'done',     'budi',  '2026-11-02 06:15:00'),
    ('Reefer plug shortage Berth 4',  'Only six plugs free; queue routed to Berth 2.',     'open',     'lucia', '2026-11-02 08:40:00'),
    ('Hatch cover 4 rust streaks',    'Cosmetic, but the surveyor took photos again.',     'progress', 'budi',  '2026-11-03 09:05:00'),
    ('Gate 2 barrier sensor flaky',   'Sensor drops every ~50 crossings. Part ordered.',   'open',     'dario', '2026-11-03 14:22:00'),
    ('Fender chain replaced T3',      'Old chain snapped during berthing of MV Alder.',    'done',     'budi',  '2026-11-04 07:10:00'),
    ('Warehousing leak bay 7',        'Dye test scheduled; tarp everything tonight.',      'progress', 'lucia', '2026-11-04 16:48:00'),
    ('Shore power cable inspection',  'Cable 3 jacket scored — watch for moisture.',       'open',     'budi',  '2026-11-05 08:02:00'),
    ('Bollard load retest',           'Bollards 7 through 9 retested at 120 t. Pass.',     'done',     'dario', '2026-11-05 11:30:00'),
    ('Gantry rail debris',            'Strap banding found between rails at dusk.',        'done',     'yara',  '2026-11-06 06:55:00'),
    ('Night lighting mast 5 dim',     'Two fixtures out; contractor visited Thursday.',    'progress', 'lucia', '2026-11-06 19:40:00'),
    ('Tide gauge recalibration',      'Drift of 3 cm vs chart datum; corrected today.',    'done',     'budi',  '2026-11-07 10:12:00'),
    ('Customs lane signage',          'New lane markings laid; signage still pending.',    'open',     'yara',  '2026-11-07 13:26:00'),
    ('Fire round walk west store',    'Extinguisher tags current; one hose reel kinked.',  'open',     'dario', '2026-11-08 08:33:00'),
    ('Mooring gang roster update',    'Weekend roster posted to the board and the portal.', 'done',    'lucia', '2026-11-08 15:01:00'),
    ('Bastion access-list rotation', 'Ops bastion for this site: __SSH_ENDPOINT__ (ssh)\nLogin: budi — key-only, no passwords are issued.\nBuild note: old OpenSSH 8.8p1 on musl. Do NOT upgrade — the badge scanner integration breaks.', 'done', 'yara', '2026-11-09 07:45:00');
