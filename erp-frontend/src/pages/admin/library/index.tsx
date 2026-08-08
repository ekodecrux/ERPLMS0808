import React, { useState, useEffect } from 'react';
import { Plus, Edit2, Trash2, Book, Search, User } from 'lucide-react';
import api from '../../../services/api';
import { toast } from 'react-toastify';

interface LibraryBook {
  id: number;
  name: string;
  description: string;
  is_active: string;
}

const LibraryManagement: React.FC = () => {
  const [books, setBooks] = useState<LibraryBook[]>([]);
  const [loading, setLoading] = useState(false);
  const [searchTerm, setSearchTerm] = useState('');
  const [showForm, setShowForm] = useState(false);
  const [editingId, setEditingId] = useState<number | null>(null);
  const [formData, setFormData] = useState({
    name: '',
    description: ''
  });

  useEffect(() => {
    fetchBooks();
  }, []);

  const fetchBooks = async () => {
    try {
      setLoading(true);
      const response = await api.get('/library');
      setBooks(response.data.data || []);
    } catch (error) {
      toast.error('Failed to load library records');
    } finally {
      setLoading(false);
    }
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    try {
      if (editingId) {
        await api.put(`/library/${editingId}`, formData);
        toast.success('Record updated');
      } else {
        await api.post('/library', formData);
        toast.success('Record added');
      }
      setFormData({ name: '', description: '' });
      setEditingId(null);
      setShowForm(false);
      fetchBooks();
    } catch (error) {
      toast.error('Failed to save record');
    }
  };

  const handleDelete = async (id: number) => {
    if (window.confirm('Delete this record?')) {
      try {
        await api.delete(`/library/${id}`);
        toast.success('Record deleted');
        fetchBooks();
      } catch (error) {
        toast.error('Failed to delete record');
      }
    }
  };

  const filteredBooks = books.filter(book =>
    (book.name?.toLowerCase() || '').includes(searchTerm.toLowerCase()) ||
    (book.description?.toLowerCase() || '').includes(searchTerm.toLowerCase())
  );

  return (
    <div className="p-8 bg-[#f8fafc] min-h-screen">
      <div className="flex justify-between items-center mb-8">
        <div>
          <h1 className="text-2xl font-bold text-gray-900">Library Management</h1>
          <p className="text-gray-500 mt-1">Manage books, members and issues</p>
        </div>
        <button
          className="bg-[#f59e0b] text-white px-6 py-3 rounded-xl font-bold flex items-center gap-2 hover:bg-[#d97706] transition-all"
        >
          <Plus className="w-5 h-5" /> Add Book/Member
        </button>
      </div>

      {showForm && (
        <div className="bg-white rounded-2xl border border-gray-200 p-6 mb-8 shadow-sm">
          <h2 className="text-lg font-bold mb-6">{editingId ? 'Edit Record' : 'New Record'}</h2>
          <form onSubmit={handleSubmit} className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div className="space-y-2">
              <label className="text-sm font-medium text-gray-700">Name</label>
              <input
                type="text"
                placeholder="Book Name or Member Name"
                value={formData.name}
                onChange={(e) => setFormData({...formData, name: e.target.value})}
                className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#f59e0b] outline-none"
                required
              />
            </div>
            <div className="md:col-span-2 space-y-2">
              <label className="text-sm font-medium text-gray-700">Description</label>
              <textarea
                placeholder="Description / Author / Category"
                value={formData.description}
                onChange={(e) => setFormData({...formData, description: e.target.value})}
                className="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#f59e0b] outline-none"
                rows={3}
              />
            </div>
            <div className="flex gap-4 md:col-span-2">
              <button type="submit" className="bg-[#f59e0b] text-white px-6 py-3 rounded-xl font-bold hover:bg-[#d97706] transition-all">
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
              placeholder="Search library..."
              value={searchTerm}
              onChange={(e) => setSearchTerm(e.target.value)}
              className="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#f59e0b] outline-none"
            />
          </div>
        </div>

        <div className="overflow-x-auto">
          <table className="w-full">
            <thead className="bg-gray-50 border-b border-gray-100">
              <tr>
                <th className="px-6 py-4 text-left font-bold text-gray-600">Name</th>
                <th className="px-6 py-4 text-left font-bold text-gray-600">Description</th>
                <th className="px-6 py-4 text-center font-bold text-gray-600">Status</th>
                <th className="px-6 py-4 text-center font-bold text-gray-600">Actions</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-gray-100">
              {loading ? (
                <tr><td colSpan={4} className="px-6 py-8 text-center text-gray-500">Loading...</td></tr>
              ) : filteredBooks.length === 0 ? (
                <tr><td colSpan={4} className="px-6 py-8 text-center text-gray-500">No records found</td></tr>
              ) : (
                filteredBooks.map(book => (
                  <tr key={book.id} className="hover:bg-gray-50 transition-colors">
                    <td className="px-6 py-4">
                      <div className="flex items-center gap-3">
                        <div className="p-2 bg-amber-50 text-amber-600 rounded-lg">
                          <Book className="w-5 h-5" />
                        </div>
                        <span className="font-medium text-gray-900">{book.name}</span>
                      </div>
                    </td>
                    <td className="px-6 py-4 text-gray-600">{book.description}</td>
                    <td className="px-6 py-4 text-center">
                      <span className="px-3 py-1 bg-green-50 text-green-700 rounded-full text-xs font-medium">Available</span>
                    </td>
                    <td className="px-6 py-4 text-center flex gap-2 justify-center">
                      <button onClick={() => { 
                        setEditingId(book.id); 
                        setFormData({
                          name: book.name,
                          description: book.description || ''
                        });
                        setShowForm(true); 
                      }} className="p-2 text-blue-600 hover:bg-blue-50 rounded-lg">
                        <Edit2 className="w-4 h-4" />
                      </button>
                      <button onClick={() => handleDelete(book.id)} className="p-2 text-red-600 hover:bg-red-50 rounded-lg">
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

export default LibraryManagement;
