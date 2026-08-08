import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';

const UserDashboard: React.FC = () => {
  const [stats, setStats] = useState<any>({});

  useEffect(() => {
    const token = localStorage.getItem('token');
    fetch('/api/v1/user/dashboard', {
      headers: { 'Authorization': `Bearer ${token}` }
    })
      .then(r => r.json())
      .then(data => setStats(data.data || {}))
      .catch(() => {});
  }, []);

  return (
    <div>
      <h1 className="text-2xl font-bold text-gray-800 mb-6">Staff Dashboard</h1>
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <Link to="/user/timetable" className="card hover:shadow-md">
          <div className="text-blue-500 text-3xl mb-2">📅</div>
          <p className="font-semibold">My Timetable</p>
          <p className="text-sm text-gray-500">View your class schedule</p>
        </Link>
        <Link to="/user/homework" className="card hover:shadow-md">
          <div className="text-green-500 text-3xl mb-2">📝</div>
          <p className="font-semibold">Homework</p>
          <p className="text-sm text-gray-500">Manage homework assignments</p>
        </Link>
        <Link to="/user/exams" className="card hover:shadow-md">
          <div className="text-purple-500 text-3xl mb-2">📋</div>
          <p className="font-semibold">Exams</p>
          <p className="text-sm text-gray-500">Enter marks and results</p>
        </Link>
        <Link to="/user/students" className="card hover:shadow-md">
          <div className="text-orange-500 text-3xl mb-2">👨‍🎓</div>
          <p className="font-semibold">Students</p>
          <p className="text-sm text-gray-500">View assigned students</p>
        </Link>
      </div>
      <div className="mt-8 card">
        <h2 className="text-lg font-semibold mb-4">My Profile</h2>
        <p className="text-gray-500">Staff member with {stats.totalStudents || 0} assigned students</p>
      </div>
    </div>
  );
};

export default UserDashboard;
