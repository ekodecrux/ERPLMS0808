import React from 'react';
import { Outlet } from 'react-router-dom';
import AdminSidebar from './AdminSidebar';
import AdminHeader from './AdminHeader';

const AdminLayout: React.FC = () => {
  return (
    <div className="flex h-screen bg-[#f0f2f5] overflow-hidden">
      {/* Sidebar - Fixed width */}
      <AdminSidebar />
      
      {/* Main Content Area */}
      <div className="flex-1 flex flex-col ml-64 overflow-hidden">
        {/* Header */}
        <AdminHeader />
        
        {/* Scrollable Content */}
        <main className="flex-1 overflow-y-auto p-0 scrollbar-hide">
          <div className="max-w-[1600px] mx-auto">
            <Outlet />
          </div>
          
          {/* Footer */}
          <footer className="bg-white border-t border-gray-200 py-4 px-8 flex justify-between items-center text-[10px] font-bold text-gray-400 uppercase tracking-widest">
            <div>&copy; {new Date().getFullYear()} Vilsa School Management System. All Rights Reserved.</div>
            <div className="flex items-center gap-2">
              Powered By: <span className="text-blue-600">ExpertLMS</span>
            </div>
          </footer>
        </main>
      </div>
    </div>
  );
};

export default AdminLayout;
