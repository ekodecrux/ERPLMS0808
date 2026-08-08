import React, { useState, useEffect } from 'react';
import api from '../../services/api';

const TimetableManagement: React.FC = () => {
  const [classes, setClasses] = useState<any[]>([]);
  const [sections, setSections] = useState<any[]>([]);
  const [selectedClass, setSelectedClass] = useState('');
  const [selectedSection, setSelectedSection] = useState('');
  const [timetable, setTimetable] = useState<any[]>([]);
  const [showAddModal, setShowAddModal] = useState(false);
  const [loading, setLoading] = useState(false);

  useEffect(() => {
    fetchData();
  }, []);

  const fetchData = async () => {
    setLoading(true);
    try {
      const [cRes, sRes] = await Promise.all([api.get('/admin/classes'), api.get('/admin/sections')]);
      setClasses(cRes.data?.data || []);
      setSections(sRes.data?.data || []);
    } catch (e) { console.error(e); }
    setLoading(false);
  };

  const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
  const periods = ['1', '2', '3', '4', '5', '6', '7', '8'];

  return (
    <div>
      <h2 className="text-2xl font-bold text-gray-800 mb-6">Timetable Management</h2>
      
      <div className="bg-white rounded-lg shadow-sm p-4 mb-6">
        <div className="flex gap-4 flex-wrap">
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">Class</label>
            <select value={selectedClass} onChange={e => setSelectedClass(e.target.value)} className="px-3 py-2 border rounded-lg">
              <option value="">Select Class</option>
              {classes.map(c => <option key={c.id} value={c.id}>{c.name}</option>)}
            </select>
          </div>
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">Section</label>
            <select value={selectedSection} onChange={e => setSelectedSection(e.target.value)} className="px-3 py-2 border rounded-lg">
              <option value="">Select Section</option>
              {sections.map(s => <option key={s.id} value={s.id}>{s.name}</option>)}
            </select>
          </div>
          <div className="flex items-end">
            <button onClick={fetchData} className="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">Load Timetable</button>
          </div>
          <div className="flex items-end ml-auto">
            <button onClick={() => setShowAddModal(true)} className="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600">+ Add Period</button>
          </div>
        </div>
      </div>

      {loading ? (
        <div className="flex justify-center py-12"><div className="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div></div>
      ) : (
        <div className="bg-white rounded-lg shadow-sm overflow-auto">
          <table className="w-full text-sm">
            <thead>
              <tr className="bg-gray-50">
                <th className="px-4 py-3 text-left font-medium text-gray-700">Day / Period</th>
                {periods.map(p => <th key={p} className="px-4 py-3 text-center font-medium text-gray-700">Period {p}<br/><span className="text-xs text-gray-400">{8 + parseInt(p) - 1}:00 - {9 + parseInt(p) - 1}:00</span></th>)}
              </tr>
            </thead>
            <tbody>
              {days.map(day => (
                <tr key={day} className="border-t">
                  <td className="px-4 py-3 font-medium text-gray-700 bg-gray-50">{day}</td>
                  {periods.map(p => (
                    <td key={p} className="px-4 py-3 text-center">
                      <div className="text-xs bg-blue-50 text-blue-700 rounded px-2 py-1">
                        <div className="font-medium">Mathematics</div>
                        <div className="text-blue-500">Mr. Sharma</div>
                      </div>
                    </td>
                  ))}
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      )}

      {showAddModal && (
        <div className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
          <div className="bg-white rounded-lg p-6 w-full max-w-md">
            <h3 className="text-lg font-semibold mb-4">Add Period</h3>
            <div className="space-y-4">
              <div><label className="block text-sm font-medium text-gray-700 mb-1">Day</label><select className="w-full px-3 py-2 border rounded-lg">{days.map(d => <option key={d}>{d}</option>)}</select></div>
              <div><label className="block text-sm font-medium text-gray-700 mb-1">Period</label><select className="w-full px-3 py-2 border rounded-lg">{periods.map(p => <option key={p}>Period {p}</option>)}</select></div>
              <div><label className="block text-sm font-medium text-gray-700 mb-1">Subject</label><select className="w-full px-3 py-2 border rounded-lg"><option>Mathematics</option><option>English</option><option>Science</option><option>Hindi</option><option>Social Studies</option></select></div>
              <div><label className="block text-sm font-medium text-gray-700 mb-1">Teacher</label><select className="w-full px-3 py-2 border rounded-lg"><option>Mr. Sharma</option><option>Ms. Patel</option><option>Mr. Kumar</option></select></div>
              <div><label className="block text-sm font-medium text-gray-700 mb-1">Room</label><input type="text" placeholder="Room No." className="w-full px-3 py-2 border rounded-lg" /></div>
            </div>
            <div className="flex justify-end gap-3 mt-6">
              <button onClick={() => setShowAddModal(false)} className="px-4 py-2 border rounded-lg hover:bg-gray-50">Cancel</button>
              <button onClick={() => setShowAddModal(false)} className="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">Save</button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

export default TimetableManagement;
