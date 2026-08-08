import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { toast } from 'react-toastify';
import DataTable from '../../components/common/DataTable';
import Modal from '../../components/common/Modal';
import SearchBar from '../../components/common/SearchBar';
import ConfirmDialog from '../../components/common/ConfirmDialog';
import { studentService } from '../../services/student';

const StudentList: React.FC = () => {
  const navigate = useNavigate();
  const [students, setStudents] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [showModal, setShowModal] = useState(false);
  const [showDelete, setShowDelete] = useState(false);
  const [selectedStudent, setSelectedStudent] = useState<any>(null);
  const [formData, setFormData] = useState<any>({});
  const [filters, setFilters] = useState({ classId: '', sectionId: '', search: '' });

  const loadStudents = async () => {
    setLoading(true);
    try {
      const res = await studentService.getAll({ ...filters });
      setStudents(res.data?.data || []);
    } catch (err) {
      toast.error('Failed to load students');
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => { loadStudents(); }, [filters]);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    try {
      if (selectedStudent?.id) {
        await studentService.update(selectedStudent.id, formData);
        toast.success('Student updated successfully');
      } else {
        await studentService.create(formData);
        toast.success('Student added successfully');
      }
      setShowModal(false);
      loadStudents();
    } catch (err: any) {
      toast.error(err.response?.data?.message || 'Failed to save');
    }
  };

  const handleDelete = async () => {
    try {
      await studentService.delete(selectedStudent.id);
      toast.success('Student deleted');
      loadStudents();
    } catch (err) {
      toast.error('Failed to delete');
    }
  };

  return (
    <div>
      <div className="flex items-center justify-between mb-6">
        <h2 className="text-2xl font-bold text-gray-800">Students</h2>
        <button onClick={() => { setSelectedStudent(null); setFormData({}); setShowModal(true); }} className="btn-primary">
          + Add Student
        </button>
      </div>

      <SearchBar
        placeholder="Search students..."
        onSearch={(q) => setFilters({ ...filters, search: q })}
        filters={[
          { label: 'Class', options: Array.from({ length: 12 }, (_, i) => ({ value: String(i + 1), label: `Class ${i + 1}` })) },
          { label: 'Gender', options: [{ value: 'male', label: 'Male' }, { value: 'female', label: 'Female' }] },
        ]}
      />

      <DataTable
        columns={[
          { key: 'admissionNo', label: 'Admission No.' },
          { key: 'rollNo', label: 'Roll No.' },
          { key: 'name', label: 'Name', render: (_: any, row: any) => `${row.firstname} ${row.middlename || ''} ${row.lastname}` },
          { key: 'gender', label: 'Gender', render: (v: string) => <span className={`badge ${v === 'male' ? 'badge-info' : 'badge-warning'}`}>{v}</span> },
          { key: 'mobileno', label: 'Phone' },
          { key: 'classId', label: 'Class' },
          { key: 'sectionId', label: 'Section' },
        ]}
        data={students}
        loading={loading}
        actions={(row) => (
          <div className="flex gap-2 justify-end">
            <button onClick={() => { setSelectedStudent(row); setFormData(row); setShowModal(true); }} className="text-primary-500 hover:text-primary-700 text-sm">✏️</button>
            <button onClick={() => { setSelectedStudent(row); setShowDelete(true); }} className="text-red-500 hover:text-red-700 text-sm">🗑️</button>
          </div>
        )}
      />

      {/* Add/Edit Modal */}
      <Modal isOpen={showModal} onClose={() => setShowModal(false)} title={selectedStudent ? 'Edit Student' : 'Add Student'} size="lg">
        <form onSubmit={handleSubmit} className="space-y-4">
          <div className="grid grid-cols-2 gap-4">
            <div><label className="form-label">Admission No.</label><input className="form-input" value={formData.admissionNo || ''} onChange={(e) => setFormData({...formData, admissionNo: e.target.value})} /></div>
            <div><label className="form-label">Roll No.</label><input className="form-input" value={formData.rollNo || ''} onChange={(e) => setFormData({...formData, rollNo: e.target.value})} /></div>
          </div>
          <div className="grid grid-cols-3 gap-4">
            <div><label className="form-label">First Name *</label><input className="form-input" value={formData.firstname || ''} onChange={(e) => setFormData({...formData, firstname: e.target.value})} required /></div>
            <div><label className="form-label">Middle Name</label><input className="form-input" value={formData.middlename || ''} onChange={(e) => setFormData({...formData, middlename: e.target.value})} /></div>
            <div><label className="form-label">Last Name</label><input className="form-input" value={formData.lastname || ''} onChange={(e) => setFormData({...formData, lastname: e.target.value})} /></div>
          </div>
          <div className="grid grid-cols-2 gap-4">
            <div><label className="form-label">Gender</label><select className="form-input" value={formData.gender || ''} onChange={(e) => setFormData({...formData, gender: e.target.value})}><option value="">Select</option><option value="male">Male</option><option value="female">Female</option></select></div>
            <div><label className="form-label">Date of Birth</label><input type="date" className="form-input" value={formData.dob || ''} onChange={(e) => setFormData({...formData, dob: e.target.value})} /></div>
          </div>
          <div className="grid grid-cols-2 gap-4">
            <div><label className="form-label">Mobile</label><input className="form-input" value={formData.mobileno || ''} onChange={(e) => setFormData({...formData, mobileno: e.target.value})} /></div>
            <div><label className="form-label">Email</label><input type="email" className="form-input" value={formData.email || ''} onChange={(e) => setFormData({...formData, email: e.target.value})} /></div>
          </div>
          <div className="grid grid-cols-2 gap-4">
            <div><label className="form-label">Class</label><select className="form-input" value={formData.classId || ''} onChange={(e) => setFormData({...formData, classId: Number(e.target.value)})}><option value="">Select Class</option>{Array.from({ length: 12 }, (_, i) => <option key={i} value={i + 1}>Class {i + 1}</option>)}</select></div>
            <div><label className="form-label">Section</label><select className="form-input" value={formData.sectionId || ''} onChange={(e) => setFormData({...formData, sectionId: Number(e.target.value)})}><option value="">Select Section</option><option value="1">A</option><option value="2">B</option><option value="3">C</option></select></div>
          </div>
          <div className="flex justify-end gap-3 pt-4">
            <button type="button" onClick={() => setShowModal(false)} className="btn-secondary">Cancel</button>
            <button type="submit" className="btn-primary">{selectedStudent ? 'Update' : 'Add'} Student</button>
          </div>
        </form>
      </Modal>

      <ConfirmDialog isOpen={showDelete} onClose={() => setShowDelete(false)} onConfirm={handleDelete} title="Delete Student" message={`Are you sure you want to delete ${selectedStudent?.firstname} ${selectedStudent?.lastname}?`} />
    </div>
  );
};

export default StudentList;
