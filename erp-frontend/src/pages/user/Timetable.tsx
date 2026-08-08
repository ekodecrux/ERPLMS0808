import React, { useEffect, useState } from 'react';

const UserTimetable: React.FC = () => {
  const [timetable, setTimetable] = useState<any[]>([]);

  useEffect(() => {
    const token = localStorage.getItem('token');
    fetch('/api/v1/admin/timetables', {
      headers: { 'Authorization': `Bearer ${token}` }
    })
      .then(r => r.json())
      .then(data => setTimetable(data.data || []))
      .catch(() => {});
  }, []);

  const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

  return (
    <div>
      <h1 className="text-2xl font-bold text-gray-800 mb-6">My Timetable</h1>
      <div className="card overflow-x-auto">
        <table className="w-full text-sm">
          <thead>
            <tr className="border-b">
              <th className="p-3 text-left">Day</th>
              <th className="p-3 text-left">Time</th>
              <th className="p-3 text-left">Subject</th>
              <th className="p-3 text-left">Class</th>
              <th className="p-3 text-left">Room</th>
            </tr>
          </thead>
          <tbody>
            {timetable.length === 0 ? (
              <tr><td colSpan={5} className="p-4 text-center text-gray-500">No timetable entries yet</td></tr>
            ) : (
              timetable.map((entry: any, i: number) => (
                <tr key={i} className="border-b hover:bg-gray-50">
                  <td className="p-3">{entry.day || '-'}</td>
                  <td className="p-3">{entry.timeFrom || '-'} - {entry.timeTo || '-'}</td>
                  <td className="p-3">{entry.subjectName || '-'}</td>
                  <td className="p-3">{entry.className || '-'}</td>
                  <td className="p-3">{entry.room || '-'}</td>
                </tr>
              ))
            )}
          </tbody>
        </table>
      </div>
    </div>
  );
};

export default UserTimetable;
