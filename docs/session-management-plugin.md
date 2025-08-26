# 📅 Session Management Plugin - Technical Specification

## 🎯 Plugin Overview
**Plugin**: `local_session_management`  
**Purpose**: Quản lý thời khóa biểu và buổi học cho trung tâm  
**Dependencies**: `local_term_management` (required)  
**Priority**: 🔥 HIGH - Phase 2, Week 3  
**Status**: ⏳ PLANNING

## 🗄️ Database Schema

### Table: `mdl_local_session_management_sessions`
```sql
CREATE TABLE mdl_local_session_management_sessions (
    id INT(10) NOT NULL AUTO_INCREMENT,
    term_id INT(10) NOT NULL,
    course_id INT(10) NOT NULL,
    teacher_id INT(10) NOT NULL,
    room_id INT(10) NULL,
    session_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    duration_minutes INT(3) DEFAULT 90,
    session_type ENUM('regular', 'makeup', 'substitute', 'exam') DEFAULT 'regular',
    status ENUM('scheduled', 'ongoing', 'completed', 'cancelled') DEFAULT 'scheduled',
    description TEXT NULL,
    max_students INT(3) DEFAULT 30,
    actual_students INT(3) DEFAULT 0,
    notes TEXT NULL,
    created_by INT(10) NOT NULL,
    modified_by INT(10) NOT NULL,
    time_created INT(10) NOT NULL,
    time_modified INT(10) NOT NULL,
    
    PRIMARY KEY (id),
    INDEX idx_term (term_id),
    INDEX idx_course (course_id),
    INDEX idx_teacher (teacher_id),
    INDEX idx_date (session_date),
    INDEX idx_status (status),
    INDEX idx_type (session_type),
    UNIQUE KEY unique_session (course_id, session_date, start_time, room_id),
    
    FOREIGN KEY (term_id) REFERENCES mdl_local_term_management_terms(id),
    FOREIGN KEY (course_id) REFERENCES mdl_course(id),
    FOREIGN KEY (teacher_id) REFERENCES mdl_user(id),
    FOREIGN KEY (created_by) REFERENCES mdl_user(id),
    FOREIGN KEY (modified_by) REFERENCES mdl_user(id)
);
```

### Table: `mdl_local_session_management_conflicts` (Conflict detection)
```sql
CREATE TABLE mdl_local_session_management_conflicts (
    id INT(10) NOT NULL AUTO_INCREMENT,
    session1_id INT(10) NOT NULL,
    session2_id INT(10) NOT NULL,
    conflict_type ENUM('teacher', 'room', 'student') NOT NULL,
    severity ENUM('warning', 'error') DEFAULT 'warning',
    auto_resolved BOOLEAN DEFAULT FALSE,
    resolved_by INT(10) NULL,
    resolved_at INT(10) NULL,
    notes TEXT NULL,
    created_at INT(10) NOT NULL,
    
    PRIMARY KEY (id),
    INDEX idx_session1 (session1_id),
    INDEX idx_session2 (session2_id),
    INDEX idx_type (conflict_type),
    
    FOREIGN KEY (session1_id) REFERENCES mdl_local_session_management_sessions(id),
    FOREIGN KEY (session2_id) REFERENCES mdl_local_session_management_sessions(id),
    FOREIGN KEY (resolved_by) REFERENCES mdl_user(id)
);
```

## 🔧 Core Features (Must-Have)

### ✅ 1. Session CRUD Operations
- **Create Session**: Form tạo buổi học với validation
- **Read Sessions**: Danh sách với advanced search/filter
- **Update Session**: Chỉnh sửa thông tin buổi học
- **Delete Session**: Xóa buổi học với confirmation

### ✅ 2. Advanced UI Features (như Term Management)
- **Search & Filter**: 
  - Text search: teacher name, course name, room
  - Date range filter: from/to date
  - Status filter: scheduled/ongoing/completed/cancelled
  - Type filter: regular/makeup/substitute/exam
  - Teacher filter: dropdown selection
  - Course filter: dropdown selection
- **Sortable Headers**: Click-to-sort với CSS triangle indicators
- **Pagination**: 10, 25, 50, 100 items per page
- **Bulk Operations**: 
  - Select all/none
  - Bulk status update (cancel, complete)
  - Bulk delete selected
- **Professional UI**: Status badges, responsive design

### ✅ 3. Calendar View
- **Weekly Calendar**: Hiển thị lịch theo tuần
- **Monthly Calendar**: Hiển thị lịch theo tháng
- **Day View**: Hiển thị chi tiết 1 ngày
- **Teacher Schedule**: Lịch cá nhân của giảng viên
- **Room Schedule**: Lịch sử dụng phòng

### ✅ 4. Conflict Detection
- **Time Conflicts**: Phát hiện xung đột thời gian
- **Teacher Conflicts**: 1 giảng viên không thể dạy 2 nơi cùng lúc
- **Room Conflicts**: 1 phòng không thể có 2 buổi học cùng lúc
- **Auto Resolution**: Gợi ý giải quyết xung đột
- **Warning System**: Cảnh báo trước khi lưu

### ✅ 5. Import/Export
- **Excel Import**: Import lịch học từ Excel template
- **Excel Export**: Export lịch học ra Excel
- **CSV Support**: Import/Export CSV format
- **Template Download**: Tải template Excel mẫu

## 🎨 User Interface Pages

### 1. Main Management Page (`index.php`)
```
┌─ Search & Filter Bar ─────────────────────────────┐
│ [Text Search] [Date From] [Date To] [Status] [Teacher] │
│ [Course] [Per Page] [Filter] [Clear]              │
└───────────────────────────────────────────────────┘
┌─ Action Buttons ──────────────────────────────────┐
│ [+ Add Session] [📅 Calendar View] [📊 Import/Export] │
└───────────────────────────────────────────────────┘
┌─ Bulk Operations ─────────────────────────────────┐
│ [☐ Select All] [Bulk Action ▼] [Apply]           │
└───────────────────────────────────────────────────┘
┌─ Sessions Table ──────────────────────────────────┐
│ ☐│Date ▲│Time│Course│Teacher│Room│Status│Actions    │
│ ☐│...  │... │...   │...    │... │...   │[Edit][Del]│
└───────────────────────────────────────────────────┘
┌─ Pagination ──────────────────────────────────────┐
│ ◀ Previous  1 2 3 4 5  Next ▶    Results: 1-25/156│
└───────────────────────────────────────────────────┘
```

### 2. Add/Edit Session Form (`edit.php`)
```
┌─ Session Information ─────────────────────────────┐
│ Term: [Dropdown - required]                       │
│ Course: [Dropdown - required]                     │
│ Teacher: [Dropdown - required]                    │
│ Date: [Date Picker - required]                    │
│ Start Time: [Time Picker - required]              │
│ End Time: [Time Picker - auto calculated]         │
│ Duration: [Number] minutes                        │
│ Room: [Dropdown - optional]                       │
│ Type: [regular/makeup/substitute/exam]            │
│ Max Students: [Number - default 30]               │
│ Description: [Textarea]                           │
│ Notes: [Textarea]                                 │
└───────────────────────────────────────────────────┘
┌─ Conflict Check ──────────────────────────────────┐
│ ⚠️ Conflicts detected:                            │
│ • Teacher has another session at same time        │
│ • Room is occupied during this time               │
│ [Resolve Conflicts] [Save Anyway]                │
└───────────────────────────────────────────────────┘
```

### 3. Calendar View (`calendar.php`)
```
┌─ Calendar Navigation ─────────────────────────────┐
│ ◀ Previous  [Week/Month View]  Next ▶            │
│ Today: Aug 26, 2025                               │
└───────────────────────────────────────────────────┘
┌─ Weekly Calendar ─────────────────────────────────┐
│      │Mon│Tue│Wed│Thu│Fri│Sat│Sun                 │
│ 8:00 │   │📚 │   │📚 │   │   │                   │
│ 9:30 │📚 │   │📚 │   │📚 │   │                   │
│11:00 │   │📚 │   │📚 │   │   │                   │
│  ... │   │   │   │   │   │   │                   │
└───────────────────────────────────────────────────┘
┌─ Session Details Popup ───────────────────────────┐
│ 📚 Advanced Mathematics                           │
│ Teacher: Dr. John Smith                           │
│ Time: 09:30 - 11:00 (90 min)                     │
│ Room: A201 | Students: 25/30                     │
│ [Edit] [Cancel] [Mark Complete]                   │
└───────────────────────────────────────────────────┘
```

## 🔒 Security & Permissions

### Capabilities:
```php
$capabilities = array(
    'local/session_management:view' => array(
        'captype' => 'read',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes' => array(
            'teacher' => CAP_ALLOW,
            'editingteacher' => CAP_ALLOW,
            'manager' => CAP_ALLOW,
        ),
    ),
    'local/session_management:manage' => array(
        'captype' => 'write',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes' => array(
            'editingteacher' => CAP_ALLOW,
            'manager' => CAP_ALLOW,
        ),
    ),
    'local/session_management:viewall' => array(
        'captype' => 'read',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes' => array(
            'manager' => CAP_ALLOW,
        ),
    ),
);
```

## 📱 API Functions (lib.php)

### Core CRUD Functions:
```php
// Basic CRUD
local_session_management_create_session($data)
local_session_management_get_session($id)
local_session_management_update_session($data)
local_session_management_delete_session($id)

// Advanced Queries
local_session_management_get_sessions_paginated($search, $filters, $page, $perpage, $sort, $dir)
local_session_management_get_sessions_by_teacher($teacherid, $termid)
local_session_management_get_sessions_by_course($courseid, $termid)
local_session_management_get_sessions_by_date($date)

// Calendar Functions
local_session_management_get_weekly_schedule($weekstart, $teacher_filter, $room_filter)
local_session_management_get_monthly_schedule($month, $year, $filters)
local_session_management_get_daily_schedule($date, $filters)

// Conflict Detection
local_session_management_check_conflicts($sessiondata)
local_session_management_get_teacher_conflicts($teacherid, $date, $time)
local_session_management_get_room_conflicts($roomid, $date, $time)
local_session_management_resolve_conflict($conflictid, $resolution)

// Import/Export
local_session_management_import_from_excel($filepath)
local_session_management_export_to_excel($filters)
local_session_management_get_import_template()

// Utility Functions
local_session_management_get_available_rooms($date, $starttime, $endtime)
local_session_management_get_teacher_schedule($teacherid, $termid)
local_session_management_calculate_session_stats($termid)
```

## 🌐 Language Strings

### Core Strings:
```php
$string['pluginname'] = 'Session Management';
$string['manage_sessions'] = 'Manage Sessions';
$string['add_session'] = 'Add New Session';
$string['edit_session'] = 'Edit Session';
$string['delete_session'] = 'Delete Session';
$string['calendar_view'] = 'Calendar View';
$string['weekly_view'] = 'Weekly View';
$string['monthly_view'] = 'Monthly View';

// Form Fields
$string['session_date'] = 'Session Date';
$string['start_time'] = 'Start Time';
$string['end_time'] = 'End Time';
$string['duration_minutes'] = 'Duration (minutes)';
$string['session_type'] = 'Session Type';
$string['max_students'] = 'Maximum Students';

// Session Types
$string['type_regular'] = 'Regular Class';
$string['type_makeup'] = 'Makeup Class';
$string['type_substitute'] = 'Substitute Class';
$string['type_exam'] = 'Examination';

// Status
$string['status_scheduled'] = 'Scheduled';
$string['status_ongoing'] = 'Ongoing';
$string['status_completed'] = 'Completed';
$string['status_cancelled'] = 'Cancelled';

// Conflicts
$string['conflicts_detected'] = 'Conflicts Detected';
$string['teacher_conflict'] = 'Teacher has another session at this time';
$string['room_conflict'] = 'Room is occupied at this time';
$string['resolve_conflicts'] = 'Resolve Conflicts';

// Import/Export
$string['import_sessions'] = 'Import Sessions';
$string['export_sessions'] = 'Export Sessions';
$string['download_template'] = 'Download Template';
$string['import_success'] = 'Successfully imported {$a} sessions';

// Bulk Operations
$string['bulk_operations'] = 'Bulk Operations';
$string['bulk_cancel'] = 'Cancel Selected';
$string['bulk_complete'] = 'Mark as Completed';
$string['bulk_delete'] = 'Delete Selected';
```

## 🧪 Testing Checklist

### Functional Testing:
- [ ] CRUD operations
- [ ] Advanced search/filter
- [ ] Sorting & pagination
- [ ] Bulk operations
- [ ] Calendar views
- [ ] Conflict detection
- [ ] Import/Export functionality
- [ ] Form validation
- [ ] Permissions & security

### UI/UX Testing:
- [ ] Responsive design
- [ ] Professional appearance
- [ ] Loading states
- [ ] Error handling
- [ ] Success messages
- [ ] Accessibility

### Integration Testing:
- [ ] Term Management integration
- [ ] Moodle course integration
- [ ] User management integration
- [ ] Calendar integration

## 🔮 Future Enhancements

### Phase 3+ Features:
- **Room Management Integration**: Auto room booking
- **Attendance Integration**: Link với attendance plugin
- **Email Notifications**: Auto-notify về session changes
- **Mobile App Support**: API endpoints cho mobile
- **Advanced Reporting**: Session statistics và analytics
- **Recurring Sessions**: Tạo series of sessions
- **Session Templates**: Template cho quick creation

---

**Next Steps**: 
1. ✅ Complete Term Management (DONE)
2. 🔄 Create Session Management plugin structure
3. 🔄 Implement database schema
4. 🔄 Build core CRUD functionality
5. 🔄 Add advanced UI features
6. 🔄 Implement calendar views
7. 🔄 Add conflict detection
8. 🔄 Testing & refinement

**Estimated Time**: Week 3 (7 days)  
**Dependency**: Term Management plugin completed ✅
