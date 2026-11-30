-- =============================================================================
-- Digital Teenz Academy — SEO Management Module Schema (SQLite)
-- =============================================================================

CREATE TABLE IF NOT EXISTS seo_global_settings (
    id                       INTEGER PRIMARY KEY AUTOINCREMENT,
    website_name             VARCHAR(255) NOT NULL DEFAULT 'Digital Teenz Academy',
    website_title            VARCHAR(255) NOT NULL DEFAULT 'Digital Teenz Academy — Digital Marketing & Career Training',
    default_meta_description TEXT         DEFAULT NULL,
    default_meta_keywords    TEXT         DEFAULT NULL,
    canonical_url            VARCHAR(500) DEFAULT NULL,
    default_og_image         TEXT         DEFAULT NULL,
    default_robots           VARCHAR(100) NOT NULL DEFAULT 'index, follow',
    gsc_verification_code    VARCHAR(255) DEFAULT NULL,
    ga4_measurement_id       VARCHAR(100) DEFAULT NULL,
    gtm_id                   VARCHAR(100) DEFAULT NULL,
    favicon_url              TEXT         DEFAULT NULL,
    created_at               DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at               DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS seo_page_metadata (
    id                      INTEGER PRIMARY KEY AUTOINCREMENT,
    page_name               VARCHAR(255) NOT NULL,
    page_url                VARCHAR(255) NOT NULL UNIQUE,
    seo_title               VARCHAR(255) DEFAULT NULL,
    meta_description        TEXT         DEFAULT NULL,
    meta_keywords           TEXT         DEFAULT NULL,
    focus_keyword           VARCHAR(255) DEFAULT NULL,
    secondary_keywords      TEXT         DEFAULT NULL,
    canonical_url           VARCHAR(500) DEFAULT NULL,
    meta_robots             VARCHAR(100) NOT NULL DEFAULT 'index, follow',
    og_title                VARCHAR(255) DEFAULT NULL,
    og_description          TEXT         DEFAULT NULL,
    og_image                TEXT         DEFAULT NULL,
    twitter_title           VARCHAR(255) DEFAULT NULL,
    twitter_description     TEXT         DEFAULT NULL,
    twitter_image           TEXT         DEFAULT NULL,
    custom_header_scripts   TEXT         DEFAULT NULL,
    seo_score               INTEGER      NOT NULL DEFAULT 0,
    status                  VARCHAR(30)  NOT NULL DEFAULT 'active',
    include_in_sitemap      INTEGER      NOT NULL DEFAULT 1,
    sitemap_priority        VARCHAR(10)  NOT NULL DEFAULT '0.8',
    sitemap_changefreq      VARCHAR(20)  NOT NULL DEFAULT 'weekly',
    created_at              DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at              DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_seo_pages_url ON seo_page_metadata (page_url);
CREATE INDEX IF NOT EXISTS idx_seo_pages_status ON seo_page_metadata (status);

CREATE TABLE IF NOT EXISTS seo_audit_reports (
    id                  INTEGER PRIMARY KEY AUTOINCREMENT,
    total_pages         INTEGER NOT NULL DEFAULT 0,
    total_issues        INTEGER NOT NULL DEFAULT 0,
    critical_count      INTEGER NOT NULL DEFAULT 0,
    warning_count       INTEGER NOT NULL DEFAULT 0,
    info_count          INTEGER NOT NULL DEFAULT 0,
    average_score       INTEGER NOT NULL DEFAULT 0,
    health_percentage   INTEGER NOT NULL DEFAULT 0,
    created_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS seo_audit_issues (
    id                  INTEGER PRIMARY KEY AUTOINCREMENT,
    report_id           INTEGER NOT NULL REFERENCES seo_audit_reports(id) ON DELETE CASCADE,
    page_id             INTEGER DEFAULT NULL REFERENCES seo_page_metadata(id) ON DELETE SET NULL,
    affected_page       VARCHAR(255) NOT NULL,
    issue_name          VARCHAR(255) NOT NULL,
    severity            VARCHAR(20)  NOT NULL DEFAULT 'Warning',
    description         TEXT         NOT NULL,
    suggested_solution  TEXT         NOT NULL,
    status              VARCHAR(20)  NOT NULL DEFAULT 'open',
    created_at          DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_seo_issues_report ON seo_audit_issues (report_id);
CREATE INDEX IF NOT EXISTS idx_seo_issues_severity ON seo_audit_issues (severity);
CREATE INDEX IF NOT EXISTS idx_seo_issues_status ON seo_audit_issues (status);

CREATE TABLE IF NOT EXISTS seo_sitemaps (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    sitemap_url     VARCHAR(500) NOT NULL DEFAULT '/sitemap.xml',
    total_urls      INTEGER      NOT NULL DEFAULT 0,
    xml_content     TEXT         DEFAULT NULL,
    last_generated  DATETIME     DEFAULT NULL,
    status          VARCHAR(20)  NOT NULL DEFAULT 'active',
    created_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS seo_robots_settings (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    content     TEXT        NOT NULL,
    status      VARCHAR(20) NOT NULL DEFAULT 'active',
    created_at  DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS seo_schema_markup (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    name        VARCHAR(255) NOT NULL,
    schema_type VARCHAR(100) NOT NULL,
    page_url    VARCHAR(255) NOT NULL DEFAULT '*',
    json_ld     TEXT         NOT NULL,
    is_enabled  INTEGER      NOT NULL DEFAULT 1,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_seo_schema_page ON seo_schema_markup (page_url);

CREATE TABLE IF NOT EXISTS seo_image_metadata (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    image_name      VARCHAR(255) NOT NULL,
    image_url       TEXT         NOT NULL UNIQUE,
    alt_text        VARCHAR(500) DEFAULT NULL,
    title_attr      VARCHAR(500) DEFAULT NULL,
    file_size_bytes INTEGER      NOT NULL DEFAULT 0,
    associated_page VARCHAR(255) NOT NULL DEFAULT '/',
    status          VARCHAR(20)  NOT NULL DEFAULT 'ok',
    created_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_seo_images_page ON seo_image_metadata (associated_page);

CREATE TABLE IF NOT EXISTS seo_redirects (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    old_url         VARCHAR(500) NOT NULL UNIQUE,
    new_url         VARCHAR(500) NOT NULL,
    redirect_type   INTEGER      NOT NULL DEFAULT 301,
    status          VARCHAR(20)  NOT NULL DEFAULT 'active',
    created_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_seo_redirects_old ON seo_redirects (old_url);

CREATE TABLE IF NOT EXISTS seo_google_integrations (
    id                      INTEGER PRIMARY KEY AUTOINCREMENT,
    gsc_property_url        VARCHAR(500) DEFAULT NULL,
    gsc_verification_code   VARCHAR(255) DEFAULT NULL,
    ga4_measurement_id      VARCHAR(100) DEFAULT NULL,
    gtm_id                  VARCHAR(100) DEFAULT NULL,
    oauth_client_id         VARCHAR(500) DEFAULT NULL,
    oauth_client_secret     VARCHAR(500) DEFAULT NULL,
    oauth_refresh_token     TEXT         DEFAULT NULL,
    connection_status       VARCHAR(30)  NOT NULL DEFAULT 'disconnected',
    last_synced_at          DATETIME     DEFAULT NULL,
    created_at              DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at              DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS seo_audit_history (
    id                  INTEGER PRIMARY KEY AUTOINCREMENT,
    report_id           INTEGER NOT NULL REFERENCES seo_audit_reports(id) ON DELETE CASCADE,
    action_summary      VARCHAR(255) NOT NULL,
    average_score       INTEGER      NOT NULL DEFAULT 0,
    total_issues        INTEGER      NOT NULL DEFAULT 0,
    created_at          DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS seo_homepage_sections (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    section_key     VARCHAR(60)  NOT NULL UNIQUE,
    section_label   VARCHAR(120) NOT NULL,
    sort_order      INTEGER      NOT NULL DEFAULT 0,
    is_enabled      INTEGER      NOT NULL DEFAULT 1,
    updated_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
);
