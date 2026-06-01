-- ============================================================
-- PoziFynda - Seed / Sample Data (MySQL / MariaDB - XAMPP)
-- ============================================================
-- Run schema.sql first before executing this file.
-- ============================================================

USE pozifynda;

-- ============================================================
-- USERS
-- ============================================================
-- password_hash values below are bcrypt hashes of: Password123!
-- Use these only for local dev/testing.

INSERT INTO users (id, email, password_hash, full_name, role, phone, is_active) VALUES
-- Admin
('00000000-0000-0000-0000-000000000001', 'admin@pozifynda.co.za',   '$2y$12$demoHashAdminAAAAAAAAuXkLz3V1nORK8mEqJlE0sYm1234567890', 'Sipho Dlamini',    'ADMIN',   '0821234567', 1),

-- Owners
('00000000-0000-0000-0000-000000000002', 'owner1@example.co.za',    '$2y$12$demoHashOwner1AAAAAuXkLz3V1nORK8mEqJlE0sYm1234567890', 'Thandi Nkosi',     'OWNER',   '0831234567', 1),
('00000000-0000-0000-0000-000000000003', 'owner2@example.co.za',    '$2y$12$demoHashOwner2AAAAAuXkLz3V1nORK8mEqJlE0sYm1234567890', 'Mandla Zulu',      'OWNER',   '0841234567', 1),
('00000000-0000-0000-0000-000000000004', 'owner3@example.co.za',    '$2y$12$demoHashOwner3AAAAAuXkLz3V1nORK8mEqJlE0sYm1234567890', 'Fatima Mokoena',   'OWNER',   '0851234567', 1),

-- Students
('00000000-0000-0000-0000-000000000005', 'student1@example.co.za',  '$2y$12$demoHashStud1AAAAAAuXkLz3V1nORK8mEqJlE0sYm1234567890', 'Lerato Khumalo',   'STUDENT', '0761234567', 1),
('00000000-0000-0000-0000-000000000006', 'student2@example.co.za',  '$2y$12$demoHashStud2AAAAAAuXkLz3V1nORK8mEqJlE0sYm1234567890', 'Ayanda Mthembu',   'STUDENT', '0771234567', 1),
('00000000-0000-0000-0000-000000000007', 'student3@example.co.za',  '$2y$12$demoHashStud3AAAAAAuXkLz3V1nORK8mEqJlE0sYm1234567890', 'Nokwanda Sithole', 'STUDENT', '0781234567', 1),
('00000000-0000-0000-0000-000000000008', 'student4@example.co.za',  '$2y$12$demoHashStud4AAAAAAuXkLz3V1nORK8mEqJlE0sYm1234567890', 'Kagiso Molefe',    'STUDENT', '0791234567', 0);

-- ============================================================
-- CAMPUSES
-- ============================================================

INSERT INTO campuses (id, name, city, latitude, longitude) VALUES
('10000000-0000-0000-0000-000000000001', 'University of Pretoria (Hatfield)',       'Pretoria',     -25.7545, 28.2314),
('10000000-0000-0000-0000-000000000002', 'Tshwane University of Technology (TUT)',  'Pretoria',     -25.7487, 28.1878),
('10000000-0000-0000-0000-000000000003', 'University of Johannesburg (Auckland)',   'Johannesburg', -26.1867, 28.0000),
('10000000-0000-0000-0000-000000000004', 'Wits University',                         'Johannesburg', -26.1929, 28.0305),
('10000000-0000-0000-0000-000000000005', 'UNISA (Muckleneuk)',                       'Pretoria',     -25.7764, 28.2114);

-- ============================================================
-- LISTINGS
-- ============================================================

INSERT INTO listings (id, owner_id, campus_id, name, address, description, price_monthly, available_rooms, nsfas_accredited, backup_power, verified, status, latitude, longitude, verified_at) VALUES
(
    '20000000-0000-0000-0000-000000000001',
    '00000000-0000-0000-0000-000000000002',
    '10000000-0000-0000-0000-000000000001',
    'Hatfield Gardens Student Residence',
    '12 Prospect St, Hatfield, Pretoria, 0083',
    'Modern student rooms with en-suite bathrooms. Walking distance to UP. Includes WiFi, DSTV, and weekly cleaning service.',
    4500, 3, 1, 1, 1, 'active',
    -25.7550, 28.2300,
    DATE_SUB(NOW(), INTERVAL 30 DAY)
),
(
    '20000000-0000-0000-0000-000000000002',
    '00000000-0000-0000-0000-000000000002',
    '10000000-0000-0000-0000-000000000001',
    'Brooklyn Commune',
    '45 Dey St, Brooklyn, Pretoria, 0181',
    'Spacious commune-style house with shared kitchen and living areas. Great community vibe. 10 min drive to UP.',
    3200, 1, 0, 0, 1, 'active',
    -25.7700, 28.2400,
    DATE_SUB(NOW(), INTERVAL 15 DAY)
),
(
    '20000000-0000-0000-0000-000000000003',
    '00000000-0000-0000-0000-000000000003',
    '10000000-0000-0000-0000-000000000002',
    'TUT Arcadia Lodge',
    '8 Johannes Ramokhoase St, Arcadia, Pretoria, 0007',
    'Budget-friendly accommodation near TUT Arcadia campus. Secure complex with 24h guards and laundry facilities.',
    2800, 5, 1, 0, 1, 'active',
    -25.7490, 28.1900,
    DATE_SUB(NOW(), INTERVAL 60 DAY)
),
(
    '20000000-0000-0000-0000-000000000004',
    '00000000-0000-0000-0000-000000000003',
    '10000000-0000-0000-0000-000000000002',
    'Sunnyside Student Flats',
    '23 Esselen St, Sunnyside, Pretoria, 0002',
    'Self-contained bachelor flats. Includes electricity and water. Close to TUT and Gautrain bus route.',
    3700, 2, 1, 1, 0, 'active',
    -25.7560, 28.2000,
    NULL
),
(
    '20000000-0000-0000-0000-000000000005',
    '00000000-0000-0000-0000-000000000004',
    '10000000-0000-0000-0000-000000000004',
    'Braamfontein Heights',
    '67 Juta St, Braamfontein, Johannesburg, 2001',
    'Premium student apartments near Wits. Rooftop study lounge, gym, and fibre internet. NSFAS accredited.',
    6000, 0, 1, 1, 1, 'active',
    -26.1915, 28.0310,
    DATE_SUB(NOW(), INTERVAL 45 DAY)
),
(
    '20000000-0000-0000-0000-000000000006',
    '00000000-0000-0000-0000-000000000004',
    '10000000-0000-0000-0000-000000000004',
    'Melville Student House',
    '3 Main Rd, Melville, Johannesburg, 2092',
    'Cozy rooms in a family home. Meals available on request. Quiet neighbourhood, 15 min to Wits.',
    3500, 1, 0, 0, 0, 'suspended',
    -26.1783, 28.0067,
    NULL
);

-- ============================================================
-- LISTING PHOTOS
-- ============================================================

INSERT INTO listing_photos (id, listing_id, url, sort_order) VALUES
('30000000-0000-0000-0000-000000000001', '20000000-0000-0000-0000-000000000001', 'https://cdn.pozifynda.co.za/listings/l1-exterior.jpg', 1),
('30000000-0000-0000-0000-000000000002', '20000000-0000-0000-0000-000000000001', 'https://cdn.pozifynda.co.za/listings/l1-room.jpg',     2),
('30000000-0000-0000-0000-000000000003', '20000000-0000-0000-0000-000000000001', 'https://cdn.pozifynda.co.za/listings/l1-bathroom.jpg', 3),

('30000000-0000-0000-0000-000000000004', '20000000-0000-0000-0000-000000000002', 'https://cdn.pozifynda.co.za/listings/l2-exterior.jpg', 1),
('30000000-0000-0000-0000-000000000005', '20000000-0000-0000-0000-000000000002', 'https://cdn.pozifynda.co.za/listings/l2-kitchen.jpg',  2),

('30000000-0000-0000-0000-000000000006', '20000000-0000-0000-0000-000000000003', 'https://cdn.pozifynda.co.za/listings/l3-exterior.jpg', 1),
('30000000-0000-0000-0000-000000000007', '20000000-0000-0000-0000-000000000003', 'https://cdn.pozifynda.co.za/listings/l3-room.jpg',     2),

('30000000-0000-0000-0000-000000000008', '20000000-0000-0000-0000-000000000005', 'https://cdn.pozifynda.co.za/listings/l5-exterior.jpg', 1),
('30000000-0000-0000-0000-000000000009', '20000000-0000-0000-0000-000000000005', 'https://cdn.pozifynda.co.za/listings/l5-lounge.jpg',   2),
('30000000-0000-0000-0000-000000000010', '20000000-0000-0000-0000-000000000005', 'https://cdn.pozifynda.co.za/listings/l5-gym.jpg',      3);

-- ============================================================
-- VERIFICATION REQUESTS
-- ============================================================

INSERT INTO verification_requests (id, listing_id, submitted_by, status, admin_id, notes, decided_at) VALUES
(
    '40000000-0000-0000-0000-000000000001',
    '20000000-0000-0000-0000-000000000001',
    '00000000-0000-0000-0000-000000000002',
    'approved',
    '00000000-0000-0000-0000-000000000001',
    'All documents in order. Municipal certificate and lease template verified.',
    DATE_SUB(NOW(), INTERVAL 29 DAY)
),
(
    '40000000-0000-0000-0000-000000000002',
    '20000000-0000-0000-0000-000000000002',
    '00000000-0000-0000-0000-000000000002',
    'approved',
    '00000000-0000-0000-0000-000000000001',
    'Verified via site inspection photos.',
    DATE_SUB(NOW(), INTERVAL 14 DAY)
),
(
    '40000000-0000-0000-0000-000000000003',
    '20000000-0000-0000-0000-000000000003',
    '00000000-0000-0000-0000-000000000003',
    'approved',
    '00000000-0000-0000-0000-000000000001',
    'NSFAS accreditation certificate confirmed.',
    DATE_SUB(NOW(), INTERVAL 59 DAY)
),
(
    '40000000-0000-0000-0000-000000000004',
    '20000000-0000-0000-0000-000000000004',
    '00000000-0000-0000-0000-000000000003',
    'pending',
    NULL,
    NULL,
    NULL
),
(
    '40000000-0000-0000-0000-000000000005',
    '20000000-0000-0000-0000-000000000005',
    '00000000-0000-0000-0000-000000000004',
    'approved',
    '00000000-0000-0000-0000-000000000001',
    'Premium listing. All documents verified. NSFAS accreditation confirmed.',
    DATE_SUB(NOW(), INTERVAL 44 DAY)
),
(
    '40000000-0000-0000-0000-000000000006',
    '20000000-0000-0000-0000-000000000006',
    '00000000-0000-0000-0000-000000000004',
    'rejected',
    '00000000-0000-0000-0000-000000000001',
    'Proof of ownership could not be confirmed. Owner asked to resubmit with title deed.',
    DATE_SUB(NOW(), INTERVAL 20 DAY)
);

-- ============================================================
-- ENQUIRIES
-- ============================================================

INSERT INTO enquiries (id, listing_id, student_id, owner_id, message, reply, status) VALUES
(
    '50000000-0000-0000-0000-000000000001',
    '20000000-0000-0000-0000-000000000001',
    '00000000-0000-0000-0000-000000000005',
    '00000000-0000-0000-0000-000000000002',
    'Hi, I am interested in renting a room for February. Do you accept NSFAS? When can I come for a viewing?',
    'Hello Lerato! Yes we do accept NSFAS. You are welcome to come for a viewing this Saturday between 10am and 1pm. Please confirm.',
    'replied'
),
(
    '50000000-0000-0000-0000-000000000002',
    '20000000-0000-0000-0000-000000000001',
    '00000000-0000-0000-0000-000000000006',
    '00000000-0000-0000-0000-000000000002',
    'Good day, is the room still available? I need a place from 1 March.',
    NULL,
    'new'
),
(
    '50000000-0000-0000-0000-000000000003',
    '20000000-0000-0000-0000-000000000003',
    '00000000-0000-0000-0000-000000000005',
    '00000000-0000-0000-0000-000000000003',
    'What utilities are included in the R2800 price? Is there parking?',
    'Water and refuse removal are included. Electricity is prepaid. We have one parking bay available at R300/month.',
    'replied'
),
(
    '50000000-0000-0000-0000-000000000004',
    '20000000-0000-0000-0000-000000000005',
    '00000000-0000-0000-0000-000000000007',
    '00000000-0000-0000-0000-000000000004',
    'Do you have any rooms opening in March? Also, is the gym free for tenants?',
    'Hi! We have two rooms becoming available on 1 March. The gym is free for all tenants. Come view anytime this week.',
    'closed'
);

-- ============================================================
-- FAVOURITES
-- ============================================================

INSERT INTO favourites (id, listing_id, student_id) VALUES
('60000000-0000-0000-0000-000000000001', '20000000-0000-0000-0000-000000000001', '00000000-0000-0000-0000-000000000005'),
('60000000-0000-0000-0000-000000000002', '20000000-0000-0000-0000-000000000003', '00000000-0000-0000-0000-000000000005'),
('60000000-0000-0000-0000-000000000003', '20000000-0000-0000-0000-000000000005', '00000000-0000-0000-0000-000000000005'),
('60000000-0000-0000-0000-000000000004', '20000000-0000-0000-0000-000000000001', '00000000-0000-0000-0000-000000000006'),
('60000000-0000-0000-0000-000000000005', '20000000-0000-0000-0000-000000000005', '00000000-0000-0000-0000-000000000007'),
('60000000-0000-0000-0000-000000000006', '20000000-0000-0000-0000-000000000002', '00000000-0000-0000-0000-000000000007');

-- ============================================================
-- REVIEWS
-- ============================================================

INSERT INTO reviews (id, listing_id, student_id, rating, comment) VALUES
(
    '70000000-0000-0000-0000-000000000001',
    '20000000-0000-0000-0000-000000000003',
    '00000000-0000-0000-0000-000000000005',
    4,
    'Great location and very affordable. The security is good. Only downside is slow hot water in the mornings.'
),
(
    '70000000-0000-0000-0000-000000000002',
    '20000000-0000-0000-0000-000000000005',
    '00000000-0000-0000-0000-000000000007',
    5,
    'Best student accommodation I have stayed in. Clean, modern, and management is very responsive. Highly recommend!'
),
(
    '70000000-0000-0000-0000-000000000003',
    '20000000-0000-0000-0000-000000000001',
    '00000000-0000-0000-0000-000000000006',
    3,
    'Decent place and close to campus. The WiFi can be slow during peak hours. Overall okay for the price.'
);

-- ============================================================
-- NOTIFICATIONS
-- ============================================================

INSERT INTO notifications (id, user_id, title, body, type, `read`) VALUES
(
    '80000000-0000-0000-0000-000000000001',
    '00000000-0000-0000-0000-000000000002',
    'New Enquiry Received',
    'Ayanda Mthembu has sent an enquiry about Hatfield Gardens Student Residence.',
    'enquiry_received', 0
),
(
    '80000000-0000-0000-0000-000000000002',
    '00000000-0000-0000-0000-000000000002',
    'Listing Verified',
    'Your listing "Hatfield Gardens Student Residence" has been verified and is now live.',
    'listing_verified', 1
),
(
    '80000000-0000-0000-0000-000000000003',
    '00000000-0000-0000-0000-000000000003',
    'Verification Pending',
    'Your verification request for "Sunnyside Student Flats" is under review.',
    'verification_update', 1
),
(
    '80000000-0000-0000-0000-000000000004',
    '00000000-0000-0000-0000-000000000004',
    'Listing Suspended',
    'Your listing "Melville Student House" has been suspended pending further review.',
    'listing_suspended', 0
),
(
    '80000000-0000-0000-0000-000000000005',
    '00000000-0000-0000-0000-000000000005',
    'Enquiry Replied',
    'Thandi Nkosi has replied to your enquiry about Hatfield Gardens Student Residence.',
    'enquiry_replied', 1
),
(
    '80000000-0000-0000-0000-000000000006',
    '00000000-0000-0000-0000-000000000005',
    'Enquiry Replied',
    'Mandla Zulu has replied to your enquiry about TUT Arcadia Lodge.',
    'enquiry_replied', 0
),
(
    '80000000-0000-0000-0000-000000000007',
    '00000000-0000-0000-0000-000000000007',
    'New Review Posted',
    'Your review for Braamfontein Heights has been published.',
    'review_published', 1
),
(
    '80000000-0000-0000-0000-000000000008',
    '00000000-0000-0000-0000-000000000001',
    'New Verification Request',
    'A new verification request has been submitted for "Sunnyside Student Flats".',
    'verification_request', 0
);
