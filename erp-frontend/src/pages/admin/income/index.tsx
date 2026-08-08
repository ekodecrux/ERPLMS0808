import React, { useState, useEffect } from 'react';
import { Plus, Edit2, Trash2, Download, Search, Filter } from 'lucide-react';
import api from '../../../services/api';
import { toast } from 'react-toastify';

interface Income {
  id: number;
  description: string;
  amount: number;
  incomeDate: string;
  source: string;
  notes: string;
}

const IncomeManagement: React.FC = () => {
  const [incomeList, setIncomeList] = useState<Income[]>([]);
  const [loading, setLoading] = useState(false);
  const [searchTerm, setSearchTerm] = useState('');
  const [showForm, setShowForm] = useState(false);
  const [editingId, setEditingId] = useState<number | null>(null);
  const [formData, setFormData] = useState({
    description: '',
    amount: '',
    incomeDate: new Date().toISOString().split('T')[0],
    source: '',
    notes: ''
  });

  useEffect(() => {
    fetchIncome();
  }, []);

  const fetchIncome = async () => {
    try {
      setLoading(true);
      const response = await api.get('/income');
      setIncomeList(response.data.data || []);
    } catch (error) {
      toast.error('Failed to load income records');
    } finally {
      setLoading(false);
    }
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    try {
      if (editingId) {
        await api.put(`/income/${editingId}`, formData);
        toast.success('Income updated');
      } else {
        await api.post('/income', formData);
        toast.success('Income recorded');
      }
      setFormData({ description: '', amount: '', incomeDate: new Date().toISOString().split('T')[0], source: '', notes: '' });
      setEditingId(null);
      setShowForm(false);
      fetchIncome();
    } catch (error) {
      toast.error('Failed to save income');
    }
  };

  const handleDelete = async (id: number) => {
    if (window.confirm('Delete this income record?')) {
      try {
        await api.delete(`/income/${id}`);
        toast.success('Income deleted');
        fetchIncome();
      } catch (error) {
        toast.error('Failed to delete income');
      }
    }
  };

  const filteredIncome = incomeList.filter(i =>
    (i.description?.toLowerCase() || '').includes(searchTerm.toLowerCase()) ||
    (i.source?.toLowerCase() || '').includes(searchTerm.toLowerCase())
  );

  const totalIncome = filteredIncome.reduce((sum, i) => sum + (Number(i.amount) || 0), 0);

  return (
    <div className="p-8 bg-[#f8fafc] min-h-screen">
      <div className="flex justify-between items-center mb-8">
        <div>
          <h1 className="text-2xl font-bold text-gray-900">Income Management</h1>
          <p className="text-gray-500 mt-1">Track school revenue and donations</p>
        </div>
        <button
          className="bg-[#059669] text-white px-6 py-3 rounded-xl font-bold flex items-center gap-2 hover:bg-[#047857] transition-all"
        >
          <Plus className="w-5 h-5" /> Record Income
        </button>
      </div>

      {showForm && (
        <div className="bg-white rounded-2xl border border-gray-200 p-6 mb-8 shadow-sm">
          <h2 className="text-lg font-bold mb-6">{editingId ? 'Edit Income Record' : 'New Income Record'}</h2>
          <form onSubmit={handleSubmit} className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div className="space-y-2">
              <label className="text-sm font-medium text-gray-700">Description</label>
              <input
                type="text"
                placeholder="Description"
                value={formData.description}
                onChange={(e) => setFormData({...formData, description: e.target.value})}
                className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#059669] outline-none"
                required
              />
            </div>
            <div className="space-y-2">
              <label className="text-sm font-medium text-gray-700">Amount</label>
              <input
                type="number"
                placeholder="Amount"
                value={formData.amount}
                onChange={(e) => setFormData({...formData, amount: e.target.value})}
                className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#059669] outline-none"
                required
              />
            </div>
            <div className="space-y-2">
              <label className="text-sm font-medium text-gray-700">Date</label>
              <input
                type="date"
                value={formData.incomeDate}
                onChange={(e) => setFormData({...formData, incomeDate: e.target.value})}
                className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#059669] outline-none"
                required
              />
            </div>
            <div className="space-y-2">
              <label className="text-sm font-medium text-gray-700">Source</label>
              <input
                type="text"
                placeholder="Source (e.g. Donation, Fees)"
                value={formData.source}
                onChange={(e) => setFormData({...formData, source: e.target.value})}
                className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#059669] outline-none"
              />
            </div>
            <div className="md:col-span-2 space-y-2">
              <label className="text-sm font-medium text-gray-700">Notes</label>
              <textarea
                placeholder="Notes"
                value={formData.notes}
                onChange={(e) => setFormData({...formData, notes: e.target.value})}
                className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#059669] outline-none"
                rows={3}
              />
            </div>
            <div className="flex gap-4 md:col-span-2">
              <button type="submit" className="bg-[#059669] text-white px-6 py-3 rounded-xl font-bold hover:bg-[#047857] transition-all">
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
        <div className="p-6 border-b border-gray-100 flex gap-4">
          <div className="flex-1 relative">
            <Search className="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 w-5 h-5" />
            <input
              type="text"
              placeholder="Search income..."
              value={searchTerm}
              onChange={(e) => setSearchTerm(e.target.value)}
              className="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#059669] outline-none"
            />
          </div>
        </div>

        <div className="overflow-x-auto">
          <table className="w-full">
            <thead className="bg-gray-50 border-b border-gray-100">
              <tr>
                <th className="px-6 py-4 text-left font-bold text-gray-600">Description</th>
                <th className="px-6 py-4 text-left font-bold text-gray-600">Source</th>
                <th className="px-6 py-4 text-left font-bold text-gray-600">Date</th>
                <th className="px-6 py-4 text-right font-bold text-gray-600">Amount</th>
                <th className="px-6 py-4 text-center font-bold text-gray-600">Actions</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-gray-100">
              {loading ? (
                <tr><td colSpan={5} className="px-6 py-8 text-center text-gray-500">Loading...</td></tr>
              ) : filteredIncome.length === 0 ? (
                <tr><td colSpan={5} className="px-6 py-8 text-center text-gray-500">No income records found</td></tr>
              ) : (
                filteredIncome.map(income => (
                  <tr key={income.id} className="hover:bg-gray-50 transition-colors">
                    <td className="px-6 py-4 font-medium text-gray-900">{income.description}</td>
                    <td className="px-6 py-4 text-gray-600">
                      <span className="px-3 py-1 bg-green-50 text-green-700 rounded-full text-xs font-medium">{income.source || 'General'}</span>
                    </td>
                    <td className="px-6 py-4 text-gray-600">{new Date(income.incomeDate).toLocaleDateString()}</td>
                    <td className="px-6 py-4 text-right font-bold text-green-600">₹{Number(income.amount).toLocaleString()}</td>
                    <td className="px-6 py-4 text-center flex gap-2 justify-center">
                      <button onClick={() => { 
                        setEditingId(income.id); 
                        setFormData({
                          description: income.description,
                          amount: income.amount.toString(),
                          incomeDate: income.incomeDate,
                          source: income.source || '',
                          notes: income.notes || ''
                        });
                        setShowForm(true); 
                      }} className="p-2 text-blue-600 hover:bg-blue-50 rounded-lg">
                        <Edit2 className="w-4 h-4" />
                      </button>
                      <button onClick={() => handleDelete(income.id)} className="p-2 text-red-600 hover:bg-red-50 rounded-lg">
                        <Trash2 className="w-4 h-4" />
                      </button>
                    </td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>

        <div className="p-6 border-t border-gray-100 bg-gray-50 flex justify-between items-center">
          <div className="text-sm text-gray-600">Total Income: <span className="font-bold text-green-600">₹{totalIncome.toLocaleString()}</span></div>
          <button className="text-[#059669] font-bold flex items-center gap-2 hover:text-[#047857]">
            <Download className="w-4 h-4" /> Export Report
          </button>
        </div>
      </div>
    </div>
  );
};

export default IncomeManagement;
