# User Profile System - Complete Implementation

A complete PHP user profile system with registration, login, profile management, and password change functionality.

## Features Implemented

✅ **User Registration**
- Username validation (no spaces, unique)
- Email validation (valid format, unique)
- Password validation (min 6 chars, confirmation match)
- Optional profile picture upload (JPG, JPEG, PNG, GIF, max 2MB)
- Password hashing with `password_hash()`

✅ **User Login**
- Secure authentication with `password_verify()`
- "Remember Me" functionality (30-day secure cookie)
- Automatic redirect based on login status

✅ **Profile Management**
- View profile information (username, email, creation date)
- Display profile picture or default avatar
- Update profile picture with automatic deletion of old picture
- Session-based flash messages

✅ **Password Change**
- Current password verification
- New password validation (min 6 chars, confirmation match)
- Secure password update

✅ **Security Features**
- Session management
- Protected pages (redirect to login if not authenticated)
- Secure password hashing (bcrypt)
- Remember Me with secure random tokens
- HttpOnly cookies
- File upload validation

## Project Structure

```
test-user-profile/
├── uploads/              # Profile pictures directory
├── users.json            # User data storage (JSON)
├── index.php             # Entry point (auto-redirect)
├── register.php          # User registration
├── login.php             # User login
├── profile.php           # User profile (protected)
├── change-password.php   # Password change (protected)
├── logout.php            # Logout handler
└── README.md             # This file
```

## Setup Instructions

### 1. Prerequisites
- PHP 7.4 or higher
- Write permissions for `uploads/` directory and `users.json`

### 2. Installation

```bash
# Navigate to project directory
cd test-user-profile

# Ensure uploads directory exists with write permissions
chmod 755 uploads/

# Ensure users.json is writable
chmod 644 users.json
```

### 3. Running the Application

```bash
# Start PHP built-in server
php -S localhost:8080

# Or use port 8000
php -S localhost:8000
```

### 4. Access the Application

Open your browser and navigate to:
- http://localhost:8080 (auto-redirects to login or profile)
- http://localhost:8080/register.php (registration page)
- http://localhost:8080/login.php (login page)

## Usage Guide

### Registration
1. Go to `register.php`
2. Fill in required fields:
   - Username (no spaces, must be unique)
   - Email (valid format, must be unique)
   - Password (minimum 6 characters)
   - Confirm Password (must match)
3. Optionally upload a profile picture (JPG, PNG, GIF - max 2MB)
4. Click "Register"
5. You'll be redirected to login page

### Login
1. Go to `login.php`
2. Enter username and password
3. Optionally check "Remember Me" to stay logged in for 30 days
4. Click "Login"
5. You'll be redirected to your profile

### Profile Management
1. After logging in, you'll see your profile page
2. View your username, email, and creation date
3. Your profile picture is displayed (or default avatar)
4. To update profile picture:
   - Click "Choose File" under "Update Profile Picture"
   - Select a new image
   - Click "Upload New Picture"
   - Old picture is automatically deleted

### Change Password
1. From profile page, click "Change Password"
2. Enter current password
3. Enter new password (min 6 characters)
4. Confirm new password
5. Click "Change Password"
6. You'll be redirected to profile with success message

### Logout
1. Click "Logout" button from profile page
2. Session is destroyed
3. Remember Me cookie is cleared
4. You'll be redirected to login page

## File Upload Details

### Allowed File Types
- JPG / JPEG
- PNG
- GIF

### File Size Limit
- Maximum: 2MB (2,097,152 bytes)

### File Naming Convention
- Format: `{username}_{timestamp}.{extension}`
- Example: `john_1706543210.jpg`

### Storage
- All profile pictures are stored in `uploads/` directory
- Old pictures are automatically deleted when uploading new ones

## Security Features

### Password Security
- Passwords are hashed using `password_hash()` with `PASSWORD_DEFAULT` (bcrypt)
- Passwords are verified using `password_verify()`
- Minimum 6 characters required

### Session Security
- Sessions started on every protected page
- User must be logged in to access profile and password change pages
- Session cleared on logout

### Remember Me Security
- Secure random token generated with `random_bytes(32)`
- Token stored in HttpOnly cookie (protects against XSS)
- 30-day expiration
- Token removed from database on logout

### File Upload Security
- File type validation (extension check)
- File size validation (max 2MB)
- Unique filename generation (prevents overwrites)

## Data Storage

### users.json Structure
```json
{
    "username": {
        "password": "$2y$12$hashedPasswordHere...",
        "email": "user@example.com",
        "profile_pic": "username_1706543210.jpg",
        "created_at": "2024-01-29",
        "remember_token": "abc123..." // Optional, only if Remember Me is used
    }
}
```

## Testing Checklist

- [x] Can register new user without profile picture
- [x] Can register new user with profile picture
- [x] Cannot register with existing username
- [x] Cannot register with existing email
- [x] Cannot register with invalid email format
- [x] Cannot register with mismatched passwords
- [x] Cannot register with password less than 6 chars
- [x] Cannot upload non-image files
- [x] Cannot upload files larger than 2MB
- [x] Can login with correct credentials
- [x] Cannot login with wrong password
- [x] Remember Me keeps user logged in (30 days)
- [x] Profile page shows user info, email, and picture
- [x] Can update profile picture from profile page
- [x] Old profile picture is deleted when uploading new one
- [x] Cannot access profile.php without login
- [x] Can change password with correct current password
- [x] Cannot change password with wrong current password
- [x] Logout clears session, cookie, and redirects to login
- [x] Flash messages display for success/error actions

## Common Issues & Solutions

### Issue: Cannot upload files
**Solution:** Ensure `uploads/` directory exists and has write permissions
```bash
chmod 755 uploads/
```

### Issue: Cannot save users
**Solution:** Ensure `users.json` has write permissions
```bash
chmod 644 users.json
```

### Issue: Images not displaying
**Solution:** Check that the image path is correct and file exists in `uploads/`

### Issue: Session not persisting
**Solution:** Ensure session is started with `session_start()` at the top of every page

## Browser Compatibility

Works with all modern browsers:
- Chrome / Edge (latest)
- Firefox (latest)
- Safari (latest)

## Notes

- This is a learning project and uses JSON file storage instead of a database
- For production use, consider using a proper database (MySQL, PostgreSQL)
- Add CSRF protection for forms
- Use HTTPS in production
- Consider adding email verification
- Add rate limiting for login attempts
- Implement password reset functionality

## License

Educational project - free to use and modify
