import React, { useState, useEffect } from 'react';
import { toast } from 'react-toastify';
import DataTable from '../../components/common/DataTable';
import Modal from '../../components/common/Modal';
import { classService, sectionService } from '../../services/generic';

const ClassSection: React.FC = () => {
  const [classes, setClasses] = useState<any[]>([]);
  const [sections, setSections] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [showClassModal, setShowClassModal] = useState(false);
  const [showSectionModal, setShowSectionModal] = useState(false);
  const [classForm, setClassForm] = useState<any>({});
  const [sectionForm, setSectionForm] = useState<any>({});

  const loadData = async () => {
    setLoading(true);
    try {
      const [classRes, sectionRes] = await Promise.all([classService.getAll(), sectionService.getAll()]);
      setClasses(classRes.data?.data || []);
      setSections(sectionRes.data?.data || []);
    } catch (err) {
      toast.error('Failed to load data');
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => { loadData(); }, []);

  return (
    <div>
      <h2 className="text-2xl font-bold text-gray-800 mb-6">Classes & Sections</h2>
      <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {/* Classes */}
        <div className="card">
          <div className="flex items-center justify-between mb-4">
            <h3 className="text-lg font-semibold">Classes</h3>
            <button onClick={() => { setClassForm({}); setShowClassModal(true); }} className="btn-primary text-sm">+ Add Class</button>
          </div>
          <DataTable columns={[
            { key: 'class', label: 'Class' },
            { key: 'numericValue', label: 'Numeric' },
          ]} data={classes} loading={loading} actions={(row) => (
            <div className="flex gap-2 justify-end">
              <button onClick={() => { setClassForm(row); setShowClassModal(true); }} className="text-primary-500 text-sm">✏️</button>
              <button onClick={async () => { await classService.delete(row.id); toast.success('Deleted'); loadData(); }} className="text-red-500 text-sm">🗑️</button>
            </div>
          )} />
        </div>

        {/* Sections */}
        <div className="card">
          <div className="flex items-center justify-between mb-4">
            <h3 className="text-lg font-semibold">Sections</h3>
            <button onClick={() => { setSectionForm({}); setShowSectionModal(true); }} className="btn-primary text-sm">+ Add Section</button>
          </div>
          <DataTable columns={[
            { key: 'section', label: 'Section' },
            { key: 'classId', label: 'Class ID' },
          ]} data={sections} loading={loading} actions={(row) => (
            <div className="flex gap-2 justify-end">
              <button onClick={() => { setSectionForm(row); setShowSectionModal(true); }} className="text-primary-500 text-sm">✏️</button>
              <button onClick={async () => { await sectionService.delete(row.id); toast.success('Deleted'); loadData(); }} className="text-red-500 text-sm">🗑️</button>
            </div>
          )} />
        </div>
      </div>

      <Modal isOpen={showClassModal} onClose={() => setShowClassModal(false)} title="Class" size="sm">
        <form onSubmit={async (e) => { e.preventDefault(); try { if (classForm.id) await classService.update(classForm.id, classForm); else await classService.create(classForm); toast.success('Saved'); setShowClassModal(false); loadData(); } catch { toast.error('Failed'); } }} className="space-y-4">
          <div><label className="form-label">Class Name</label><input className="form-input" value={classForm.class || ''} onChange={(e) => setClassForm({...classForm, class: e.target.value})} required /></div>
          <div><label className="form-label">Numeric Value</label><input type="number" className="form-input" value={classForm.numericValue || ''} onChange={(e) => setClassForm({...classForm, numericValue: Number(e.target.value)})} /></div>
          <div className="flex justify-end gap-3"><button type="button" onClick={() => setShowClassModal(false)} className="btn-secondary">Cancel</button><button type="submit" className="btn-primary">Save</button></div>
        </form>
      </Modal>

      <Modal isOpen={showSectionModal} onClose={() => setShowSectionModal(false)} title="Section" size="sm">
        <form onSubmit={async (e) => { e.preventDefault(); try { if (sectionForm.id) await sectionService.update(sectionForm.id, sectionForm); else await sectionService.create(sectionForm); toast.success('Saved'); setShowSectionModal(false); loadData(); } catch { toast.error('Failed'); } }} className="space-y-4">
          <div><label className="form-label">Section Name</label><input className="form-input" value={sectionForm.section || ''} onChange={(e) => setSectionForm({...sectionForm, section: e.target.value})} required /></div>
          <div><label className="form-label">Class</label><select className="form-input" value={sectionForm.classId || ''} onChange={(e) => setSectionForm({...sectionForm, classId: Number(e.target.value)})}>{Array.from({length: 12}, (_, i) => <option key={i} value={i+1}>Class {i+1}</option>)}</select></div>
          <div className="flex justify-end gap-3"><button type="button" onClick={() => setShowSectionModal(false)} className="btn-secondary">Cancel</button><button type="submit" className="btn-primary">Save</button></div>
        </form>
      </Modal>
    </div>
  );
};

export default ClassSection;
