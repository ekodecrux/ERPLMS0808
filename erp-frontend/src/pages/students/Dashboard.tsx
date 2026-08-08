import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';

const StudentDashboard: React.FC = () => {
  return (
    <div>
      <h1 className="text-2xl font-bold text-gray-800 mb-6">Student Dashboard</h1>
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <Link to="/student/timetable" className="card hover:shadow-md">
          <div className="text-3xl mb-2">📅</div>
          <p className="font-semibold">My Timetable</p>
        </Link>
        <Link to="/student/homework" className="card hover:shadow-md">
          <div className="text-3xl mb-2">📝</div>
          <p className="font-semibold">Homework</p>
        </Link>
        <Link to="/student/exams" className="card hover:shadow-md">
          <div className="text-3xl mb-2">📋</div>
          <p className="font-semibold">Exam Results</p>
        </Link>
        <Link to="/student/fees" className="card hover:shadow-md">
          <div className="text-3xl mb-2">💰</div>
          <p className="font-semibold">Fee Status</p>
        </Link>
        <Link to="/student/attendance" className="card hover:shadow-md">
          <div className="text-3xl mb-2">📊</div>
          <p className="font-semibold">Attendance</p>
        </Link>
        <Link to="/student/books" className="card hover:shadow-md">
          <div className="text-3xl mb-2">📚</div>
          <p className="font-semibold">Library Books</p>
        </Link>
      </div>
    </div>
  );
};

export default StudentDashboard;
