import React, { useState, useEffect } from 'react';
import { toast } from 'react-toastify';
import DataTable from '../../components/common/DataTable';
import Modal from '../../components/common/Modal';
import StatCard from '../../components/common/StatCard';
import { libraryService } from '../../services/library';

const LibraryManagement: React.FC = () => {
  const [books, setBooks] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [showModal, setShowModal] = useState(false);
  const [formData, setFormData] = useState<any>({});
  const [tab, setTab] = useState<'books' | 'issue'>('books');

  useEffect(() => {
    libraryService.getAllBooks().then((res) => {
      setBooks(res.data?.data || []);
      setLoading(false);
    }).catch(() => setLoading(false));
  }, []);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    try {
      if (formData.id) await libraryService.updateBook(formData.id, formData);
      else await libraryService.createBook(formData);
      toast.success('Saved'); setShowModal(false);
      const res = await libraryService.getAllBooks();
      setBooks(res.data?.data || []);
    } catch { toast.error('Failed'); }
  };

  return (
    <div>
      <h2 className="text-2xl font-bold text-gray-800 mb-6">Library Management</h2>

      <div className="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <StatCard title="Total Books" value={books.length} icon="📚" color="blue" />
        <StatCard title="Issued" value="156" icon="📖" color="orange" />
        <StatCard title="Returned" value="142" icon="✅" color="green" />
        <StatCard title="Members" value="89" icon="👥" color="purple" />
      </div>

      <div className="flex gap-2 mb-4">
        <button onClick={() => setTab('books')} className={`px-4 py-2 rounded-lg text-sm font-medium ${tab === 'books' ? 'bg-primary-500 text-white' : 'bg-gray-100'}`}>Books</button>
        <button onClick={() => setTab('issue')} className={`px-4 py-2 rounded-lg text-sm font-medium ${tab === 'issue' ? 'bg-primary-500 text-white' : 'bg-gray-100'}`}>Issue/Return</button>
      </div>

      {tab === 'books' && (
        <div>
          <button onClick={() => { setFormData({}); setShowModal(true); }} className="btn-primary mb-4">+ Add Book</button>
          <DataTable columns={[
            { key: 'bookTitle', label: 'Title' },
            { key: 'subject', label: 'Subject' },
            { key: 'author', label: 'Author' },
            { key: 'publisher', label: 'Publisher' },
            { key: 'bookQuantity', label: 'Quantity' },
            { key: 'rackNo', label: 'Rack No.' },
            { key: 'isbnNo', label: 'ISBN' },
          ]} data={books} loading={loading} actions={(row) => (
            <div className="flex gap-2 justify-end">
              <button onClick={() => { setFormData(row); setShowModal(true); }} className="text-primary-500 text-sm">✏️</button>
              <button onClick={async () => { await libraryService.deleteBook(row.id); toast.success('Deleted'); }} className="text-red-500 text-sm">🗑️</button>
            </div>
          )} />
        </div>
      )}

      {tab === 'issue' && (
        <div className="card max-w-lg">
          <h3 className="text-lg font-semibold mb-4">Issue Book</h3>
          <form onSubmit={async (e) => { e.preventDefault(); try { await libraryService.issueBook(formData); toast.success('Book issued'); } catch { toast.error('Failed'); } }} className="space-y-4">
            <div><label className="form-label">Book</label><select className="form-input" onChange={(e) => setFormData({...formData, bookId: Number(e.target.value)})}>{books.map((b: any) => <option key={b.id} value={b.id}>{b.bookTitle}</option>)}</select></div>
            <div><label className="form-label">Member</label><input className="form-input" placeholder="Enter admission/employee number" /></div>
            <div className="grid grid-cols-2 gap-4">
              <div><label className="form-label">Issue Date</label><input type="date" className="form-input" value={formData.issueDate || ''} onChange={(e) => setFormData({...formData, issueDate: e.target.value})} /></div>
              <div><label className="form-label">Return Date</label><input type="date" className="form-input" value={formData.returnDate || ''} onChange={(e) => setFormData({...formData, returnDate: e.target.value})} /></div>
            </div>
            <button type="submit" className="btn-primary w-full">Issue Book</button>
          </form>
        </div>
      )}

      <Modal isOpen={showModal} onClose={() => setShowModal(false)} title="Book" size="md">
        <form onSubmit={handleSubmit} className="space-y-4">
          <div><label className="form-label">Book Title *</label><input className="form-input" value={formData.bookTitle || ''} onChange={(e) => setFormData({...formData, bookTitle: e.target.value})} required /></div>
          <div className="grid grid-cols-2 gap-4">
            <div><label className="form-label">Subject</label><input className="form-input" value={formData.subject || ''} onChange={(e) => setFormData({...formData, subject: e.target.value})} /></div>
            <div><label className="form-label">Author</label><input className="form-input" value={formData.author || ''} onChange={(e) => setFormData({...formData, author: e.target.value})} /></div>
          </div>
          <div className="grid grid-cols-3 gap-4">
            <div><label className="form-label">Publisher</label><input className="form-input" value={formData.publisher || ''} onChange={(e) => setFormData({...formData, publisher: e.target.value})} /></div>
            <div><label className="form-label">Quantity</label><input type="number" className="form-input" value={formData.bookQuantity || ''} onChange={(e) => setFormData({...formData, bookQuantity: Number(e.target.value)})} /></div>
            <div><label className="form-label">Rack No.</label><input className="form-input" value={formData.rackNo || ''} onChange={(e) => setFormData({...formData, rackNo: e.target.value})} /></div>
          </div>
          <div><label className="form-label">ISBN</label><input className="form-input" value={formData.isbnNo || ''} onChange={(e) => setFormData({...formData, isbnNo: e.target.value})} /></div>
          <div className="flex justify-end gap-3"><button type="button" onClick={() => setShowModal(false)} className="btn-secondary">Cancel</button><button type="submit" className="btn-primary">Save</button></div>
        </form>
      </Modal>
    </div>
  );
};

export default LibraryManagement;
