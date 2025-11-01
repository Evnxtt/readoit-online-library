<div align="center">

![Readoit Logo](assets/img/log.png)

# Readoit - Online Library Management System

[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0%2B-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![License](https://img.shields.io/github/license/Readoit/library?style=for-the-badge)](LICENSE)
[![Version](https://img.shields.io/badge/Version-1.0.0-informational?style=for-the-badge)](https://github.com)

**A comprehensive web-based library management system that allows users to read books online**

[Quick Start](#installation) • [Features](#features) • [Technology Stack](#technology-stack) • [Contributing](#contributing)

</div>

---

Readoit is a comprehensive web-based library management system that allows users to read books online. The platform offers a user-friendly interface for both general readers and children, with different access levels including admin, operator, and user roles.

## Features

<div align="center">

| Category | Features | Status |
|----------|----------|---------|
| 🔐 **User Management** | Multiple user types, secure authentication | ✅ Active |
| 📚 **Book Management** | Categorization, upload, search | ✅ Active |
| ⭐ **Rating System** | 5-star rating system | ✅ Active |
| 📱 **UI/UX** | Responsive design, intuitive navigation | ✅ Active |

</div>

<div align="center">

### 🎯 Key Features Overview

| Feature | Description | User Impact |
|---------|-------------|-------------|
| **Multi-User System** | Different access levels for different users | Tailored experience |
| **Book Categorization** | Children vs General books | Age-appropriate content |
| **Search & Rating** | Find books and rate them | Better discovery |
| **Responsive UI** | Works on all devices | Accessible anywhere |

</div>

### User Management
- **Multiple User Types**: Supports different user categories (Anak/Children, Umum/General, Operator, Admin)
- **User Registration & Login**: Secure authentication system for different user types
- **Session Management**: Proper session handling for user security

### Book Management
- **Categorized Content**: Separate sections for children's books and general books
- **Book Upload**: Admin and operator can add new books with cover images
- **Book Details**: Each book includes rating, publication date, and downloadable content
- **Search Functionality**: Users can search for books within the library

### Rating System
- **5-Star Rating**: Users can rate books to provide feedback and help others discover quality content
- **Visual Rating Display**: Star ratings displayed clearly on book cards

### User Interface
- **Responsive Design**: Works well on different screen sizes
- **Carousel Display**: Features a rotating banner for highlighting books
- **Intuitive Navigation**: Simple menu system for easy access to different sections

## Technology Stack

<div align="center">

| Technology | Purpose | Version |
|------------|---------|---------|
| ![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white) | Backend Logic | 7.4+ |
| ![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white) | Database | 8.0+ |
| ![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white) | Markup | HTML5 |
| ![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white) | Styling | CSS3 |
| ![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black) | Client-side Logic | ES6+ |
| ![Bootstrap](https://img.shields.io/badge/Bootstrap-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white) | Frontend Framework | 5.3+ |

</div>

### External Libraries & APIs

| Library | Purpose | Badge |
|---------|---------|-------|
| [jQuery](https://jquery.com/) | DOM Manipulation | ![jQuery](https://img.shields.io/badge/jQuery-0769AD?style=for-the-badge&logo=jquery&logoColor=white) |
| [jQuery RateYo](https://rateyo.fundoocode.ninja/) | Star Rating System | ![Star Rating](https://img.shields.io/badge/Rating-★%20★%20★%20★%20★-yellow?style=for-the-badge) |
| [Font Awesome](https://fontawesome.com/) | Icons | ![Font Awesome](https://img.shields.io/badge/Font_Awesome-339AF0?style=for-the-badge&logo=fontawesome&logoColor=white) |
| [Google Fonts](https://fonts.google.com/) | Typography | ![Google Fonts](https://img.shields.io/badge/Google_Fonts-4285F4?style=for-the-badge&logo=googlefonts&logoColor=white) |
| [Swiper.js](https://swiperjs.com/) | Carousel/Slider | ![Swiper](https://img.shields.io/badge/Swiper-6332F6?style=for-the-badge&logo=swiper&logoColor=white) |

## Installation

<div align="center">

### Prerequisites
![XAMPP](https://img.shields.io/badge/XAMPP-EB9B3F?style=for-the-badge&logo=apache&logoColor=white)
![Browser](https://img.shields.io/badge/Browser-Chrome%20%7C%20Firefox%20%7C%20Safari-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)

</div>

### Quick Setup Guide

<div align="center">

| Step | Action | Commands/Paths |
|------|--------|----------------|
| 1 | Install XAMPP | [Download Here](https://www.apachefriends.org/download.html) |
| 2 | Place Files | `htdocs/Readoit/` |
| 3 | Start Services | Apache + MySQL |
| 4 | Access App | `http://localhost/Readoit` |

</div>

#### Detailed Setup

1. **Download and Install XAMPP** <kbd>Step 1</kbd>
   - Download XAMPP from the [official website](https://www.apachefriends.org/download.html)
   - Install it on your system following the installation wizard

2. **Deploy Project Files** <kbd>Step 2</kbd>
   - Extract this project folder to your XAMPP htdocs directory:
     - **Windows**: `C:\xampp\htdocs\Readoit`
     - **Linux/Mac**: `/opt/lampp/htdocs/Readoit`

3. **Database Setup** <kbd>Step 3</kbd>
   - Start **Apache** and **MySQL** in XAMPP Control Panel
   - Access [phpMyAdmin](http://localhost/phpmyadmin) in your browser
   - Create a new database named `readoit`
   - Import the database structure (if available in a separate .sql file)

4. **Database Configuration** <kbd>Step 4</kbd>
   - Open `koneksi.php` file
   - Verify connection details:
     ```php
     $koneksi = mysqli_connect("localhost","root","","readoit");
     ```
   - Update credentials if needed

5. **Launch Application** <kbd>Final Step</kbd>
   - Open your browser and navigate to `http://localhost/Readoit`
   - The application should now be running

## User Access Levels

<div align="center">

| Role | Permissions | Access Level |
|------|-------------|--------------|
| ![Admin Badge](https://img.shields.io/badge/Admin-red?style=for-the-badge&logo=shield&logoColor=white) | Full System Management | 🔥 Highest |
| ![Operator Badge](https://img.shields.io/badge/Operator-orange?style=for-the-badge&logo=admin&logoColor=white) | Category Management | ⚡ High |
| ![General Badge](https://img.shields.io/badge/Umum-blue?style=for-the-badge&logo=book&logoColor=white) | Book Reading | ✅ Standard |
| ![Child Badge](https://img.shields.io/badge/Anak-green?style=for-the-badge&logo=child-friendly&logoColor=white) | Child Content | 🛡️ Restricted |

</div>

### Role Descriptions

<div align="center">

| Role | Permissions | Capabilities |
|------|-------------|--------------|
| **Admin** | <ul><li>- Manage all books</li><li>- User management</li><li>- System configuration</li></ul> | ![Full Access](https://img.shields.io/badge/Access-Full-red?style=flat) |
| **Operator** | <ul><li>- Category-specific management</li><li>- Upload content</li><li>- Edit books</li></ul> | ![Limited Access](https://img.shields.io/badge/Access-Limited-orange?style=flat) |
| **General** | <ul><li>- Browse books</li><li>- Read content</li><li>- Rate books</li></ul> | ![Read Access](https://img.shields.io/badge/Access-Read-blue?style=flat) |
| **Children** | <ul><li>- Child-appropriate content</li><li>- Age-appropriate books</li><li>- Safe browsing</li></ul> | ![Child Safe](https://img.shields.io/badge/Access-Child_Safe-green?style=flat) |

</div>

1. **Admin** 🔧
   - Full system management capabilities
   - Can manage all books (add, edit, delete)
   - Can manage accounts and user permissions
   - System configuration access

2. **Operator** ⚙️
   - Limited management capabilities
   - Can manage books in their designated category
   - Can upload and edit content
   - Category-specific access

3. **Umum (General User)** 📚
   - Regular book reader access
   - Can browse and read general books
   - Can rate books and provide feedback
   - Standard user experience

4. **Anak (Children User)** 👧👦
   - Child-specific content access
   - Access to child-appropriate content only
   - Age-appropriate book categories
   - Safe and secure environment

## File Structure Overview

```
Readoit/
├── index.php (Main landing page)
├── login.php (User login page)
├── register.php (User registration page)
├── koneksi.php (Database connection)
├── admin/
│   ├── AdminAkun.php (Account management)
│   ├── AdminAnak.php (Children book management)
│   ├── AdminUmum.php (General book management)
│   └── ...
├── menu/
│   ├── MAnak.php (Children menu)
│   ├── MUmum.php (General menu)
│   ├── MAdminU.php (Admin menu general books)
│   └── ...
├── buku/
│   ├── BukuAnak.php (Children book viewer)
│   ├── BukuUmum.php (General book viewer)
│   └── ...
├── assets/ (CSS, JS, images)
├── sampul/ (Book cover images)
├── Buku/ (Book files)
└── README.md
```

## Database Schema

The application uses a MySQL database with the following main tables:

- `account`: Stores user information (name, email, password, category)
- `buku_umum`: General books data (name, cover image, file, rating)
- `buku_anak`: Children books data (name, cover image, file, rating)

## Security Features

- Session-based authentication
- Input validation
- Proper access controls based on user roles
- Secure file upload handling

## Usage

<div align="center">

### 📋 User Guide

| User Type | Main Functions | Access Level |
|-----------|----------------|--------------|
| 📚 **General Users** | Browse, Read, Rate | Standard Access |
| 👨‍💼 **Admins** | Manage, Add, Configure | Full Access |
| 👩‍💼 **Operators** | Upload, Edit | Category Access |
| 👧👦 **Children** | Read, Explore | Safe Access |

</div>

### For General Users: 📚
<div align="center">

| Step | Action | Description |
|------|--------|-------------|
| 1 | 📝 Register | Create a new account |
| 2 | 🔐 Login | Access your account |
| 3 | 🔍 Browse | Search for books |
| 4 | 📖 Read | Enjoy online books |
| 5 | ⭐ Rate | Share your feedback |

</div>

1. Register for an account
2. Login with your credentials
3. Browse and search for books
4. Read books online or download them
5. Rate books you've read

### For Admins: 👨‍💼
<div align="center">

| Step | Action | Description |
|------|--------|-------------|
| 1 | 🔐 Login | Access admin panel |
| 2 | ➕ Add | Upload new books |
| 3 | 👥 Manage | Handle user accounts |
| 4 | ✏️ Edit | Update existing books |
| 5 | 📊 Monitor | Track system usage |

</div>

1. Login to the admin panel
2. Add new books with covers and content
3. Manage user accounts
4. Edit or delete existing books
5. Monitor system usage

## Contributing

<div align="center">

### 🤝 Want to contribute? We welcome all contributions!

[![PRs Welcome](https://img.shields.io/badge/PRs-Welcome-brightgreen?style=for-the-badge&logo=github)](http://makeapullrequest.com)
[![GitHub contributors](https://img.shields.io/github/contributors/Readoit/library?style=for-the-badge&logo=github)](https://github.com/Readoit/library/graphs/contributors)

</div>

<div align="center">

| Step | Command | Description |
|------|---------|-------------|
| 1 | `git clone ...` | Clone the repository |
| 2 | `git checkout -b feature` | Create feature branch |
| 3 | `git add .` | Add changes |
| 4 | `git commit -m "feat: description"` | Commit changes |
| 5 | `git push origin feature` | Push to GitHub |
| 6 | Pull Request | Open PR on GitHub |

</div>

1. 🍴 **Fork** the repository
2. 🌿 **Create** a new branch (`git checkout -b feature/amazing-feature`)
3. 📝 **Make** your changes
4. ✅ **Test** your changes
5. 💾 **Commit** changes (`git commit -m 'Add amazing feature'`)
6. ⬆️ **Push** to the branch (`git push origin feature/amazing-feature`)
7. 🔄 **Open** a pull request

## License

This project is created for educational purposes as part of a library management system. The code is open for learning and educational use.

## Support

If you encounter any issues with the installation or usage, please check:

1. Ensure your XAMPP server is running properly
2. Verify database connection settings
3. Check file permissions
4. Confirm all dependencies are properly installed

## Acknowledgments

- Bootstrap framework for responsive design
- jQuery for enhanced functionality
- Third-party libraries mentioned in the tech stack
- Template design from BootstrapMade

---

<div align="center">

# 📚 Thank You for Using Readoit! 📚

### Connect with the Project

[![GitHub](https://img.shields.io/badge/GitHub-100000?style=for-the-badge&logo=github&logoColor=white)](https://github.com/)
[![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)

### Project Stats

![GitHub commit activity](https://img.shields.io/github/commit-activity/m/Readoit/library?style=for-the-badge&logo=github)
![GitHub repo size](https://img.shields.io/github/repo-size/Readoit/library?style=for-the-badge&logo=github)
![GitHub language count](https://img.shields.io/github/languages/count/Readoit/library?style=for-the-badge&logo=github)

---

**Project Name**: Readoit  
**Version**: 1.0  
**Language**: PHP/MySQL  
**Category**: Library Management System

### 🌟 Star this repo if you find it helpful!

</div>