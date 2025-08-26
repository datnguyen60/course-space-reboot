<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Vietnamese language strings for term management
 *
 * @package    local_term_management
 * @copyright  2024 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Quản Lý Kỳ Học';
$string['plugindesc'] = 'Plugin quản lý kỳ học cho trung tâm đào tạo';
$string['term_management'] = 'Quản Lý Kỳ Học';  // For backward compatibility

// Navigation
$string['termmanagement'] = 'Quản lý kỳ học';
$string['termlist'] = 'Danh sách kỳ học';
$string['addterm'] = 'Thêm kỳ học mới';
$string['editterm'] = 'Chỉnh sửa kỳ học';
$string['templatemanagement'] = 'Quản lý mẫu kỳ học';
$string['templatelist'] = 'Danh sách mẫu';
$string['addtemplate'] = 'Thêm mẫu mới';
$string['edittemplate'] = 'Chỉnh sửa mẫu';
$string['generateterms'] = 'Tạo kỳ học từ mẫu';

// Form fields
$string['termname'] = 'Tên kỳ học';
$string['termcode'] = 'Mã kỳ học';
$string['description'] = 'Mô tả';
$string['startdate'] = 'Ngày bắt đầu';
$string['duration_months'] = 'Thời gian (tháng)';
$string['enddate'] = 'Ngày kết thúc';
$string['enddate_calculated'] = 'Ngày kết thúc (tự động tính)';
$string['isactive'] = 'Đang hoạt động';
$string['sortorder'] = 'Thứ tự sắp xếp';
$string['duration'] = 'Thời gian';

// Actions
$string['edit'] = 'Sửa';
$string['delete'] = 'Xóa';
$string['view'] = 'Xem';
$string['back'] = 'Quay lại';
$string['save'] = 'Lưu';
$string['cancel'] = 'Hủy';

// Messages
$string['termcreated'] = 'Kỳ học đã được tạo thành công';
$string['termupdated'] = 'Kỳ học đã được cập nhật thành công';
$string['termdeleted'] = 'Kỳ học đã được xóa thành công';
$string['noterms'] = 'Chưa có kỳ học nào được tạo';

// Errors
$string['error:termnotfound'] = 'Không tìm thấy kỳ học';
$string['error:cannotcreateterm'] = 'Không thể tạo kỳ học';
$string['error:cannotupdateterm'] = 'Không thể cập nhật kỳ học';
$string['error:cannotdeleteterm'] = 'Không thể xóa kỳ học';
$string['error:invaliddata'] = 'Dữ liệu không hợp lệ';
$string['error:duplicatecode'] = 'Mã kỳ học đã tồn tại';
$string['error:invalidduration'] = 'Thời gian phải từ 1 đến 12 tháng';
$string['error:cannotdeletetemplate'] = 'Không thể xóa mẫu';
$string['error:cannotcreatetemplate'] = 'Không thể tạo mẫu';
$string['error:cannotupdatetemplate'] = 'Không thể cập nhật mẫu';
$string['error:templatenotfound'] = 'Không tìm thấy mẫu';

// Status
$string['active'] = 'Đang hoạt động';
$string['inactive'] = 'Không hoạt động';

// Confirmations
$string['confirmdelete'] = 'Bạn có chắc muốn xóa kỳ học này?';

// Settings
$string['settings'] = 'Cài đặt';
$string['default_duration'] = 'Thời gian mặc định (tháng)';
$string['default_duration_desc'] = 'Thời gian mặc định cho kỳ học mới (1-12 tháng)';

// Privacy
$string['privacy:metadata'] = 'Plugin Quản lý kỳ học không lưu trữ dữ liệu cá nhân của người dùng.';

// Help text
$string['duration_help'] = 'Chọn thời gian kỳ học từ 1 đến 12 tháng. Ngày kết thúc sẽ được tính tự động.';
$string['enddate_help'] = 'Ngày kết thúc được tính tự động dựa trên ngày bắt đầu và thời gian kỳ học.';

// Template management
$string['templateinfo'] = 'Thông tin mẫu';
$string['templatename'] = 'Tên mẫu';
$string['scheduleconfig'] = 'Cấu hình lịch trình';
$string['startmonth'] = 'Tháng bắt đầu';
$string['startday'] = 'Ngày bắt đầu';
$string['endmonth'] = 'Tháng kết thúc';
$string['endday'] = 'Ngày kết thúc';
$string['termsperyear'] = 'Số kỳ mỗi năm';
$string['termper'] = 'kỳ/năm';
$string['namingconfig'] = 'Cấu hình đặt tên';
$string['termname_single'] = 'Tên kỳ học (cho kỳ đơn)';
$string['namepattern'] = 'Mẫu tên kỳ học (cho nhiều kỳ)';
$string['codepattern'] = 'Mẫu mã kỳ học (cho nhiều kỳ)';
$string['namepattern_help'] = 'Sử dụng biến: {start_month} (8,1,2...), {year} (2025), {number} (1,2,3...)';
$string['codepattern_help'] = 'Sử dụng biến: {start_month} (8,1,2...), {year} (25), {number} (1,2,3...)';
$string['templatecreated'] = 'Mẫu đã được tạo thành công';
$string['templateupdated'] = 'Mẫu đã được cập nhật thành công';
$string['templatedeleted'] = 'Mẫu đã được xóa thành công';
$string['notemplates'] = 'Chưa có mẫu nào được tạo';
$string['error:invalidday'] = 'Ngày không hợp lệ cho tháng đã chọn';
$string['error:invalidnamepattern'] = 'Mẫu tên phải chứa ít nhất một biến: {start_month}, {year}, hoặc {number}';
$string['error:invalidcodepattern'] = 'Mẫu mã phải chứa ít nhất một biến: {start_month}, {year}, hoặc {number}';

// Term generation
$string['generatetermsfromtemplate'] = 'Tạo kỳ học từ mẫu';
$string['selecttemplate'] = 'Chọn mẫu';
$string['generateforyear'] = 'Tạo cho năm';
$string['previewterms'] = 'Xem trước kỳ học sẽ tạo';
$string['termsgeneratedsuccess'] = 'Đã tạo thành công {$a} kỳ học';
$string['notermstogenerate'] = 'Không có kỳ học nào để tạo với tiêu chí đã chọn';
$string['autogeneratedterm'] = 'Tự động tạo từ mẫu: {$a}';
$string['confirmgeneration'] = 'Xác nhận tạo kỳ học';
$string['confirmcreate'] = 'Tạo kỳ học';

// Additional missing strings
$string['schedule'] = 'Lịch trình';
$string['naming'] = 'Đặt tên';
$string['months'] = 'tháng';
$string['manual'] = 'Thủ công';

// Additional strings
$string['schedule'] = 'Lịch trình';
$string['naming'] = 'Đặt tên';
$string['manual'] = 'Thủ công';

// Legacy compatibility strings
$string['manage_terms'] = 'Quản lý kỳ học';
$string['add_term'] = 'Thêm kỳ học mới';
$string['edit_term'] = 'Chỉnh sửa kỳ học';
$string['delete_term'] = 'Xóa kỳ học';
$string['name'] = 'Tên';
$string['code'] = 'Mã';
$string['status'] = 'Trạng thái';
$string['actions'] = 'Thao tác';
$string['confirm_delete'] = 'Bạn có chắc muốn xóa kỳ học này?';
$string['duration'] = 'Thời gian';
$string['term_management'] = 'Quản lý kỳ học';
$string['draft'] = 'Bản nháp';
$string['completed'] = 'Hoàn thành';
$string['no_terms'] = 'Không tìm thấy kỳ học nào';

// Term form strings
$string['term_name'] = 'Tên kỳ học';
$string['term_code'] = 'Mã kỳ học';
$string['start_date'] = 'Ngày bắt đầu';
$string['end_date_calculated'] = 'Ngày kết thúc (tự động tính)';
$string['will_be_calculated'] = 'Sẽ được tính tự động';
$string['duration_months_help'] = 'Nhập thời gian theo tháng (ví dụ: 3, 4.5)';
$string['term_name_help'] = 'Nhập tên mô tả cho kỳ học này';
$string['term_code_help'] = 'Nhập mã duy nhất cho kỳ học này (ví dụ: THU2025)';

// Error messages
$string['error_name_required'] = 'Tên kỳ học là bắt buộc';
$string['error_code_required'] = 'Mã kỳ học là bắt buộc';
$string['error_duration_required'] = 'Thời gian là bắt buộc';
$string['sortorder'] = 'Thứ tự sắp xếp';

// Seasons
$string['spring'] = 'Xuân';
$string['summer'] = 'Hè';
$string['autumn'] = 'Thu';
$string['winter'] = 'Đông';

// Status options
$string['status_draft'] = 'Nháp';
$string['status_active'] = 'Đang hoạt động';
$string['status_inactive'] = 'Không hoạt động';
$string['status_completed'] = 'Đã hoàn thành';

// Capabilities
$string['term_management:manage'] = 'Quản lý kỳ học';
$string['term_management:view'] = 'Xem kỳ học';

// Bulk creation
$string['bulk_create_terms'] = 'Tạo Nhiều Kỳ Học';
$string['bulk_creation'] = 'Tạo Kỳ Học Hàng Loạt';
$string['bulkcreation'] = 'Tạo Kỳ Học Hàng Loạt';
$string['bulk_terms_info'] = 'Thông Tin Tạo Kỳ Học Hàng Loạt';
$string['month_selection'] = 'Chọn Tháng';
$string['quick_presets'] = 'Chọn Nhanh';
$string['select_school_year'] = 'Chọn Năm Học (Loại Trừ Hè)';
$string['select_all_months'] = 'Chọn Tất Cả Tháng';
$string['clear_selection'] = 'Bỏ Chọn';
$string['year'] = 'Năm';
$string['start_month'] = 'Tháng Bắt Đầu';
$string['start_day'] = 'Ngày Bắt Đầu';
$string['term_count'] = 'Số Lượng Kỳ Học';
$string['termcount'] = 'Số Lượng Kỳ Học';
$string['name_pattern'] = 'Mẫu Tên';
$string['namepattern_bulk'] = 'Mẫu Tên';
$string['namepattern_bulk_help'] = 'Sử dụng biến: {month} cho số tháng, {year} cho năm, {number} cho số thứ tự kỳ học';
$string['code_pattern'] = 'Mẫu Mã';
$string['codepattern_bulk'] = 'Mẫu Mã';
$string['codepattern_bulk_help'] = 'Sử dụng biến: {month} cho số tháng, {year} cho năm, {number} cho số thứ tự kỳ học';
$string['pattern_help'] = 'Sử dụng biến: {month} cho số tháng, {year} cho năm, {number} cho số thứ tự kỳ học';
$string['namingpatterns'] = 'Mẫu Đặt Tên';
$string['preview_terms'] = 'Xem Trước Kỳ Học';
$string['preview_before_create'] = 'Xem Trước Trước Khi Tạo';
$string['confirmcreation'] = 'Xác Nhận Tạo';
$string['create_terms'] = 'Tạo Kỳ Học';
$string['bulk_generated_term'] = 'Kỳ học tạo hàng loạt';
$string['terms_created_successfully'] = 'Đã tạo thành công {$a} kỳ học';
$string['termscreatedsuccess'] = 'Đã tạo thành công {$a} kỳ học';
$string['notermstogenerate'] = 'Không có kỳ học nào để tạo với tiêu chí đã chọn';
$string['no_preview'] = 'Không có kỳ học nào để xem trước';
$string['error_cannot_delete'] = 'Không thể xóa kỳ học';
$string['term_deleted'] = 'Kỳ học đã được xóa thành công';

// Bulk operations
$string['bulk_operations'] = 'Thao Tác Hàng Loạt';
$string['select_all'] = 'Chọn Tất Cả';
$string['select_none'] = 'Bỏ Chọn';
$string['set_status_active'] = 'Đặt Trạng Thái: Đang Hoạt Động';
$string['set_status_inactive'] = 'Đặt Trạng Thái: Không Hoạt Động';
$string['set_status_completed'] = 'Đặt Trạng Thái: Đã Hoàn Thành';
$string['set_status_draft'] = 'Đặt Trạng Thái: Nháp';
$string['delete_selected'] = 'Xóa Đã Chọn';
$string['apply'] = 'Áp Dụng';
$string['no_terms_selected'] = 'Vui lòng chọn ít nhất một kỳ học';
$string['select_action'] = 'Vui lòng chọn một hành động';
$string['confirm_bulk_delete'] = 'Bạn có chắc muốn xóa các kỳ học đã chọn?';
$string['confirm_bulk_action'] = 'Bạn có chắc muốn áp dụng hành động này cho các kỳ học đã chọn?';
$string['bulk_deleted_success'] = 'Đã xóa thành công {$a} kỳ học';
$string['bulk_status_updated'] = 'Đã cập nhật thành công {$a} kỳ học';
$string['error_no_months_selected'] = 'Vui lòng chọn ít nhất một tháng';
$string['error_invalid_day_for_month'] = 'Ngày {$a->day} không hợp lệ cho tháng {$a->month}';
$string['error:invalidnamepattern_bulk'] = 'Mẫu tên phải chứa ít nhất một biến: {month}, {year}, hoặc {number}';
$string['error:invalidcodepattern_bulk'] = 'Mẫu mã phải chứa ít nhất một biến: {month}, {year}, hoặc {number}';
