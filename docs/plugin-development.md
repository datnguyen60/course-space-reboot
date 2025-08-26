# Moodle Plugins Development Guide

## 📋 Danh sách Plugins cần phát triển

### 1. Local Plugins (Core Features)
- **local_term_management** - Quản lý kỳ học
- **local_session_management** - Quản lý buổi học  
- **local_leave_management** - Quản lý nghỉ dạy và dạy bù
- **local_room_management** - Quản lý phòng học
- **local_attendance** - Hệ thống điểm danh
- **local_salary_management** - Quản lý lương giảng viên
- **local_tuition_management** - Quản lý học phí
- **local_exam_management** - Quản lý kỳ thi
- **local_course_evaluation** - Đánh giá môn học và giảng viên
- **local_document_repository** - Kho tài liệu học tập
- **local_notification_system** - Hệ thống thông báo
- **local_reporting** - Báo cáo và thống kê

### 2. Blocks (Dashboard Widgets)
- **block_teaching_schedule** - Lịch dạy cá nhân
- **block_notifications** - Thông báo nhanh
- **block_attendance_summary** - Tổng quan điểm danh
- **block_quick_actions** - Thao tác nhanh

### 3. Web Services (API)
- **webservice_teaching_api** - API cho mobile app

### 4. Theme
- **theme_teaching_center** - Giao diện tùy chỉnh

## 🛠️ Cấu trúc Plugin Moodle chuẩn

```
local_plugin_name/
├── version.php              # Plugin version và metadata
├── lang/
│   └── en/
│       └── local_plugin_name.php  # Language strings
├── db/
│   ├── install.xml          # Database schema
│   ├── upgrade.php          # Upgrade functions
│   ├── access.php           # Capabilities
│   └── services.php         # Web services (nếu có)
├── classes/
│   ├── form/               # Moodle forms
│   ├── external/           # Web service classes
│   ├── output/             # Renderers
│   └── privacy/            # GDPR compliance
├── templates/              # Mustache templates
├── amd/                    # AMD JavaScript modules
│   └── src/
├── styles.css              # Custom CSS
├── index.php               # Main page
├── lib.php                 # Core functions
└── settings.php            # Admin settings
```

## 🚀 Development Roadmap (Theo ưu tiên)

### Phase 1: Foundation (Tuần 1-2) ✅ COMPLETED
1. **local_term_management** - Quản lý kỳ học (foundation) ✅ HOÀN THÀNH
   - ✅ Database schema với đầy đủ fields cần thiết
   - ✅ Full CRUD operations (Create, Read, Update, Delete)
   - ✅ Individual term creation với form validation
   - ✅ Bulk term creation với month selection  
   - ✅ Advanced search và pagination
   - ✅ Sortable table headers với visual indicators
   - ✅ Comprehensive filtering (status, date range, per-page)
   - ✅ Bulk operations (status update, delete selected)
   - ✅ Smart duplicate handling với timestamps
   - ✅ Manual status control (tắt auto-status)
   - ✅ Professional UI với CSS styling
   - ✅ Proper Moodle integration và navigation
   - ✅ Comprehensive validation và error handling

### Phase 2: Core Features - Ưu tiên cao 🔥 (Tuần 3-5)
2. **local_session_management** - Thời khóa biểu 
3. **local_leave_management** - Xin nghỉ và xin bù
4. **local_document_repository** - Kho tài liệu học tập
5. **local_course_evaluation** - Đánh giá môn học (chỉ đánh giá môn, không đánh giá giảng viên)

### Phase 3: Support Features - Ưu tiên trung bình 🟡 (Tuần 6-8)
6. **local_room_management** - Quản lý phòng học
7. **local_attendance** - Điểm danh
8. **local_salary_management** - Lương cơ bản
9. **local_tuition_management** - Học phí cơ bản
10. **local_notification_system** - Thông báo

### Phase 4: Optional Features - Ưu tiên thấp 🔵 (Tuần 9-11)
11. **local_exam_management** - Kỳ thi (optional)
12. **local_reporting** - Báo cáo nâng cao (optional)

### Phase 5: UI/UX Enhancement (Tuần 12-13)
13. **Blocks** - Dashboard widgets
14. **Theme** - Giao diện
15. **WebService** - API

## 📝 Moodle Development Standards

### Naming Convention:
- Plugin name: `local_feature_name`
- Class name: `local_feature_name\class_name`
- Database table: `local_feature_name_table`
- Language string: `pluginname`, `feature:capability`

### Code Standards:
- Follow Moodle coding standards (PHPCS)
- Use Moodle's database API ($DB)
- Implement proper capabilities and permissions
- Add language strings for all text
- Use Moodle's form API (moodleform)
- Implement GDPR compliance

### Security:
- Always check capabilities with `require_capability()`
- Validate all input data with `PARAM_*` constants
- Use Moodle's security functions
- Implement proper sesskey checks
- Escape output with `format_text()`, `s()`, etc.

## 🎯 Bước tiếp theo

✅ **Plugin local_term_management đã hoàn thành** với tất cả tính năng nâng cao!

**Tiếp theo trong Tuần 3 (Phase 2) - Ưu tiên cao 🔥:**
1. **local_session_management** - Thời khóa biểu
   - Tạo/sửa/xóa buổi học
   - Gán giảng viên, sinh viên, phòng học  
   - Calendar view (lịch tuần/tháng)
   - Conflict detection (xung đột lịch)
   - Import/Export lịch học
   
2. **local_leave_management** - Xin nghỉ & Xin bù
   - Form xin nghỉ từ giảng viên
   - Workflow approval (duyệt/từ chối)
   - Form xin dạy bù
   - Tự động tạo buổi bù sau khi duyệt
   - Email notifications

**Ready to move to Phase 2!**
