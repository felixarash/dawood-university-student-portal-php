# Dawood University Management System

A modern, responsive web application for managing university data including students, courses, and teachers. Built with PHP, MySQL, and Bootstrap 5.

## Features

- **Student Management**: View student records, attendance tracking, and course enrollment
- **Course Catalog**: Browse available courses with department information
- **Faculty Directory**: Teacher information and course assignments
- **Responsive Design**: Beautiful Bootstrap 5 interface that works on all devices
- **Real-time Statistics**: Dashboard with live data counts and analytics
- **Interactive UI**: Smooth animations and user-friendly interface

## Prerequisites

- **Web Server**: XAMPP, WAMP, MAMP, or similar
- **PHP**: Version 7.4 or higher
- **MySQL**: Version 5.7 or higher
- **Web Browser**: Chrome, Firefox, Safari, or Edge

## Installation

### Step 1: Setup Local Server
1. Install and start XAMPP/WAMP
2. Start Apache and MySQL services
3. Verify phpMyAdmin is accessible at `http://localhost/phpmyadmin`

### Step 2: Download/Clone Files
1. Place all project files in your web server directory (e.g., `htdocs` for XAMPP)
2. Make sure all files are in the same folder

### Step 3: Configure Database
1. Open `config.php`
2. Update database credentials if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USERNAME', 'root');
   define('DB_PASSWORD', '');
   define('DB_NAME', 'dawooduni');
   ```

### Step 4: Import Database
**Option A: Using phpMyAdmin (Recommended)**
1. Open phpMyAdmin in your browser
2. Click "Import" tab
3. Choose `enhanced_database.sql` file
4. Click "Go" to import

**Option B: Using Command Line**
```bash
mysql -u root -p < enhanced_database.sql
```

### Step 5: Test and Run
1. Open `setup.html` in your browser for guided setup
2. Test database connection
3. Access main application at `index.php`

## File Structure

```
project/
├── index.html          # Static HTML version with sample data
├── index.php           # Main PHP application with database integration
├── config.php          # Database configuration and utility functions
├── setup.html          # Setup guide and instructions
├── test_connection.php # Database connection test script
├── my.sql             # Original database schema
├── enhanced_database.sql # Enhanced database with sample data
└── README.md          # This file
```

## Database Schema

### Tables
- **students**: Student information, attendance, and course enrollment
- **courses**: Course details and department information
- **teachers**: Faculty information and course assignments

### Sample Data
- 10 students with realistic data
- 10 courses in Computer Science department
- 8 teachers with contact information

## Usage

### Main Application (index.php)
- **Dashboard**: Overview statistics and navigation
- **Students Tab**: View all students with attendance visualization
- **Courses Tab**: Browse course catalog
- **Teachers Tab**: Faculty directory

### Features
- **Responsive Design**: Works on desktop, tablet, and mobile
- **Real-time Data**: Live database connections
- **Interactive Elements**: Smooth animations and hover effects
- **Professional UI**: Modern Bootstrap 5 design

## Customization

### Adding New Data
1. Use phpMyAdmin to add new records
2. Or extend the PHP application with CRUD operations

### Styling
- Modify CSS variables in the `<style>` section
- Update Bootstrap classes for different themes
- Add custom animations and effects

### Database Configuration
- Update `config.php` for different database settings
- Modify table structures in SQL files as needed

## Troubleshooting

### Common Issues

1. **Database Connection Failed**
   - Check if MySQL service is running
   - Verify database credentials in `config.php`
   - Ensure database exists and is imported

2. **Page Not Loading**
   - Check if Apache service is running
   - Verify files are in correct web directory
   - Check file permissions

3. **Data Not Displaying**
   - Verify database import was successful
   - Check browser console for JavaScript errors
   - Test database connection using `test_connection.php`

### Error Debugging
- Enable debug mode in `config.php`
- Check Apache error logs
- Use browser developer tools

## Security Notes

- **Production Use**: Change default database credentials
- **Input Validation**: Extend with proper form validation
- **SQL Injection**: Uses prepared statements where applicable
- **Session Management**: Add user authentication for production

## Browser Support

- Chrome 80+
- Firefox 75+
- Safari 13+
- Edge 80+
- Internet Explorer 11+ (limited support)

## Future Enhancements

- User authentication system
- CRUD operations for all entities
- Advanced reporting and analytics
- Email notifications
- File upload functionality
- Export to PDF/Excel
- Real-time notifications
- Multi-language support

## License

This project is open source and available under the MIT License.

## Support

For issues or questions:
1. Check the troubleshooting section
2. Use the setup guide (`setup.html`)
3. Test database connection first
4. Verify all prerequisites are met

## Contributors

- Development Team
- UI/UX Design Team
- Database Architecture Team

---

**Note**: This is a demo application for educational purposes. For production use, implement proper security measures, user authentication, and data validation.
