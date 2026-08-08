import React, { useState, useEffect } from 'react';
import { Plus, Edit2, Trash2, Download, Search, Filter } from 'lucide-react';
import api from '../../../services/api';
import { toast } from 'react-toastify';

interface Expense {
  id: number;
  description: string;
  amount: number;
  expenseDate: string;
  category: string;
  notes: string;
}

const ExpenseManagement: React.FC = () => {
  const [expenses, setExpenses] = useState<Expense[]>([]);
  const [loading, setLoading] = useState(false);
  const [searchTerm, setSearchTerm] = useState('');
  const [showForm, setShowForm] = useState(false);
  const [editingId, setEditingId] = useState<number | null>(null);
  const [formData, setFormData] = useState({
    description: '',
    amount: '',
    expenseDate: new Date().toISOString().split('T')[0],
    category: '',
    notes: ''
  });

  useEffect(() => {
    fetchExpenses();
  }, []);

  const fetchExpenses = async () => {
    try {
      setLoading(true);
      const response = await api.get('/expenses');
      setExpenses(response.data.data || []);
    } catch (error) {
      toast.error('Failed to load expenses');
    } finally {
      setLoading(false);
    }
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    try {
      if (editingId) {
        await api.put(`/expenses/${editingId}`, formData);
        toast.success('Expense updated');
      } else {
        await api.post('/expenses', formData);
        toast.success('Expense added');
      }
      setFormData({ description: '', amount: '', expenseDate: new Date().toISOString().split('T')[0], category: '', notes: '' });
      setEditingId(null);
      setShowForm(false);
      fetchExpenses();
    } catch (error) {
      toast.error('Failed to save expense');
    }
  };

  const handleDelete = async (id: number) => {
    if (window.confirm('Delete this expense?')) {
      try {
        await api.delete(`/expenses/${id}`);
        toast.success('Expense deleted');
        fetchExpenses();
      } catch (error) {
        toast.error('Failed to delete expense');
      }
    }
  };

  const filteredExpenses = expenses.filter(e =>
    (e.description?.toLowerCase() || '').includes(searchTerm.toLowerCase()) ||
    (e.category?.toLowerCase() || '').includes(searchTerm.toLowerCase())
  );

  const totalAmount = filteredExpenses.reduce((sum, e) => sum + (Number(e.amount) || 0), 0);

  return (
    <div className="p-8 bg-[#f8fafc] min-h-screen">
      <div className="flex justify-between items-center mb-8">
        <div>
          <h1 className="text-2xl font-bold text-gray-900">Expense Management</h1>
          <p className="text-gray-500 mt-1">Track and manage school expenses</p>
        </div>
        <button
          className="bg-[#4f46e5] text-white px-6 py-3 rounded-xl font-bold flex items-center gap-2 hover:bg-[#4338ca] transition-all"
        >
          <Plus className="w-5 h-5" /> Add Expense
        </button>
      </div>

      {showForm && (
        <div className="bg-white rounded-2xl border border-gray-200 p-6 mb-8 shadow-sm">
          <h2 className="text-lg font-bold mb-6">{editingId ? 'Edit Expense' : 'New Expense'}</h2>
          <form onSubmit={handleSubmit} className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div className="space-y-2">
              <label className="text-sm font-medium text-gray-700">Description</label>
              <input
                type="text"
                placeholder="Description"
                value={formData.description}
                onChange={(e) => setFormData({...formData, description: e.target.value})}
                className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4f46e5] outline-none"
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
                className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4f46e5] outline-none"
                required
              />
            </div>
            <div className="space-y-2">
              <label className="text-sm font-medium text-gray-700">Date</label>
              <input
                type="date"
                value={formData.expenseDate}
                onChange={(e) => setFormData({...formData, expenseDate: e.target.value})}
                className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4f46e5] outline-none"
                required
              />
            </div>
            <div className="space-y-2">
              <label className="text-sm font-medium text-gray-700">Category</label>
              <input
                type="text"
                placeholder="Category"
                value={formData.category}
                onChange={(e) => setFormData({...formData, category: e.target.value})}
                className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4f46e5] outline-none"
              />
            </div>
            <div className="md:col-span-2 space-y-2">
              <label className="text-sm font-medium text-gray-700">Notes</label>
              <textarea
                placeholder="Notes"
                value={formData.notes}
                onChange={(e) => setFormData({...formData, notes: e.target.value})}
                className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4f46e5] outline-none"
                rows={3}
              />
            </div>
            <div className="flex gap-4 md:col-span-2">
              <button type="submit" className="bg-[#4f46e5] text-white px-6 py-3 rounded-xl font-bold hover:bg-[#4338ca] transition-all">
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
              placeholder="Search expenses..."
              value={searchTerm}
              onChange={(e) => setSearchTerm(e.target.value)}
              className="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4f46e5] outline-none"
            />
          </div>
          <button className="px-4 py-3 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50 flex items-center gap-2">
            <Filter className="w-5 h-5" /> Filters
          </button>
        </div>

        <div className="overflow-x-auto">
          <table className="w-full">
            <thead className="bg-gray-50 border-b border-gray-100">
              <tr>
                <th className="px-6 py-4 text-left font-bold text-gray-600">Description</th>
                <th className="px-6 py-4 text-left font-bold text-gray-600">Category</th>
                <th className="px-6 py-4 text-left font-bold text-gray-600">Date</th>
                <th className="px-6 py-4 text-right font-bold text-gray-600">Amount</th>
                <th className="px-6 py-4 text-center font-bold text-gray-600">Actions</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-gray-100">
              {loading ? (
                <tr><td colSpan={5} className="px-6 py-8 text-center text-gray-500">Loading...</td></tr>
              ) : filteredExpenses.length === 0 ? (
                <tr><td colSpan={5} className="px-6 py-8 text-center text-gray-500">No expenses found</td></tr>
              ) : (
                filteredExpenses.map(expense => (
                  <tr key={expense.id} className="hover:bg-gray-50 transition-colors">
                    <td className="px-6 py-4 font-medium text-gray-900">{expense.description}</td>
                    <td className="px-6 py-4 text-gray-600">
                      <span className="px-3 py-1 bg-gray-100 rounded-full text-xs">{expense.category || 'Uncategorized'}</span>
                    </td>
                    <td className="px-6 py-4 text-gray-600">{new Date(expense.expenseDate).toLocaleDateString()}</td>
                    <td className="px-6 py-4 text-right font-bold text-gray-900">₹{Number(expense.amount).toLocaleString()}</td>
                    <td className="px-6 py-4 text-center flex gap-2 justify-center">
                      <button onClick={() => { 
                        setEditingId(expense.id); 
                        setFormData({
                          description: expense.description,
                          amount: expense.amount.toString(),
                          expenseDate: expense.expenseDate,
                          category: expense.category || '',
                          notes: expense.notes || ''
                        });
                        setShowForm(true); 
                      }} className="p-2 text-blue-600 hover:bg-blue-50 rounded-lg">
                        <Edit2 className="w-4 h-4" />
                      </button>
                      <button onClick={() => handleDelete(expense.id)} className="p-2 text-red-600 hover:bg-red-50 rounded-lg">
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
          <div className="text-sm text-gray-600">Total Expenses: <span className="font-bold text-gray-900">₹{totalAmount.toLocaleString()}</span></div>
          <button className="text-[#4f46e5] font-bold flex items-center gap-2 hover:text-[#4338ca]">
            <Download className="w-4 h-4" /> Export Report
          </button>
        </div>
      </div>
    </div>
  );
};

export default ExpenseManagement;
