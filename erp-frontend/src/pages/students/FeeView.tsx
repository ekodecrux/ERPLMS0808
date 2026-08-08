import React, { useEffect, useState } from 'react';

const StudentFeeView: React.FC = () => {
  const [fees, setFees] = useState<any[]>([]);

  return (
    <div>
      <h1 className="text-2xl font-bold text-gray-800 mb-6">Fee Status</h1>
      <div className="card">
        <table className="w-full text-sm">
          <thead><tr className="border-b">
            <th className="p-3 text-left">Fee Type</th>
            <th className="p-3 text-left">Amount</th>
            <th className="p-3 text-left">Due Date</th>
            <th className="p-3 text-left">Status</th>
          </tr></thead>
          <tbody>
            <tr><td colSpan={4} className="p-4 text-center text-gray-500">No fee records found</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  );
};

export default StudentFeeView;
