import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';

const ReportsPage: React.FC = () => {
  const reports = [
    { name: 'Student Report', desc: 'Complete student information report', icon: '📊', link: '/admin/students' },
    { name: 'Fee Collection Report', desc: 'Track fee payments and dues', icon: '💰', link: '/admin/fees' },
    { name: 'Attendance Report', desc: 'Student and staff attendance summary', icon: '📋', link: '/admin/attendance' },
    { name: 'Exam Report', desc: 'Student exam results and marksheets', icon: '📝', link: '/admin/exams' },
    { name: 'Staff Report', desc: 'Complete staff information report', icon: '👨‍🏫', link: '/admin/staff' },
    { name: 'Class Section Report', desc: 'Students grouped by class and section', icon: '🏫', link: '/admin/classes' },
  ];

  return (
    <div>
      <h1 className="text-2xl font-bold text-gray-800 mb-6">Reports</h1>
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        {reports.map((r, i) => (
          <Link to={r.link} key={i} className="card hover:shadow-md transition-shadow">
            <div className="text-3xl mb-3">{r.icon}</div>
            <h3 className="font-semibold text-gray-800">{r.name}</h3>
            <p className="text-sm text-gray-500 mt-1">{r.desc}</p>
          </Link>
        ))}
      </div>
    </div>
  );
};

export default ReportsPage;
