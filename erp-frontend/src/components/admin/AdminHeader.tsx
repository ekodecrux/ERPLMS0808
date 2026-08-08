import React, { useState } from 'react';
import { Link } from 'react-router-dom';
import { Menu, Bell, MessageSquare, ChevronDown, User, Key, LogOut, Search } from 'lucide-react';
import { useSelector, useDispatch } from 'react-redux';
import { RootState } from '../../store';
import { logout } from '../../store/slices/authSlice';

const AdminHeader: React.FC<{ onToggleSidebar: () => void }> = ({ onToggleSidebar }) => {
  const dispatch = useDispatch();
  const { user } = useSelector((state: RootState) => state.auth);
  const [showUserMenu, setShowUserMenu] = useState(false);
  const [showNotifications, setShowNotifications] = useState(false);

  return (
    <header className="fixed top-0 left-0 right-0 z-50" style={{ fontFamily: 'Roboto, sans-serif' }}>
      {/* Main Header - Purple bar */}
      <div className="bg-erp-purple text-white flex items-center" style={{ height: '50px', boxShadow: '0 2px 4px rgba(0,0,0,0.1)' }}>
        {/* Sidebar Toggle */}
        <button
          onClick={onToggleSidebar}
          className="ml-3 mr-2 flex flex-col items-center justify-center rounded-full transition-colors hover:bg-white/10"
          style={{ width: '36px', height: '36px', gap: '3px' }}
        >
          <span className="block w-4 h-[2px] bg-white rounded" />
          <span className="block w-4 h-[2px] bg-white rounded" />
          <span className="block w-4 h-[2px] bg-white rounded" />
        </button>

        {/* Logo */}
        <Link to="/admin/dashboard" className="flex items-center mr-4">
          <span className="logo-mini w-8 h-8 flex items-center justify-center">
            <img src="/logo-small.png" alt="Logo" className="h-7 w-auto" onError={(e) => { (e.target as HTMLImageElement).src = ''; }} />
          </span>
          <span className="logo-lg mx-2">
            <img src="/logo.png" alt="Vilsa School" className="h-6 w-auto" onError={(e) => { (e.target as HTMLImageElement).style.display = 'none'; }} />
          </span>
        </Link>

        {/* School Name */}
        <div className="flex-1 px-3">
          <span className="text-white font-bold text-lg tracking-wide truncate block">
            Vilsa School Management System
          </span>
        </div>

        {/* Top Navigation Menu */}
        <div className="flex items-center gap-1 mr-2">
          <Link to="/admin/dashboard" className="px-3 py-1.5 text-sm font-bold text-white hover:bg-white/10 rounded-md transition-colors">
            <i className="fa fa-tachometer mr-1" style={{ fontFamily: 'Font Awesome 5 Free' }}></i> Dashboard
          </Link>
        </div>

        {/* Right Side Actions */}
        <div className="flex items-center gap-2 px-3">
          {/* Notifications */}
          <div className="relative">
            <button
              onClick={() => { setShowNotifications(!showNotifications); setShowUserMenu(false); }}
              className="relative p-2 text-white hover:bg-white/10 rounded-full transition-colors"
            >
              <Bell size={18} />
              <span className="absolute -top-0.5 -right-0.5 bg-red-500 text-white text-[10px] rounded-full w-4 h-4 flex items-center justify-center font-bold">
                3
              </span>
            </button>
            {showNotifications && (
              <div className="absolute right-0 mt-2 w-72 bg-white rounded-lg shadow-xl border border-gray-200 z-50">
                <div className="p-3 border-b border-gray-100">
                  <h3 className="font-bold text-gray-800 text-sm">Notifications</h3>
                </div>
                <div className="max-h-64 overflow-y-auto">
                  <div className="p-3 hover:bg-gray-50 border-b border-gray-50">
                    <p className="text-sm text-gray-700">New student admission pending</p>
                    <p className="text-xs text-gray-400 mt-1">2 hours ago</p>
                  </div>
                  <div className="p-3 hover:bg-gray-50 border-b border-gray-50">
                    <p className="text-sm text-gray-700">Fee collection reminder</p>
                    <p className="text-xs text-gray-400 mt-1">5 hours ago</p>
                  </div>
                  <div className="p-3 hover:bg-gray-50">
                    <p className="text-sm text-gray-700">Staff leave request</p>
                    <p className="text-xs text-gray-400 mt-1">1 day ago</p>
                  </div>
                </div>
              </div>
            )}
          </div>

          {/* Chat */}
          <Link to="/admin/chat" className="p-2 text-white hover:bg-white/10 rounded-full transition-colors">
            <MessageSquare size={18} />
          </Link>

          {/* User Menu */}
          <div className="relative ml-2">
            <button
              onClick={() => { setShowUserMenu(!showUserMenu); setShowNotifications(false); }}
              className="flex items-center gap-2 px-3 py-1.5 rounded-md hover:bg-white/10 transition-colors"
            >
              <div className="w-7 h-7 rounded-full bg-white/20 flex items-center justify-center text-white text-xs font-bold">
                {user?.firstname?.[0] || 'A'}
              </div>
              <span className="text-sm font-medium hidden md:block">
                {user?.firstname} {user?.lastname}
              </span>
              <ChevronDown size={14} />
            </button>

            {showUserMenu && (
              <div className="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-xl border border-gray-200 z-50">
                <div className="p-3 border-b border-gray-100">
                  <div className="flex items-center gap-3">
                    <div className="w-10 h-10 rounded-full bg-erp-purple flex items-center justify-center text-white text-sm font-bold">
                      {user?.firstname?.[0] || 'A'}
                    </div>
                    <div>
                      <h4 className="text-sm font-bold text-gray-800 capitalize">
                        {user?.firstname} {user?.lastname}
                      </h4>
                      <p className="text-xs text-gray-500 capitalize">{user?.role}</p>
                    </div>
                  </div>
                </div>
                <div className="py-1">
                  <Link
                    to="/admin/settings"
                    onClick={() => setShowUserMenu(false)}
                    className="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors"
                  >
                    <User size={14} className="text-gray-400" />
                    Profile
                  </Link>
                  <Link
                    to="/admin/settings"
                    onClick={() => setShowUserMenu(false)}
                    className="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors"
                  >
                    <Key size={14} className="text-gray-400" />
                    Change Password
                  </Link>
                  <div className="border-t border-gray-100 my-1" />
                  <button
                    onClick={() => { dispatch(logout()); setShowUserMenu(false); }}
                    className="flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 w-full transition-colors text-left"
                  >
                    <LogOut size={14} />
                    Logout
                  </button>
                </div>
              </div>
            )}
          </div>
        </div>
      </div>

      {/* Secondary Navigation Bar (matching original PHP ERP top menu) */}
      <div className="bg-white border-b border-gray-200 flex items-center px-4" style={{ height: '42px' }}>
        <div className="flex items-center gap-4 overflow-x-auto">
          <Link to="/admin/students" className="text-erp-purple font-bold text-sm whitespace-nowrap hover:text-erp-purple-light transition-colors flex items-center gap-1">
            <i className="fa fa-user-plus text-xs"></i> Student Module
          </Link>
          <Link to="/admin/fees" className="text-erp-purple font-bold text-sm whitespace-nowrap hover:text-erp-purple-light transition-colors flex items-center gap-1">
            <i className="fa fa-money text-xs"></i> Fee Module
          </Link>
          <Link to="/admin/attendance" className="text-erp-purple font-bold text-sm whitespace-nowrap hover:text-erp-purple-light transition-colors flex items-center gap-1">
            <i className="fa fa-calendar-check-o text-xs"></i> Attendance
          </Link>
          <Link to="/admin/exams" className="text-erp-purple font-bold text-sm whitespace-nowrap hover:text-erp-purple-light transition-colors flex items-center gap-1">
            <i className="fa fa-map-o text-xs"></i> Examinations
          </Link>
          <Link to="/admin/certificates" className="text-erp-purple font-bold text-sm whitespace-nowrap hover:text-erp-purple-light transition-colors flex items-center gap-1">
            <i className="fa fa-newspaper-o text-xs"></i> Certificates
          </Link>
          <Link to="/admin/classes" className="text-erp-purple font-bold text-sm whitespace-nowrap hover:text-erp-purple-light transition-colors flex items-center gap-1">
            <i className="fa fa-mortar-board text-xs"></i> Academics
          </Link>
          <Link to="/admin/library" className="text-erp-purple font-bold text-sm whitespace-nowrap hover:text-erp-purple-light transition-colors flex items-center gap-1">
            <i className="fa fa-book text-xs"></i> Library
          </Link>
          <Link to="/admin/reports" className="text-erp-purple font-bold text-sm whitespace-nowrap hover:text-erp-purple-light transition-colors flex items-center gap-1">
            <i className="fa fa-line-chart text-xs"></i> Reports
          </Link>
          <Link to="/admin/settings" className="text-erp-purple font-bold text-sm whitespace-nowrap hover:text-erp-purple-light transition-colors flex items-center gap-1">
            <i className="fa fa-gears text-xs"></i> Settings
          </Link>
        </div>
      </div>
    </header>
  );
};

export default AdminHeader;
