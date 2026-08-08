import React, { useState } from 'react';
import { Outlet, Link, useLocation } from 'react-router-dom';
import { useSelector, useDispatch } from 'react-redux';
import { RootState } from '../../store';
import { logout } from '../../store/slices/authSlice';
import {
  LayoutDashboard, Users, DollarSign, CalendarCheck,
  ClipboardList, Bell, LogOut, ChevronLeft, ChevronDown,
  Menu, MessageSquare, Key, UserCircle, BookOpen,
  CalendarClock, FileText
} from 'lucide-react';

interface MenuItem {
  label: string;
  icon: React.ReactNode;
  path: string;
  children?: { label: string; path: string }[];
}

const menuItems: MenuItem[] = [
  { label: 'Dashboard', icon: <LayoutDashboard size={16} />, path: '/parent/dashboard' },
  {
    label: 'Student Info', icon: <Users size={16} />, path: '/parent/student',
    children: [
      { label: 'Student Details', path: '/parent/student' },
      { label: 'Student Attendance', path: '/parent/attendance' },
    ],
  },
  {
    label: 'Fees', icon: <DollarSign size={16} />, path: '/parent/fees',
    children: [
      { label: 'Fee Structure', path: '/parent/fees' },
      { label: 'Fee Payment', path: '/parent/fees' },
      { label: 'Fee History', path: '/parent/fees' },
    ],
  },
  { label: 'Attendance', icon: <CalendarCheck size={16} />, path: '/parent/attendance' },
  {
    label: 'Exams', icon: <ClipboardList size={16} />, path: '/parent/exams',
    children: [
      { label: 'Exam Schedule', path: '/parent/exams' },
      { label: 'View Results', path: '/parent/exams' },
      { label: 'Marksheet', path: '/parent/exams' },
    ],
  },
  { label: 'Timetable', icon: <CalendarClock size={16} />, path: '/parent/timetable' },
  { label: 'Homework', icon: <BookOpen size={16} />, path: '/parent/homework' },
  { label: 'Syllabus', icon: <FileText size={16} />, path: '/parent/syllabus' },
  { label: 'Online Examination', icon: <ClipboardList size={16} />, path: '/parent/exams' },
  { label: 'Profile', icon: <UserCircle size={16} />, path: '/parent/profile' },
];

const ParentLayout: React.FC = () => {
  const location = useLocation();
  const dispatch = useDispatch();
  const { user } = useSelector((state: RootState) => state.auth);
  const [collapsed, setCollapsed] = useState(false);
  const [openMenus, setOpenMenus] = useState<Set<number>>(new Set());
  const [showUserMenu, setShowUserMenu] = useState(false);

  const toggleMenu = (index: number) => {
    setOpenMenus(prev => {
      const next = new Set(prev);
      if (next.has(index)) next.delete(index);
      else next.add(index);
      return next;
    });
  };

  const isActive = (path: string) => location.pathname === path || location.pathname.startsWith(path + '/');

  return (
    <div className="min-h-screen bg-gray-100" style={{ fontFamily: 'Roboto, sans-serif' }}>
      {/* Top Header */}
      <header className="fixed top-0 left-0 right-0 z-50" style={{ height: '50px', backgroundColor: '#5b8c5a' }}>
        <div className="flex items-center h-full px-3">
          <button onClick={() => setCollapsed(!collapsed)} className="mr-3 text-white hover:bg-white/10 p-1 rounded">
            <Menu size={20} />
          </button>
          <Link to="/parent/dashboard" className="text-white font-bold text-lg mr-4">
            Parent Panel
          </Link>
          <div className="flex-1" />
          <Link to="/parent/dashboard" className="text-white text-sm px-3 py-1.5 hover:bg-white/10 rounded flex items-center gap-1">
            <LayoutDashboard size={14} /> Dashboard
          </Link>
          <div className="flex items-center gap-2 ml-3">
            <button className="p-2 text-white hover:bg-white/10 rounded-full relative">
              <Bell size={18} />
              <span className="absolute -top-0.5 -right-0.5 bg-red-500 text-white text-[10px] rounded-full w-4 h-4 flex items-center justify-center">1</span>
            </button>
            <Link to="/parent/chat" className="p-2 text-white hover:bg-white/10 rounded-full">
              <MessageSquare size={18} />
            </Link>
            <div className="relative">
              <button onClick={() => setShowUserMenu(!showUserMenu)} className="flex items-center gap-2 px-3 py-1.5 rounded hover:bg-white/10">
                <div className="w-7 h-7 rounded-full bg-white/20 flex items-center justify-center text-white text-xs font-bold">
                  {user?.fullName?.[0] || 'P'}
                </div>
                <span className="text-sm font-medium hidden md:block">{user?.fullName || 'Parent'}</span>
                <ChevronDown size={14} />
              </button>
              {showUserMenu && (
                <div className="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-xl border border-gray-200 z-50">
                  <div className="p-3 border-b border-gray-100">
                    <h4 className="text-sm font-bold text-gray-800">{user?.fullName || 'Parent'}</h4>
                    <p className="text-xs text-gray-500">Child: {user?.studentName || 'N/A'}</p>
                  </div>
                  <Link to="/parent/profile" className="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                    <UserCircle size={14} /> Profile
                  </Link>
                  <Link to="/parent/settings" className="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                    <Key size={14} /> Change Password
                  </Link>
                  <button onClick={() => { dispatch(logout()); setShowUserMenu(false); }} className="flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 w-full">
                    <LogOut size={14} /> Logout
                  </button>
                </div>
              )}
            </div>
          </div>
        </div>
      </header>

      {/* Sidebar */}
      <aside className={`fixed left-0 top-[50px] z-40 h-full text-white transition-all duration-300 overflow-hidden ${collapsed ? 'w-[70px]' : 'w-[230px]'}`} style={{ backgroundColor: '#4a7a49' }}>
        <div className="flex-1 overflow-y-auto py-2" style={{ scrollbarWidth: 'thin' }}>
          {menuItems.map((item, index) => {
            const hasChildren = item.children && item.children.length > 0;
            const active = isActive(item.path);
            const isOpen = openMenus.has(index);

            return (
              <div key={index}>
                {hasChildren ? (
                  <div
                    className={`flex items-center px-4 py-2.5 cursor-pointer text-sm transition-colors ${active ? 'bg-white/10 text-white font-semibold' : 'text-white/80 hover:bg-white/5 hover:text-white'} ${collapsed ? 'justify-center' : ''}`}
                    onClick={() => !collapsed && toggleMenu(index)}
                  >
                    <span className="flex-shrink-0 mr-3">{item.icon}</span>
                    {!collapsed && (
                      <>
                        <span className="flex-1 truncate">{item.label}</span>
                        <span>{isOpen ? <ChevronDown size={12} /> : <ChevronLeft size={12} className="rotate-180" />}</span>
                      </>
                    )}
                  </div>
                ) : (
                  <Link to={item.path} className={`flex items-center px-4 py-2.5 text-sm transition-colors ${isActive(item.path) ? 'bg-white/10 text-white font-semibold' : 'text-white/80 hover:bg-white/5 hover:text-white'} ${collapsed ? 'justify-center' : ''}`}>
                    <span className="flex-shrink-0 mr-3">{item.icon}</span>
                    {!collapsed && <span className="truncate">{item.label}</span>}
                  </Link>
                )}
                {hasChildren && !collapsed && isOpen && (
                  <div className="bg-black/20">
                    {item.children!.map((child, ci) => (
                      <Link key={ci} to={child.path} className={`flex items-center px-4 pl-11 py-2 text-xs transition-colors ${isActive(child.path) ? 'text-white font-medium' : 'text-white/60 hover:text-white hover:bg-white/5'}`}>
                        <span className="mr-2 text-[10px] opacity-60">»</span>
                        <span className="truncate">{child.label}</span>
                      </Link>
                    ))}
                  </div>
                )}
              </div>
            );
          })}
        </div>
      </aside>

      {/* Main Content */}
      <div className={`transition-all duration-300 ${collapsed ? 'ml-[70px]' : 'ml-[230px]'}`} style={{ paddingTop: '50px' }}>
        <div className="p-4" style={{ minHeight: 'calc(100vh - 50px)' }}>
          <Outlet />
        </div>
        <footer className="text-white py-3 px-6 text-sm text-center" style={{ backgroundColor: '#5b8c5a' }}>
          &copy; {new Date().getFullYear()} Vilsa School Management System. All Rights Reserved. | Powered By: ExpertLMS
        </footer>
      </div>
    </div>
  );
};

export default ParentLayout;
