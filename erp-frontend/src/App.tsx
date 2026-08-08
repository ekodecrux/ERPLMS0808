import React from 'react';
import { Routes, Route, Navigate } from 'react-router-dom';
import Login from './pages/auth/Login';
import Register from './pages/auth/Register';
import ForgotPassword from './pages/auth/ForgotPassword';
import ResetPassword from './pages/auth/ResetPassword';

// Admin Pages
import AdminLayout from './components/admin/AdminLayout';
import AdminDashboard from './pages/admin/Dashboard';
import Chat from './pages/admin/Chat';
import StudentList from './pages/admin/StudentList';
import StudentCategories from './pages/admin/students/StudentCategories';
import SchoolHouses from './pages/admin/students/SchoolHouses';
import CbseReportCard from './pages/admin/students/CbseReportCard';
import LiveClass from './pages/admin/LiveClass';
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
import ExpenseManagement from './pages/admin/expenses';
import IncomeManagement from './pages/admin/income';
import StoreManagement from './pages/admin/store';

// User/Staff Pages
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

const ProtectedRoute: React.FC<{ children: React.ReactNode }> = ({ children }) => {
  const token = localStorage.getItem('token');
  return token ? <>{children}</> : <Navigate to="/login" />;
};

const App: React.FC = () => {
  return (
    <Routes>
      <Route path="/login" element={<Login />} />
      <Route path="/register" element={<Register />} />
      <Route path="/forgot-password" element={<ForgotPassword />} />
      <Route path="/reset-password/:token" element={<ResetPassword />} />

      <Route path="/admin" element={<ProtectedRoute><AdminLayout /></ProtectedRoute>}>
        <Route path="dashboard" element={<AdminDashboard />} />
        <Route path="chat" element={<Chat />} />
        
        {/* Student Module */}
        <Route path="students" element={<StudentList />} />
        <Route path="students/categories" element={<StudentCategories />} />
        <Route path="students/houses" element={<SchoolHouses />} />
        <Route path="students/admission" element={<StudentList />} />
        <Route path="students/disabled" element={<StudentList />} />
        <Route path="students/bulk-delete" element={<StudentList />} />
        <Route path="students/multi-class" element={<StudentList />} />
        <Route path="online-admission" element={<OnlineAdmissionPage />} />
        
        {/* CBSE Module */}
        <Route path="cbse/exam-group" element={<ExamManagement />} />
        <Route path="cbse/exam-schedule" element={<ExamManagement />} />
        <Route path="cbse/marks-entry" element={<ExamManagement />} />
        <Route path="cbse/report-card" element={<CbseReportCard />} />

        <Route path="staff" element={<StaffList />} />
        <Route path="staff/designation" element={<StaffList />} />
        <Route path="staff/department" element={<StaffList />} />
        <Route path="staff/assign" element={<StaffList />} />
        
        <Route path="classes" element={<ClassSection />} />
        <Route path="classes/sections" element={<ClassSection />} />
        
        <Route path="fees" element={<FeeManagement />} />
        <Route path="fees/group" element={<FeeManagement />} />
        <Route path="fees/master" element={<FeeManagement />} />
        <Route path="fees/type" element={<FeeManagement />} />
        <Route path="fees/discount" element={<FeeManagement />} />
        <Route path="fees/collection" element={<FeeManagement />} />
        
        <Route path="exams" element={<ExamManagement />} />
        <Route path="exams/group" element={<ExamManagement />} />
        <Route path="exams/schedule" element={<ExamManagement />} />
        <Route path="exams/marks" element={<ExamManagement />} />
        <Route path="exams/marksheet" element={<ExamManagement />} />
        <Route path="exams/grade" element={<ExamManagement />} />
        
        <Route path="attendance" element={<AttendanceManagement />} />
        <Route path="attendance/staff" element={<AttendanceManagement />} />
        <Route path="attendance/subject" element={<AttendanceManagement />} />
        
        <Route path="hostel" element={<HostelManagement />} />
        <Route path="transport" element={<TransportManagement />} />
        <Route path="library" element={<LibraryManagement />} />
        <Route path="reports" element={<ReportsPage />} />
        <Route path="homework" element={<HomeworkManagement />} />
        <Route path="complaints" element={<ComplaintsPage />} />
        <Route path="visitors" element={<VisitorsPage />} />
        <Route path="downloads" element={<DownloadsPage />} />
        <Route path="events" element={<EventsPage />} />
        <Route path="events/email-log" element={<EventsPage />} />
        <Route path="events/sms-log" element={<EventsPage />} />
        <Route path="news" element={<NewsPage />} />
        <Route path="certificates" element={<CertificatesPage />} />
        <Route path="leave-requests" element={<LeaveRequestsPage />} />
        <Route path="settings" element={<SettingsPage />} />
        <Route path="timetable" element={<TimetableManagement />} />
        <Route path="subjects" element={<SubjectsPage />} />
        <Route path="live-class" element={<LiveClass />} />
        <Route path="income" element={<IncomeManagement />} />
        <Route path="expenses" element={<ExpenseManagement />} />
        <Route path="store" element={<StoreManagement />} />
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

      <Route path="/" element={<Navigate to="/login" />} />
      <Route path="*" element={<NotFound />} />
    </Routes>
  );
};

export default App;
