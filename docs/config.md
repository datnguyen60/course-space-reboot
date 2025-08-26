# Thiết kế bảng config nghiệp vụ cho hệ thống trung tâm dạy và học

## 1. Các thông số cấu hình chính
- max_leave_sessions_per_teacher: INT (Số buổi nghỉ tối đa/giảng viên trong kỳ)
- max_leave_sessions_per_term: INT (Số buổi nghỉ tối đa/kỳ học)
- session_length_minutes: INT (Độ dài 1 tiết học, đơn vị phút)
- session_start_times: JSON (Danh sách các khung giờ bắt đầu tiết học, ví dụ: ["07:00", "08:00", "09:00"])
- term_active_time: JSON (Thời gian hoạt động của trung tâm, ví dụ: {"start": "07:00", "end": "21:00"})
- allowed_leave_types: JSON (Các loại nghỉ được phép: nghỉ toàn buổi, nghỉ từng tiết, nghỉ giữa buổi)
- allowed_makeup_types: JSON (Các loại dạy bù: dạy bù toàn buổi, dạy bù từng tiết)
- allowed_substitute_types: JSON (Các loại dạy thay: dạy thay toàn buổi, dạy thay từng tiết)
- min_substitute_notice_minutes: INT (Thời gian tối thiểu báo trước khi cần dạy thay)
- available_rooms: JSON (Danh sách phòng học và khung giờ trống)
- notification_settings: JSON (Cấu hình gửi thông báo khi có yêu cầu nghỉ, dạy bù, dạy thay)
- max_absent_sessions_per_student: INT (Số buổi vắng tối đa/sinh viên trước khi cảnh báo)
- attendance_warning_threshold: FLOAT (Tỷ lệ vắng % để gửi cảnh báo)
- room_booking_advance_hours: INT (Số giờ tối thiểu để đặt phòng trước)
- salary_per_session: DECIMAL (Lương cơ bản/buổi dạy)
- substitute_bonus_percent: FLOAT (Phụ cấp % khi dạy thay)
- makeup_bonus_percent: FLOAT (Phụ cấp % khi dạy bù)
- backup_frequency_hours: INT (Tần suất backup tự động, đơn vị giờ)
- max_login_attempts: INT (Số lần đăng nhập sai tối đa trước khi khóa)
- session_timeout_minutes: INT (Thời gian timeout phiên đăng nhập)
- tuition_per_session: DECIMAL (Học phí/buổi học)
- payment_deadline_days: INT (Hạn thanh toán học phí, đơn vị ngày)
- exam_schedule_advance_days: INT (Số ngày thông báo lịch thi trước)
- grade_entry_deadline_days: INT (Hạn nhập điểm sau khi thi)

## 2. Đề xuất bảng config
### config (hoặc lưu vào mdl_config_plugins)
- id: INT, PK
- key: VARCHAR
- value: TEXT/JSON
- updated_at: DATETIME

## 3. Giao diện quản trị cấu hình
- Quản trị viên có thể chỉnh sửa các thông số trên qua giao diện plugin
- Các thông số được kiểm tra hợp lệ trước khi lưu
- Có thể import/export cấu hình ra file JSON để backup hoặc chuyển đổi môi trường
- Cấu hình thông báo email/SMS cho các sự kiện quan trọng
- Cấu hình tự động backup và phục hồi dữ liệu
- Cấu hình bảo mật: 2FA, audit log, phân quyền chi tiết
- Cấu hình tích hợp API với hệ thống bên ngoài

---

> Các thông số này giúp hệ thống linh hoạt, dễ mở rộng, đáp ứng các nghiệp vụ phức tạp như nghỉ giữa buổi, dạy thay từng tiết, kiểm tra phòng học trống, thời gian hoạt động...
