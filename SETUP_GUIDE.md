# 🎓 School Website - Login & Registration System Setup Guide

## ✨ क्या बनाया गया है?

एक **professional और attractive** login & registration page बनाया गया है जिसमें:

✅ **Two-way Form Toggle** - Login और Registration आसानी से switch हो सकते हैं  
✅ **Beautiful UI Design** - Modern gradient backgrounds और smooth animations  
✅ **Bilingual Support** - Hindi और English दोनों में text  
✅ **Password Toggle** - Show/Hide password functionality  
✅ **Form Validation** - Email और password की proper validation  
✅ **Dashboard** - Login के बाद user dashboard  
✅ **Profile Management** - User profile edit करने की सुविधा  
✅ **Fully Responsive** - Mobile, tablet और desktop सभी पर perfect  

---

## 📋 Files Created

### 1. **login.php** (Main Login & Registration Page)
   - Attractive UI with side panel
   - Toggle between login and registration
   - Form validation और error handling
   - Session management

### 2. **CSS Files**
   - `assets/css/login-style.css` - Login page styling
   - `assets/css/dashboard-style.css` - Dashboard styling
   - `assets/css/profile-style.css` - Profile page styling

### 3. **PHP Pages**
   - `dashboard.php` - User dashboard after login
   - `profile.php` - User profile management
   - `logout.php` - Session logout

### 4. **Database**
   - Updated `database/school.sql` with users table

---

## 🔧 Setup Instructions

### **Step 1: Database Setup**

```bash
1. XAMPP में phpMyAdmin खोलें
2. "school_db" database select करें
3. SQL tab पर जाएं
4. database/school.sql file upload करें या content paste करें
5. "Execute" करें
```

**OR command line से:**
```bash
mysql -u root school_db < database/school.sql
```

---

### **Step 2: Test करें**

#### **Registration करें:**
1. `http://localhost/school-website/login.php` पर जाएं
2. "Register करें" button पर click करें
3. नीचे दिए गए test credentials से:
   - **Name**: John Doe
   - **Email**: john@example.com
   - **Password**: 123456
4. "REGISTER करें" button click करें

#### **Login करें:**
1. Login tab पर click करें
2. Same email और password डालें
3. "LOGIN करें" button पर click करें
4. Dashboard पर रीडायरेक्ट हो जाएगा

---

## 🎨 Design Features

### **Color Scheme**
- **Primary Color**: `#667eea` (Purple-blue)
- **Secondary Color**: `#764ba2` (Dark purple)
- **Background**: White with gradients

### **Animations**
- ✨ Smooth slide-up animation on page load
- 🎯 Hover effects on buttons
- 🔄 Form transition animations

### **Icons**
- Font Awesome icons used throughout
- Beautiful gradient icon backgrounds

---

## 🔐 Security Features

✅ **Password Hashing**: `password_hash()` से secure  
✅ **Session Management**: Server-side sessions  
✅ **Email Validation**: Regex-based validation  
✅ **SQL Injection Protection**: (mysqli prepared statements recommended for production)  
✅ **CSRF Protection**: (add in production)  

---

## 📱 Responsive Design

```
Desktop  (>1024px): Full 2-column layout
Tablet   (768px-1024px): Adjusted grid
Mobile   (<768px): Single column layout
```

---

## 🗂️ Folder Structure

```
school-website/
├── login.php                          ← Main login/registration page
├── dashboard.php                      ← User dashboard
├── profile.php                        ← Profile management
├── logout.php                         ← Logout
├── assets/
│   ├── css/
│   │   ├── style.css                 ← Main styles (existing)
│   │   ├── login-style.css           ← Login page styles (NEW)
│   │   ├── dashboard-style.css       ← Dashboard styles (NEW)
│   │   └── profile-style.css         ← Profile styles (NEW)
│   ├── images/
│   └── js/
├── database/
│   └── school.sql                    ← Database schema (UPDATED)
└── includes/
    └── db.php                        ← Database connection
```

---

## 📝 Default Test Account (After Setup)

```
Email: john@example.com
Password: 123456
```

---

## 🔄 User Flow

```
1. User visits login.php
   ↓
2. User can Login or Register
   ├─ Register → fills form → validates → saved in DB
   ├─ Login → enters credentials → verifies → creates session
   ↓
3. If logged in → redirects to dashboard.php
   ↓
4. In dashboard → view profile, edit, logout
```

---

## 🎯 Next Steps (Optional Enhancements)

1. **Email Verification**: Registration के बाद email verify करना
2. **Forgot Password**: Password reset functionality
3. **Social Login**: Google/Facebook login integration
4. **Profile Picture Upload**: User photo upload
5. **Two-Factor Authentication**: Extra security layer
6. **Admin Panel**: Admin section बनाना

---

## ❗ Important Notes

1. **Production में बदलाव करें:**
   ```php
   // SQL queries को prepared statements से replace करें
   $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
   $stmt->bind_param("s", $email);
   ```

2. **CSRF Token जोड़ें** production के लिए

3. **HTTPS** use करें production में

4. **Environment variables** में database credentials रखें

---

## 🆘 Troubleshooting

| समस्या | समाधान |
|--------|---------|
| "Database Connection Failed" | db.php में database name, user, password check करें |
| Registration नहीं हो रहा | Database में users table exist करता है, SQL error check करें |
| Login के बाद redirect नहीं हो रहा | Session error हो सकता है, logs check करें |
| CSS load नहीं हो रहा | File path सही है, browser cache clear करें |

---

## 📞 Support

अगर कोई issue आए:
1. Browser console में errors check करें (F12 → Console)
2. phpMyAdmin में database check करें
3. PHP logs check करें (`/xampp/apache/logs/`)

---

**Happy Coding! शुभकामनाएं! 🚀**
