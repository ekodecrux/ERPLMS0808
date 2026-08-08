import React, { useState, useEffect } from 'react';
import { toast } from 'react-toastify';
import DataTable from '../../components/common/DataTable';
import Modal from '../../components/common/Modal';
import { examService } from '../../services/exam';

const ExamManagement: React.FC = () => {
  const [exams, setExams] = useState<any[]>([]);
  const [examGroups, setExamGroups] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [showModal, setShowModal] = useState(false);
  const [formData, setFormData] = useState<any>({});

  useEffect(() => {
    Promise.all([examService.getAllExams(), examService.getAllExamGroups()]).then(([ex, eg]) => {
      setExams(ex.data?.data || []);
      setExamGroups(eg.data?.data || []);
      setLoading(false);
    }).catch(() => setLoading(false));
  }, []);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    try {
      if (formData.id) await examService.updateExam(formData.id, formData);
      else await examService.createExam(formData);
      toast.success('Exam saved');
      setShowModal(false);
      const res = await examService.getAllExams();
      setExams(res.data?.data || []);
    } catch { toast.error('Failed'); }
  };

  return (
    <div>
      <div className="flex items-center justify-between mb-6">
        <h2 className="text-2xl font-bold text-gray-800">Exam Management</h2>
        <button onClick={() => { setFormData({}); setShowModal(true); }} className="btn-primary">+ Add Exam</button>
      </div>

      <DataTable columns={[
        { key: 'name', label: 'Exam Name' },
        { key: 'examGroupId', label: 'Exam Group' },
        { key: 'dateFrom', label: 'Start Date' },
        { key: 'dateTo', label: 'End Date' },
        { key: 'exType', label: 'Type' },
      ]} data={exams} loading={loading} actions={(row) => (
        <div className="flex gap-2 justify-end">
          <button onClick={() => { setFormData(row); setShowModal(true); }} className="text-primary-500 text-sm">✏️</button>
          <button onClick={async () => { await examService.deleteExam(row.id); toast.success('Deleted'); }} className="text-red-500 text-sm">🗑️</button>
        </div>
      )} />

      <Modal isOpen={showModal} onClose={() => setShowModal(false)} title="Exam" size="md">
        <form onSubmit={handleSubmit} className="space-y-4">
          <div><label className="form-label">Exam Name *</label><input className="form-input" value={formData.name || ''} onChange={(e) => setFormData({...formData, name: e.target.value})} required /></div>
          <div><label className="form-label">Exam Group</label><select className="form-input" value={formData.examGroupId || ''} onChange={(e) => setFormData({...formData, examGroupId: Number(e.target.value)})}>{examGroups.map((g: any) => <option key={g.id} value={g.id}>{g.name}</option>)}</select></div>
          <div className="grid grid-cols-2 gap-4">
            <div><label className="form-label">Start Date *</label><input type="date" className="form-input" value={formData.dateFrom || ''} onChange={(e) => setFormData({...formData, dateFrom: e.target.value})} required /></div>
            <div><label className="form-label">End Date *</label><input type="date" className="form-input" value={formData.dateTo || ''} onChange={(e) => setFormData({...formData, dateTo: e.target.value})} required /></div>
          </div>
          <div className="flex justify-end gap-3"><button type="button" onClick={() => setShowModal(false)} className="btn-secondary">Cancel</button><button type="submit" className="btn-primary">Save</button></div>
        </form>
      </Modal>
    </div>
  );
};

export default ExamManagement;
