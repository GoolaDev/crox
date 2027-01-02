/* Change DB_NAME and DB_TABLE_URLS to the ones from config.php */

/* MySQL 8.0+ and MariaDB 11.4.5+*/
CREATE DATABASE DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_as_cs;

ALTER DATABASE DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_as_cs;

/* MariaDB */
CREATE DATABASE DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_bin; /*  utf8mb4_uca1400_nopad_as_cs */

ALTER DATABASE DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_bin; /* utf8mb4_uca1400_nopad_as_cs */

/* PostgreSQL 15+*/
CREATE DATABASE DB_NAME
    ENCODING 'UTF8'
    LOCALE_PROVIDER icu
    ICU_LOCALE 'und-u-ks-level3'
    TEMPLATE template0;

ALTER DATABASE DB_NAME
    SET LOCALE_PROVIDER = icu;

ALTER DATABASE DB_NAME
    SET ICU_LOCALE = 'und-u-ks-level3';

/* ------- MySQL,MAriaDB ------- */
CREATE TABLE DB_NAME.DB_TABLE_URLS
(
    
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, /* 8 BYTES */
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, /* 8 BYTES */
    hit_count BIGINT UNSIGNED NOT NULL DEFAULT 0,           /* 8 BYTES */
    alias VARCHAR(15) NOT NULL UNIQUE,                      /* 15 BYTES */
    original_url TEXT NOT NULL, /* Base64ed URL */          /* B64ENCODEDURLSIZE = 3*1024 */
    passwordhash VARCHAR(64) NOT NULL                       /* 64 BYTES */
    
);

/* ------ PostgreSQL ------ */

CREATE TABLE public.DB_TABLE_URLS ( /* Worst case, sizes are same as for MySQL,MAriaDB */
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY, 
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    hit_count BIGINT NOT NULL DEFAULT 0 CHECK (hit_count >= 0),
    alias VARCHAR(15) NOT NULL UNIQUE,
    original_url TEXT NOT NULL,
    passwordhash VARCHAR(64) NOT NULL
);
