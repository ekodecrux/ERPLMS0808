import React, { useState, useEffect } from 'react';
import api from '../../services/api';

const OnlineAdmissionPage: React.FC = () => {
  const [items, setItems] = useState<any[]>([]);
  const [showModal, setShowModal] = useState(false);
  const [loading, setLoading] = useState(true);

  useEffect(() => { fetchData(); }, []);

  const fetchData = async () => {
    setLoading(true);
    try {
      const res = await api.get('/admin/onlineadmission');
      setItems(res.data?.data || []);
    } catch (e) { console.error(e); }
    setLoading(false);
  };

  const pageConfig: Record<string, {title: string; addLabel: string; columns: {key: string; label: string}[]}> = {
    Homework: { title: 'Homework Management', addLabel: 'Add Homework', columns: [{key:'title',label:'Title'},{key:'className',label:'Class'},{key:'subject',label:'Subject'},{key:'dueDate',label:'Due Date'},{key:'status',label:'Status'}] },
    Complaints: { title: 'Complaints', addLabel: 'Add Complaint', columns: [{key:'type',label:'Type'},{key:'source',label:'Source'},{key:'name',label:'Name'},{key:'date',label:'Date'},{key:'status',label:'Status'}] },
    Visitors: { title: 'Visitors', addLabel: 'Add Visitor', columns: [{key:'name',label:'Name'},{key:'purpose',label:'Purpose'},{key:'date',label:'Date'},{key:'checkIn',label:'Check In'},{key:'checkOut',label:'Check Out'}] },
    Downloads: { title: 'Downloads', addLabel: 'Add Download', columns: [{key:'title',label:'Title'},{key:'category',label:'Category'},{key:'date',label:'Date'},{key:'downloads',label:'Downloads'}] },
    Events: { title: 'Events', addLabel: 'Add Event', columns: [{key:'title',label:'Event'},{key:'date',label:'Date'},{key:'venue',label:'Venue'},{key:'status',label:'Status'}] },
    News: { title: 'News', addLabel: 'Add News', columns: [{key:'title',label:'Title'},{key:'author',label:'Author'},{key:'date',label:'Date'},{key:'status',label:'Status'}] },
    Certificates: { title: 'Certificates', addLabel: 'Issue Certificate', columns: [{key:'studentName',label:'Student'},{key:'type',label:'Type'},{key:'issueDate',label:'Issue Date'},{key:'status',label:'Status'}] },
    OnlineAdmission: { title: 'Online Admissions', addLabel: 'View Details', columns: [{key:'name',label:'Student Name'},{key:'className',label:'Class'},{key:'fatherName',label:'Father Name'},{key:'date',label:'Applied On'},{key:'status',label:'Status'}] },
    LeaveRequests: { title: 'Leave Requests', addLabel: 'Add Leave', columns: [{key:'name',label:'Employee'},{key:'type',label:'Leave Type'},{key:'from',label:'From'},{key:'to',label:'To'},{key:'status',label:'Status'}] },
  };

  const config = pageConfig["OnlineAdmission"] || { title: 'OnlineAdmission', addLabel: 'Add', columns: [] };

  return (
    <div>
      <div className="flex justify-between items-center mb-6">
        <h2 className="text-2xl font-bold text-gray-800">OnlineAdmission</h2>
        <button onClick={() => setShowModal(true)} className="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600">+ {config.addLabel}</button>
      </div>

      {loading ? (
        <div className="flex justify-center py-12"><div className="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div></div>
      ) : (
        <div className="bg-white rounded-lg shadow-sm overflow-hidden">
          <table className="w-full text-sm">
            <thead><tr className="bg-gray-50">{config.columns.map(c => <th key={c.key} className="px-4 py-3 text-left font-medium text-gray-700">{c.label}</th>)}<th className="px-4 py-3 text-left font-medium text-gray-700">Actions</th></tr></thead>
            <tbody>
              {items.map((item: any) => (
                <tr key={item.id} className="border-t hover:bg-gray-50">
                  {config.columns.map(c => <td key={c.key} className="px-4 py-3">{item[c.key] || '-'}</td>)}
                  <td className="px-4 py-3"><button className="text-blue-600 hover:text-blue-800 mr-3">Edit</button><button className="text-red-600 hover:text-red-800">Delete</button></td>
                </tr>
              ))}
              {items.length === 0 && <tr><td colSpan={config.columns.length + 1} className="px-4 py-8 text-center text-gray-500">No records found.</td></tr>}
            </tbody>
          </table>
        </div>
      )}
    </div>
  );
};

export default OnlineAdmissionPage;
