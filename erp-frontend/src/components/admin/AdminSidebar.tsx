import React, { useState } from 'react';
import { Link, useLocation } from 'react-router-dom';
import {
  Users, DollarSign, CalendarCheck, Map, Newspaper, Rss, GraduationCap, Bus,
  Building2, Megaphone, Package, Network, CreditCard, Receipt, Factory,
  List, Video, Download, TestTube, BookOpen, UserCheck, BarChart3, Settings,
  Shield, Globe, ChevronLeft, ChevronDown, Search
} from 'lucide-react';

interface MenuItem {
  label: string;
  icon: React.ReactNode;
  path?: string;
  children?: { label: string; path: string }[];
}

const menuItems: MenuItem[] = [
  {
    label: 'Student Module',
    icon: <Users size={16} />,
    children: [
      { label: 'Student Details', path: '/admin/students' },
      { label: 'Student Admission', path: '/admin/students' },
      { label: 'Renew Form', path: '/admin/students' },
      { label: 'Online Admission', path: '/admin/online-admission' },
      { label: 'Disabled Students', path: '/admin/students' },
      { label: 'Bulk Delete', path: '/admin/students' },
      { label: 'Multi-class Student', path: '/admin/students' },
      { label: 'Student Categories', path: '/admin/students' },
      { label: 'School Houses', path: '/admin/students' },
    ],
  },
  {
    label: 'Fee Module',
    icon: <DollarSign size={16} />,
    children: [
      { label: 'Fee Group', path: '/admin/fees' },
      { label: 'Fee Master', path: '/admin/fees' },
      { label: 'Fee Type', path: '/admin/fees' },
      { label: 'Fee Discount', path: '/admin/fees' },
      { label: 'Fee Reminder', path: '/admin/fees' },
      { label: 'Fee Collection', path: '/admin/fees' },
      { label: 'Cancelled Receipt', path: '/admin/fees' },
    ],
  },
  {
    label: 'Attendance',
    icon: <CalendarCheck size={16} />,
    path: '/admin/attendance',
    children: [
      { label: 'Student Attendance', path: '/admin/attendance' },
      { label: 'Staff Attendance', path: '/admin/attendance' },
      { label: 'Subject Attendance', path: '/admin/attendance' },
    ],
  },
  {
    label: 'Exam Master',
    icon: <Map size={16} />,
    path: '/admin/exams',
    children: [
      { label: 'Exam Group', path: '/admin/exams' },
      { label: 'Exam Schedule', path: '/admin/exams' },
      { label: 'Mark', path: '/admin/exams' },
      { label: 'Marksheet', path: '/admin/exams' },
      { label: 'Marks Grade', path: '/admin/exams' },
    ],
  },
  {
    label: 'TC, Certificate & ICARD',
    icon: <Newspaper size={16} />,
    path: '/admin/certificates',
    children: [
      { label: 'Student Certificate', path: '/admin/certificates' },
      { label: 'Staff ID Card', path: '/admin/certificates' },
      { label: 'Student ID Card', path: '/admin/certificates' },
      { label: 'Admit Card', path: '/admin/certificates' },
    ],
  },
  {
    label: 'Online Examinations',
    icon: <Rss size={16} />,
    children: [
      { label: 'Online Examination', path: '/admin/exams' },
      { label: 'Question Bank', path: '/admin/exams' },
      { label: 'Subject Group', path: '/admin/subjects' },
      { label: 'Batch Subject', path: '/admin/subjects' },
    ],
  },
  {
    label: 'Class & Promote',
    icon: <GraduationCap size={16} />,
    path: '/admin/classes',
    children: [
      { label: 'Class Timetable', path: '/admin/timetable' },
      { label: 'Teacher', path: '/admin/staff' },
      { label: 'Assign Teacher', path: '/admin/staff' },
      { label: 'Subject', path: '/admin/subjects' },
      { label: 'Class', path: '/admin/classes' },
      { label: 'Section', path: '/admin/classes' },
    ],
  },
  {
    label: 'Transport',
    icon: <Bus size={16} />,
    path: '/admin/transport',
    children: [
      { label: 'Vehicle', path: '/admin/transport' },
      { label: 'Route', path: '/admin/transport' },
      { label: 'Vehicle Route', path: '/admin/transport' },
      { label: 'Pickup Point', path: '/admin/transport' },
    ],
  },
  {
    label: 'Hostel',
    icon: <Building2 size={16} />,
    path: '/admin/hostel',
    children: [
      { label: 'Hostel', path: '/admin/hostel' },
      { label: 'Hostel Room', path: '/admin/hostel' },
    ],
  },
  {
    label: 'Communicate',
    icon: <Megaphone size={16} />,
    children: [
      { label: 'Send Notification', path: '/admin/events' },
      { label: 'Notification', path: '/admin/events' },
      { label: 'Email Log', path: '/admin/events' },
      { label: 'SMS Log', path: '/admin/events' },
    ],
  },
  {
    label: 'Inventory',
    icon: <Package size={16} />,
    children: [
      { label: 'Item Category', path: '/admin/settings' },
      { label: 'Item', path: '/admin/settings' },
      { label: 'Item Stock', path: '/admin/settings' },
      { label: 'Item Store', path: '/admin/settings' },
      { label: 'Issue Item', path: '/admin/settings' },
    ],
  },
  {
    label: 'HR',
    icon: <Network size={16} />,
    children: [
      { label: 'Staff', path: '/admin/staff' },
      { label: 'Designation', path: '/admin/staff' },
      { label: 'Department', path: '/admin/staff' },
      { label: 'Staff Attendance', path: '/admin/attendance' },
      { label: 'Leave Request', path: '/admin/leave-requests' },
      { label: 'Leave Types', path: '/admin/leave-requests' },
      { label: 'Roles', path: '/admin/settings' },
      { label: 'Admin User', path: '/admin/settings' },
      { label: 'User Log', path: '/admin/settings' },
    ],
  },
  {
    label: 'Income',
    icon: <DollarSign size={16} />,
    path: '/admin/income',
  },
  {
    label: 'Expenses',
    icon: <CreditCard size={16} />,
    path: '/admin/expenses',
  },
  {
    label: 'Front Office',
    icon: <Factory size={16} />,
    children: [
      { label: 'Phone Call Log', path: '/admin/visitors' },
      { label: 'Postal Dispatch', path: '/admin/visitors' },
      { label: 'Postal Receive', path: '/admin/visitors' },
      { label: 'Complain', path: '/admin/complaints' },
    ],
  },
  {
    label: 'Lesson Plan',
    icon: <List size={16} />,
    children: [
      { label: 'Manage Lesson Plan', path: '/admin/settings' },
      { label: 'Manage Syllabus Status', path: '/admin/settings' },
      { label: 'Lesson', path: '/admin/settings' },
      { label: 'Topic', path: '/admin/settings' },
    ],
  },
  {
    label: 'Zoom Live Classes',
    icon: <Video size={16} />,
    children: [
      { label: 'Live Class', path: '/admin/settings' },
      { label: 'Live Meeting', path: '/admin/settings' },
      { label: 'Reports', path: '/admin/reports' },
      { label: 'Settings', path: '/admin/settings' },
    ],
  },
  {
    label: 'GMeet Live Classes',
    icon: <Video size={16} />,
    children: [
      { label: 'Live Class', path: '/admin/settings' },
      { label: 'Live Meeting', path: '/admin/settings' },
      { label: 'Reports', path: '/admin/reports' },
    ],
  },
  {
    label: 'Download Center',
    icon: <Download size={16} />,
    path: '/admin/downloads',
    children: [
      { label: 'Assignments', path: '/admin/downloads' },
      { label: 'Study Material', path: '/admin/downloads' },
      { label: 'Syllabus', path: '/admin/downloads' },
      { label: 'Other Downloads', path: '/admin/downloads' },
    ],
  },
  {
    label: 'Homework',
    icon: <TestTube size={16} />,
    path: '/admin/homework',
  },
  {
    label: 'Library',
    icon: <BookOpen size={16} />,
    path: '/admin/library',
    children: [
      { label: 'Books', path: '/admin/library' },
      { label: 'Book Issue', path: '/admin/library' },
      { label: 'Member', path: '/admin/library' },
      { label: 'Book Return', path: '/admin/library' },
    ],
  },
  {
    label: 'Alumni',
    icon: <UserCheck size={16} />,
    children: [
      { label: 'Alumni List', path: '/admin/events' },
      { label: 'Events', path: '/admin/events' },
    ],
  },
  {
    label: 'Reports',
    icon: <BarChart3 size={16} />,
    path: '/admin/reports',
  },
  {
    label: 'System Settings',
    icon: <Settings size={16} />,
    path: '/admin/settings',
  },
  {
    label: 'Backup / Restore',
    icon: <Shield size={16} />,
    children: [
      { label: 'Backup', path: '/admin/settings' },
      { label: 'Restore', path: '/admin/settings' },
      { label: 'Update', path: '/admin/settings' },
    ],
  },
  {
    label: 'Front CMS',
    icon: <Globe size={16} />,
    children: [
      { label: 'Page', path: '/admin/news' },
      { label: 'Post', path: '/admin/news' },
      { label: 'Event', path: '/admin/events' },
      { label: 'News', path: '/admin/news' },
    ],
  },
];

const AdminSidebar: React.FC = () => {
  const [collapsed, setCollapsed] = useState(false);
  const [openMenus, setOpenMenus] = useState<Set<number>>(new Set());
  const location = useLocation();

  const toggleMenu = (index: number) => {
    setOpenMenus(prev => {
      const next = new Set(prev);
      if (next.has(index)) {
        next.delete(index);
      } else {
        next.add(index);
      }
      return next;
    });
  };

  const isActive = (path?: string) => {
    if (!path) return false;
    return location.pathname === path || location.pathname.startsWith(path + '/');
  };

  const isParentActive = (item: MenuItem) => {
    if (item.path && isActive(item.path)) return true;
    if (item.children) {
      return item.children.some(child => isActive(child.path));
    }
    return false;
  };

  return (
    <aside className={`${collapsed ? 'w-[70px]' : 'w-[250px]'} bg-erp-sidebar text-white transition-all duration-300 flex flex-col h-full fixed left-0 top-0 z-40 overflow-hidden`} style={{ fontFamily: 'Roboto, sans-serif' }}>
      {/* Logo */}
      <div className="flex items-center justify-between px-4 py-3 border-b border-white/10" style={{ minHeight: '50px' }}>
        {!collapsed && (
          <span className="text-base font-bold text-white tracking-wide">
            <img src="/logo.png" alt="Logo" className="h-8 w-auto mr-2 inline-block" onError={(e) => { (e.target as HTMLImageElement).style.display = 'none'; }} />
            Vilsa School
          </span>
        )}
        <button onClick={() => setCollapsed(!collapsed)} className="text-white/70 hover:text-white p-1 rounded transition-colors">
          {collapsed ? <ChevronLeft size={20} className="rotate-180" /> : <ChevronLeft size={20} />}
        </button>
      </div>

      {/* Search in sidebar */}
      {!collapsed && (
        <div className="px-3 py-2 border-b border-white/10">
          <div className="flex items-center bg-white rounded overflow-hidden">
            <input type="text" placeholder="Search by student name..." className="flex-1 px-3 py-1.5 text-sm text-gray-700 outline-none border-none bg-white" />
            <button className="px-2 py-1.5 text-gray-500 hover:text-erp-purple">
              <Search size={14} />
            </button>
          </div>
        </div>
      )}

      {/* Navigation */}
      <nav className="flex-1 overflow-y-auto py-1" style={{ scrollbarWidth: 'thin', scrollbarColor: '#555 #3f5287' }}>
        {menuItems.map((item, index) => {
          const active = isParentActive(item);
          const isOpen = openMenus.has(index);
          const hasChildren = item.children && item.children.length > 0;

          return (
            <div key={index}>
              {/* Parent menu item */}
              {hasChildren ? (
                <div
                  className={`flex items-center px-4 py-2.5 cursor-pointer text-sm transition-all duration-150 ${
                    active ? 'bg-erp-sidebar-hover text-white font-semibold' : 'text-white/80 hover:bg-erp-sidebar-hover/50 hover:text-white'
                  } ${collapsed ? 'justify-center' : ''}`}
                  onClick={() => collapsed ? undefined : toggleMenu(index)}
                  title={collapsed ? item.label : ''}
                >
                  <span className="flex-shrink-0 mr-3 opacity-80">{item.icon}</span>
                  {!collapsed && (
                    <>
                      <span className="flex-1 truncate">{item.label}</span>
                      <span className="ml-1 text-xs">
                        {isOpen ? <ChevronDown size={12} /> : <ChevronLeft size={12} className="rotate-180" />}
                      </span>
                    </>
                  )}
                </div>
              ) : (
                <Link
                  to={item.path || '#'}
                  className={`flex items-center px-4 py-2.5 text-sm transition-all duration-150 ${
                    isActive(item.path) ? 'bg-erp-sidebar-hover text-white font-semibold' : 'text-white/80 hover:bg-erp-sidebar-hover/50 hover:text-white'
                  } ${collapsed ? 'justify-center' : ''}`}
                  title={collapsed ? item.label : ''}
                >
                  <span className="flex-shrink-0 mr-3 opacity-80">{item.icon}</span>
                  {!collapsed && <span className="truncate">{item.label}</span>}
                </Link>
              )}

              {/* Children submenu */}
              {hasChildren && !collapsed && isOpen && (
                <div className="bg-erp-purple-dark/50">
                  {item.children!.map((child, childIndex) => (
                    <Link
                      key={childIndex}
                      to={child.path}
                      className={`flex items-center px-4 pl-11 py-2 text-xs transition-colors ${
                        isActive(child.path)
                          ? 'bg-erp-purple text-white font-medium'
                          : 'text-white/60 hover:text-white hover:bg-erp-purple/30'
                      }`}
                    >
                      <span className="mr-2 text-[10px] opacity-60">»</span>
                      <span className="truncate">{child.label}</span>
                    </Link>
                  ))}
                </div>
              )}
            </div>
          );
        })}
      </nav>
    </aside>
  );
};

export default AdminSidebar;
