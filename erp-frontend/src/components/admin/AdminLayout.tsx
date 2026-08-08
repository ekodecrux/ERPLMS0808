import React, { useState } from 'react';
import { Outlet } from 'react-router-dom';
import AdminSidebar from './AdminSidebar';
import AdminHeader from './AdminHeader';

const AdminLayout: React.FC = () => {
  const [collapsed, setCollapsed] = useState(false);

  const toggleSidebar = () => {
    setCollapsed(!collapsed);
  };

  return (
    <div className="min-h-screen bg-gray-100" style={{ fontFamily: 'Roboto, sans-serif' }}>
      {/* Header - Fixed at top */}
      <AdminHeader onToggleSidebar={toggleSidebar} />

      {/* Sidebar */}
      <AdminSidebar />

      {/* Main Content Area */}
      <div
        className={`transition-all duration-300 ${collapsed ? 'ml-[70px]' : 'ml-[250px]'}`}
        style={{ marginTop: '92px' }}
      >
        {/* Content Wrapper */}
        <div className="content-wrapper p-4" style={{ minHeight: 'calc(100vh - 92px)' }}>
          <Outlet />
        </div>

        {/* Footer */}
        <footer
          className="text-white py-4 px-6 flex justify-between items-center text-sm"
          style={{ backgroundColor: '#412780' }}
        >
          <div>&copy; {new Date().getFullYear()} Vilsa School Management System. All Rights Reserved.</div>
          <div>Powered By: ExpertLMS</div>
        </footer>
      </div>
    </div>
  );
};

export default AdminLayout;
