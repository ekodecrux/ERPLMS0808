import React, { useState, useEffect } from 'react';
import { Plus, Edit2, Trash2, Award, Search, Download } from 'lucide-react';
import api from '../../../services/api';
import { toast } from 'react-toastify';

interface Certificate {
  id: number;
  name: string;
  type: string;
  description: string;
  created_at: string;
}

const CertificateManagement: React.FC = () => {
  const [certificates, setCertificates] = useState<Certificate[]>([]);
  const [loading, setLoading] = useState(false);
  const [searchTerm, setSearchTerm] = useState('');
  const [showForm, setShowForm] = useState(false);
  const [editingId, setEditingId] = useState<number | null>(null);
  const [formData, setFormData] = useState({
    name: '',
    type: 'Transfer Certificate',
    description: ''
  });

  useEffect(() => {
    fetchCertificates();
  }, []);

  const fetchCertificates = async () => {
    try {
      setLoading(true);
      const response = await api.get('/certificates');
      setCertificates(response.data.data || []);
    } catch (error) {
      toast.error('Failed to load certificates');
    } finally {
      setLoading(false);
    }
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    try {
      if (editingId) {
        await api.put(`/certificates/${editingId}`, formData);
        toast.success('Certificate updated');
      } else {
        await api.post('/certificates', formData);
        toast.success('Certificate generated');
      }
      setFormData({ name: '', type: 'Transfer Certificate', description: '' });
      setEditingId(null);
      setShowForm(false);
      fetchCertificates();
    } catch (error) {
      toast.error('Failed to save certificate');
    }
  };

  const handleDelete = async (id: number) => {
    if (window.confirm('Delete this certificate record?')) {
      try {
        await api.delete(`/certificates/${id}`);
        toast.success('Certificate deleted');
        fetchCertificates();
      } catch (error) {
        toast.error('Failed to delete certificate');
      }
    }
  };

  const filteredCertificates = certificates.filter(c =>
    (c.name?.toLowerCase() || '').includes(searchTerm.toLowerCase()) ||
    (c.type?.toLowerCase() || '').includes(searchTerm.toLowerCase())
  );

  return (
    <div className="p-8 bg-[#f8fafc] min-h-screen">
      <div className="flex justify-between items-center mb-8">
        <div>
          <h1 className="text-2xl font-bold text-gray-900">Certificate Management</h1>
          <p className="text-gray-500 mt-1">Generate and manage student certificates</p>
        </div>
        <button
          className="bg-[#6366f1] text-white px-6 py-3 rounded-xl font-bold flex items-center gap-2 hover:bg-[#4f46e5] transition-all"
        >
          <Plus className="w-5 h-5" /> Generate Certificate
        </button>
      </div>

      {showForm && (
        <div className="bg-white rounded-2xl border border-gray-200 p-6 mb-8 shadow-sm">
          <h2 className="text-lg font-bold mb-6">{editingId ? 'Edit Certificate' : 'New Certificate'}</h2>
          <form onSubmit={handleSubmit} className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div className="space-y-2">
              <label className="text-sm font-medium text-gray-700">Student Name</label>
              <input
                type="text"
                placeholder="Student Name"
                value={formData.name}
                onChange={(e) => setFormData({...formData, name: e.target.value})}
                className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#6366f1] outline-none"
                required
              />
            </div>
            <div className="space-y-2">
              <label className="text-sm font-medium text-gray-700">Certificate Type</label>
              <select
                value={formData.type}
                onChange={(e) => setFormData({...formData, type: e.target.value})}
                className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#6366f1] outline-none"
              >
                <option>Transfer Certificate</option>
                <option>Character Certificate</option>
                <option>Achievement Certificate</option>
                <option>Participation Certificate</option>
              </select>
            </div>
            <div className="md:col-span-2 space-y-2">
              <label className="text-sm font-medium text-gray-700">Description / Reason</label>
              <textarea
                placeholder="Details"
                value={formData.description}
                onChange={(e) => setFormData({...formData, description: e.target.value})}
                className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#6366f1] outline-none"
                rows={3}
              />
            </div>
            <div className="flex gap-4 md:col-span-2">
              <button type="submit" className="bg-[#6366f1] text-white px-6 py-3 rounded-xl font-bold hover:bg-[#4f46e5] transition-all">
                Generate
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
              placeholder="Search certificates..."
              value={searchTerm}
              onChange={(e) => setSearchTerm(e.target.value)}
              className="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#6366f1] outline-none"
            />
          </div>
        </div>

        <div className="overflow-x-auto">
          <table className="w-full">
            <thead className="bg-gray-50 border-b border-gray-100">
              <tr>
                <th className="px-6 py-4 text-left font-bold text-gray-600">Student Name</th>
                <th className="px-6 py-4 text-left font-bold text-gray-600">Certificate Type</th>
                <th className="px-6 py-4 text-center font-bold text-gray-600">Date Generated</th>
                <th className="px-6 py-4 text-center font-bold text-gray-600">Actions</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-gray-100">
              {loading ? (
                <tr><td colSpan={4} className="px-6 py-8 text-center text-gray-500">Loading...</td></tr>
              ) : filteredCertificates.length === 0 ? (
                <tr><td colSpan={4} className="px-6 py-8 text-center text-gray-500">No certificates found</td></tr>
              ) : (
                filteredCertificates.map(c => (
                  <tr key={c.id} className="hover:bg-gray-50 transition-colors">
                    <td className="px-6 py-4">
                      <div className="flex items-center gap-3">
                        <div className="p-2 bg-indigo-50 text-indigo-600 rounded-lg">
                          <Award className="w-5 h-5" />
                        </div>
                        <span className="font-medium text-gray-900">{c.name}</span>
                      </div>
                    </td>
                    <td className="px-6 py-4 text-gray-600">{c.type}</td>
                    <td className="px-6 py-4 text-center text-gray-500">
                      {new Date(c.created_at || Date.now()).toLocaleDateString()}
                    </td>
                    <td className="px-6 py-4 text-center flex gap-2 justify-center">
                      <button className="p-2 text-green-600 hover:bg-green-50 rounded-lg" title="Download PDF">
                        <Download className="w-4 h-4" />
                      </button>
                      <button onClick={() => { 
                        setEditingId(c.id); 
                        setFormData({
                          name: c.name,
                          type: c.type,
                          description: c.description || ''
                        });
                        setShowForm(true); 
                      }} className="p-2 text-blue-600 hover:bg-blue-50 rounded-lg">
                        <Edit2 className="w-4 h-4" />
                      </button>
                      <button onClick={() => handleDelete(c.id)} className="p-2 text-red-600 hover:bg-red-50 rounded-lg">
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

export default CertificateManagement;
