import React, { useState, useEffect } from 'react';
import { Plus, Edit2, Trash2, BookOpen, Search, Calendar } from 'lucide-react';
import api from '../../../services/api';
import { toast } from 'react-toastify';

interface Homework {
  id: number;
  description: string;
  homeworkDate: string;
  submitDate: string;
  class_id: number;
  subject_id: number;
}

const HomeworkManagement: React.FC = () => {
  const [homeworks, setHomeworks] = useState<Homework[]>([]);
  const [loading, setLoading] = useState(false);
  const [searchTerm, setSearchTerm] = useState('');
  const [showForm, setShowForm] = useState(false);
  const [editingId, setEditingId] = useState<number | null>(null);
  const [formData, setFormData] = useState({
    description: '',
    homeworkDate: new Date().toISOString().split('T')[0],
    submitDate: new Date(Date.now() + 86400000 * 7).toISOString().split('T')[0],
    class_id: '1',
    subject_id: '1'
  });

  useEffect(() => {
    fetchHomeworks();
  }, []);

  const fetchHomeworks = async () => {
    try {
      setLoading(true);
      const response = await api.get('/homework');
      setHomeworks(response.data.data || []);
    } catch (error) {
      toast.error('Failed to load homework records');
    } finally {
      setLoading(false);
    }
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    try {
      if (editingId) {
        await api.put(`/homework/${editingId}`, formData);
        toast.success('Homework updated');
      } else {
        await api.post('/homework', formData);
        toast.success('Homework assigned');
      }
      setFormData({ 
        description: '', 
        homeworkDate: new Date().toISOString().split('T')[0], 
        submitDate: new Date(Date.now() + 86400000 * 7).toISOString().split('T')[0],
        class_id: '1',
        subject_id: '1'
      });
      setEditingId(null);
      setShowForm(false);
      fetchHomeworks();
    } catch (error) {
      toast.error('Failed to save homework');
    }
  };

  const handleDelete = async (id: number) => {
    if (window.confirm('Delete this homework?')) {
      try {
        await api.delete(`/homework/${id}`);
        toast.success('Homework deleted');
        fetchHomeworks();
      } catch (error) {
        toast.error('Failed to delete homework');
      }
    }
  };

  const filteredHomeworks = homeworks.filter(h =>
    (h.description?.toLowerCase() || '').includes(searchTerm.toLowerCase())
  );

  return (
    <div className="p-8 bg-[#f8fafc] min-h-screen">
      <div className="flex justify-between items-center mb-8">
        <div>
          <h1 className="text-2xl font-bold text-gray-900">Homework Management</h1>
          <p className="text-gray-500 mt-1">Assign and track student homework</p>
        </div>
        <button
          className="bg-[#ec4899] text-white px-6 py-3 rounded-xl font-bold flex items-center gap-2 hover:bg-[#db2777] transition-all"
        >
          <Plus className="w-5 h-5" /> Assign Homework
        </button>
      </div>

      {showForm && (
        <div className="bg-white rounded-2xl border border-gray-200 p-6 mb-8 shadow-sm">
          <h2 className="text-lg font-bold mb-6">{editingId ? 'Edit Homework' : 'New Homework Assignment'}</h2>
          <form onSubmit={handleSubmit} className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div className="md:col-span-2 space-y-2">
              <label className="text-sm font-medium text-gray-700">Homework Description</label>
              <textarea
                placeholder="Homework Details"
                value={formData.description}
                onChange={(e) => setFormData({...formData, description: e.target.value})}
                className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#ec4899] outline-none"
                rows={3}
                required
              />
            </div>
            <div className="space-y-2">
              <label className="text-sm font-medium text-gray-700">Homework Date</label>
              <input
                type="date"
                value={formData.homeworkDate}
                onChange={(e) => setFormData({...formData, homeworkDate: e.target.value})}
                className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#ec4899] outline-none"
                required
              />
            </div>
            <div className="space-y-2">
              <label className="text-sm font-medium text-gray-700">Submission Date</label>
              <input
                type="date"
                value={formData.submitDate}
                onChange={(e) => setFormData({...formData, submitDate: e.target.value})}
                className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#ec4899] outline-none"
                required
              />
            </div>
            <div className="flex gap-4 md:col-span-2">
              <button type="submit" className="bg-[#ec4899] text-white px-6 py-3 rounded-xl font-bold hover:bg-[#db2777] transition-all">
                Save
              </button>
              <button type="button" onClick={() => { setShowForm(false); setEditingId(null); }} className="bg-gray-200 text-gray-900 px-6 py-3 rounded-xl font-bold hover:bg-gray-300 transition-all">
                Cancel
              </button>
            </div>
          </form>
        </div>
      )}

      <div className="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div className="p-6 border-b border-gray-100">
          <div className="relative">
            <Search className="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 w-5 h-5" />
            <input
              type="text"
              placeholder="Search homework..."
              value={searchTerm}
              onChange={(e) => setSearchTerm(e.target.value)}
              className="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#ec4899] outline-none"
            />
          </div>
        </div>

        <div className="overflow-x-auto">
          <table className="w-full">
            <thead className="bg-gray-50 border-b border-gray-100">
              <tr>
                <th className="px-6 py-4 text-left font-bold text-gray-600">Description</th>
                <th className="px-6 py-4 text-center font-bold text-gray-600">Assigned Date</th>
                <th className="px-6 py-4 text-center font-bold text-gray-600">Submit By</th>
                <th className="px-6 py-4 text-center font-bold text-gray-600">Actions</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-gray-100">
              {loading ? (
                <tr><td colSpan={4} className="px-6 py-8 text-center text-gray-500">Loading...</td></tr>
              ) : filteredHomeworks.length === 0 ? (
                <tr><td colSpan={4} className="px-6 py-8 text-center text-gray-500">No homework found</td></tr>
              ) : (
                filteredHomeworks.map(h => (
                  <tr key={h.id} className="hover:bg-gray-50 transition-colors">
                    <td className="px-6 py-4">
                      <div className="flex items-center gap-3">
                        <div className="p-2 bg-pink-50 text-pink-600 rounded-lg">
                          <BookOpen className="w-5 h-5" />
                        </div>
                        <span className="font-medium text-gray-900">{h.description}</span>
                      </div>
                    </td>
                    <td className="px-6 py-4 text-center text-gray-600">
                      <div className="flex items-center justify-center gap-1">
                        <Calendar className="w-3 h-3" />
                        {new Date(h.homeworkDate).toLocaleDateString()}
                      </div>
                    </td>
                    <td className="px-6 py-4 text-center">
                      <span className="px-3 py-1 bg-red-50 text-red-700 rounded-full text-xs font-medium">
                        {new Date(h.submitDate).toLocaleDateString()}
                      </span>
                    </td>
                    <td className="px-6 py-4 text-center flex gap-2 justify-center">
                      <button onClick={() => { 
                        setEditingId(h.id); 
                        setFormData({
                          description: h.description,
                          homeworkDate: h.homeworkDate,
                          submitDate: h.submitDate,
                          class_id: h.class_id.toString(),
                          subject_id: h.subject_id.toString()
                        });
                        setShowForm(true); 
                      }} className="p-2 text-blue-600 hover:bg-blue-50 rounded-lg">
                        <Edit2 className="w-4 h-4" />
                      </button>
                      <button onClick={() => handleDelete(h.id)} className="p-2 text-red-600 hover:bg-red-50 rounded-lg">
                        <Trash2 className="w-4 h-4" />
                      </button>
                    </td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
};

export default HomeworkManagement;
