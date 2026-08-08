import React, { useState, useEffect } from 'react';
import { toast } from 'react-toastify';
import DataTable from '../../components/common/DataTable';
import Modal from '../../components/common/Modal';
import { staffService } from '../../services/staff';

const StaffList: React.FC = () => {
  const [staff, setStaff] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [showModal, setShowModal] = useState(false);
  const [formData, setFormData] = useState<any>({});

  const loadStaff = async () => {
    setLoading(true);
    try {
      const res = await staffService.getAll();
      setStaff(res.data?.data || []);
    } catch (err) {
      toast.error('Failed to load staff');
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => { loadStaff(); }, []);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    try {
      if (formData.id) {
        await staffService.update(formData.id, formData);
        toast.success('Staff updated');
      } else {
        await staffService.create(formData);
        toast.success('Staff added');
      }
      setShowModal(false);
      loadStaff();
    } catch (err: any) {
      toast.error(err.response?.data?.message || 'Failed');
    }
  };

  return (
    <div>
      <div className="flex items-center justify-between mb-6">
        <h2 className="text-2xl font-bold text-gray-800">Staff</h2>
        <button onClick={() => { setFormData({}); setShowModal(true); }} className="btn-primary">+ Add Staff</button>
      </div>

      <DataTable
        columns={[
          { key: 'employeeId', label: 'Employee ID' },
          { key: 'name', label: 'Name', render: (_: any, row: any) => `${row.firstname} ${row.lastname}` },
          { key: 'departmentId', label: 'Department' },
          { key: 'designationId', label: 'Designation' },
          { key: 'mobileno', label: 'Mobile' },
          { key: 'email', label: 'Email' },
          { key: 'joiningDate', label: 'Joining Date' },
        ]}
        data={staff}
        loading={loading}
        actions={(row) => (
          <div className="flex gap-2 justify-end">
            <button onClick={() => { setFormData(row); setShowModal(true); }} className="text-primary-500 text-sm">✏️</button>
            <button onClick={async () => { await staffService.delete(row.id); toast.success('Deleted'); loadStaff(); }} className="text-red-500 text-sm">🗑️</button>
          </div>
        )}
      />

      <Modal isOpen={showModal} onClose={() => setShowModal(false)} title={formData.id ? 'Edit Staff' : 'Add Staff'} size="lg">
        <form onSubmit={handleSubmit} className="space-y-4">
          <div className="grid grid-cols-2 gap-4">
            <div><label className="form-label">Employee ID</label><input className="form-input" value={formData.employeeId || ''} onChange={(e) => setFormData({...formData, employeeId: e.target.value})} /></div>
            <div><label className="form-label">Role</label><select className="form-input" value={formData.role || ''} onChange={(e) => setFormData({...formData, role: e.target.value})}><option value="">Select</option><option value="teacher">Teacher</option><option value="staff">Staff</option><option value="accountant">Accountant</option><option value="librarian">Librarian</option></select></div>
          </div>
          <div className="grid grid-cols-3 gap-4">
            <div><label className="form-label">First Name *</label><input className="form-input" value={formData.firstname || ''} onChange={(e) => setFormData({...formData, firstname: e.target.value})} required /></div>
            <div><label className="form-label">Last Name</label><input className="form-input" value={formData.lastname || ''} onChange={(e) => setFormData({...formData, lastname: e.target.value})} /></div>
            <div><label className="form-label">Gender</label><select className="form-input" value={formData.gender || ''} onChange={(e) => setFormData({...formData, gender: e.target.value})}><option value="male">Male</option><option value="female">Female</option></select></div>
          </div>
          <div className="grid grid-cols-2 gap-4">
            <div><label className="form-label">Mobile</label><input className="form-input" value={formData.mobileno || ''} onChange={(e) => setFormData({...formData, mobileno: e.target.value})} /></div>
            <div><label className="form-label">Email</label><input type="email" className="form-input" value={formData.email || ''} onChange={(e) => setFormData({...formData, email: e.target.value})} /></div>
          </div>
          <div className="grid grid-cols-2 gap-4">
            <div><label className="form-label">Department</label><input className="form-input" value={formData.departmentId || ''} onChange={(e) => setFormData({...formData, departmentId: Number(e.target.value)})} /></div>
            <div><label className="form-label">Designation</label><input className="form-input" value={formData.designationId || ''} onChange={(e) => setFormData({...formData, designationId: Number(e.target.value)})} /></div>
          </div>
          <div className="flex justify-end gap-3 pt-4">
            <button type="button" onClick={() => setShowModal(false)} className="btn-secondary">Cancel</button>
            <button type="submit" className="btn-primary">{formData.id ? 'Update' : 'Add'}</button>
          </div>
        </form>
      </Modal>
    </div>
  );
};

export default StaffList;
