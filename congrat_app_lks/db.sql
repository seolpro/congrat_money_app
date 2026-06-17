CREATE TABLE IF NOT EXISTS cong2_spent (
  id INT AUTO_INCREMENT PRIMARY KEY,
  recipient_name VARCHAR(100) NOT NULL COMMENT '경조대상/받는 사람',
  event_type VARCHAR(50) NOT NULL COMMENT '경조구분',
  event_date DATE NULL COMMENT '경조일자',
  event_content VARCHAR(255) NOT NULL COMMENT '경조내용',
  relation_label VARCHAR(100) NULL COMMENT '관계',
  amount INT NOT NULL DEFAULT 0 COMMENT '지출 경조금',
  method VARCHAR(50) NULL COMMENT '수단',
  memo TEXT NULL COMMENT '기타메모',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_event_date (event_date),
  INDEX idx_recipient_name (recipient_name),
  INDEX idx_event_type (event_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cong2_received (
  id INT AUTO_INCREMENT PRIMARY KEY,
  target_name VARCHAR(100) NOT NULL COMMENT '내 경조대상/받은 경조사 대상',
  event_type VARCHAR(50) NOT NULL COMMENT '경조구분',
  event_date DATE NULL COMMENT '경조일자',
  event_content VARCHAR(255) NOT NULL COMMENT '경조내용',
  payer_name VARCHAR(100) NOT NULL COMMENT '보낸 사람',
  relation_label VARCHAR(100) NULL COMMENT '관계',
  amount INT NOT NULL DEFAULT 0 COMMENT '받은 경조금',
  paid_at DATE NULL COMMENT '받은 일자',
  method VARCHAR(50) NULL COMMENT '수단',
  memo TEXT NULL COMMENT '기타메모',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_paid_at (paid_at),
  INDEX idx_target_name (target_name),
  INDEX idx_payer_name (payer_name),
  INDEX idx_event_type (event_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
