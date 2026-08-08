import React, { useEffect, useState } from 'react';

const UserHomework: React.FC = () => {
  const [homework, setHomework] = useState<any[]>([]);

  return (
    <div>
      <h1 className="text-2xl font-bold text-gray-800 mb-6">Homework</h1>
      <div className="card">
        <table className="w-full text-sm">
          <thead><tr className="border-b">
            <th className="p-3 text-left">Class</th>
            <th className="p-3 text-left">Subject</th>
            <th className="p-3 text-left">Description</th>
            <th className="p-3 text-left">Due Date</th>
            <th className="p-3 text-left">Actions</th>
          </tr></thead>
          <tbody>
            <tr><td colSpan={5} className="p-4 text-center text-gray-500">No homework assigned yet</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  );
};

export default UserHomework;
