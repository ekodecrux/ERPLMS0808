import React, { useState, useEffect } from 'react';
import { toast } from 'react-toastify';
import DataTable from '../../components/common/DataTable';
import Modal from '../../components/common/Modal';
import StatCard from '../../components/common/StatCard';
import { hostelService } from '../../services/hostel';

const HostelManagement: React.FC = () => {
  const [hostels, setHostels] = useState<any[]>([]);
  const [rooms, setRooms] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [showModal, setShowModal] = useState(false);
  const [showRoomModal, setShowRoomModal] = useState(false);
  const [formData, setFormData] = useState<any>({});
  const [roomForm, setRoomForm] = useState<any>({});

  useEffect(() => {
    Promise.all([hostelService.getAllHostels(), hostelService.getAllRooms()]).then(([h, r]) => {
      setHostels(h.data?.data || []);
      setRooms(r.data?.data || []);
      setLoading(false);
    }).catch(() => setLoading(false));
  }, []);

  const saveHostel = async (e: React.FormEvent) => {
    e.preventDefault();
    try {
      if (formData.id) await hostelService.updateHostel(formData.id, formData);
      else await hostelService.createHostel(formData);
      toast.success('Saved'); setShowModal(false);
      const res = await hostelService.getAllHostels();
      setHostels(res.data?.data || []);
    } catch { toast.error('Failed'); }
  };

  return (
    <div>
      <div className="flex items-center justify-between mb-6">
        <h2 className="text-2xl font-bold text-gray-800">Hostel Management</h2>
        <div className="flex gap-2">
          <button onClick={() => { setFormData({}); setShowModal(true); }} className="btn-primary">+ Add Hostel</button>
          <button onClick={() => { setRoomForm({}); setShowRoomModal(true); }} className="btn-secondary">+ Add Room</button>
        </div>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <StatCard title="Total Hostels" value={hostels.length} icon="🏠" color="blue" />
        <StatCard title="Total Rooms" value={rooms.length} icon="🚪" color="green" />
        <StatCard title="Occupancy" value="78%" icon="📊" color="orange" />
      </div>

      <div className="card mb-6">
        <h3 className="text-lg font-semibold mb-4">Hostels</h3>
        <DataTable columns={[
          { key: 'name', label: 'Hostel Name' },
          { key: 'type', label: 'Type', render: (v: string) => <span className={`badge ${v === 'boys' ? 'badge-info' : 'badge-warning'}`}>{v}</span> },
          { key: 'fees', label: 'Fees', render: (v: number) => `₹${v?.toLocaleString()}` },
          { key: 'description', label: 'Description' },
        ]} data={hostels} loading={loading} actions={(row) => (
          <div className="flex gap-2 justify-end">
            <button onClick={() => { setFormData(row); setShowModal(true); }} className="text-primary-500 text-sm">✏️</button>
            <button onClick={async () => { await hostelService.deleteHostel(row.id); toast.success('Deleted'); }} className="text-red-500 text-sm">🗑️</button>
          </div>
        )} />
      </div>

      <div className="card">
        <h3 className="text-lg font-semibold mb-4">Rooms</h3>
        <DataTable columns={[
          { key: 'roomNo', label: 'Room No.' },
          { key: 'hostelId', label: 'Hostel' },
          { key: 'roomTypeId', label: 'Type' },
          { key: 'capacity', label: 'Capacity' },
          { key: 'currentOccupancy', label: 'Occupied' },
        ]} data={rooms} loading={loading} />
      </div>

      <Modal isOpen={showModal} onClose={() => setShowModal(false)} title="Hostel" size="md">
        <form onSubmit={saveHostel} className="space-y-4">
          <div><label className="form-label">Hostel Name *</label><input className="form-input" value={formData.name || ''} onChange={(e) => setFormData({...formData, name: e.target.value})} required /></div>
          <div><label className="form-label">Type</label><select className="form-input" value={formData.type || ''} onChange={(e) => setFormData({...formData, type: e.target.value})}><option value="boys">Boys</option><option value="girls">Girls</option></select></div>
          <div><label className="form-label">Fees</label><input type="number" className="form-input" value={formData.fees || ''} onChange={(e) => setFormData({...formData, fees: Number(e.target.value)})} /></div>
          <div><label className="form-label">Description</label><textarea className="form-input" value={formData.description || ''} onChange={(e) => setFormData({...formData, description: e.target.value})} /></div>
          <div className="flex justify-end gap-3"><button type="button" onClick={() => setShowModal(false)} className="btn-secondary">Cancel</button><button type="submit" className="btn-primary">Save</button></div>
        </form>
      </Modal>

      <Modal isOpen={showRoomModal} onClose={() => setShowRoomModal(false)} title="Room" size="sm">
        <form onSubmit={async (e) => { e.preventDefault(); await hostelService.createRoom(roomForm); toast.success('Room added'); setShowRoomModal(false); }} className="space-y-4">
          <div><label className="form-label">Room No.</label><input className="form-input" value={roomForm.roomNo || ''} onChange={(e) => setRoomForm({...roomForm, roomNo: e.target.value})} required /></div>
          <div><label className="form-label">Hostel</label><select className="form-input" value={roomForm.hostelId || ''} onChange={(e) => setRoomForm({...roomForm, hostelId: Number(e.target.value)})}>{hostels.map((h: any) => <option key={h.id} value={h.id}>{h.name}</option>)}</select></div>
          <div><label className="form-label">Capacity</label><input type="number" className="form-input" value={roomForm.capacity || ''} onChange={(e) => setRoomForm({...roomForm, capacity: Number(e.target.value)})} /></div>
          <div className="flex justify-end gap-3"><button type="button" onClick={() => setShowRoomModal(false)} className="btn-secondary">Cancel</button><button type="submit" className="btn-primary">Save</button></div>
        </form>
      </Modal>
    </div>
  );
};

export default HostelManagement;
