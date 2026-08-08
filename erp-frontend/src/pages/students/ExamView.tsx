import React from 'react';

const StudentExamView: React.FC = () => {
  return (
    <div>
      <h1 className="text-2xl font-bold text-gray-800 mb-6">Exam Results</h1>
      <div className="card">
        <table className="w-full text-sm">
          <thead><tr className="border-b">
            <th className="p-3 text-left">Exam</th>
            <th className="p-3 text-left">Subject</th>
            <th className="p-3 text-left">Total Marks</th>
            <th className="p-3 text-left">Obtained</th>
            <th className="p-3 text-left">Grade</th>
          </tr></thead>
          <tbody>
            <tr><td colSpan={5} className="p-4 text-center text-gray-500">No exam results yet</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  );
};

export default StudentExamView;
