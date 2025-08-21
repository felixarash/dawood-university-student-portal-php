# Dawood University Management System with Local Storage

A modern, responsive web application for managing university data including students, courses, and teachers. Data is stored locally in the browser's localStorage.

## Features

- **Local Storage**: All data is saved in your browser's localStorage and persists between sessions
- **Student Management**: Add, view, and delete student records
- **Course Catalog**: Add, view, and delete courses
- **Faculty Directory**: Add, view, and delete teacher information
- **Search Functionality**: Search across all data types (students, courses, teachers)
- **Data Reset**: Option to clear all data and return to initial state
- **Responsive Design**: Beautiful Bootstrap 5 interface that works on all devices

## How to Use

### Managing Students

1. Click on the "Add Student" button
2. Enter student details:
   - Roll Number (required)
   - Full Name (required)
   - Attendance percentage
   - Select up to 3 courses from the dropdown menus
3. Click "Save Student"
4. To delete a student, click the trash icon next to their record

### Managing Courses

1. Click on the "Add Course" button
2. Enter course details:
   - Course Code (required)
   - Course Name (required)
   - Department (defaults to Computer Science)
3. Click "Save Course"
4. To delete a course, click the trash icon next to its record

### Managing Teachers

1. Click on the "Add Teacher" button
2. Enter teacher details:
   - ID Number (required)
   - Full Name (required)
   - Department (defaults to Computer Science)
   - Select a course to assign
3. Click "Save Teacher"
4. To delete a teacher, click the trash icon next to their record

### Search Functionality

1. Use the search box at the top of the page
2. Enter any keyword related to students, courses, or teachers
3. Press Enter or click the search icon
4. The system will show matching results and automatically navigate to the appropriate tab

### Clearing Data

1. Click the "Clear All Data" button at the top of the page
2. Confirm the action when prompted
3. All data will be reset to the initial sample data

## Data Storage

- All data is stored in your browser's localStorage
- Data persists when you refresh the page or close the browser
- Each browser has its own localStorage, so data won't transfer between different browsers or devices
- Clearing your browser cache or using private browsing mode may affect stored data

## Technical Details

- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5
- **Storage**: Browser localStorage API
- **Icons**: Font Awesome 6
- **Design**: Responsive, mobile-first approach

## Browser Support

- Chrome
- Firefox
- Safari
- Edge

Enjoy using the Dawood University Management System!
