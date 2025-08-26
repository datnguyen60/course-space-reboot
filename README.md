# Đề tài: Hệ thống hỗ trợ dành cho trung tâm dạy và học sử dụng framework Moodle

## 1. Mục tiêu
Xây dựng hệ thống quản lý dạy và học cho trung tâm, tối ưu hóa các luồng xử lý nghiệp vụ, đảm bảo thuận tiện cho người dùng.

## 2. Stakeholder chính
- Quản lý trung tâm
- Giảng viên
- Trợ giảng
- Sinh viên
- Phụ huynh

## 3. Chức năng chính

### 3.1 Quản lý cơ bản
- Quản lý kỳ học: Thêm, sửa, xóa kỳ học
- Quản lý môn học: Thêm, sửa, xóa môn học
- Quản lý thời khóa biểu, buổi học: Thêm, sửa, xóa
- Quản lý người dùng: Phân quyền, thêm/sửa/xóa tài khoản

### 3.2 Quản lý nghỉ dạy và dạy bù
- Quản lý yêu cầu nghỉ buổi dạy: Thêm, sửa, xóa (giảng viên gửi, quản lý duyệt hoặc hủy trực tiếp)
- Quản lý buổi dạy bù: Thêm, sửa, xóa (giảng viên và quản lý)
- Quản lý dạy thay: Phân công giảng viên dạy thay khi có yêu cầu nghỉ/hủy

### 3.3 Quản lý phòng học và điểm danh
- Quản lý phòng học và thiết bị: Thêm, sửa, xóa phòng, quản lý thiết bị
- Đặt phòng cho buổi học/thi: Kiểm tra phòng trống, đặt phòng
- Điểm danh sinh viên: Điểm danh online/offline, báo cáo tham gia

### 3.4 Quản lý tài chính
- Quản lý lương giảng viên: Tính lương theo giờ dạy, phụ cấp dạy thay/bù
- Quản lý học phí: Tính học phí, theo dõi thanh toán, báo cáo doanh thu

### 3.5 Quản lý kỳ thi và đánh giá
- Quản lý kỳ thi: Lập lịch thi, phân công coi thi
- Quản lý điểm số: Nhập điểm, báo cáo kết quả
- Đánh giá môn học: Thu thập feedback từ sinh viên về môn học
- Đánh giá giảng viên: Thu thập feedback về chất lượng giảng dạy
- Hệ thống tiêu chí đánh giá: Cấu hình tiêu chí đánh giá linh hoạt

### 3.6 Quản lý tài liệu và thông tin
- Kho tài liệu học tập: Upload, quản lý, phân loại tài liệu
- Hệ thống duyệt tài liệu: Kiểm duyệt chất lượng tài liệu
- Chia sẻ tài liệu: Chia sẻ tài liệu đến môn học cụ thể
- Tìm kiếm và đánh giá tài liệu: Hệ thống tìm kiếm thông minh
- Hệ thống thông báo: Gửi thông báo, nhắn tin giữa các stakeholder
- Báo cáo và thống kê: Tạo báo cáo tổng hợp, xuất Excel/PDF

### 3.7 Tính năng nâng cao
- Backup và phục hồi dữ liệu: Tự động backup, phục hồi khi cần
- API và tích hợp: REST API cho mobile app, tích hợp hệ thống bên ngoài
- Audit và bảo mật: Ghi log hoạt động, 2FA, phân quyền chi tiết

## 4. Tài liệu thiết kế

### 📋 [Cấu hình hệ thống](docs/config.md)
Mô tả các thông số cấu hình nghiệp vụ, bảng config và giao diện quản trị.

### 🗄️ [Thiết kế cơ sở dữ liệu](docs/database.md)
Thiết kế các bảng mở rộng tích hợp với Moodle, quan hệ dữ liệu.

### 🔄 [Luồng nghiệp vụ](docs/flows.md)
Chi tiết các luồng xử lý nghiệp vụ từ đăng nhập đến các chức năng chính.

### 🔧 [API và Kiến trúc](docs/api-architecture.md)
Thiết kế REST API, WebSocket, kiến trúc hệ thống và các mô hình dữ liệu.

### 🚀 [Deployment và DevOps](docs/deployment-devops.md)
Hướng dẫn triển khai, CI/CD pipeline, monitoring và bảo mật.

### 🗺️ [Project Roadmap](docs/project-roadmap.md)
Kế hoạch chi tiết 14 tuần phát triển với milestones và tracking.

## 5. Cấu trúc dự án

```
├── docs/                          # Tài liệu thiết kế
│   ├── config.md                  # Cấu hình hệ thống
│   ├── database.md                # Thiết kế database
│   ├── flows.md                   # Luồng nghiệp vụ
│   ├── api-architecture.md        # API và kiến trúc
│   └── deployment-devops.md       # Deployment và DevOps
├── moodle/                        # Moodle core
│   ├── local/                     # Custom plugins
│   │   ├── term_management/       # Plugin quản lý kỳ học
│   │   ├── session_management/    # Plugin quản lý buổi học
│   │   ├── leave_management/      # Plugin quản lý nghỉ dạy
│   │   ├── room_management/       # Plugin quản lý phòng học
│   │   ├── attendance_management/ # Plugin điểm danh
│   │   ├── salary_management/     # Plugin quản lý lương
│   │   ├── tuition_management/    # Plugin quản lý học phí
│   │   ├── exam_management/       # Plugin quản lý kỳ thi
│   │   ├── course_evaluation/     # Plugin đánh giá môn học
│   │   ├── document_repository/   # Plugin kho tài liệu học tập
│   │   └── notification_system/   # Plugin thông báo
│   └── theme/                     # Custom theme
├── moodle_data/                   # Moodle data directory
├── mariadb_data/                  # Database data
├── docker-compose.yml             # Docker configuration
└── README.md                      # Tài liệu chính
```

## 6. Công nghệ sử dụng

### Backend
- **Moodle 4.3+**: LMS framework chính
- **PHP 8.1+**: Ngôn ngữ lập trình backend
- **MariaDB 10.6+**: Cơ sở dữ liệu chính
- **Redis 7+**: Cache và session storage

### Frontend
- **HTML5/CSS3/JavaScript**: Giao diện web cơ bản
- **Bootstrap 5**: CSS framework
- **jQuery**: JavaScript library
- **Chart.js**: Biểu đồ và thống kê

### DevOps & Deployment
- **Docker & Docker Compose**: Containerization
- **Nginx**: Web server và reverse proxy
- **GitHub Actions**: CI/CD pipeline
- **Prometheus + Grafana**: Monitoring
- **ELK Stack**: Logging và analytics

### Mobile & API
- **REST API**: API cho mobile app
- **WebSocket**: Real-time communication
- **JWT**: Authentication tokens
- **React Native** (tương lai): Mobile app

## 7. Yêu cầu hệ thống

### Môi trường phát triển
- Docker & Docker Compose
- PHP 8.1+ với extensions: mbstring, xml, gd, zip, intl
- Composer (PHP package manager)
- Node.js 16+ và npm
- Git

### Môi trường production
- Linux Server (Ubuntu 20.04+ hoặc CentOS 8+)
- 4GB RAM tối thiểu (8GB khuyến nghị)
- 50GB disk space tối thiểu
- SSL certificate
- Domain name

## 8. Cài đặt và chạy dự án

### 8.1 Clone repository
```bash
git clone https://github.com/your-username/do-an-tot-nghiep.git
cd do-an-tot-nghiep
```

### 8.2 Chạy với Docker
```bash
# Development environment
docker-compose up -d

# Truy cập:
# - Moodle: http://localhost:8080
# - phpMyAdmin: http://localhost:8081
# - Redis: localhost:6379
```

### 8.3 Cấu hình Moodle lần đầu
1. Truy cập http://localhost:8080
2. Làm theo hướng dẫn cài đặt Moodle
3. Cấu hình database connection
4. Tạo tài khoản admin
5. Cài đặt các plugin custom

## 9. Kế hoạch triển khai

### 📋 Roadmap tổng quan (14 tuần):
- **Phase 1** (Tuần 1-2): Foundation & Setup ✅
- **Phase 2** (Tuần 3-5): Core Features 🔄
- **Phase 3** (Tuần 6-9): Advanced Features
- **Phase 4** (Tuần 10-11): Analytics & Reporting  
- **Phase 5** (Tuần 12-13): UI/UX Enhancement
- **Phase 6** (Tuần 14): Testing & Deployment

👉 **[Xem roadmap chi tiết](docs/project-roadmap.md)** với milestones và tracking

### 🎯 Trạng thái hiện tại (Tuần 2):
- ✅ **Đã hoàn thành**: Environment setup, Database design, Documentation
- 🔄 **Đang làm**: local_term_management plugin  
- ⏳ **Tiếp theo**: Session management, Leave management

## 10. Liên hệ và đóng góp

- **Tác giả**: [Tên của bạn]
- **Email**: [email@example.com]
- **GitHub**: [https://github.com/your-username]

Mọi đóng góp và feedback đều được hoan nghênh! Vui lòng tạo issue hoặc pull request.
