import React, { useState, useEffect } from 'react';
import api from '../../services/api';

const SubjectsPage: React.FC = () => {
  const [subjects, setSubjects] = useState<any[]>([]);
  const [classes, setClasses] = useState<any[]>([]);
  const [filter, setFilter] = useState('');
  const [showModal, setShowModal] = useState(false);
  const [loading, setLoading] = useState(true);

  useEffect(() => { fetchData(); }, []);

  const fetchData = async () => {
    setLoading(true);
    try {
      const [sRes, cRes] = await Promise.all([api.get('/admin/subjects'), api.get('/admin/classes')]);
      setSubjects(sRes.data?.data || []);
      setClasses(cRes.data?.data || []);
    } catch (e) { console.error(e); }
    setLoading(false);
  };

  return (
    <div>
      <div className="flex justify-between items-center mb-6">
        <h2 className="text-2xl font-bold text-gray-800">Subjects</h2>
        <button onClick={() => setShowModal(true)} className="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600">+ Add Subject</button>
      </div>

      <div className="bg-white rounded-lg shadow-sm mb-4 p-4">
        <div className="flex gap-4 flex-wrap">
          <input type="text" placeholder="Search subjects..." value={filter} onChange={e => setFilter(e.target.value)} className="px-4 py-2 border rounded-lg flex-1 min-w-[200px]" />
          <select className="px-4 py-2 border rounded-lg"><option>All Classes</option>{classes.map(c => <option key={c.id}>{c.name}</option>)}</select>
        </div>
      </div>

      {loading ? (
        <div className="flex justify-center py-12"><div className="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div></div>
      ) : (
        <div className="bg-white rounded-lg shadow-sm overflow-hidden">
          <table className="w-full text-sm">
            <thead><tr className="bg-gray-50"><th className="px-4 py-3 text-left font-medium text-gray-700">Subject Name</th><th className="px-4 py-3 text-left font-medium text-gray-700">Code</th><th className="px-4 py-3 text-left font-medium text-gray-700">Class</th><th className="px-4 py-3 text-left font-medium text-gray-700">Teacher</th><th className="px-4 py-3 text-left font-medium text-gray-700">Actions</th></tr></thead>
            <tbody>
              {subjects.map(s => (
                <tr key={s.id} className="border-t hover:bg-gray-50">
                  <td className="px-4 py-3 font-medium">{s.name}</td>
                  <td className="px-4 py-3">{s.code}</td>
                  <td className="px-4 py-3">{s.className}</td>
                  <td className="px-4 py-3">{s.teacherName || 'Unassigned'}</td>
                  <td className="px-4 py-3"><button className="text-blue-600 hover:text-blue-800 mr-3">Edit</button><button className="text-red-600 hover:text-red-800">Delete</button></td>
                </tr>
              ))}
              {subjects.length === 0 && <tr><td colSpan={5} className="px-4 py-8 text-center text-gray-500">No subjects found. Click "Add Subject" to create one.</td></tr>}
            </tbody>
          </table>
        </div>
      )}
    </div>
  );
};

export default SubjectsPage;
