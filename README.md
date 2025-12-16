# DevClub Member Management System

ระบบจัดการข้อมูลสมาชิกชมรมพัฒนาซอฟต์แวร์ (DevClub Member Management System)

## รายละเอียดแอปพลิเคชัน / Application Details

**DevClub Member Management System** เป็นเว็บแอปพลิเคชันที่ใช้สำหรับจัดการข้อมูลสมาชิกของชมรมพัฒนาซอฟต์แวร์ ซึ่งถูกพัฒนาขึ้นด้วย PHP และ MySQL ระบบประกอบด้วยฟีเจอร์พื้นฐานสำหรับจัดการข้อมูลสมาชิก เช่น เพิ่ม แก้ไข และลบข้อมูลสมาชิก โดยมีระบบผู้ดูแลระบบ (Admin) เพื่อควบคุมการเข้าถึงข้อมูลที่สำคัญ

**DevClub Member Management System** is a web application built with PHP and MySQL for managing software development club member information. The system includes basic CRUD (Create, Read, Update, Delete) features to manage member data, with an admin panel to control access to sensitive information.

## คุณสมบัติ / Features

- **แสดงข้อมูลสมาชิก** - แสดงรายการของสมาชิกชมรมทั้งหมดในรูปแบบตาราง
- **เพิ่มสมาชิกใหม่** - ผู้ดูแลสามารถเพิ่มสมาชิกใหม่ได้ผ่านฟอร์ม
- **แก้ไขข้อมูลสมาชิก** - แก้ไขข้อมูลของสมาชิกที่มีอยู่
- **ลบข้อมูลสมาชิก** - ลบข้อมูลของสมาชิกออกจากฐานข้อมูล
- **ระบบล็อกอินผู้ดูแล** - ระบบยืนยันตัวตนสำหรับผู้ดูแลระบบ
- **ออกแบบทันสมัย** - UI ที่เรียบง่ายและใช้งานง่ายโดยใช้ Bootstrap และ CSS

---

- **View Members** - Display all club members in a table format
- **Add New Members** - Admin can add new members via a form
- **Edit Member Info** - Modify existing member details
- **Delete Member Records** - Remove member data from the database
- **Admin Authentication** - Login system for administrators
- **Modern Design** - Clean and user-friendly interface using Bootstrap and CSS

## โครงสร้างไฟล์ / File Structure

- `index.php` - หน้าหลักแสดงรายชื่อสมาชิกของชมรม
- `login.php` - หน้าล็อกอินสำหรับผู้ดูแลระบบ
- `form.php` - ฟอร์มสำหรับเพิ่ม/แก้ไขข้อมูลสมาชิก
- `save.php` - ไฟล์สำหรับบันทึกข้อมูลสมาชิกใหม่หรือแก้ไข
- `delete.php` - ไฟล์สำหรับลบข้อมูลสมาชิก
- `db.php` - การเชื่อมต่อฐานข้อมูล MySQL
- `login_db.php` - การตรวจสอบข้อมูลล็อกอิน
- `logout.php` - ออกจากระบบ
- `setup_admin.php` - ติดตั้งผู้ดูแลระบบเริ่มต้น
- `style.css` - ไฟล์จัดรูปแบบ CSS

---

- `index.php` - Main page displaying club member list
- `login.php` - Admin login page
- `form.php` - Form for adding/editing member information
- `save.php` - File to save new member data or updates
- `delete.php` - File to delete member records
- `db.php` - MySQL database connection
- `login_db.php` - Login verification logic
- `logout.php` - Logout functionality
- `setup_admin.php` - Setup default admin account
- `style.css` - Styling CSS file

## ความต้องการของระบบ / System Requirements

- PHP 7.0 หรือใหม่กว่า (PHP 7.0 or higher)
- MySQL 5.7 หรือใหม่กว่า (MySQL 5.7 or higher)
- Web Server (Apache, Nginx, etc.)

## การติดตั้ง / Installation

1. คัดลอกไฟล์ทั้งหมดไปยังโฟลเดอร์ root ของเว็บเซิร์ฟเวอร์ (ตัวอย่าง: `htdocs` สำหรับ XAMPP)
2. ตั้งค่าการเชื่อมต่อฐานข้อมูลในไฟล์ `db.php`
3. เรียกใช้ไฟล์ `/setup_admin.php` ในเบราว์เซอร์เพื่อติดตั้งตารางฐานข้อมูลและสร้างบัญชีผู้ดูแลเริ่มต้น (ชื่อผู้ใช้: admin, รหัสผ่าน: 1234)
4. เข้าถึงระบบผ่าน `index.php` และใช้ลิงก์ "Login Admin" เพื่อเข้าสู่หน้าจัดการข้อมูล

---

1. Copy all files to your web server's root folder (example: `htdocs` for XAMPP)
2. Configure database connection in `db.php` file
3. Run `/setup_admin.php` in your browser to create database tables and default admin account (username: admin, password: 1234)
4. Access the system via `index.php` and use "Login Admin" link to access management page

## การใช้งาน / Usage

1. เปิดเบราว์เซอร์และเข้าถึง `index.php` เพื่อดูรายชื่อสมาชิก
2. คลิกที่ปุ่ม "Login Admin" เพื่อเข้าสู่ระบบผู้ดูแล
3. ใช้ชื่อผู้ใช้และรหัสผ่านที่ตั้งไว้ในการล็อกอิน (ค่าเริ่มต้น: admin / 1234)
4. หลังจากล็อกอินแล้ว คุณสามารถเพิ่ม แก้ไข หรือลบข้อมูลสมาชิกได้
5. คลิกที่ปุ่ม "Logout" เมื่อคุณทำรายการเสร็จสิ้น
6. หากต้องการเปิดใช้งานผ่านเน็ตสาธารณะ ใช้คำสั่ง `php -S localhost:8000 & ./ngrok http 8000` เพื่อรัน PHP กับ Ngrok

---

1. Open your browser and access `index.php` to view member list
2. Click "Login Admin" button to enter admin panel
3. Use configured username and password to log in (default: admin / 1234)
4. After logging in, you can add, edit, or delete member information
5. Click "Logout" when you're done with administration tasks
6. If you need to expose the application publicly, use the command `php -S localhost:8000 & ./ngrok http 8000` to run PHP with Ngrok

## ข้อมูลประจำระบบ / Default Credentials

- **ชื่อผู้ใช้ / Username**: admin
- **รหัสผ่าน / Password**: 1234
- **หมายเหตุ / Note**: กรุณาเปลี่ยนรหัสผ่านเมื่อใช้งานจริงเพื่อความปลอดภัย

## เทคโนโลยีที่ใช้ / Technologies Used

- **PHP** - Server-side scripting language
- **MySQL** - Database management system
- **Bootstrap 5** - Frontend CSS framework
- **CSS3** - Styling and layout
- **PDO** - Database connectivity layer
- **Sessions** - User authentication management

## การพัฒนาเพิ่มเติม / Future Enhancements

- เพิ่มระบบจัดการสิทธิ์ผู้ใช้งานหลายระดับ
- เพิ่มระบบรายงานและสถิติ
- เพิ่มระบบสำรองข้อมูลอัตโนมัติ
- เพิ่มฟังก์ชันการค้นหาและกรองข้อมูลขั้นสูง

---

- Add multi-level user roles management
- Add reporting and statistics system
- Add automatic backup functionality
- Add advanced search and filtering features