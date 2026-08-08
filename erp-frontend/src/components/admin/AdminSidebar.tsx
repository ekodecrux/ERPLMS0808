import React, { useState } from 'react';
import { Link, useLocation } from 'react-router-dom';
import { 
  LayoutDashboard, 
  Users, 
  CreditCard, 
  CalendarCheck, 
  GraduationCap, 
  FileBadge, 
  Bus, 
  Hotel, 
  BookOpen, 
  Settings,
  MessageSquare,
  BookMarked,
  Video,
  Users2,
  Building2,
  TrendingDown,
  TrendingUp,
  ShoppingBag,
  Library,
  Globe,
  ChevronDown,
  ChevronRight
} from 'lucide-react';

interface MenuItem {
  label: string;
  icon: any;
  path: string;
  children?: { label: string; path: string }[];
}

const AdminSidebar: React.FC = () => {
  const location = useLocation();
  const [openMenus, setOpenMenus] = useState<Set<string>>(new Set());

  const toggleMenu = (label: string) => {
    setOpenMenus(prev => {
      const next = new Set(prev);
      if (next.has(label)) next.delete(label);
      else next.add(label);
      return next;
    });
  };

  const isActive = (path: string) => location.pathname === path || location.pathname.startsWith(path + '/');

  const mainMenuItems: MenuItem[] = [
    { icon: LayoutDashboard, label: 'Dashboard', path: '/admin/dashboard' },
    { 
      icon: Users, 
      label: 'Student Module', 
      path: '/admin/students',
      children: [
        { label: 'Student Details', path: '/admin/students' },
        { label: 'Student Admission', path: '/admin/students/admission' },
        { label: 'Online Admission', path: '/admin/online-admission' },
        { label: 'Student Categories', path: '/admin/students/categories' },
        { label: 'School Houses', path: '/admin/students/houses' },
      ]
    },
    { 
      icon: CreditCard, 
      label: 'Fee Module', 
      path: '/admin/fees',
      children: [
        { label: 'Fee Group', path: '/admin/fees/group' },
        { label: 'Fee Master', path: '/admin/fees/master' },
        { label: 'Fee Type', path: '/admin/fees/type' },
      ]
    },
    { icon: CalendarCheck, label: 'Attendance', path: '/admin/attendance' },
    { icon: GraduationCap, label: 'Exam Module', path: '/admin/exams' },
    { icon: FileBadge, label: 'Certificate & ID Card', path: '/admin/certificates' },
    { icon: Bus, label: 'Transport', path: '/admin/transport' },
    { icon: Hotel, label: 'Hostel', path: '/admin/hostel' },
    { icon: BookOpen, label: 'Homework', path: '/admin/homework' },
    { icon: Settings, label: 'System Settings', path: '/admin/settings' },
  ];

  const otherMenuItems: MenuItem[] = [
    { icon: MessageSquare, label: 'Message', path: '/admin/chat' },
    { icon: BookMarked, label: 'Class & Subject', path: '/admin/classes' },
    { icon: Video, label: 'Video & Notes', path: '/admin/video-notes' },
    { icon: Globe, label: 'Live Class', path: '/admin/live-class' },
    { icon: Users2, label: 'Staff & Salary', path: '/admin/staff' },
    { icon: Building2, label: 'Front Office', path: '/admin/front-office' },
    { icon: TrendingDown, label: 'Expenses', path: '/admin/expenses' },
    { icon: TrendingUp, label: 'Income', path: '/admin/income' },
    { icon: ShoppingBag, label: 'Store', path: '/admin/store' },
    { icon: Library, label: 'Library', path: '/admin/library' },
    { icon: Settings, label: 'Website Settings', path: '/admin/website-settings' },
  ];

  const renderMenuItem = (item: MenuItem) => {
    const hasChildren = item.children && item.children.length > 0;
    const isOpen = openMenus.has(item.label);
    const active = isActive(item.path);

    return (
      <div key={item.label}>
        {hasChildren ? (
          <button
            onClick={() => toggleMenu(item.label)}
            className={`w-full flex items-center justify-between px-3 py-2.5 rounded-lg transition-all duration-200 group ${
              active ? 'text-white' : 'text-gray-400 hover:bg-[#002140] hover:text-white'
            }`}
          >
            <div className="flex items-center gap-3">
              <item.icon size={18} className={active ? 'text-blue-400' : 'group-hover:text-white'} />
              <span className="text-sm font-medium">{item.label}</span>
            </div>
            {isOpen ? <ChevronDown size={14} /> : <ChevronRight size={14} />}
          </button>
        ) : (
          <Link
            to={item.path}
            className={`flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-200 group ${
              active 
              ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/20' 
              : 'text-gray-400 hover:bg-[#002140] hover:text-white'
            }`}
          >
            <item.icon size={18} className={active ? 'text-white' : 'group-hover:text-white'} />
            <span className="text-sm font-medium">{item.label}</span>
          </Link>
        )}

        {hasChildren && isOpen && (
          <div className="ml-9 mt-1 space-y-1">
            {item.children!.map((child) => (
              <Link
                key={child.path}
                to={child.path}
                className={`block px-3 py-2 text-xs rounded-md transition-colors ${
                  isActive(child.path)
                    ? 'text-white font-medium bg-blue-600/20'
                    : 'text-gray-500 hover:text-white hover:bg-[#002140]'
                }`}
              >
                {child.label}
              </Link>
            ))}
          </div>
        )}
      </div>
    );
  };

  return (
    <div className="w-64 h-screen bg-[#001529] text-gray-400 flex flex-col fixed left-0 top-0 z-50 overflow-y-auto scrollbar-hide border-r border-white/5">
      <div className="p-4 flex items-center gap-3 bg-[#001529] sticky top-0 z-10 border-b border-white/5">
        <div className="w-10 h-10 bg-white rounded-lg flex items-center justify-center font-bold text-[#001529] text-xl">
          IE
        </div>
        <div>
          <h1 className="text-white font-bold text-sm leading-tight tracking-wider">INSTANT</h1>
          <h2 className="text-blue-400 font-bold text-xs leading-tight tracking-widest">EXPERTS</h2>
        </div>
      </div>

      <nav className="flex-1 px-2 py-4">
        <div className="space-y-1">
          {mainMenuItems.map(renderMenuItem)}
        </div>

        <div className="mt-8 mb-2 px-3">
          <p className="text-[10px] font-bold text-gray-500 uppercase tracking-widest">OTHER MODULES</p>
        </div>

        <div className="space-y-1">
          {otherMenuItems.map(renderMenuItem)}
        </div>
      </nav>
    </div>
  );
};

export default AdminSidebar;
