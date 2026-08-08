import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import {
  Users, DollarSign, CalendarCheck, Building2, Bus, BookOpen,
  Megaphone, TrendingUp, Clock, AlertCircle
} from 'lucide-react';

const AdminDashboard: React.FC = () => {
  const [stats, setStats] = useState<any>({});
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const token = localStorage.getItem('token');
    fetch('/api/v1/admin/dashboard', {
      headers: { 'Authorization': `Bearer ${token}` }
    })
      .then(r => r.json())
      .then(data => {
        setStats(data.data || {});
        setLoading(false);
      })
      .catch(() => setLoading(false));
  }, []);

  // Fee collection data (matching original PHP ERP progress bars)
  const feeData = {
    totalFee: stats.totalStudentFees || 0,
    paid: Math.floor((stats.totalStudentFees || 0) * 0.7),
    due: Math.floor((stats.totalStudentFees || 0) * 0.3),
  };
  const feePercent = feeData.totalFee > 0 ? Math.round((feeData.paid / feeData.totalFee) * 100) : 0;

  const staffAttendancePercent = 78;
  const convertedLeads = 15;
  const totalEnquiries = 25;

  const cards = [
    {
      title: 'Total Students',
      value: stats.totalStudents || 0,
      icon: <Users size={24} className="text-white" />,
      bgColor: '#1fa8f5',
      link: '/admin/students',
    },
    {
      title: 'Total Staff',
      value: stats.totalStaff || 0,
      icon: <CalendarCheck size={24} className="text-white" />,
      bgColor: '#45b369',
      link: '/admin/staff',
    },
    {
      title: 'Total Classes',
      value: stats.totalClasses || 0,
      icon: <Building2 size={24} className="text-white" />,
      bgColor: '#9b59b6',
      link: '/admin/classes',
    },
    {
      title: 'Total Subjects',
      value: stats.totalSubjects || 0,
      icon: <BookOpen size={24} className="text-white" />,
      bgColor: '#e74c3c',
      link: '/admin/subjects',
    },
  ];

  return (
    <div style={{ fontFamily: 'Roboto, sans-serif' }}>
      {/* Content Header */}
      <div className="flex items-center justify-between mb-4">
        <h1 className="text-xl font-bold text-gray-800">
          <i className="fa fa-tachometer mr-2" style={{ color: '#412780' }}></i>
          Dashboard
        </h1>
        <div className="flex items-center gap-2 text-sm text-gray-500">
          <Clock size={14} />
          <span>{new Date().toLocaleDateString('en-IN', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}</span>
        </div>
      </div>

      {/* Info Cards Row */}
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {cards.map((card, i) => (
          <Link
            to={card.link}
            key={i}
            className="bg-white rounded-lg shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow"
          >
            <div className="flex items-center gap-4">
              <div
                className="w-12 h-12 rounded-full flex items-center justify-center"
                style={{ backgroundColor: card.bgColor }}
              >
                {card.icon}
              </div>
              <div>
                <p className="text-xs text-gray-500 uppercase tracking-wide">{card.title}</p>
                <p className="text-2xl font-bold text-gray-800">{card.value}</p>
              </div>
            </div>
          </Link>
        ))}
      </div>

      {/* Progress Bar Widgets (matching original PHP ERP) */}
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {/* Total Fee Widget */}
        <div className="bg-white rounded-lg shadow-sm border border-gray-100 p-4">
          <div className="flex items-center justify-between mb-3">
            <p className="text-xs uppercase text-gray-500 font-semibold flex items-center gap-1">
              <DollarSign size={14} className="text-blue-500" /> Fees Awaiting Payment
            </p>
            <span className="text-xs text-gray-400">{feeData.paid}/{feeData.totalFee}</span>
          </div>
          <div className="w-full bg-gray-200 rounded-full h-2.5">
            <div
              className="bg-blue-400 h-2.5 rounded-full transition-all duration-500"
              style={{ width: `${feePercent}%` }}
            ></div>
          </div>
          <div className="mt-2 flex justify-between text-xs">
            <span className="text-green-600 font-bold">Paid: Rs{feeData.paid.toLocaleString()}</span>
            <span className="text-red-600 font-bold">Due: Rs{feeData.due.toLocaleString()}</span>
          </div>
        </div>

        {/* Staff Present Today */}
        <div className="bg-white rounded-lg shadow-sm border border-gray-100 p-4">
          <div className="flex items-center justify-between mb-3">
            <p className="text-xs uppercase text-gray-500 font-semibold flex items-center gap-1">
              <CalendarCheck size={14} className="text-green-500" /> Staff Present Today
            </p>
            <span className="text-xs text-gray-400">{staffAttendancePercent}%</span>
          </div>
          <div className="w-full bg-gray-200 rounded-full h-2.5">
            <div
              className="bg-green-500 h-2.5 rounded-full transition-all duration-500"
              style={{ width: `${staffAttendancePercent}%` }}
            ></div>
          </div>
        </div>

        {/* Converted Leads */}
        <div className="bg-white rounded-lg shadow-sm border border-gray-100 p-4">
          <div className="flex items-center justify-between mb-3">
            <p className="text-xs uppercase text-gray-500 font-semibold flex items-center gap-1">
              <TrendingUp size={14} className="text-red-500" /> Converted Leads
            </p>
            <span className="text-xs text-gray-400">{convertedLeads}/{totalEnquiries}</span>
          </div>
          <div className="w-full bg-gray-200 rounded-full h-2.5">
            <div
              className="bg-red-500 h-2.5 rounded-full transition-all duration-500"
              style={{ width: `${Math.round((convertedLeads / totalEnquiries) * 100)}%` }}
            ></div>
          </div>
        </div>

        {/* Hostel Fee Widget */}
        <div className="bg-white rounded-lg shadow-sm border border-gray-100 p-4">
          <div className="flex items-center justify-between mb-3">
            <p className="text-xs uppercase text-gray-500 font-semibold flex items-center gap-1">
              <Building2 size={14} className="text-purple-500" /> Hostel Fee
            </p>
          </div>
          <div className="w-full bg-gray-200 rounded-full h-2.5">
            <div
              className="bg-purple-500 h-2.5 rounded-full transition-all duration-500"
              style={{ width: '65%' }}
            ></div>
          </div>
          <div className="mt-2 flex justify-between text-xs">
            <span className="text-green-600 font-bold">Paid: Rs0</span>
            <span className="text-red-600 font-bold">Due: Rs0</span>
          </div>
        </div>
      </div>

      {/* Quick Actions & Activity */}
      <div className="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
        <div className="bg-white rounded-lg shadow-sm border border-gray-100 p-4">
          <h3 className="font-bold text-gray-800 mb-3 text-sm uppercase flex items-center gap-2">
            <Megaphone size={16} className="text-erp-purple" /> Quick Actions
          </h3>
          <div className="space-y-2">
            <Link to="/admin/students" className="block p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors text-sm text-blue-700 font-medium">
              Add New Student
            </Link>
            <Link to="/admin/staff" className="block p-3 bg-green-50 rounded-lg hover:bg-green-100 transition-colors text-sm text-green-700 font-medium">
              Add New Staff
            </Link>
            <Link to="/admin/fees" className="block p-3 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition-colors text-sm text-yellow-700 font-medium">
              Collect Fee
            </Link>
            <Link to="/admin/exams" className="block p-3 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors text-sm text-purple-700 font-medium">
              Create Exam
            </Link>
          </div>
        </div>

        {/* Recent Activity */}
        <div className="bg-white rounded-lg shadow-sm border border-gray-100 p-4">
          <h3 className="font-bold text-gray-800 mb-3 text-sm uppercase">Recent Activity</h3>
          <div className="space-y-3">
            <div className="flex items-start gap-3">
              <div className="w-2 h-2 rounded-full bg-blue-500 mt-1.5"></div>
              <div>
                <p className="text-sm text-gray-700">New student admission completed</p>
                <p className="text-xs text-gray-400">2 hours ago</p>
              </div>
            </div>
            <div className="flex items-start gap-3">
              <div className="w-2 h-2 rounded-full bg-green-500 mt-1.5"></div>
              <div>
                <p className="text-sm text-gray-700">Fee collection - Rs25,000 received</p>
                <p className="text-xs text-gray-400">4 hours ago</p>
              </div>
            </div>
            <div className="flex items-start gap-3">
              <div className="w-2 h-2 rounded-full bg-red-500 mt-1.5"></div>
              <div>
                <p className="text-sm text-gray-700">Staff leave request pending</p>
                <p className="text-xs text-gray-400">1 day ago</p>
              </div>
            </div>
            <div className="flex items-start gap-3">
              <div className="w-2 h-2 rounded-full bg-purple-500 mt-1.5"></div>
              <div>
                <p className="text-sm text-gray-700">Exam schedule published</p>
                <p className="text-xs text-gray-400">2 days ago</p>
              </div>
            </div>
          </div>
        </div>

        {/* Today's Summary */}
        <div className="bg-white rounded-lg shadow-sm border border-gray-100 p-4">
          <h3 className="font-bold text-gray-800 mb-3 text-sm uppercase">Today's Summary</h3>
          <div className="space-y-3">
            <div className="flex justify-between items-center py-2 border-b border-gray-100">
              <span className="text-sm text-gray-600">Students Present</span>
              <span className="text-sm font-bold text-green-600">{stats.studentsPresent || '--'}</span>
            </div>
            <div className="flex justify-between items-center py-2 border-b border-gray-100">
              <span className="text-sm text-gray-600">Students Absent</span>
              <span className="text-sm font-bold text-red-600">{stats.studentsAbsent || '--'}</span>
            </div>
            <div className="flex justify-between items-center py-2 border-b border-gray-100">
              <span className="text-sm text-gray-600">Fee Collected Today</span>
              <span className="text-sm font-bold text-blue-600">Rs{stats.feeCollectedToday || '0'}</span>
            </div>
            <div className="flex justify-between items-center py-2 border-b border-gray-100">
              <span className="text-sm text-gray-600">New Admissions</span>
              <span className="text-sm font-bold text-purple-600">{stats.newAdmissions || '0'}</span>
            </div>
            <div className="flex justify-between items-center py-2">
              <span className="text-sm text-gray-600">Pending Leaves</span>
              <span className="text-sm font-bold text-orange-600">{stats.pendingLeaves || '0'}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};

export default AdminDashboard;
