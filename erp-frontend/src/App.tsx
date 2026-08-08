import React from 'react';
import { Routes, Route, Navigate } from 'react-router-dom';

// Auth Pages
import Login from './pages/auth/Login';
import Register from './pages/auth/Register';
import ForgotPassword from './pages/auth/ForgotPassword';
import ResetPassword from './pages/auth/ResetPassword';

// Admin Pages
import AdminLayout from './components/admin/AdminLayout';
import AdminDashboard from './pages/admin/Dashboard';
import StudentList from './pages/admin/StudentList';
import StaffList from './pages/admin/StaffList';
import ClassSection from './pages/admin/ClassSection';
import FeeManagement from './pages/admin/FeeManagement';
import ExamManagement from './pages/admin/ExamManagement';
import AttendanceManagement from './pages/admin/AttendanceManagement';
import HostelManagement from './pages/admin/HostelManagement';
import TransportManagement from './pages/admin/TransportManagement';
import LibraryManagement from './pages/admin/LibraryManagement';
import ReportsPage from './pages/admin/Reports';
import HomeworkManagement from './pages/admin/Homework';
import ComplaintsPage from './pages/admin/Complaints';
import VisitorsPage from './pages/admin/Visitors';
import DownloadsPage from './pages/admin/Downloads';
import EventsPage from './pages/admin/Events';
import NewsPage from './pages/admin/News';
import CertificatesPage from './pages/admin/Certificates';
import OnlineAdmissionPage from './pages/admin/OnlineAdmission';
import LeaveRequestsPage from './pages/admin/LeaveRequests';
import SettingsPage from './pages/admin/Settings';
import TimetableManagement from './pages/admin/Timetable';
import SubjectsPage from './pages/admin/Subjects';

// User Pages
import UserLayout from './components/user/UserLayout';
import UserDashboard from './pages/user/Dashboard';
import UserTimetable from './pages/user/Timetable';
import UserHomework from './pages/user/Homework';
import UserExam from './pages/user/Exam';

// Student Pages
import StudentLayout from './components/students/StudentLayout';
import StudentDashboard from './pages/students/Dashboard';
import StudentFeeView from './pages/students/FeeView';
import StudentExamView from './pages/students/ExamView';

// Parent Pages
import ParentLayout from './components/parents/ParentLayout';

// Common
import NotFound from './components/common/NotFound';

// Protected Route Component
const ProtectedRoute: React.FC<{ children: React.ReactNode }> = ({ children }) => {
  const token = localStorage.getItem('token');
  return token ? <>{children}</> : <Navigate to="/login" />;
};

const App: React.FC = () => {
  return (
    <Routes>
      {/* Public Routes */}
      <Route path="/login" element={<Login />} />
      <Route path="/register" element={<Register />} />
      <Route path="/forgot-password" element={<ForgotPassword />} />
      <Route path="/reset-password/:token" element={<ResetPassword />} />

      {/* Admin Routes */}
      <Route path="/admin" element={<ProtectedRoute><AdminLayout /></ProtectedRoute>}>
        <Route path="dashboard" element={<AdminDashboard />} />
        <Route path="students" element={<StudentList />} />
        <Route path="staff" element={<StaffList />} />
        <Route path="classes" element={<ClassSection />} />
        <Route path="fees" element={<FeeManagement />} />
        <Route path="exams" element={<ExamManagement />} />
        <Route path="attendance" element={<AttendanceManagement />} />
        <Route path="hostel" element={<HostelManagement />} />
        <Route path="transport" element={<TransportManagement />} />
        <Route path="library" element={<LibraryManagement />} />
        <Route path="reports" element={<ReportsPage />} />
        <Route path="homework" element={<HomeworkManagement />} />
        <Route path="complaints" element={<ComplaintsPage />} />
        <Route path="visitors" element={<VisitorsPage />} />
        <Route path="downloads" element={<DownloadsPage />} />
        <Route path="events" element={<EventsPage />} />
        <Route path="news" element={<NewsPage />} />
        <Route path="certificates" element={<CertificatesPage />} />
        <Route path="online-admission" element={<OnlineAdmissionPage />} />
        <Route path="leave-requests" element={<LeaveRequestsPage />} />
        <Route path="settings" element={<SettingsPage />} />
        <Route path="timetable" element={<TimetableManagement />} />
        <Route path="subjects" element={<SubjectsPage />} />
        <Route path="income" element={<FeeManagement />} />
        <Route path="expenses" element={<FeeManagement />} />
        <Route path="payroll" element={<FeeManagement />} />
      </Route>

      {/* User/Staff Routes */}
      <Route path="/user" element={<ProtectedRoute><UserLayout /></ProtectedRoute>}>
        <Route path="dashboard" element={<UserDashboard />} />
        <Route path="timetable" element={<UserTimetable />} />
        <Route path="homework" element={<UserHomework />} />
        <Route path="exams" element={<UserExam />} />
        <Route path="students" element={<StudentList />} />
        <Route path="attendance" element={<AttendanceManagement />} />
        <Route path="marks" element={<UserExam />} />
        <Route path="profile" element={<UserDashboard />} />
      </Route>

      {/* Student Routes */}
      <Route path="/student" element={<ProtectedRoute><StudentLayout /></ProtectedRoute>}>
        <Route path="dashboard" element={<StudentDashboard />} />
        <Route path="timetable" element={<UserTimetable />} />
        <Route path="homework" element={<UserHomework />} />
        <Route path="exams" element={<StudentExamView />} />
        <Route path="fees" element={<StudentFeeView />} />
        <Route path="attendance" element={<AdminDashboard />} />
        <Route path="books" element={<LibraryManagement />} />
        <Route path="syllabus" element={<AdminDashboard />} />
        <Route path="downloads" element={<AdminDashboard />} />
        <Route path="profile" element={<AdminDashboard />} />
      </Route>

      {/* Parent Routes */}
      <Route path="/parent" element={<ProtectedRoute><ParentLayout /></ProtectedRoute>}>
        <Route path="dashboard" element={<StudentDashboard />} />
        <Route path="student" element={<StudentList />} />
        <Route path="fees" element={<StudentFeeView />} />
        <Route path="attendance" element={<AdminDashboard />} />
        <Route path="exams" element={<StudentExamView />} />
        <Route path="timetable" element={<UserTimetable />} />
        <Route path="homework" element={<UserHomework />} />
        <Route path="syllabus" element={<AdminDashboard />} />
        <Route path="profile" element={<AdminDashboard />} />
      </Route>

      {/* Default */}
      <Route path="/" element={<Navigate to="/login" />} />
      <Route path="*" element={<NotFound />} />
    </Routes>
  );
};

export default App;
