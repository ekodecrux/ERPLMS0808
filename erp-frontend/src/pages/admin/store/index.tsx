import React, { useState, useEffect } from 'react';
import { Plus, Edit2, Trash2, Download, Search, Package } from 'lucide-react';
import api from '../../../services/api';
import { toast } from 'react-toastify';

interface StoreItem {
  id: number;
  name: string;
  quantity: number;
  unit: string;
  description: string;
  is_active: string;
}

const StoreManagement: React.FC = () => {
  const [items, setItems] = useState<StoreItem[]>([]);
  const [loading, setLoading] = useState(false);
  const [searchTerm, setSearchTerm] = useState('');
  const [showForm, setShowForm] = useState(false);
  const [editingId, setEditingId] = useState<number | null>(null);
  const [formData, setFormData] = useState({
    name: '',
    quantity: '',
    unit: '',
    description: ''
  });

  useEffect(() => {
    fetchItems();
  }, []);

  const fetchItems = async () => {
    try {
      setLoading(true);
      const response = await api.get('/store');
      setItems(response.data.data || []);
    } catch (error) {
      toast.error('Failed to load store items');
    } finally {
      setLoading(false);
    }
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    try {
      if (editingId) {
        await api.put(`/store/${editingId}`, formData);
        toast.success('Item updated');
      } else {
        await api.post('/store', formData);
        toast.success('Item added to inventory');
      }
      setFormData({ name: '', quantity: '', unit: '', description: '' });
      setEditingId(null);
      setShowForm(false);
      fetchItems();
    } catch (error) {
      toast.error('Failed to save item');
    }
  };

  const handleDelete = async (id: number) => {
    if (window.confirm('Delete this item from inventory?')) {
      try {
        await api.delete(`/store/${id}`);
        toast.success('Item deleted');
        fetchItems();
      } catch (error) {
        toast.error('Failed to delete item');
      }
    }
  };

  const filteredItems = items.filter(item =>
    (item.name?.toLowerCase() || '').includes(searchTerm.toLowerCase()) ||
    (item.description?.toLowerCase() || '').includes(searchTerm.toLowerCase())
  );

  return (
    <div className="p-8 bg-[#f8fafc] min-h-screen">
      <div className="flex justify-between items-center mb-8">
        <div>
          <h1 className="text-2xl font-bold text-gray-900">Store & Inventory</h1>
          <p className="text-gray-500 mt-1">Manage school supplies and assets</p>
        </div>
        <button
          className="bg-[#8b5cf6] text-white px-6 py-3 rounded-xl font-bold flex items-center gap-2 hover:bg-[#7c3aed] transition-all"
        >
          <Plus className="w-5 h-5" /> Add New Item
        </button>
      </div>

      {showForm && (
        <div className="bg-white rounded-2xl border border-gray-200 p-6 mb-8 shadow-sm">
          <h2 className="text-lg font-bold mb-6">{editingId ? 'Edit Item' : 'Add New Item'}</h2>
          <form onSubmit={handleSubmit} className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div className="space-y-2">
              <label className="text-sm font-medium text-gray-700">Item Name</label>
              <input
                type="text"
                placeholder="Item Name"
                value={formData.name}
                onChange={(e) => setFormData({...formData, name: e.target.value})}
                className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#8b5cf6] outline-none"
                required
              />
            </div>
            <div className="space-y-2">
              <label className="text-sm font-medium text-gray-700">Quantity</label>
              <input
                type="number"
                placeholder="Quantity"
                value={formData.quantity}
                onChange={(e) => setFormData({...formData, quantity: e.target.value})}
                className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#8b5cf6] outline-none"
                required
              />
            </div>
            <div className="space-y-2">
              <label className="text-sm font-medium text-gray-700">Unit</label>
              <input
                type="text"
                placeholder="Unit (e.g. Pcs, Rim, Kg)"
                value={formData.unit}
                onChange={(e) => setFormData({...formData, unit: e.target.value})}
                className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#8b5cf6] outline-none"
                required
              />
            </div>
            <div className="md:col-span-2 space-y-2">
              <label className="text-sm font-medium text-gray-700">Description</label>
              <textarea
                placeholder="Description"
                value={formData.description}
                onChange={(e) => setFormData({...formData, description: e.target.value})}
                className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#8b5cf6] outline-none"
                rows={3}
              />
            </div>
            <div className="flex gap-4 md:col-span-2">
              <button type="submit" className="bg-[#8b5cf6] text-white px-6 py-3 rounded-xl font-bold hover:bg-[#7c3aed] transition-all">
                Save Item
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
              placeholder="Search inventory..."
              value={searchTerm}
              onChange={(e) => setSearchTerm(e.target.value)}
              className="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#8b5cf6] outline-none"
            />
          </div>
        </div>

        <div className="overflow-x-auto">
          <table className="w-full">
            <thead className="bg-gray-50 border-b border-gray-100">
              <tr>
                <th className="px-6 py-4 text-left font-bold text-gray-600">Item Details</th>
                <th className="px-6 py-4 text-center font-bold text-gray-600">Quantity</th>
                <th className="px-6 py-4 text-left font-bold text-gray-600">Description</th>
                <th className="px-6 py-4 text-center font-bold text-gray-600">Status</th>
                <th className="px-6 py-4 text-center font-bold text-gray-600">Actions</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-gray-100">
              {loading ? (
                <tr><td colSpan={5} className="px-6 py-8 text-center text-gray-500">Loading...</td></tr>
              ) : filteredItems.length === 0 ? (
                <tr><td colSpan={5} className="px-6 py-8 text-center text-gray-500">No items found</td></tr>
              ) : (
                filteredItems.map(item => (
                  <tr key={item.id} className="hover:bg-gray-50 transition-colors">
                    <td className="px-6 py-4">
                      <div className="flex items-center gap-3">
                        <div className="p-2 bg-purple-50 text-purple-600 rounded-lg">
                          <Package className="w-5 h-5" />
                        </div>
                        <span className="font-medium text-gray-900">{item.name}</span>
                      </div>
                    </td>
                    <td className="px-6 py-4 text-center">
                      <span className="font-bold text-gray-900">{item.quantity}</span>
                      <span className="text-xs text-gray-500 ml-1">{item.unit}</span>
                    </td>
                    <td className="px-6 py-4 text-gray-600 text-sm max-w-xs truncate">{item.description}</td>
                    <td className="px-6 py-4 text-center">
                      <span className="px-3 py-1 bg-green-50 text-green-700 rounded-full text-xs font-medium">In Stock</span>
                    </td>
                    <td className="px-6 py-4 text-center flex gap-2 justify-center">
                      <button onClick={() => { 
                        setEditingId(item.id); 
                        setFormData({
                          name: item.name,
                          quantity: item.quantity.toString(),
                          unit: item.unit,
                          description: item.description || ''
                        });
                        setShowForm(true); 
                      }} className="p-2 text-blue-600 hover:bg-blue-50 rounded-lg">
                        <Edit2 className="w-4 h-4" />
                      </button>
                      <button onClick={() => handleDelete(item.id)} className="p-2 text-red-600 hover:bg-red-50 rounded-lg">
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

export default StoreManagement;
