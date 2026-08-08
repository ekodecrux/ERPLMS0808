import React, { useState, useEffect } from 'react';
import DataTable from '../../../components/common/DataTable';
import Modal from '../../../components/common/Modal';
import { Download, FileText, Search, Plus } from 'lucide-react';
import api from '../../../services/api';
import { toast } from 'react-toastify';

const SchoolHouses: React.FC = () => {
  const [houses, setHouses] = useState([]);
  const [loading, setLoading] = useState(false);
  const [showModal, setShowModal] = useState(false);
  const [formData, setFormData] = useState({ houseName: '', description: '' });
  const [searchTerm, setSearchTerm] = useState('');

  const fetchHouses = async () => {
    setLoading(true);
    try {
      const response = await api.get('/school-houses');
      setHouses(response.data.data || []);
    } catch (error) {
      console.error('Error fetching houses:', error);
      toast.error('Failed to load school houses');
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchHouses();
  }, []);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    try {
      await api.post('/school-houses', formData);
      toast.success('House added successfully');
      setShowModal(false);
      setFormData({ houseName: '', description: '' });
      fetchHouses();
    } catch (error) {
      toast.error('Failed to add house');
    }
  };

  const handleExport = (format: 'pdf' | 'excel') => {
    toast.info(`Exporting as ${format.toUpperCase()}...`);
    window.open(`/api/v1/reports/export?type=houses&format=${format}&token=${localStorage.getItem('token')}`, '_blank');
  };

  const filteredData = houses.filter((h: any) => 
    h.houseName && h.houseName.toLowerCase().includes(searchTerm.toLowerCase())
  );

  return (
    <div className="p-6">
      <div className="flex justify-between items-center mb-6">
        <h1 className="text-2xl font-bold text-gray-800">School Houses</h1>
        <div className="flex gap-2">
          <button onClick={() => handleExport('excel')} className="px-4 py-2 bg-white border border-gray-300 rounded-lg flex items-center gap-2 hover:bg-gray-50">
            <Download size={16} /> Excel
          </button>
          <button onClick={() => handleExport('pdf')} className="px-4 py-2 bg-white border border-gray-300 rounded-lg flex items-center gap-2 hover:bg-gray-50">
            <FileText size={16} /> PDF
          </button>
          <button onClick={() => setShowModal(true)} className="px-4 py-2 bg-blue-600 text-white rounded-lg flex items-center gap-2 hover:bg-blue-700">
            <Plus size={16} /> Add House
          </button>
        </div>
      </div>

      <div className="bg-white rounded-lg shadow-sm mb-6 p-4">
        <div className="relative">
          <Search className="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" size={18} />
          <input
            type="text"
            placeholder="Search houses..."
            className="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            value={searchTerm}
            onChange={(e) => setSearchTerm(e.target.value)}
          />
        </div>
      </div>

      <DataTable
        columns={[
          { key: 'id', label: 'ID' },
          { key: 'houseName', label: 'House Name' },
          { key: 'description', label: 'Description' },
        ]}
        data={filteredData}
        loading={loading}
      />

      <Modal isOpen={showModal} onClose={() => setShowModal(false)} title="Add School House">
        <form onSubmit={handleSubmit} className="space-y-4">
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">House Name *</label>
            <input
              className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              value={formData.houseName}
              onChange={(e) => setFormData({ ...formData, houseName: e.target.value })}
              required
            />
          </div>
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea
              className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              value={formData.description}
              onChange={(e) => setFormData({ ...formData, description: e.target.value })}
              rows={3}
            />
          </div>
          <div className="flex justify-end gap-3 pt-4 border-t">
            <button type="button" onClick={() => setShowModal(false)} className="px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">Cancel</button>
            <button type="submit" className="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Save</button>
          </div>
        </form>
      </Modal>
    </div>
  );
};

export default SchoolHouses;
