-- Run once on an existing AlexBC database after deploying the images/uploads tree.
-- Legacy assets are mirrored under images/uploads/ with the same relative folders.
START TRANSACTION;

UPDATE categories SET image=CONCAT('images/uploads/',SUBSTRING(image,8))
 WHERE image LIKE 'images/%' AND image NOT LIKE 'images/uploads/%';
UPDATE products SET image=CONCAT('images/uploads/',SUBSTRING(image,8))
 WHERE image LIKE 'images/%' AND image NOT LIKE 'images/uploads/%';
UPDATE clients SET image=CONCAT('images/uploads/',SUBSTRING(image,8))
 WHERE image LIKE 'images/%' AND image NOT LIKE 'images/uploads/%';
UPDATE team_members SET image=CONCAT('images/uploads/',SUBSTRING(image,8))
 WHERE image LIKE 'images/%' AND image NOT LIKE 'images/uploads/%';
UPDATE page_sections SET image=CONCAT('images/uploads/',SUBSTRING(image,8))
 WHERE image LIKE 'images/%' AND image NOT LIKE 'images/uploads/%';

-- Remove the literal PHP template row if an earlier legacy import captured it as a client.
DELETE FROM clients WHERE name LIKE '%alex_site_h(%' AND image LIKE '%alex_site_h(%';

COMMIT;
