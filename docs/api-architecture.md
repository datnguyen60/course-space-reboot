# API và Kiến trúc hệ thống

## 1. Kiến trúc tổng quan
```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Frontend      │    │   Mobile App    │    │  External Apps  │
│   (Moodle UI)   │    │   (React Native)│    │   (3rd party)   │
└─────────────────┘    └─────────────────┘    └─────────────────┘
         │                       │                       │
         └───────────────────────┼───────────────────────┘
                                 │
         ┌─────────────────────────────────────────────────┐
         │              API Gateway                        │
         │        (Authentication, Rate Limiting)          │
         └─────────────────────────────────────────────────┘
                                 │
         ┌─────────────────────────────────────────────────┐
         │              Moodle Core                        │
         │           + Custom Plugins                      │
         └─────────────────────────────────────────────────┘
                                 │
         ┌─────────────────────────────────────────────────┐
         │              Database Layer                     │
         │        (MariaDB + Redis Cache)                  │
         └─────────────────────────────────────────────────┘
```

## 2. REST API Endpoints

### 2.1 Authentication
```
POST /api/auth/login
POST /api/auth/logout
POST /api/auth/refresh
POST /api/auth/forgot-password
POST /api/auth/reset-password
GET  /api/auth/verify-2fa
POST /api/auth/enable-2fa
```

### 2.2 Terms Management
```
GET    /api/terms                # Danh sách kỳ học
POST   /api/terms                # Tạo kỳ học mới
GET    /api/terms/{id}           # Chi tiết kỳ học
PUT    /api/terms/{id}           # Cập nhật kỳ học
DELETE /api/terms/{id}           # Xóa kỳ học
```

### 2.3 Sessions Management
```
GET    /api/sessions                    # Danh sách buổi học
POST   /api/sessions                    # Tạo buổi học
GET    /api/sessions/{id}               # Chi tiết buổi học
PUT    /api/sessions/{id}               # Cập nhật buổi học
DELETE /api/sessions/{id}               # Xóa buổi học
GET    /api/sessions/schedule/{userId}  # Lịch học theo user
```

### 2.4 Leave Requests
```
GET    /api/leave-requests              # Danh sách yêu cầu nghỉ
POST   /api/leave-requests              # Tạo yêu cầu nghỉ
GET    /api/leave-requests/{id}         # Chi tiết yêu cầu
PUT    /api/leave-requests/{id}         # Cập nhật yêu cầu
PUT    /api/leave-requests/{id}/approve # Duyệt yêu cầu
PUT    /api/leave-requests/{id}/reject  # Từ chối yêu cầu
```

### 2.5 Makeup Requests
```
GET    /api/makeup-requests             # Danh sách yêu cầu dạy bù
POST   /api/makeup-requests             # Tạo yêu cầu dạy bù
GET    /api/makeup-requests/{id}        # Chi tiết yêu cầu
PUT    /api/makeup-requests/{id}        # Cập nhật yêu cầu
PUT    /api/makeup-requests/{id}/approve # Duyệt yêu cầu
```

### 2.6 Substitute Sessions
```
GET    /api/substitute-sessions         # Danh sách dạy thay
POST   /api/substitute-sessions         # Phân công dạy thay
GET    /api/substitute-sessions/{id}    # Chi tiết dạy thay
PUT    /api/substitute-sessions/{id}    # Cập nhật dạy thay
```

### 2.7 Rooms Management
```
GET    /api/rooms                       # Danh sách phòng học
POST   /api/rooms                       # Tạo phòng học
GET    /api/rooms/{id}                  # Chi tiết phòng
PUT    /api/rooms/{id}                  # Cập nhật phòng
DELETE /api/rooms/{id}                  # Xóa phòng
GET    /api/rooms/availability          # Kiểm tra phòng trống
POST   /api/rooms/{id}/book             # Đặt phòng
```

### 2.8 Attendance
```
GET    /api/attendances/session/{sessionId}  # Điểm danh theo buổi học
POST   /api/attendances                      # Lưu điểm danh
PUT    /api/attendances/{id}                 # Cập nhật điểm danh
GET    /api/attendances/student/{studentId}  # Điểm danh theo sinh viên
GET    /api/attendances/report              # Báo cáo điểm danh
```

### 2.9 Salary Management
```
GET    /api/salaries/teacher/{teacherId}     # Lương theo giảng viên
POST   /api/salaries/calculate               # Tính lương
GET    /api/salaries/report                  # Báo cáo lương
PUT    /api/salaries/{id}/approve            # Duyệt lương
```

### 2.10 Tuition Fees
```
GET    /api/tuition-fees/student/{studentId} # Học phí theo sinh viên
POST   /api/tuition-fees                     # Tạo hóa đơn học phí
PUT    /api/tuition-fees/{id}/pay            # Thanh toán học phí
GET    /api/tuition-fees/report              # Báo cáo doanh thu
```

### 2.11 Exams Management
```
GET    /api/exams                            # Danh sách kỳ thi
POST   /api/exams                            # Tạo kỳ thi
GET    /api/exams/{id}                       # Chi tiết kỳ thi
PUT    /api/exams/{id}                       # Cập nhật kỳ thi
POST   /api/exams/{id}/supervisors           # Phân công coi thi
```

### 2.12 Grades Management
```
GET    /api/grades/exam/{examId}             # Điểm theo kỳ thi
POST   /api/grades                           # Nhập điểm
PUT    /api/grades/{id}                      # Cập nhật điểm
GET    /api/grades/student/{studentId}       # Điểm theo sinh viên
```

### 2.13 Course Evaluation
```
GET    /api/evaluations/courses                 # Danh sách đánh giá môn học
POST   /api/evaluations/courses                 # Tạo đánh giá môn học
GET    /api/evaluations/courses/{id}            # Chi tiết đánh giá
PUT    /api/evaluations/courses/{id}            # Cập nhật đánh giá
GET    /api/evaluations/teachers/{teacherId}    # Đánh giá theo giảng viên
GET    /api/evaluations/summary/{courseId}      # Tổng hợp đánh giá môn học
GET    /api/evaluations/criteria                # Danh sách tiêu chí đánh giá
```

### 2.14 Document Repository
```
GET    /api/documents                           # Danh sách tài liệu
POST   /api/documents                           # Upload tài liệu
GET    /api/documents/{id}                      # Chi tiết tài liệu
PUT    /api/documents/{id}                      # Cập nhật tài liệu
DELETE /api/documents/{id}                      # Xóa tài liệu
GET    /api/documents/{id}/download             # Tải tài liệu
POST   /api/documents/{id}/rate                 # Đánh giá tài liệu
GET    /api/documents/search                    # Tìm kiếm tài liệu
POST   /api/documents/share                     # Chia sẻ tài liệu đến môn học
GET    /api/documents/course/{courseId}         # Tài liệu theo môn học
PUT    /api/documents/{id}/approve              # Duyệt tài liệu
GET    /api/documents/pending                   # Tài liệu chờ duyệt
```

### 2.15 Reports
```
GET    /api/reports/attendance               # Báo cáo điểm danh
GET    /api/reports/salary                   # Báo cáo lương
GET    /api/reports/tuition                  # Báo cáo học phí
GET    /api/reports/performance              # Báo cáo hiệu quả
GET    /api/reports/evaluations              # Báo cáo đánh giá
GET    /api/reports/documents                # Báo cáo tài liệu
POST   /api/reports/generate                 # Tạo báo cáo tùy chỉnh
GET    /api/reports/{id}/download            # Download báo cáo
```

### 2.16 Notifications
```
GET    /api/notifications                    # Danh sách thông báo
POST   /api/notifications                    # Gửi thông báo
PUT    /api/notifications/{id}/read          # Đánh dấu đã đọc
DELETE /api/notifications/{id}               # Xóa thông báo
GET    /api/notifications/unread             # Thông báo chưa đọc
```

### 2.17 System Management
```
GET    /api/system/backup                    # Danh sách backup
POST   /api/system/backup                    # Tạo backup
POST   /api/system/restore                   # Phục hồi từ backup
GET    /api/system/audit-logs                # Audit logs
GET    /api/system/config                    # Cấu hình hệ thống
PUT    /api/system/config                    # Cập nhật cấu hình
```

## 3. Webhook Events
```javascript
// Các sự kiện có thể gửi webhook
{
  "session.created": "Tạo buổi học mới",
  "session.cancelled": "Hủy buổi học",
  "leave.requested": "Yêu cầu nghỉ",
  "leave.approved": "Duyệt nghỉ",
  "makeup.requested": "Yêu cầu dạy bù",
  "substitute.assigned": "Phân công dạy thay",
  "attendance.marked": "Điểm danh hoàn tất",
  "grade.entered": "Nhập điểm",
  "tuition.paid": "Thanh toán học phí",
  "exam.scheduled": "Lên lịch thi"
}
```

## 4. Real-time Features (WebSocket)
```javascript
// Namespace cho các sự kiện real-time
ws://domain.com/socket.io

// Channels
- "notifications.{userId}": Thông báo cá nhân
- "sessions.{courseId}": Cập nhật buổi học
- "chat.{roomId}": Chat real-time
- "system.announcements": Thông báo hệ thống
```

## 5. Data Models (JSON Schema)

### 5.1 Session Model
```json
{
  "id": "number",
  "course_id": "number",
  "teacher_id": "number",
  "assistant_id": "number|null",
  "room_id": "number",
  "date": "string (YYYY-MM-DD)",
  "start_time": "string (HH:mm)",
  "end_time": "string (HH:mm)",
  "type": "enum[normal, makeup, substitute]",
  "status": "enum[scheduled, completed, cancelled]",
  "created_at": "string (ISO 8601)",
  "updated_at": "string (ISO 8601)"
}
```

### 5.2 Attendance Model
```json
{
  "id": "number",
  "session_id": "number",
  "student_id": "number",
  "status": "enum[present, absent, late, excused]",
  "check_in_time": "string (ISO 8601)|null",
  "note": "string|null",
  "marked_by": "number",
  "created_at": "string (ISO 8601)"
}
```

### 5.3 Notification Model
```json
{
  "id": "number",
  "sender_id": "number",
  "receiver_id": "number",
  "title": "string",
  "content": "string",
  "type": "enum[system, reminder, alert, announcement]",
  "priority": "enum[low, normal, high, urgent]",
  "delivery_method": ["email", "sms", "push"],
  "status": "enum[pending, sent, delivered, read, failed]",
  "scheduled_at": "string (ISO 8601)|null",
  "sent_at": "string (ISO 8601)|null",
  "read_at": "string (ISO 8601)|null"
}
```

### 5.4 Course Evaluation Model
```json
{
  "id": "number",
  "course_id": "number",
  "student_id": "number",
  "term_id": "number",
  "rating": "number (1-5)",
  "comment": "string|null",
  "criteria_scores": {
    "content": "number (1-5)",
    "teaching": "number (1-5)",
    "support": "number (1-5)",
    "materials": "number (1-5)"
  },
  "is_anonymous": "boolean",
  "status": "enum[draft, submitted, approved, rejected]",
  "created_at": "string (ISO 8601)",
  "updated_at": "string (ISO 8601)"
}
```

### 5.5 Document Model
```json
{
  "id": "number",
  "title": "string",
  "description": "string",
  "file_path": "string",
  "file_size": "number",
  "file_type": "string",
  "category": "enum[lecture, exercise, reference, exam, solution]",
  "subject": "string",
  "level": "enum[beginner, intermediate, advanced]",
  "tags": ["string"],
  "uploaded_by": "number",
  "approval_status": "enum[pending, approved, rejected]",
  "approved_by": "number|null",
  "download_count": "number",
  "rating": "number",
  "is_public": "boolean",
  "created_at": "string (ISO 8601)",
  "updated_at": "string (ISO 8601)"
}
```

### 5.6 Teacher Evaluation Model
```json
{
  "id": "number",
  "teacher_id": "number",
  "course_id": "number",
  "student_id": "number",
  "term_id": "number",
  "teaching_quality": "number (1-5)",
  "communication": "number (1-5)",
  "support_level": "number (1-5)",
  "punctuality": "number (1-5)",
  "overall_rating": "number",
  "comment": "string|null",
  "is_anonymous": "boolean",
  "status": "enum[draft, submitted, approved]",
  "created_at": "string (ISO 8601)"
}
```

## 6. Error Handling
```json
{
  "error": {
    "code": "string",
    "message": "string",
    "details": "object|null",
    "timestamp": "string (ISO 8601)"
  }
}

// Error Codes
{
  "VALIDATION_ERROR": "Dữ liệu không hợp lệ",
  "UNAUTHORIZED": "Không có quyền truy cập",
  "FORBIDDEN": "Bị cấm truy cập",
  "NOT_FOUND": "Không tìm thấy",
  "CONFLICT": "Xung đột dữ liệu",
  "RATE_LIMITED": "Quá nhiều request",
  "INTERNAL_ERROR": "Lỗi hệ thống"
}
```

## 7. Security

### 7.1 Authentication
- JWT tokens với refresh token
- Two-factor authentication (TOTP)
- Session management
- Password policies

### 7.2 Authorization
- Role-based access control (RBAC)
- Permission-based authorization
- API key management
- Rate limiting

### 7.3 Data Protection
- HTTPS only
- Data encryption at rest
- Input validation và sanitization
- SQL injection prevention
- XSS protection
- CSRF protection

## 8. Performance & Scalability

### 8.1 Caching Strategy
- Redis cho session storage
- Application-level caching
- Database query caching
- CDN cho static files

### 8.2 Database Optimization
- Indexing strategy
- Query optimization
- Connection pooling
- Read replicas

### 8.3 Monitoring
- Application performance monitoring
- Error tracking
- Usage analytics
- Health checks
- Alerting system

## 9. Integration Points

### 9.1 External Systems
- Google Calendar sync
- Microsoft Office integration
- Zoom/Teams meeting creation
- SMS gateway
- Email service
- Payment gateway

### 9.2 Mobile App Features
- Push notifications
- Offline mode
- Background sync
- QR code scanning (điểm danh)
- File upload/download
- Calendar integration
