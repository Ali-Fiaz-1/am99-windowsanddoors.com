-- AM99 admin dashboard, phase 1. Safe to run more than once. Run by tools/set-admin.php.

-- Exactly one account: the CHECK and primary key allow only id = 1.
CREATE TABLE IF NOT EXISTS admin_user (
  id            TINYINT UNSIGNED NOT NULL DEFAULT 1,
  username      VARCHAR(60)  NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  updated_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT only_one_admin CHECK (id = 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Wrong-password counters, one row per IP and one per username tried. Times are Unix seconds.
CREATE TABLE IF NOT EXISTS login_attempts (
  k            CHAR(64)          NOT NULL,
  tries        SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  last_try     INT UNSIGNED      NOT NULL DEFAULT 0,
  locked_until INT UNSIGNED      NOT NULL DEFAULT 0,
  PRIMARY KEY (k)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS activity (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  action     VARCHAR(60)  NOT NULL,
  detail     VARCHAR(255) NULL,
  ip         VARCHAR(45)  NULL,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Phase 2a: one row per public URL. "path" is '' for the home page, e.g. 'about-us/'.
-- The columns hold the PUBLISHED values; "draft" holds unpublished edits as JSON.
CREATE TABLE IF NOT EXISTS pages (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  path            VARCHAR(190) NOT NULL,
  type            VARCHAR(20)  NOT NULL,
  h1              VARCHAR(200) NOT NULL,
  seo_title       VARCHAR(200) NOT NULL,
  meta_desc       VARCHAR(400) NOT NULL,
  canonical       VARCHAR(300) NOT NULL DEFAULT '',
  noindex         TINYINT(1)   NOT NULL DEFAULT 0,
  nofollow        TINYINT(1)   NOT NULL DEFAULT 0,
  in_sitemap      TINYINT(1)   NOT NULL DEFAULT 1,
  focus_keyword   VARCHAR(120) NOT NULL DEFAULT '',
  og_title        VARCHAR(200) NOT NULL DEFAULT '',
  og_desc         VARCHAR(400) NOT NULL DEFAULT '',
  og_image        VARCHAR(300) NOT NULL DEFAULT '',
  draft           MEDIUMTEXT   NULL,
  updated_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_path (path)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A copy of the published values before each publish, for restore.
CREATE TABLE IF NOT EXISTS revisions (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  page_id    INT UNSIGNED NOT NULL,
  data       MEDIUMTEXT   NOT NULL,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_page (page_id, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Phase 2b: page sections (JSON) and whether a page is live. (MariaDB syntax, as on Hostinger.)
ALTER TABLE pages ADD COLUMN IF NOT EXISTS body MEDIUMTEXT NULL;
ALTER TABLE pages ADD COLUMN IF NOT EXISTS status VARCHAR(10) NOT NULL DEFAULT 'published';

-- Phase 2d: public address (when changed), scheduling, and redirects. "path" stays the fixed internal key.
ALTER TABLE pages ADD COLUMN IF NOT EXISTS url_path VARCHAR(190) NULL;
ALTER TABLE pages ADD COLUMN IF NOT EXISTS publish_at INT UNSIGNED NULL;

-- to_path is the internal key of the target page. owner_path is the trashed page that made the rule.
CREATE TABLE IF NOT EXISTS redirects (
  from_path  VARCHAR(190) NOT NULL,
  to_path    VARCHAR(190) NOT NULL DEFAULT '',
  code       SMALLINT UNSIGNED NOT NULL DEFAULT 301,
  owner_path VARCHAR(190) NULL,
  PRIMARY KEY (from_path)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Phase 3a: shared content. prev holds the value before the last save.
CREATE TABLE IF NOT EXISTS settings (
  k    VARCHAR(40) NOT NULL,
  v    MEDIUMTEXT  NULL,
  prev MEDIUMTEXT  NULL,
  PRIMARY KEY (k)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Phase 5: enquiries (same table the quote form already writes to). Statuses are new, contacted, closed.
CREATE TABLE IF NOT EXISTS enquiries (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name        VARCHAR(120)  NOT NULL,
  phone       VARCHAR(30)   NOT NULL,
  email       VARCHAR(160)  NULL,
  service     VARCHAR(120)  NULL,
  message     TEXT          NULL,
  source      VARCHAR(40)   NOT NULL DEFAULT 'website',
  status      VARCHAR(12)   NOT NULL DEFAULT 'new',
  ip          VARCHAR(45)   NULL,
  user_agent  VARCHAR(255)  NULL,
  created_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_created (created_at),
  KEY idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
ALTER TABLE enquiries MODIFY status VARCHAR(12) NOT NULL DEFAULT 'new';
UPDATE enquiries SET status = 'closed' WHERE status IN ('quoted', 'won', 'lost');
