<?php

// routes/web.php

// This file defines routes using the get() and post() helper functions, with named routes.

// Auth Routes
get('/', ['AuthController', 'showLogin'])->name('home');
get('/login', ['AuthController', 'showLogin'])->name('login');
post('/login/process', ['AuthController', 'handleLogin'])->name('login.process');
get('/logout', ['AuthController', 'logout'])->name('logout'); // Logout is typically a POST, but GET for simplicity as per original route

// Registration routes
get('/register/student', ['AuthController', 'showStudentRegisterForm'])->name('register.student');
post('/register/student/process', ['AuthController', 'registerStudent'])->name('register.student.process');
get('/register/dosen', ['AuthController', 'showDosenRegisterForm'])->name('register.dosen');
post('/register/dosen/process', ['AuthController', 'registerDosen'])->name('register.dosen.process');

// Forgot Password routes
get('/forgot-password', ['AuthController', 'showForgotPasswordForm'])->name('password.forgot');
post('/forgot-password/process', ['AuthController', 'handleForgotPasswordRequest'])->name('password.forgot.process');
get('/reset-password', ['AuthController', 'showResetPasswordForm'])->name('password.reset');
post('/reset-password/process', ['AuthController', 'handleResetPassword'])->name('password.reset.process');

// Profile routes (common for all roles)
get('/profile', ['UserController', 'showProfile'])->name('profile.show');
get('/profile/edit', ['UserController', 'showEditForm'])->name('profile.edit');
post('/profile/update', ['UserController', 'updateProfile'])->name('profile.update');
get('/profile/password/change', ['UserController', 'showChangePasswordForm'])->name('profile.password.change');
post('/profile/password/update', ['UserController', 'updatePassword'])->name('profile.password.update');

// Student routes
get('/dashboard', ['DashboardController', 'studentDashboard'])->name('student.dashboard');
get('/courses', ['CourseController', 'listForStudent'])->name('student.courses');
post('/courses/enroll', ['CourseController', 'enrollStudent'])->name('student.courses.enroll');
get('/assignments', ['AssignmentController', 'listForStudent'])->name('student.assignments');
post('/assignments/submit', ['AssignmentController', 'handleSubmission'])->name('student.assignments.submit');
get('/grades', ['GradeController', 'showForStudent'])->name('student.grades');

// Lecturer routes
get('/dosen/dashboard', ['DashboardController', 'dosenDashboard'])->name('dosen.dashboard');
get('/dosen/courses', ['CourseController', 'listForDosen'])->name('dosen.courses');
get('/dosen/courses/create', ['CourseController', 'showCreateForm'])->name('dosen.courses.create');
post('/dosen/courses/store', ['CourseController', 'storeCourse'])->name('dosen.courses.store');
get('/dosen/courses/manage', ['CourseController', 'manageCourse'])->name('dosen.courses.manage');
post('/dosen/assignments/store', ['AssignmentController', 'store'])->name('dosen.assignments.store');
get('/dosen/grading', ['GradingController', 'showGradingPage'])->name('dosen.grading');
post('/dosen/grading/submit', ['GradingController', 'submitGrade'])->name('dosen.grading.submit');
get('/dosen/attendance', ['AttendanceController', 'showPage'])->name('dosen.attendance');
post('/dosen/attendance/save', ['AttendanceController', 'save'])->name('dosen.attendance.save');