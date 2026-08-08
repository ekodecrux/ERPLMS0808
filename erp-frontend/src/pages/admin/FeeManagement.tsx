import React, { useState, useEffect } from 'react';
import { toast } from 'react-toastify';
import DataTable from '../../components/common/DataTable';
import Modal from '../../components/common/Modal';
import StatCard from '../../components/common/StatCard';
import { feeService } from '../../services/fee';

const FeeManagement: React.FC = () => {
  const [feeGroups, setFeeGroups] = useState<any[]>([]);
  const [feeMasters, setFeeMasters] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [showModal, setShowModal] = useState(false);
  const [formData, setFormData] = useState<any>({});
  const [tab, setTab] = useState<'groups' | 'masters' | 'deposit'>('groups');

  useEffect(() => {
    Promise.all([feeService.getAllFeeGroups(), feeService.getAllFeeMasters()]).then(([groups, masters]) => {
      setFeeGroups(groups.data?.data || []);
      setFeeMasters(masters.data?.data || []);
      setLoading(false);
    }).catch(() => setLoading(false));
  }, []);

  const handleDeposit = async (e: React.FormEvent) => {
    e.preventDefault();
    try {
      await feeService.depositFee(formData);
      toast.success('Fee deposited successfully');
      setShowModal(false);
    } catch (err: any) {
      toast.error(err.response?.data?.message || 'Failed');
    }
  };

  return (
    <div>
      <h2 className="text-2xl font-bold text-gray-800 mb-6">Fee Management</h2>

      <div className="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <StatCard title="Fee Groups" value={feeGroups.length} icon="📋" color="blue" />
        <StatCard title="Fee Types" value="24" icon="💰" color="green" />
        <StatCard title="Total Collection" value="₹12,45,000" icon="💵" color="purple" />
      </div>

      {/* Tabs */}
      <div className="flex gap-2 mb-4">
        {(['groups', 'masters', 'deposit'] as const).map((t) => (
          <button key={t} onClick={() => setTab(t)} className={`px-4 py-2 rounded-lg text-sm font-medium ${tab === t ? 'bg-primary-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'}`}>
            {t === 'groups' ? 'Fee Groups' : t === 'masters' ? 'Fee Masters' : 'Deposit Fee'}
          </button>
        ))}
      </div>

      {tab === 'groups' && (
        <DataTable columns={[
          { key: 'feeGroup', label: 'Fee Group' },
          { key: 'session', label: 'Session' },
          { key: 'feeType', label: 'Fee Type' },
          { key: 'amount', label: 'Amount', render: (v: number) => `₹${v?.toLocaleString()}` },
        ]} data={feeGroups} loading={loading} actions={(row) => (
          <div className="flex gap-2 justify-end">
            <button onClick={async () => { await feeService.deleteFeeGroup?.(row.id); toast.success('Deleted'); }} className="text-red-500 text-sm">🗑️</button>
          </div>
        )} />
      )}

      {tab === 'masters' && (
        <div>
          <button onClick={() => { setFormData({}); setShowModal(true); }} className="btn-primary mb-4">+ Create Fee Master</button>
          <DataTable columns={[
            { key: 'studentName', label: 'Student' },
            { key: 'feeGroup', label: 'Fee Group' },
            { key: 'amount', label: 'Amount', render: (v: number) => `₹${v?.toLocaleString()}` },
            { key: 'status', label: 'Status', render: (v: string) => <span className={`badge ${v === 'paid' ? 'badge-success' : 'badge-warning'}`}>{v}</span> },
          ]} data={feeMasters} loading={loading} />
        </div>
      )}

      {tab === 'deposit' && (
        <div className="card max-w-lg">
          <h3 className="text-lg font-semibold mb-4">Deposit Fee</h3>
          <form onSubmit={handleDeposit} className="space-y-4">
            <div><label className="form-label">Student Admission No.</label><input className="form-input" placeholder="Enter admission number" onChange={(e) => setFormData({...formData, admissionNo: e.target.value})} /></div>
            <div><label className="form-label">Fee Group</label><select className="form-input" onChange={(e) => setFormData({...formData, feeGroupId: Number(e.target.value)})}>{feeGroups.map((g: any) => <option key={g.id} value={g.id}>{g.feeGroup}</option>)}</select></div>
            <div><label className="form-label">Amount</label><input type="number" className="form-input" onChange={(e) => setFormData({...formData, amount: Number(e.target.value)})} /></div>
            <div><label className="form-label">Payment Mode</label><select className="form-input" onChange={(e) => setFormData({...formData, paymentMode: e.target.value})}><option value="cash">Cash</option><option value="cheque">Cheque</option><option value="online">Online</option></select></div>
            <button type="submit" className="btn-primary w-full">Deposit Fee</button>
          </form>
        </div>
      )}
    </div>
  );
};

export default FeeManagement;
