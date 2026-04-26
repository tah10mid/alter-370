-- ============================================================
-- ThesisFinder schema
-- Source: normalization_schema-_feedback.pdf (authoritative)
--         + EER-FINAL.pdf for semantics (User → Student/Teacher
--         disjoint specialization)
--         + Schema-Final.pdf for student_join_project keys.
-- Charset: utf8mb4
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS sends_receives;
DROP TABLE IF EXISTS message;
DROP TABLE IF EXISTS team_request_status;
DROP TABLE IF EXISTS team_request;
DROP TABLE IF EXISTS student_join_project;
DROP TABLE IF EXISTS project_status;
DROP TABLE IF EXISTS work;
DROP TABLE IF EXISTS teacher_thesis_slot;
DROP TABLE IF EXISTS teacher_thesis_interest;
DROP TABLE IF EXISTS teacher_project_interest;
DROP TABLE IF EXISTS user_thesis_interest;
DROP TABLE IF EXISTS user_project_skill;
DROP TABLE IF EXISTS user_project_interest;
DROP TABLE IF EXISTS user_previous_work;
DROP TABLE IF EXISTS teacher;
DROP TABLE IF EXISTS student;
DROP TABLE IF EXISTS user;

SET FOREIGN_KEY_CHECKS = 1;

-- ----------------------------------------------------------
-- USER (supertype)
-- ----------------------------------------------------------
CREATE TABLE user (
  id                  INT UNSIGNED NOT NULL AUTO_INCREMENT,
  email               VARCHAR(160) NOT NULL,
  password            VARCHAR(255) NOT NULL,         -- bcrypt hash
  full_name           VARCHAR(120) NOT NULL,
  email_verified      TINYINT(1)   NOT NULL DEFAULT 0,
  verification_token  VARCHAR(64)  DEFAULT NULL,
  failed_logins       INT UNSIGNED NOT NULL DEFAULT 0,
  locked_until        DATETIME     DEFAULT NULL,
  created_at          DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uniq_email (email),
  KEY idx_verification_token (verification_token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- STUDENT (subtype)
-- ----------------------------------------------------------
CREATE TABLE student (
  user_id                     INT UNSIGNED NOT NULL,
  student_id                  VARCHAR(40)  NOT NULL,
  cgpa                        DECIMAL(3,2) DEFAULT NULL,
  preferable_coding_language  VARCHAR(60)  DEFAULT NULL,
  thesis_starting_time        VARCHAR(60)  DEFAULT NULL,
  project_starting_time       VARCHAR(60)  DEFAULT NULL,
  dept                        VARCHAR(80)  NOT NULL,
  semester                    VARCHAR(40)  DEFAULT NULL,
  undergrad_flag              TINYINT(1)   NOT NULL DEFAULT 0,
  postgrad_flag               TINYINT(1)   NOT NULL DEFAULT 0,
  PRIMARY KEY (user_id),
  UNIQUE KEY uniq_student_id (student_id),
  CONSTRAINT fk_student_user FOREIGN KEY (user_id)
    REFERENCES user (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- TEACHER (subtype)
-- ----------------------------------------------------------
CREATE TABLE teacher (
  user_id           INT UNSIGNED NOT NULL,
  consultation_time VARCHAR(160) DEFAULT NULL,
  dept              VARCHAR(80)  NOT NULL,
  PRIMARY KEY (user_id),
  CONSTRAINT fk_teacher_user FOREIGN KEY (user_id)
    REFERENCES user (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- Multi-valued attributes on User
-- (composite PKs, ON DELETE CASCADE)
-- ----------------------------------------------------------
CREATE TABLE user_previous_work (
  user_id        INT UNSIGNED NOT NULL,
  previous_work  VARCHAR(255) NOT NULL,
  PRIMARY KEY (user_id, previous_work),
  CONSTRAINT fk_upw_user FOREIGN KEY (user_id)
    REFERENCES user (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE user_project_interest (
  user_id          INT UNSIGNED NOT NULL,
  project_interest VARCHAR(120) NOT NULL,
  PRIMARY KEY (user_id, project_interest),
  CONSTRAINT fk_upi_user FOREIGN KEY (user_id)
    REFERENCES user (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE user_project_skill (
  user_id INT UNSIGNED NOT NULL,
  skill   VARCHAR(120) NOT NULL,
  PRIMARY KEY (user_id, skill),
  CONSTRAINT fk_ups_user FOREIGN KEY (user_id)
    REFERENCES user (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE user_thesis_interest (
  user_id         INT UNSIGNED NOT NULL,
  thesis_interest VARCHAR(120) NOT NULL,
  PRIMARY KEY (user_id, thesis_interest),
  CONSTRAINT fk_uti_user FOREIGN KEY (user_id)
    REFERENCES user (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- Multi-valued attributes on Teacher
-- (`id` here is the teacher's user_id)
-- ----------------------------------------------------------
CREATE TABLE teacher_project_interest (
  id               INT UNSIGNED NOT NULL,
  project_interest VARCHAR(120) NOT NULL,
  PRIMARY KEY (id, project_interest),
  CONSTRAINT fk_tpi_teacher FOREIGN KEY (id)
    REFERENCES teacher (user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE teacher_thesis_interest (
  id              INT UNSIGNED NOT NULL,
  thesis_interest VARCHAR(120) NOT NULL,
  PRIMARY KEY (id, thesis_interest),
  CONSTRAINT fk_tti_teacher FOREIGN KEY (id)
    REFERENCES teacher (user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE teacher_thesis_slot (
  id          INT UNSIGNED NOT NULL,
  thesis_slot VARCHAR(160) NOT NULL,
  PRIMARY KEY (id, thesis_slot),
  CONSTRAINT fk_tts_teacher FOREIGN KEY (id)
    REFERENCES teacher (user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- WORK (the table is named `work` in the normalized schema —
-- it represents both Project and Thesis via thesis_flag /
-- project_flag, per the disjoint specialization in the EER).
-- ----------------------------------------------------------
CREATE TABLE work (
  project_id     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  title          VARCHAR(200) NOT NULL,
  description    TEXT         NOT NULL,
  owner_id       INT UNSIGNED NOT NULL,
  supervisor_id  INT UNSIGNED DEFAULT NULL,
  thesis_flag    TINYINT(1)   NOT NULL DEFAULT 0,
  project_flag   TINYINT(1)   NOT NULL DEFAULT 0,
  dept           VARCHAR(80)  DEFAULT NULL,
  open_slots     INT UNSIGNED NOT NULL DEFAULT 1,
  start_at       VARCHAR(60)  DEFAULT NULL,
  created_at     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (project_id),
  KEY idx_owner (owner_id),
  KEY idx_supervisor (supervisor_id),
  CONSTRAINT fk_work_owner FOREIGN KEY (owner_id)
    REFERENCES user (id) ON DELETE CASCADE,
  CONSTRAINT fk_work_supervisor FOREIGN KEY (supervisor_id)
    REFERENCES teacher (user_id) ON DELETE SET NULL,
  CONSTRAINT chk_work_type CHECK (thesis_flag = 1 OR project_flag = 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Project status (per normalized schema, a separate weak table)
CREATE TABLE project_status (
  project_id     INT UNSIGNED NOT NULL,
  project_status ENUM('draft','open','recruiting','in_progress','completed','closed')
                 NOT NULL DEFAULT 'open',
  PRIMARY KEY (project_id),
  CONSTRAINT fk_ps_work FOREIGN KEY (project_id)
    REFERENCES work (project_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Required skills for a work item (extra to schema, but useful and
-- consistent with multi-valued attribute pattern).
CREATE TABLE work_skill (
  project_id INT UNSIGNED NOT NULL,
  skill      VARCHAR(120) NOT NULL,
  PRIMARY KEY (project_id, skill),
  CONSTRAINT fk_ws_work FOREIGN KEY (project_id)
    REFERENCES work (project_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- STUDENT_JOIN_PROJECT
-- (per Schema-Final: composite key student_id, project_id;
--  surrogate student_project_id supplied as well).
-- ----------------------------------------------------------
CREATE TABLE student_join_project (
  student_project_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  student_id         INT UNSIGNED NOT NULL,
  project_id         INT UNSIGNED NOT NULL,
  joined_at          DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (student_project_id),
  UNIQUE KEY uniq_student_project (student_id, project_id),
  CONSTRAINT fk_sjp_student FOREIGN KEY (student_id)
    REFERENCES student (user_id) ON DELETE CASCADE,
  CONSTRAINT fk_sjp_project FOREIGN KEY (project_id)
    REFERENCES work (project_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- TEAM_REQUEST (+ status)
-- ----------------------------------------------------------
CREATE TABLE team_request (
  request_id    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  project_id    INT UNSIGNED NOT NULL,
  requester_id  INT UNSIGNED NOT NULL,
  note          TEXT         DEFAULT NULL,
  requested_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (request_id),
  UNIQUE KEY uniq_request (project_id, requester_id),
  KEY idx_requester (requester_id),
  CONSTRAINT fk_tr_project FOREIGN KEY (project_id)
    REFERENCES work (project_id) ON DELETE CASCADE,
  CONSTRAINT fk_tr_requester FOREIGN KEY (requester_id)
    REFERENCES user (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE team_request_status (
  request_id          INT UNSIGNED NOT NULL,
  team_request_status ENUM('pending','accepted','rejected','cancelled')
                      NOT NULL DEFAULT 'pending',
  PRIMARY KEY (request_id),
  CONSTRAINT fk_trs_request FOREIGN KEY (request_id)
    REFERENCES team_request (request_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- MESSAGE (+ SENDS/RECEIVES bridge)
-- The PDF figure omits `content`; the task description and
-- functional requirement add it.
-- ----------------------------------------------------------
CREATE TABLE message (
  message_id  INT UNSIGNED NOT NULL AUTO_INCREMENT,
  sender_id   INT UNSIGNED NOT NULL,
  receiver_id INT UNSIGNED NOT NULL,
  content     TEXT NOT NULL,
  sent_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  read_at     DATETIME DEFAULT NULL,
  PRIMARY KEY (message_id),
  KEY idx_sender (sender_id),
  KEY idx_receiver (receiver_id),
  KEY idx_pair (sender_id, receiver_id, sent_at),
  CONSTRAINT fk_msg_sender FOREIGN KEY (sender_id)
    REFERENCES user (id) ON DELETE CASCADE,
  CONSTRAINT fk_msg_receiver FOREIGN KEY (receiver_id)
    REFERENCES user (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bridge linking a message to a team_request (per PDF: SENDS/RECIEVES).
-- A message may belong to a request thread; both columns nullable
-- in practice but PDF marks them as PK so we keep the composite.
CREATE TABLE sends_receives (
  message_id INT UNSIGNED NOT NULL,
  user_id    INT UNSIGNED NOT NULL,
  request_id INT UNSIGNED DEFAULT NULL,
  PRIMARY KEY (message_id, user_id),
  CONSTRAINT fk_sr_message FOREIGN KEY (message_id)
    REFERENCES message (message_id) ON DELETE CASCADE,
  CONSTRAINT fk_sr_user FOREIGN KEY (user_id)
    REFERENCES user (id) ON DELETE CASCADE,
  CONSTRAINT fk_sr_request FOREIGN KEY (request_id)
    REFERENCES team_request (request_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
