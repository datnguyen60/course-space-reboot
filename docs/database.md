# Thiết kế cơ sở dữ liệu hệ thống trung tâm dạy và học

> Tham khảo các hệ thống LMS phổ biến (Moodle, Canvas, Google Classroom...) để đảm bảo user friendly và mở rộng linh hoạt.

## Lưu ý tích hợp với Moodle
- Sử dụng trực tiếp các bảng lõi của Moodle như mdl_user, mdl_course, mdl_resource để quản lý người dùng, môn học, tài liệu.
- Không liệt kê lại các bảng lõi của Moodle trong phần thiết kế database mở rộng.
- Phát triển các plugin để mở rộng nghiệp vụ, không sửa trực tiếp core của Moodle.
- Các bảng mở rộng sẽ liên kết với bảng gốc của Moodle qua khóa ngoại.

## Tính năng cấu hình (Config)
- Mỗi plugin nên có phần cấu hình riêng cho quản trị viên:
    - Cấu hình quyền hạn, vai trò
    - Cấu hình các tham số nghiệp vụ (thời gian, trạng thái, quy trình duyệt...)
    - Cấu hình hiển thị, giao diện, thông báo
    - Cấu hình tích hợp với các module khác
- Cấu hình lưu vào bảng config riêng hoặc sử dụng mdl_config, mdl_config_plugins của Moodle
- Đảm bảo giao diện cấu hình thân thiện, dễ sử dụng

## Các bảng mở rộng (liên kết với Moodle)

### 1. terms (kỳ học) ✅ IMPLEMENTED
- id: INT, PK, auto_increment
- name: VARCHAR(255), NOT NULL (tên kỳ học)
- code: VARCHAR(50), NOT NULL, UNIQUE (mã kỳ học)
- description: TEXT, NULLABLE (mô tả kỳ học)
- startdate: INT(10), NOT NULL (ngày bắt đầu - timestamp)
- duration_months: INT(2), NOT NULL, DEFAULT 3 (thời lượng theo tháng)
- enddate: INT(10), NOT NULL (ngày kết thúc - tự động tính)
- status: VARCHAR(20), NOT NULL, DEFAULT 'draft' (draft/active/inactive/completed)
- sortorder: INT(10), NOT NULL, DEFAULT 0 (thứ tự sắp xếp)
- createdby: INT(10), NOT NULL, FK -> mdl_user.id
- modifiedby: INT(10), NOT NULL, FK -> mdl_user.id
- timecreated: INT(10), NOT NULL (timestamp tạo)
- timemodified: INT(10), NOT NULL (timestamp cập nhật)

**Indexes:**
- PRIMARY KEY (id)
- UNIQUE KEY (code)
- INDEX (status)
- INDEX (startdate, enddate)
- INDEX (sortorder)
- FOREIGN KEY (createdby) REFERENCES mdl_user(id)
- FOREIGN KEY (modifiedby) REFERENCES mdl_user(id)

**Features implemented:**
- ✅ Full CRUD với advanced validation
- ✅ Bulk creation với month selection
- ✅ Advanced search/filter/sort với visual indicators
- ✅ Bulk operations (status update, delete)
- ✅ Professional UI với responsive design
- ✅ Manual status control
- ✅ Smart duplicate handling

### 2. sessions (buổi học)
- id: INT, PK
- course_id: INT, FK -> mdl_course.id
- teacher_id: INT, FK -> mdl_user.id
- assistant_id: INT, FK -> mdl_user.id (nullable, trợ giảng)
- date: DATE
- time: TIME
- type: ENUM('normal', 'makeup', 'substitute')
- status: ENUM('scheduled', 'completed', 'cancelled')

### 3. leave_requests (yêu cầu nghỉ dạy)
- id: INT, PK
- session_id: INT, FK -> sessions.id
- teacher_id: INT, FK -> mdl_user.id
- reason: TEXT
- status: ENUM('pending', 'approved', 'rejected')
- approver_id: INT, FK -> mdl_user.id
- created_at: DATETIME
- approved_at: DATETIME

### 4. makeup_requests (yêu cầu dạy bù)
- id: INT, PK
- session_id: INT, FK -> sessions.id (buổi học bị nghỉ)
- teacher_id: INT, FK -> mdl_user.id
- reason: TEXT
- status: ENUM('pending', 'approved', 'rejected')
- approver_id: INT, FK -> mdl_user.id
- created_at: DATETIME
- approved_at: DATETIME

### 5. substitute_sessions (dạy thay)
- id: INT, PK
- session_id: INT, FK -> sessions.id
- substitute_teacher_id: INT, FK -> mdl_user.id
- assigned_by: INT, FK -> mdl_user.id (manager)
- status: ENUM('pending', 'assigned', 'completed')
- created_at: DATETIME

### 6. document_shares (chia sẻ tài liệu đến môn học)
- id: INT, PK
- document_id: INT, FK -> mdl_resource.id
- course_id: INT, FK -> mdl_course.id
- shared_by: INT, FK -> mdl_user.id
- shared_at: DATETIME

### 7. course_reviews (đánh giá môn học)
- id: INT, PK
- course_id: INT, FK -> mdl_course.id
- student_id: INT, FK -> mdl_user.id
- term_id: INT, FK -> terms.id
- rating: INT (1-5 scale)
- comment: TEXT
- criteria_scores: JSON (điểm theo tiêu chí: content, teaching, support, materials)
- is_anonymous: BOOLEAN
- status: ENUM('draft', 'submitted', 'approved', 'rejected')
- created_at: DATETIME
- updated_at: DATETIME

### 8. evaluation_criteria (tiêu chí đánh giá)
- id: INT, PK
- name: VARCHAR
- description: TEXT
- weight: DECIMAL (trọng số %)
- category: ENUM('content', 'teaching', 'support', 'materials', 'overall')
- is_active: BOOLEAN
- created_at: DATETIME

### 9. teacher_evaluations (đánh giá giảng viên)
- id: INT, PK
- teacher_id: INT, FK -> mdl_user.id
- course_id: INT, FK -> mdl_course.id
- student_id: INT, FK -> mdl_user.id
- term_id: INT, FK -> terms.id
- teaching_quality: INT (1-5)
- communication: INT (1-5)
- support_level: INT (1-5)
- punctuality: INT (1-5)
- overall_rating: DECIMAL
- comment: TEXT
- is_anonymous: BOOLEAN
- status: ENUM('draft', 'submitted', 'approved')
- created_at: DATETIME

### 10. document_repository (kho tài liệu)
- id: INT, PK
- title: VARCHAR
- description: TEXT
- file_path: VARCHAR
- file_size: BIGINT
- file_type: VARCHAR (pdf, doc, ppt, video, etc.)
- category: ENUM('lecture', 'exercise', 'reference', 'exam', 'solution')
- subject: VARCHAR
- level: ENUM('beginner', 'intermediate', 'advanced')
- tags: JSON (array of tags)
- uploaded_by: INT, FK -> mdl_user.id
- approval_status: ENUM('pending', 'approved', 'rejected')
- approved_by: INT, FK -> mdl_user.id
- download_count: INT
- rating: DECIMAL (average rating)
- is_public: BOOLEAN
- created_at: DATETIME
- updated_at: DATETIME

### 11. document_shares (chia sẻ tài liệu đến môn học)
- id: INT, PK
- document_id: INT, FK -> document_repository.id
- course_id: INT, FK -> mdl_course.id
- shared_by: INT, FK -> mdl_user.id
- shared_at: DATETIME
- access_level: ENUM('view', 'download', 'comment')
- is_required: BOOLEAN (tài liệu bắt buộc)

### 12. document_ratings (đánh giá tài liệu)
- id: INT, PK
- document_id: INT, FK -> document_repository.id
- user_id: INT, FK -> mdl_user.id
- rating: INT (1-5)
- comment: TEXT
- helpfulness: INT (1-5)
- accuracy: INT (1-5)
- created_at: DATETIME

### 13. document_downloads (lịch sử tải tài liệu)
- id: INT, PK
- document_id: INT, FK -> document_repository.id
- user_id: INT, FK -> mdl_user.id
- ip_address: VARCHAR
- downloaded_at: DATETIME

### 14. messages (thông báo/nhắn tin)
- id: INT, PK
- sender_id: INT, FK -> mdl_user.id
- receiver_id: INT, FK -> mdl_user.id
- content: TEXT
- type: ENUM('notification', 'message')
- status: ENUM('sent', 'read', 'deleted')
- created_at: DATETIME

### 15. assistant_assignments (phân công trợ giảng)
- id: INT, PK
- course_id: INT, FK -> mdl_course.id
- assistant_id: INT, FK -> mdl_user.id
- assigned_by: INT, FK -> mdl_user.id (manager)
- assigned_at: DATETIME

### 10. rooms (phòng học)
- id: INT, PK
- name: VARCHAR
- capacity: INT
- equipment: JSON (danh sách thiết bị)
- location: VARCHAR
- status: ENUM('active', 'maintenance', 'inactive')
- created_at: DATETIME

### 11. room_bookings (đặt phòng)
- id: INT, PK
- room_id: INT, FK -> rooms.id
- session_id: INT, FK -> sessions.id
- booked_by: INT, FK -> mdl_user.id
- booking_type: ENUM('normal', 'makeup', 'exam')
- status: ENUM('booked', 'confirmed', 'cancelled')
- created_at: DATETIME

### 12. attendances (điểm danh)
- id: INT, PK
- session_id: INT, FK -> sessions.id
- student_id: INT, FK -> mdl_user.id
- status: ENUM('present', 'absent', 'late', 'excused')
- check_in_time: DATETIME
- note: TEXT
- marked_by: INT, FK -> mdl_user.id
- created_at: DATETIME

### 13. salaries (lương giảng viên)
- id: INT, PK
- teacher_id: INT, FK -> mdl_user.id
- term_id: INT, FK -> terms.id
- base_sessions: INT (số buổi dạy cơ bản)
- substitute_sessions: INT (số buổi dạy thay)
- makeup_sessions: INT (số buổi dạy bù)
- total_amount: DECIMAL
- bonus_amount: DECIMAL
- deduction_amount: DECIMAL
- status: ENUM('calculated', 'approved', 'paid')
- calculated_at: DATETIME
- paid_at: DATETIME

### 14. tuition_fees (học phí)
- id: INT, PK
- student_id: INT, FK -> mdl_user.id
- course_id: INT, FK -> mdl_course.id
- term_id: INT, FK -> terms.id
- amount: DECIMAL
- discount_amount: DECIMAL
- final_amount: DECIMAL
- due_date: DATE
- paid_date: DATE
- status: ENUM('pending', 'paid', 'overdue', 'cancelled')
- payment_method: ENUM('cash', 'transfer', 'card')
- created_at: DATETIME

### 15. exams (kỳ thi)
- id: INT, PK
- course_id: INT, FK -> mdl_course.id
- room_id: INT, FK -> rooms.id
- exam_date: DATE
- start_time: TIME
- duration_minutes: INT
- exam_type: ENUM('midterm', 'final', 'quiz', 'makeup')
- max_students: INT
- status: ENUM('scheduled', 'ongoing', 'completed', 'cancelled')
- created_by: INT, FK -> mdl_user.id
- created_at: DATETIME

### 16. exam_supervisors (phân công coi thi)
- id: INT, PK
- exam_id: INT, FK -> exams.id
- supervisor_id: INT, FK -> mdl_user.id
- role: ENUM('main', 'assistant')
- assigned_by: INT, FK -> mdl_user.id
- assigned_at: DATETIME

### 17. grades (điểm số)
- id: INT, PK
- exam_id: INT, FK -> exams.id
- student_id: INT, FK -> mdl_user.id
- score: DECIMAL
- grade: VARCHAR (A, B, C, D, F)
- note: TEXT
- entered_by: INT, FK -> mdl_user.id
- entered_at: DATETIME
- updated_at: DATETIME

### 18. reports (báo cáo)
- id: INT, PK
- report_type: ENUM('attendance', 'salary', 'tuition', 'performance')
- generated_by: INT, FK -> mdl_user.id
- filters: JSON (các điều kiện lọc)
- file_path: VARCHAR
- status: ENUM('generating', 'completed', 'failed')
- created_at: DATETIME
- completed_at: DATETIME

### 19. notifications (thông báo hệ thống)
- id: INT, PK
- sender_id: INT, FK -> mdl_user.id
- receiver_id: INT, FK -> mdl_user.id
- title: VARCHAR
- content: TEXT
- type: ENUM('system', 'reminder', 'alert', 'announcement')
- priority: ENUM('low', 'normal', 'high', 'urgent')
- delivery_method: JSON (email, sms, push)
- status: ENUM('pending', 'sent', 'delivered', 'read', 'failed')
- scheduled_at: DATETIME
- sent_at: DATETIME
- read_at: DATETIME

### 20. audit_logs (nhật ký hoạt động)
- id: INT, PK
- user_id: INT, FK -> mdl_user.id
- action: VARCHAR (create, update, delete, login, logout)
- table_name: VARCHAR
- record_id: INT
- old_values: JSON
- new_values: JSON
- ip_address: VARCHAR
- user_agent: TEXT
- created_at: DATETIME

### 21. system_backups (sao lưu hệ thống)
- id: INT, PK
- backup_type: ENUM('database', 'files', 'full')
- file_path: VARCHAR
- file_size: BIGINT
- status: ENUM('started', 'completed', 'failed')
- started_at: DATETIME
- completed_at: DATETIME
- error_message: TEXT

### 22. api_tokens (token API)
- id: INT, PK
- user_id: INT, FK -> mdl_user.id
- token: VARCHAR
- name: VARCHAR
- permissions: JSON
- expires_at: DATETIME
- last_used_at: DATETIME
- status: ENUM('active', 'revoked')
- created_at: DATETIME

> Các bảng trên đều có khóa ngoại liên kết với bảng lõi của Moodle (mdl_user, mdl_course, mdl_resource) khi cần đồng bộ dữ liệu.
> Các bảng đều cần hỗ trợ phân trang, tìm kiếm, lọc, sắp xếp. Thiết kế các trường dữ liệu và quan hệ để dễ mở rộng, thân thiện với người dùng.
